<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Thumbnail Generator Provider (Gemini / Nano Banana)
    |--------------------------------------------------------------------------
    | Memanggil API Gemini Image Generation dengan gambar master referensi
    | sehingga layout lengkung hijau, logo HVM Digital, dan tombol CTA tetap
    | konsisten. Hanya teks headline/subtitle dan foto adegan yang berganti.
    */
    'provider' => env('THUMBNAIL_AI_PROVIDER', 'gemini'),
    'api_key' => env('THUMBNAIL_AI_API_KEY', ''),
    'model' => env('THUMBNAIL_AI_MODEL', 'gemini-2.5-flash-image'),
    'base_url' => env('THUMBNAIL_AI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
    'timeout' => (int) env('THUMBNAIL_AI_TIMEOUT', 90),

    /*
    |--------------------------------------------------------------------------
    | Ukuran Output & Kompresi WebP
    |--------------------------------------------------------------------------
    | Diteruskan ke App\Services\ImageService agar seragam dengan upload manual.
    */
    'width' => (int) env('THUMBNAIL_WIDTH', 1200),
    'height' => (int) env('THUMBNAIL_HEIGHT', 675),
    'webp_quality' => (int) env('THUMBNAIL_WEBP_QUALITY', 82),
    'thumb_width' => (int) env('THUMBNAIL_THUMB_WIDTH', 400),
    'thumb_webp_quality' => (int) env('THUMBNAIL_THUMB_WEBP_QUALITY', 75),

    /*
    |--------------------------------------------------------------------------
    | Batas Harian AI (Anti Boros Biaya API)
    |--------------------------------------------------------------------------
    */
    'daily_limit' => (int) env('THUMBNAIL_DAILY_LIMIT', 30),

    /*
    |--------------------------------------------------------------------------
    | Aset Referensi & Halaman Panduan Publik
    |--------------------------------------------------------------------------
    */
    'reference_image' => env('THUMBNAIL_REFERENCE_IMAGE', 'images/thumbnail-reference.jpg'),
    'default_logo' => env('THUMBNAIL_DEFAULT_LOGO', 'images/logohvm.png'),
    'guideline_path' => '/panduan-thumbnail',

    /*
    |--------------------------------------------------------------------------
    | Instruksi Style Paten (Featured Thumbnail & Inline Body)
    |--------------------------------------------------------------------------
    */
    'inline_style_suffix' => env(
        'THUMBNAIL_INLINE_STYLE_SUFFIX',
        'clean modern Indonesian corporate editorial photography or minimalist illustration, natural lighting, subtle emerald green brand accents, high contrast, sharp details, no text, no letters, no watermark, no random logo'
    ),
];
