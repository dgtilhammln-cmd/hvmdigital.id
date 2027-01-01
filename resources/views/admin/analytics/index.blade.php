@extends('layouts.admin')
@section('title', 'Analytics')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="space-y-5">
    {{-- Header + Period Pills --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-[#111813] leading-tight">Analytics</h1>
            <p class="text-xs sm:text-sm text-[#64748b] mt-0.5">Performa kunjungan, trafik AI Search, konversi WhatsApp, dan atribusi leads (WIB).</p>
        </div>

        <form method="GET" action="{{ route('admin.analytics.index') }}" class="flex items-center gap-1.5 bg-white border border-[#e9ede9] p-1 rounded-full shadow-[0_6px_18px_-10px_rgba(17,24,19,0.08)] overflow-x-auto max-w-full">
            @foreach([
                'today'     => 'Hari Ini',
                '7_days'    => '7 Hari',
                '30_days'   => '30 Hari',
                'this_year' => 'Tahun Ini',
                'all_time'  => 'Semua',
            ] as $val => $lbl)
                <button type="submit" name="period" value="{{ $val }}"
                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition cursor-pointer border-none {{ $period === $val ? 'bg-[#111813] text-[#a3f728]' : 'bg-transparent text-[#64748b] hover:text-[#111813]' }}">
                    {{ $lbl }}
                </button>
            @endforeach
        </form>
    </div>

    {{-- KPI Bento Row --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3.5">
        <div class="stat-card flex flex-col justify-between gap-3 p-4 sm:p-5">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-[#f1f5f1] text-[#111813] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </span>
                <span class="text-xs font-semibold text-[#475569]">Total Kunjungan</span>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-[#111813] tabular-nums leading-none">{{ number_format($totalVisitors) }}</div>
        </div>

        <div class="stat-card flex flex-col justify-between gap-3 p-4 sm:p-5">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </span>
                <span class="text-xs font-semibold text-[#475569]">Pengunjung Unik</span>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-[#111813] tabular-nums leading-none">{{ number_format($uniqueVisitors) }}</div>
        </div>

        <div class="stat-card flex flex-col justify-between gap-3 p-4 sm:p-5 col-span-2 lg:col-span-1">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                    </span>
                    <span class="text-xs font-semibold text-[#475569]">AI Search</span>
                </div>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-cyan-50 text-cyan-700">{{ $aiSharePercent }}%</span>
            </div>
            <div>
                <div class="text-2xl sm:text-3xl font-extrabold text-[#0891b2] tabular-nums leading-none">{{ number_format($aiTotalVisits) }}</div>
                <div class="text-[11px] text-[#64748b] mt-1">{{ number_format($aiUniqueVisitors) }} pengunjung unik</div>
            </div>
        </div>

        <div class="stat-card flex flex-col justify-between gap-3 p-4 sm:p-5">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-[#eef9db] text-[#2f6f05] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </span>
                <span class="text-xs font-semibold text-[#475569]">Klik WhatsApp</span>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-[#111813] tabular-nums leading-none">{{ number_format($totalWaClicks) }}</div>
        </div>

        <div class="stat-card flex flex-col justify-between gap-3 p-4 sm:p-5">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </span>
                <span class="text-xs font-semibold text-[#475569]">Konversi WA</span>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-[#111813] tabular-nums leading-none">{{ $conversionRate }}%</div>
        </div>
    </div>

    {{-- Main 3-Series Chart Card (Matches /admin style + Dual Y-Axis so AI/WA never sink) --}}
    <div class="bg-white border border-[#e9ede9] rounded-3xl p-5 sm:p-6 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)]" x-data="{ viewMode: 'all' }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <div>
                <p class="text-xs font-semibold text-[#64748b]">Tren Interaksi (Zona Waktu Jakarta / WIB)</p>
                <div class="flex flex-wrap items-center gap-3.5 mt-1.5">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#334155]">
                        <span class="w-2.5 h-2.5 rounded-sm bg-[#a3f728]"></span> Total Kunjungan <span class="text-[10px] font-normal text-[#94a3b8]">(skala kiri)</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0891b2]">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#06b6d4]"></span> AI Search <span class="text-[10px] font-normal text-[#94a3b8]">(skala kanan)</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#15803d]">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#16a34a]"></span> Klik WhatsApp <span class="text-[10px] font-normal text-[#94a3b8]">(skala kanan)</span>
                    </span>
                </div>
            </div>

            <div class="inline-flex items-center gap-1 bg-[#f5f7f5] p-1 rounded-full border border-[#e8ede8] self-start sm:self-auto overflow-x-auto max-w-full">
                @foreach(['all' => 'Semua', 'visitors' => 'Kunjungan', 'ai' => 'AI Search', 'wa' => 'Klik WA'] as $mk => $ml)
                    <button type="button" @click="viewMode = '{{ $mk }}'; window.renderAnalyticsChart('{{ $mk }}')"
                            :class="viewMode === '{{ $mk }}' ? 'bg-white text-[#111813] shadow-sm' : 'text-[#64748b]'"
                            class="px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap transition border-none cursor-pointer">
                        {{ $ml }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="relative h-64 sm:h-80 w-full">
            <canvas id="analyticsChart"></canvas>
        </div>
    </div>

    {{-- AI Search Platform + Channel Breakdown --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="bg-white border border-[#e9ede9] rounded-3xl p-5 sm:p-6 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)]">
            <div class="flex items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="text-sm font-bold text-[#111813]">Kunjungan AI Search per Platform</h3>
                    <p class="text-xs text-[#64748b] mt-0.5">Deteksi via UTM &amp; HTTP Referer AI.</p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-cyan-50 text-cyan-700 text-[11px] font-bold whitespace-nowrap">{{ number_format($aiTotalVisits) }} visits</span>
            </div>

            @if($aiPlatformStats->count() > 0)
                <div class="overflow-x-auto">
                    <table class="admin-table min-w-[420px]">
                        <thead>
                            <tr>
                                <th>Platform</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">Unik</th>
                                <th class="text-right">Terakhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($aiPlatformStats as $row)
                                <tr>
                                    <td>
                                        <span class="font-semibold text-[#0891b2]">{{ $row['platform'] }}</span>
                                        <span class="text-[11px] text-[#94a3b8] ml-1">{{ $row['share'] }}%</span>
                                    </td>
                                    <td class="text-center font-bold text-[#111813]">{{ number_format($row['visits']) }}</td>
                                    <td class="text-center text-[#475569]">{{ number_format($row['unique_visitors']) }}</td>
                                    <td class="text-right text-xs text-[#64748b] whitespace-nowrap">
                                        {{ $row['last_visit_at'] ? \Carbon\Carbon::parse($row['last_visit_at'])->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB' : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="py-10 text-center text-xs text-[#94a3b8] bg-[#f6f8f6] rounded-2xl">Belum ada kunjungan AI Search di periode ini.</div>
            @endif
        </div>

        <div class="bg-white border border-[#e9ede9] rounded-3xl p-5 sm:p-6 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)]">
            <div class="mb-4">
                <h3 class="text-sm font-bold text-[#111813]">Distribusi Sumber Trafik</h3>
                <p class="text-xs text-[#64748b] mt-0.5">AI Search vs Organic, Sosial Media, Referral &amp; Direct.</p>
            </div>
            <div class="space-y-3.5">
                @foreach($channelBreakdown as $ch)
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                            <span class="font-semibold text-[#334155] truncate">{{ $ch['label'] }}</span>
                            <span class="font-extrabold text-[#111813] tabular-nums shrink-0">{{ number_format($ch['visits']) }} <span class="font-normal text-[#94a3b8]">({{ $ch['percent'] }}%)</span></span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-[#f0f3f0] overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500" style="width: {{ min(100, $ch['percent']) }}%; background-color: {{ $ch['color'] }};"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Recent AI Visits Log --}}
    <div class="bg-white border border-[#e9ede9] rounded-3xl p-5 sm:p-6 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)]">
        <div class="mb-4">
            <h3 class="text-sm font-bold text-[#111813]">Riwayat Kunjungan AI Search (Timestamp WIB)</h3>
            <p class="text-xs text-[#64748b] mt-0.5">30 kunjungan AI terbaru beserta sinyal deteksi dan perangkat.</p>
        </div>

        @if($aiRecentLogs->count() > 0)
            <div class="overflow-x-auto">
                <table class="admin-table min-w-[680px]">
                    <thead>
                        <tr>
                            <th>Timestamp</th>
                            <th>Platform</th>
                            <th>Sinyal</th>
                            <th>Halaman Tujuan</th>
                            <th class="text-right">Perangkat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($aiRecentLogs as $log)
                            <tr>
                                <td class="whitespace-nowrap">
                                    <div class="font-semibold text-[#111813] tabular-nums text-xs">{{ $log['timestamp'] }}</div>
                                    <div class="text-[11px] text-[#94a3b8]">{{ $log['relative'] }}</div>
                                </td>
                                <td class="whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full bg-cyan-50 text-cyan-700 font-bold text-[11px]">{{ $log['platform'] }}</span>
                                </td>
                                <td class="text-xs text-[#475569] max-w-[180px] truncate" title="{{ $log['method'] }}">{{ $log['method'] }}</td>
                                <td class="max-w-[260px]">
                                    <div class="text-xs font-medium text-[#111813] truncate" title="{{ $log['page_title'] }}">{{ $log['page_title'] }}</div>
                                    <div class="text-[11px] text-[#94a3b8] truncate" title="{{ $log['page_url'] }}">{{ $log['page_url'] }}</div>
                                </td>
                                <td class="text-right text-xs text-[#64748b] whitespace-nowrap capitalize">{{ $log['device_type'] }} &middot; {{ $log['browser'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="py-8 text-center text-xs text-[#94a3b8] bg-[#f6f8f6] rounded-2xl">Belum ada log kunjungan AI Search pada periode ini.</div>
        @endif
    </div>

    {{-- Cookie Consent & Attributed Leads --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="bg-white border border-[#e9ede9] rounded-3xl p-5 sm:p-6 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)]">
            <h3 class="text-sm font-bold text-[#111813]">Cookie Consent User</h3>
            <p class="text-xs text-[#64748b] mt-0.5 mb-4">Dari {{ number_format($totalPeriodLeads ?? 0) }} lead pada periode terpilih.</p>
            <div class="space-y-3">
                @foreach(($cookieConsentStats ?? []) as $stat)
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs mb-1">
                            <span class="font-medium text-[#334155]">{{ $stat['label'] }}</span>
                            <span class="font-bold text-[#111813] tabular-nums">{{ number_format($stat['count']) }} <span class="font-normal text-[#94a3b8]">({{ $stat['percent'] }}%)</span></span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-[#f0f3f0] overflow-hidden">
                            <div class="h-full rounded-full" style="width: {{ min(100, $stat['percent']) }}%; background-color: {{ $stat['color'] }};"></div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 pt-3 border-t border-[#eff3ef]">
                <a href="{{ route('admin.leads.index') }}" class="text-xs font-bold text-[#2f6f05] hover:underline">Buka Leads CRM &rarr;</a>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white border border-[#e9ede9] rounded-3xl p-5 sm:p-6 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)]">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="text-sm font-bold text-[#111813]">Atribusi &amp; Cookie Lead Terbaru</h3>
                    <p class="text-xs text-[#64748b] mt-0.5">Sumber pertama user (cookie 30 hari) &amp; status consent.</p>
                </div>
                <a href="{{ route('admin.leads.export') }}" class="btn-secondary text-xs py-1.5 px-3.5">Export CSV</a>
            </div>
            @if(($recentAttributedLeads ?? collect())->count() > 0)
                <div class="overflow-x-auto">
                    <table class="admin-table min-w-[600px]">
                        <thead>
                            <tr>
                                <th>Waktu (WIB)</th>
                                <th>Prospek</th>
                                <th>Platform</th>
                                <th>Consent</th>
                                <th>Landing Pertama</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentAttributedLeads as $al)
                                <tr>
                                    <td class="whitespace-nowrap text-xs text-[#475569] tabular-nums">{{ $al['created_wib'] }}</td>
                                    <td>
                                        <div class="font-semibold text-[#111813] text-xs">{{ $al['name'] }}</div>
                                        <div class="text-[11px] text-[#94a3b8]">{{ $al['company'] }} &middot; {{ ucfirst($al['device_type']) }}</div>
                                    </td>
                                    <td class="whitespace-nowrap">
                                        <span class="badge-green">{{ $al['platform'] }}</span>
                                        @if($al['utm_source'])
                                            <div class="text-[10px] text-[#94a3b8] mt-0.5">utm: {{ $al['utm_source'] }}</div>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap text-xs font-semibold" style="color: {{ $al['consent_color'] }};">{{ $al['consent_key'] }}</td>
                                    <td class="max-w-[200px] truncate text-xs text-[#64748b]" title="{{ $al['landing_url'] }}">{{ $al['landing_url'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="py-8 text-center text-xs text-[#94a3b8] bg-[#f6f8f6] rounded-2xl">Belum ada lead masuk pada periode ini.</div>
            @endif
        </div>
    </div>

    {{-- Popular Pages & WA Sources --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="bg-white border border-[#e9ede9] rounded-3xl p-5 sm:p-6 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)]">
            <h3 class="text-sm font-bold text-[#111813] mb-4">Halaman Terpopuler</h3>
            @if($popularPages->count() > 0)
                <div class="overflow-x-auto">
                    <table class="admin-table min-w-[420px]">
                        <thead>
                            <tr>
                                <th>Halaman</th>
                                <th class="text-center">Views</th>
                                <th class="text-center">Unik</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($popularPages as $page)
                                <tr>
                                    <td class="max-w-[260px]">
                                        <div class="text-xs font-semibold text-[#111813] truncate" title="{{ $page['title'] ?: $page['url'] }}">{{ $page['title'] ?: $page['url'] }}</div>
                                        <div class="text-[11px] text-[#94a3b8] truncate">{{ $page['url'] }}</div>
                                    </td>
                                    <td class="text-center font-bold text-[#111813]">{{ number_format($page['views']) }}</td>
                                    <td class="text-center text-[#64748b]">{{ number_format($page['unique_views']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="py-8 text-center text-xs text-[#94a3b8] bg-[#f6f8f6] rounded-2xl">Belum ada data kunjungan di periode ini.</div>
            @endif
        </div>

        <div class="bg-white border border-[#e9ede9] rounded-3xl p-5 sm:p-6 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)]">
            <h3 class="text-sm font-bold text-[#111813] mb-4">Sumber Klik WA Terbanyak</h3>
            @if($waSources->count() > 0)
                <div class="overflow-x-auto">
                    <table class="admin-table min-w-[360px]">
                        <thead>
                            <tr>
                                <th>Tombol / Sumber</th>
                                <th class="text-right">Total Klik</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($waSources as $source)
                                <tr>
                                    <td class="max-w-[260px]">
                                        <div class="text-xs font-bold text-[#2f6f05] capitalize">{{ str_replace('-', ' ', $source['source']) }}</div>
                                        <div class="text-[11px] text-[#94a3b8] truncate" title="{{ $source['title'] ?: $source['url'] }}">{{ $source['title'] ?: $source['url'] }}</div>
                                    </td>
                                    <td class="text-right font-extrabold text-[#111813] tabular-nums">{{ number_format($source['clicks']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="py-8 text-center text-xs text-[#94a3b8] bg-[#f6f8f6] rounded-2xl">Belum ada data klik WA di periode ini.</div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const labels      = @json($chartDates);
    const visitorData = @json($visitorChartData);
    const aiData      = @json($aiChartData);
    const waData      = @json($waChartData);
    const maxVisitor  = Math.max(...visitorData, 1);
    const maxSmall    = Math.max(...aiData, ...waData, 4);
    let chartInstance = null;

    function limeHighlightBg(context, dataArr, maxVal) {
        const val = context.raw || 0;
        if (val === maxVal && maxVal > 0) {
            const { ctx: c, chartArea } = context.chart;
            if (!chartArea) return '#a3f728';
            const g = c.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
            g.addColorStop(0, '#a3f728');
            g.addColorStop(1, '#79d70a');
            return g;
        }
        return '#e7ece7';
    }

    window.renderAnalyticsChart = function (mode) {
        const canvas = document.getElementById('analyticsChart');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        if (chartInstance) chartInstance.destroy();

        const datasets = [];
        const showRightAxis = (mode === 'all' || mode === 'ai' || mode === 'wa');

        if (mode === 'all' || mode === 'visitors') {
            datasets.push({
                type: 'bar',
                label: 'Total Kunjungan',
                data: visitorData,
                yAxisID: 'y',
                backgroundColor: (c) => limeHighlightBg(c, visitorData, maxVisitor),
                hoverBackgroundColor: '#111813',
                borderRadius: 10,
                borderSkipped: false,
                barPercentage: 0.68,
                categoryPercentage: 0.78,
                order: 3,
            });
        }

        if (mode === 'all' || mode === 'ai') {
            datasets.push({
                type: mode === 'ai' ? 'bar' : 'line',
                label: 'AI Search',
                data: aiData,
                yAxisID: mode === 'ai' ? 'y' : 'y1',
                backgroundColor: mode === 'ai' ? '#06b6d4' : 'rgba(6, 182, 212, 0.12)',
                borderColor: '#06b6d4',
                borderWidth: mode === 'ai' ? 0 : 2.5,
                borderRadius: mode === 'ai' ? 10 : 0,
                borderSkipped: false,
                tension: 0.38,
                fill: false,
                pointRadius: mode === 'ai' ? 0 : 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#06b6d4',
                pointBorderWidth: 2.5,
                order: 1,
            });
        }

        if (mode === 'all' || mode === 'wa') {
            datasets.push({
                type: mode === 'wa' ? 'bar' : 'line',
                label: 'Klik WhatsApp',
                data: waData,
                yAxisID: mode === 'wa' ? 'y' : 'y1',
                backgroundColor: mode === 'wa' ? '#a3f728' : 'rgba(22, 163, 74, 0.12)',
                borderColor: '#16a34a',
                borderWidth: mode === 'wa' ? 0 : 2.5,
                borderRadius: mode === 'wa' ? 10 : 0,
                borderSkipped: false,
                tension: 0.38,
                fill: false,
                pointRadius: mode === 'wa' ? 0 : 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#16a34a',
                pointBorderWidth: 2.5,
                order: 2,
            });
        }

        chartInstance = new Chart(ctx, {
            data: { labels, datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#111813',
                        titleColor: '#a3f728',
                        bodyColor: '#ffffff',
                        padding: 12,
                        cornerRadius: 12,
                        boxPadding: 5,
                        usePointStyle: true,
                        titleFont: { family: 'Plus Jakarta Sans', size: 11, weight: '600' },
                        bodyFont: { family: 'Plus Jakarta Sans', size: 12, weight: '600' },
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#64748b', font: { family: 'Plus Jakarta Sans', size: 11, weight: '500' } },
                        border: { display: false },
                    },
                    y: {
                        position: 'left',
                        beginAtZero: true,
                        grid: { color: '#f0f3f0' },
                        ticks: { color: '#94a3b8', font: { family: 'Plus Jakarta Sans', size: 11 }, precision: 0 },
                        border: { display: false },
                    },
                    y1: {
                        display: showRightAxis && mode === 'all',
                        position: 'right',
                        beginAtZero: true,
                        suggestedMax: maxSmall + 2,
                        grid: { drawOnChartArea: false },
                        ticks: { color: '#0891b2', font: { family: 'Plus Jakarta Sans', size: 11 }, precision: 0 },
                        border: { display: false },
                    },
                },
            },
        });
    };

    document.addEventListener('DOMContentLoaded', () => window.renderAnalyticsChart('all'));
})();
</script>
@endpush
@endsection
