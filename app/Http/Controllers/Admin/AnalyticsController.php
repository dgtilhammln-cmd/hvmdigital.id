<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Visitor;
use App\Models\WaClick;
use App\Services\TrackingService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function __construct(private TrackingService $tracking) {}

    public function index(Request $request)
    {
        Visitor::ensureSourceTrackingSchema();
        Lead::ensureAttributionSchema();

        $period = $request->get('period', '7_days');
        $tz = 'Asia/Jakarta';
        $nowWib = Carbon::now($tz);

        $startDate = match ($period) {
            'today'     => $nowWib->copy()->startOfDay()->utc(),
            '30_days'   => $nowWib->copy()->subDays(30)->utc(),
            'this_year' => $nowWib->copy()->startOfYear()->utc(),
            'all_time'  => Carbon::createFromTimestamp(0, 'UTC'),
            default     => $nowWib->copy()->subDays(7)->utc(),
        };

        $visitors = Visitor::where('created_at', '>=', $startDate)
            ->orderByDesc('created_at')
            ->get();
        $waClicks = WaClick::where('created_at', '>=', $startDate)->get();

        // Klasifikasi sumber trafik (termasuk fallback baris historis yang belum punya kolom traffic_channel)
        $visitors->each(function (Visitor $v): void {
            if (empty($v->traffic_channel) || empty($v->source_platform)) {
                $cls = $this->tracking->classifyTrafficSource(
                    $v->page_url,
                    $v->referer,
                    $v->utm_source ?? null,
                    $v->utm_medium ?? null
                );
                $v->resolved_channel  = $cls['channel'];
                $v->resolved_platform = $cls['platform'];
            } else {
                $v->resolved_channel  = $v->traffic_channel;
                $v->resolved_platform = $v->source_platform;
            }
        });

        $totalVisitors  = $visitors->count();
        $uniqueVisitors = $visitors->unique('ip_address')->count();
        $totalWaClicks  = $waClicks->count();
        $conversionRate = $uniqueVisitors > 0 ? round(($totalWaClicks / $uniqueVisitors) * 100, 1) : 0;

        // Analitik Khusus Kunjungan AI Search (ChatGPT, Perplexity, Claude, Gemini, dll.)
        $aiVisitors       = $visitors->filter(fn ($v) => $v->resolved_channel === 'ai_search');
        $aiTotalVisits    = $aiVisitors->count();
        $aiUniqueVisitors = $aiVisitors->unique('ip_address')->count();
        $aiSharePercent   = $totalVisitors > 0 ? round(($aiTotalVisits / $totalVisitors) * 100, 1) : 0;

        $aiPlatformStats = $aiVisitors->groupBy('resolved_platform')
            ->map(function ($group, $platform) use ($aiTotalVisits) {
                $count = $group->count();
                return [
                    'platform'        => $platform,
                    'visits'          => $count,
                    'unique_visitors' => $group->unique('ip_address')->count(),
                    'share'           => $aiTotalVisits > 0 ? round(($count / $aiTotalVisits) * 100, 1) : 0,
                    'last_visit_at'   => $group->max('created_at'),
                ];
            })
            ->sortByDesc('visits')
            ->values();

        $aiRecentLogs = $aiVisitors->take(30)->map(function (Visitor $v) {
            $utm = $this->tracking->extractUtmParams((string) $v->page_url);
            $utmSource = $v->utm_source ?: $utm['utm_source'];
            $method = $utmSource
                ? 'UTM (' . $utmSource . ')'
                : ($v->referer ? 'Referer (' . (parse_url($v->referer, PHP_URL_HOST) ?: $v->referer) . ')' : 'AI Pattern');

            return [
                'timestamp'   => $v->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i:s') . ' WIB',
                'relative'    => $v->created_at?->diffForHumans(),
                'platform'    => $v->resolved_platform,
                'method'      => $method,
                'page_url'    => $v->page_url,
                'page_title'  => $v->page_title ?: $v->page_url,
                'device_type' => $v->device_type ?: '-',
                'browser'     => $v->browser ?: '-',
                'ip_address'  => $v->ip_address,
            ];
        })->values();

        // Data Cookie Consent & Atribusi First-Touch User (dari Leads masuk pada periode terpilih)
        $periodLeads = Lead::where('created_at', '>=', $startDate)
            ->orderByDesc('created_at')
            ->get();

        $totalPeriodLeads = $periodLeads->count();
        $consentMeta = [
            'all'       => ['label' => 'Terima Semua (Analitik & Marketing)', 'color' => '#9acb03'],
            'custom'    => ['label' => 'Preferensi Kustom', 'color' => '#38bdf8'],
            'essential' => ['label' => 'Esensial Saja', 'color' => '#f59e0b'],
            'unset'     => ['label' => 'Belum Memilih / Fallback', 'color' => '#94a3b8'],
        ];
        $cookieConsentStats = collect($consentMeta)->map(function ($meta, $key) use ($periodLeads, $totalPeriodLeads) {
            $count = $periodLeads->filter(fn (Lead $l) => ($l->cookie_consent ?: 'unset') === $key)->count();
            return [
                'key'     => $key,
                'label'   => $meta['label'],
                'color'   => $meta['color'],
                'count'   => $count,
                'percent' => $totalPeriodLeads > 0 ? round(($count / $totalPeriodLeads) * 100, 1) : 0,
            ];
        })->values();

        $recentAttributedLeads = $periodLeads->take(10)->map(function (Lead $l) use ($consentMeta) {
            $consentKey = $l->cookie_consent ?: 'unset';
            return [
                'id'            => $l->id,
                'name'          => $l->name,
                'company'       => $l->company ?: '-',
                'consent_key'   => $consentKey,
                'consent_label' => $consentMeta[$consentKey]['label'] ?? 'Belum Memilih',
                'consent_color' => $consentMeta[$consentKey]['color'] ?? '#94a3b8',
                'platform'      => $l->source_platform ?: 'Direct',
                'channel'       => $l->traffic_channel ?: 'direct',
                'utm_source'    => $l->utm_source,
                'landing_url'   => $l->first_landing_url ?: ($l->source_url ?: '-'),
                'device_type'   => $l->device_type ?: '-',
                'created_wib'   => $l->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB',
            ];
        })->values();

        // Ringkasan seluruh kanal trafik
        $channelLabels = [
            'ai_search'      => ['label' => 'AI Search (ChatGPT, Claude, Perplexity, dll)', 'color' => '#22d3ee'],
            'organic_search' => ['label' => 'Organic Search (Google, Bing, dll)', 'color' => '#9acb03'],
            'social'         => ['label' => 'Media Sosial (IG, TikTok, FB, dll)', 'color' => '#a855f7'],
            'referral'       => ['label' => 'Referral / Tautan Eksternal', 'color' => '#f59e0b'],
            'direct'         => ['label' => 'Direct (Langsung)', 'color' => '#60a5fa'],
        ];
        $channelBreakdown = collect($channelLabels)->map(function ($meta, $key) use ($visitors, $totalVisitors) {
            $count = $visitors->filter(fn ($v) => $v->resolved_channel === $key)->count();
            return [
                'key'     => $key,
                'label'   => $meta['label'],
                'color'   => $meta['color'],
                'visits'  => $count,
                'percent' => $totalVisitors > 0 ? round(($count / $totalVisitors) * 100, 1) : 0,
            ];
        })->values();

        // Popular Pages (Top 10)
        $popularPages = $visitors->groupBy('page_url')
            ->map(function ($group) {
                return [
                    'url'          => $group->first()->page_url,
                    'title'        => $group->first()->page_title,
                    'views'        => $group->count(),
                    'unique_views' => $group->unique('ip_address')->count(),
                ];
            })
            ->sortByDesc('views')
            ->take(10);

        // WA Click Sources (Top 10)
        $waSources = $waClicks->groupBy('source')
            ->map(function ($group) {
                return [
                    'source' => $group->first()->source,
                    'url'    => $group->first()->page_url,
                    'title'  => $group->first()->page_title,
                    'clicks' => $group->count(),
                ];
            })
            ->sortByDesc('clicks')
            ->take(10);

        // Chart Data (Group by Date in Asia/Jakarta / WIB)
        $chartDates = [];
        $visitorChartData = [];
        $waChartData = [];
        $aiChartData = [];

        $days = $period === 'today' ? 1 : ($period === '30_days' ? 30 : ($period === 'this_year' ? $nowWib->dayOfYear : ($period === 'all_time' ? 30 : 7)));
        if ($period === 'all_time' || $period === 'this_year') {
            $allDates = $visitors->pluck('created_at')->map(fn ($dt) => $dt->timezone($tz)->format('Y-m-d'))
                ->concat($waClicks->pluck('created_at')->map(fn ($dt) => $dt->timezone($tz)->format('Y-m-d')))
                ->unique()->sort();
            foreach ($allDates as $date) {
                $chartDates[]       = Carbon::parse($date, $tz)->format('d M');
                $visitorChartData[] = $visitors->filter(fn ($v) => $v->created_at->timezone($tz)->format('Y-m-d') === $date)->count();
                $aiChartData[]      = $aiVisitors->filter(fn ($v) => $v->created_at->timezone($tz)->format('Y-m-d') === $date)->count();
                $waChartData[]      = $waClicks->filter(fn ($w) => $w->created_at->timezone($tz)->format('Y-m-d') === $date)->count();
            }
        } else {
            for ($i = $days - 1; $i >= 0; $i--) {
                $date = $nowWib->copy()->subDays($i)->format('Y-m-d');
                $chartDates[]       = $nowWib->copy()->subDays($i)->format('d M');
                $visitorChartData[] = $visitors->filter(fn ($v) => $v->created_at->timezone($tz)->format('Y-m-d') === $date)->count();
                $aiChartData[]      = $aiVisitors->filter(fn ($v) => $v->created_at->timezone($tz)->format('Y-m-d') === $date)->count();
                $waChartData[]      = $waClicks->filter(fn ($w) => $w->created_at->timezone($tz)->format('Y-m-d') === $date)->count();
            }
        }

        return view('admin.analytics.index', compact(
            'period', 'totalVisitors', 'uniqueVisitors', 'totalWaClicks', 'conversionRate',
            'aiTotalVisits', 'aiUniqueVisitors', 'aiSharePercent', 'aiPlatformStats', 'aiRecentLogs', 'channelBreakdown',
            'totalPeriodLeads', 'cookieConsentStats', 'recentAttributedLeads',
            'popularPages', 'waSources', 'chartDates', 'visitorChartData', 'aiChartData', 'waChartData'
        ));
    }
}
