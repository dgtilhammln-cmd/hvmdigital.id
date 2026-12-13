<?php

namespace App\Services;

use App\Models\Visitor;
use App\Models\WaClick;
use Illuminate\Http\Request;

class TrackingService
{
    /**
     * Daftar pola domain / token sumber AI Search & AI Assistant.
     *
     * @var array<string, array<int, string>>
     */
    private const AI_SOURCE_PATTERNS = [
        'ChatGPT'          => ['chatgpt.com', 'chat.openai.com', 'openai.com', 'chatgpt'],
        'Perplexity'       => ['perplexity.ai', 'labs.perplexity.ai', 'perplexity'],
        'Claude'           => ['claude.ai', 'anthropic.com', 'claude'],
        'Google Gemini'    => ['gemini.google.com', 'bard.google.com', 'aistudio.google.com', 'gemini'],
        'Microsoft Copilot'=> ['copilot.microsoft.com', 'edgeservices.bing.com', 'copilot'],
        'Grok'             => ['grok.com', 'x.ai', 'grok'],
        'Meta AI'          => ['meta.ai', 'meta_ai'],
        'DeepSeek'         => ['deepseek.com', 'chat.deepseek.com', 'deepseek'],
        'You.com'          => ['you.com'],
        'Poe'              => ['poe.com'],
        'Mistral Le Chat'  => ['chat.mistral.ai', 'mistral.ai'],
        'Phind'            => ['phind.com'],
    ];

    /**
     * Daftar mesin pencari organik non-AI.
     *
     * @var array<string, array<int, string>>
     */
    private const SEARCH_ENGINE_PATTERNS = [
        'Google Search' => ['google.', 'google'],
        'Bing Search'   => ['bing.com', 'bing'],
        'DuckDuckGo'    => ['duckduckgo.com', 'duckduckgo'],
        'Yahoo'         => ['yahoo.com', 'search.yahoo'],
        'Yandex'        => ['yandex.'],
        'Ecosia'        => ['ecosia.org'],
    ];

    /**
     * Daftar platform media sosial.
     *
     * @var array<string, array<int, string>>
     */
    private const SOCIAL_PATTERNS = [
        'Instagram' => ['instagram.com', 'l.instagram.com', 'instagram', 'ig'],
        'TikTok'    => ['tiktok.com', 'tiktok'],
        'Facebook'  => ['facebook.com', 'fb.com', 'l.facebook.com', 'lm.facebook.com', 'facebook', 'fb'],
        'LinkedIn'  => ['linkedin.com', 'lnkd.in', 'linkedin'],
        'YouTube'   => ['youtube.com', 'youtu.be', 'youtube'],
        'X / Twitter'=> ['t.co', 'twitter.com', 'x.com', 'twitter'],
        'Threads'   => ['threads.net', 'threads.com', 'threads'],
        'WhatsApp'  => ['wa.me', 'whatsapp.com', 'whatsapp'],
    ];

    public function recordVisitor(Request $request): void
    {
        try {
            Visitor::ensureSourceTrackingSchema();

            $pageUrl = (string) $request->input('page_url', '');
            $referer = (string) ($request->input('referer') ?: $request->headers->get('referer', ''));
            $ua      = (string) ($request->userAgent() ?? '');

            $utm = $this->extractUtmParams($pageUrl, $request);
            $classified = $this->classifyTrafficSource($pageUrl, $referer, $utm['utm_source'], $utm['utm_medium']);

            Visitor::create([
                'session_id'      => $request->session()->getId(),
                'ip_address'      => $request->ip(),
                'page_url'        => mb_substr($pageUrl, 0, 255),
                'page_title'      => $request->input('page_title') ? mb_substr((string) $request->input('page_title'), 0, 255) : null,
                'referer'         => $referer !== '' ? mb_substr($referer, 0, 255) : null,
                'user_agent'      => $ua,
                'device_type'     => $this->detectDevice($ua),
                'browser'         => $this->detectBrowser($ua),
                'traffic_channel' => $classified['channel'],
                'source_platform' => $classified['platform'],
                'utm_source'      => $utm['utm_source'],
                'utm_medium'      => $utm['utm_medium'],
                'utm_campaign'    => $utm['utm_campaign'],
            ]);
        } catch (\Throwable) {
            // Non-blocking - never let tracking crash the app
        }
    }

    public function recordWaClick(Request $request): void
    {
        try {
            WaClick::ensureAttributionSchema();
            $attr = $this->resolveAttributionFromRequest($request);

            WaClick::create([
                'page_url'        => mb_substr((string) $request->input('page_url', ''), 0, 255),
                'page_title'      => $request->input('page_title'),
                'ip_address'      => $request->ip(),
                'source'          => $request->input('source', 'unknown'),
                'city'            => $request->input('city'),
                'traffic_channel' => $attr['traffic_channel'],
                'source_platform' => $attr['source_platform'],
                'utm_source'      => $attr['utm_source'],
            ]);
        } catch (\Throwable) {
            // Non-blocking
        }
    }

    /**
     * Gabungkan payload atribusi first-touch cookie dengan sinyal URL/Referer request saat ini.
     *
     * @return array<string, mixed>
     */
    public function resolveAttributionFromRequest(Request $request): array
    {
        $pageUrl   = (string) ($request->input('page_url') ?: $request->input('source_url', ''));
        $firstUrl  = trim((string) $request->input('first_landing_url', '')) ?: $pageUrl;
        $referer   = trim((string) ($request->input('referrer_url') ?: $request->input('referer') ?: $request->headers->get('referer', '')));
        $utmSource = trim((string) $request->input('utm_source', '')) ?: null;
        $utmMedium = trim((string) $request->input('utm_medium', '')) ?: null;
        $utmCamp   = trim((string) $request->input('utm_campaign', '')) ?: null;

        if ($utmSource === null || $utmMedium === null || $utmCamp === null) {
            $parsed = $this->extractUtmParams($firstUrl ?: $pageUrl, $request);
            $utmSource = $utmSource ?? $parsed['utm_source'];
            $utmMedium = $utmMedium ?? $parsed['utm_medium'];
            $utmCamp   = $utmCamp ?? $parsed['utm_campaign'];
        }

        $classified = $this->classifyTrafficSource($firstUrl ?: $pageUrl, $referer, $utmSource, $utmMedium);

        $firstVisitAt = null;
        $rawTs = $request->input('first_visit_at');
        if (is_string($rawTs) && trim($rawTs) !== '') {
            try {
                $firstVisitAt = \Carbon\Carbon::parse($rawTs);
            } catch (\Throwable) {
                $firstVisitAt = null;
            }
        }

        $consent = trim((string) $request->input('cookie_consent', ''));
        if (!in_array($consent, ['all', 'analytics', 'essential', 'unset'], true)) {
            $consent = 'unset';
        }

        return [
            'traffic_channel'   => $classified['channel'],
            'source_platform'   => $classified['platform'],
            'first_landing_url' => $firstUrl !== '' ? mb_substr($firstUrl, 0, 1000) : null,
            'utm_source'        => $utmSource ? mb_substr($utmSource, 0, 120) : null,
            'utm_medium'        => $utmMedium ? mb_substr($utmMedium, 0, 120) : null,
            'utm_campaign'      => $utmCamp ? mb_substr($utmCamp, 0, 120) : null,
            'referrer_url'      => $referer !== '' ? mb_substr($referer, 0, 1000) : null,
            'first_visit_at'    => $firstVisitAt ?? now(),
            'device_type'       => $this->detectDevice((string) ($request->userAgent() ?? '')),
            'cookie_consent'    => $consent,
        ];
    }

    /**
     * Ekstrak parameter UTM dari input request maupun query string page_url.
     *
     * @return array{utm_source: ?string, utm_medium: ?string, utm_campaign: ?string}
     */
    public function extractUtmParams(string $pageUrl, ?Request $request = null): array
    {
        $query = [];
        $parsedQuery = parse_url($pageUrl, PHP_URL_QUERY);
        if (is_string($parsedQuery) && $parsedQuery !== '') {
            parse_str($parsedQuery, $query);
        }

        $pick = function (string $key) use ($query, $request): ?string {
            $val = $request?->input($key) ?? ($query[$key] ?? null);
            $val = is_string($val) ? trim($val) : '';
            return $val !== '' ? mb_substr($val, 0, 120) : null;
        };

        // Tangkap juga variasi non-standar seperti ?ref=chatgpt.com
        $utmSource = $pick('utm_source') ?? $pick('ref');

        return [
            'utm_source'   => $utmSource,
            'utm_medium'   => $pick('utm_medium'),
            'utm_campaign' => $pick('utm_campaign'),
        ];
    }

    /**
     * Klasifikasi kanal & platform asal kunjungan (AI Search, Organic Search, Social, Referral, Direct).
     *
     * @return array{channel: string, platform: string}
     */
    public function classifyTrafficSource(
        ?string $pageUrl,
        ?string $referer,
        ?string $utmSource = null,
        ?string $utmMedium = null
    ): array {
        if ($utmSource === null && is_string($pageUrl) && $pageUrl !== '') {
            $parsed = $this->extractUtmParams($pageUrl);
            $utmSource = $parsed['utm_source'];
            $utmMedium = $utmMedium ?? $parsed['utm_medium'];
        }

        $refererHost = '';
        if (is_string($referer) && trim($referer) !== '') {
            $refererHost = strtolower((string) parse_url($referer, PHP_URL_HOST));
            $refererHost = preg_replace('/^www\./', '', $refererHost);
        }

        $appHost = strtolower((string) parse_url((string) config('app.url', 'https://hvm-digital.id'), PHP_URL_HOST));
        $appHost = preg_replace('/^www\./', '', $appHost);
        if ($refererHost !== '' && ($refererHost === $appHost || str_ends_with($refererHost, '.' . $appHost))) {
            $refererHost = ''; // Kunjungan internal antar halaman sendiri
        }

        $utmSrcLower = strtolower(trim((string) $utmSource));
        $utmMedLower = strtolower(trim((string) $utmMedium));

        // 1. Prioritas AI Search / LLM Assistants (via UTM maupun Referer domain)
        foreach (self::AI_SOURCE_PATTERNS as $platform => $patterns) {
            if ($this->matchesAnyPattern($utmSrcLower, $patterns) || $this->matchesAnyPattern($refererHost, $patterns)) {
                return ['channel' => 'ai_search', 'platform' => $platform];
            }
        }

        if (preg_match('/\b(ai|llm|chatbot|chatgpt|ai_search|generative)\b/i', $utmMedLower)) {
            $label = $utmSource ? ucfirst($utmSource) : 'AI Lainnya';
            return ['channel' => 'ai_search', 'platform' => $label];
        }

        // 2. Organic Search Engines
        foreach (self::SEARCH_ENGINE_PATTERNS as $platform => $patterns) {
            if ($this->matchesAnyPattern($refererHost, $patterns) || $this->matchesAnyPattern($utmSrcLower, $patterns)) {
                return ['channel' => 'organic_search', 'platform' => $platform];
            }
        }

        // 3. Social Media
        foreach (self::SOCIAL_PATTERNS as $platform => $patterns) {
            if ($this->matchesAnyPattern($refererHost, $patterns) || $this->matchesAnyPattern($utmSrcLower, $patterns)) {
                return ['channel' => 'social', 'platform' => $platform];
            }
        }

        // 4. Referral domain atau UTM kustom lainnya
        if ($utmSource !== null && $utmSource !== '') {
            return ['channel' => 'referral', 'platform' => $utmSource];
        }
        if ($refererHost !== '') {
            return ['channel' => 'referral', 'platform' => $refererHost];
        }

        // 5. Direct
        return ['channel' => 'direct', 'platform' => 'Direct'];
    }

    private function matchesAnyPattern(string $haystack, array $patterns): bool
    {
        if ($haystack === '') {
            return false;
        }

        foreach ($patterns as $pattern) {
            if (strlen($pattern) <= 3) {
                if ($haystack === $pattern) {
                    return true;
                }
                continue;
            }
            if (str_contains($haystack, $pattern)) {
                return true;
            }
        }

        return false;
    }

    private function detectDevice(string $ua): string
    {
        $ua = strtolower($ua);
        if (str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone')) {
            return 'mobile';
        }
        if (str_contains($ua, 'tablet') || str_contains($ua, 'ipad')) {
            return 'tablet';
        }
        return 'desktop';
    }

    private function detectBrowser(string $ua): string
    {
        return match (true) {
            str_contains($ua, 'Chrome')  => 'Chrome',
            str_contains($ua, 'Firefox') => 'Firefox',
            str_contains($ua, 'Safari')  => 'Safari',
            str_contains($ua, 'Edge')    => 'Edge',
            str_contains($ua, 'Opera')   => 'Opera',
            default                      => 'Other',
        };
    }
}
