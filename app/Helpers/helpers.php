<?php

if (!function_exists('setting')) {
    /**
     * Get a setting value from the database by key.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        static $cache = [];

        if (!isset($cache[$key])) {
            try {
                $cache[$key] = \App\Models\Setting::get($key, $default);
            } catch (\Throwable $e) {
                return $default;
            }
        }

        return $cache[$key] ?? $default;
    }
}

if (!function_exists('hvm')) {
    /**
     * Get HVM company config value.
     */
    function hvm(string $key, mixed $default = null): mixed
    {
        return config('hvm.' . $key, $default);
    }
}

if (!function_exists('wa_link')) {
    /**
     * Generate clean crawlable WhatsApp wa.me URL with optional message (no javascript: URI).
     */
    function wa_link(?string $message = null, ?string $phone = null): string
    {
        $rawPhone = $phone ?: (string) setting('whatsapp_number', '6285179982373');
        $cleanPhone = preg_replace('/\D+/', '', $rawPhone);
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        } elseif ($cleanPhone === '') {
            $cleanPhone = '6285179982373';
        }

        $baseUrl = 'https://wa.me/' . $cleanPhone;
        return $message ? ($baseUrl . '?text=' . rawurlencode($message)) : $baseUrl;
    }
}

if (!function_exists('image_srcset')) {
    /**
     * Build responsive srcset string (640w, 960w, 1200w) for stored local images.
     */
    function image_srcset(?string $path, array $widths = [640, 960, 1200]): string
    {
        if (empty($path) || str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'images/')) {
            return '';
        }

        $variants = app(\App\Services\ImageService::class)->ensureResponsiveVariants($path, $widths);
        if (empty($variants)) {
            return '';
        }

        $parts = [];
        foreach ($variants as $w => $url) {
            $parts[] = "{$url} {$w}w";
        }

        return implode(', ', $parts);
    }
}

if (!function_exists('format_rupiah')) {
    function format_rupiah(int|float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

if (!function_exists('get_image_url')) {
    /**
     * Get the correct URL for an image path.
     */
    function get_image_url(?string $path): string
    {
        if (empty($path)) {
            return '';
        }
        
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return \Illuminate\Support\Facades\Storage::url($path);
    }
}
