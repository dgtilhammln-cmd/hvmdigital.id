{{-- resources/views/layouts/partials/seo-meta.blade.php --}}

@php
    // Force canonical ke domain produksi agar Google tidak melihat URL localhost
    $_currentUrl = $seo['canonical'] ?? url()->current();
    if (str_contains($_currentUrl, 'localhost') || str_contains($_currentUrl, '127.0.0.1')) {
        $_currentUrl = preg_replace('#https?://[^/]+(/public_html/public)?#', 'https://hvm-digital.id', $_currentUrl);
    }
    $_trimmedUrl   = rtrim($_currentUrl, '/');
    $_canonicalUrl = ($_trimmedUrl === 'https://hvm-digital.id') ? 'https://hvm-digital.id/' : $_trimmedUrl;
    $_cleanSeo = fn($v) => is_string($v) ? str_replace([' — ', '—', '&mdash;'], [' - ', '-', '-'], $v) : $v;
@endphp

{{-- === BASIC META === --}}
<title>{{ $_cleanSeo($seo['title'] ?? config('hvm.name')) }}</title>
<meta name="application-name" content="{{ $_cleanSeo($seo['og_site_name'] ?? config('hvm.name')) }}">
<meta name="description" content="{{ $_cleanSeo($seo['description'] ?? '') }}">
<meta name="author" content="{{ $_cleanSeo($seo['author'] ?? config('hvm.name')) }}">
<meta name="robots" content="{{ $seo['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' }}">
<link rel="canonical" href="{{ $_canonicalUrl }}">
<link rel="alternate" type="application/rss+xml" title="{{ $_cleanSeo(setting('site_name', config('hvm.name'))) }} - RSS Feed" href="{{ route('articles.feed') }}">

{{-- === GEO META (Hanya untuk halaman lokal / bisnis, bukan artikel blog) === --}}
@if(!empty($seo['include_geo_meta']))
<meta name="geo.region" content="{{ $seo['geo_region'] ?? 'ID-JI' }}">
<meta name="geo.placename" content="{{ $seo['geo_placename'] ?? 'Surabaya' }}">
<meta name="geo.position" content="{{ $seo['geo_position'] ?? '-7.3195;112.7667' }}">
<meta name="ICBM" content="{{ $seo['icbm'] ?? '-7.3195, 112.7667' }}">
@endif

{{-- === OPEN GRAPH === --}}
<meta property="og:type" content="{{ $seo['og_type'] ?? 'website' }}">
<meta property="og:url" content="{{ $_canonicalUrl }}">
<meta property="og:title" content="{{ $_cleanSeo($seo['og_title'] ?? ($seo['title'] ?? config('hvm.name'))) }}">
<meta property="og:description" content="{{ $_cleanSeo($seo['og_description'] ?? ($seo['description'] ?? '')) }}">
@php
    $_ogImg = $seo['og_image'] ?? url(asset('images/logohvm.png'));
    $_ogExt = strtolower(pathinfo(parse_url($_ogImg, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));
    $_ogMime = match($_ogExt) {
        'webp' => 'image/webp',
        'png'  => 'image/png',
        'gif'  => 'image/gif',
        default => 'image/jpeg',
    };
@endphp
<meta property="og:image" content="{{ $_ogImg }}">
<meta property="og:image:secure_url" content="{{ $_ogImg }}">
<meta property="og:image:type" content="{{ $_ogMime }}">
<meta property="og:image:width" content="{{ $seo['og_image_width'] ?? '1200' }}">
<meta property="og:image:height" content="{{ $seo['og_image_height'] ?? '630' }}">
<meta property="og:image:alt" content="{{ $_cleanSeo($seo['og_title'] ?? ($seo['title'] ?? config('hvm.name'))) }}">
<meta property="og:site_name" content="{{ $_cleanSeo($seo['og_site_name'] ?? config('hvm.name')) }}">
<meta property="og:locale" content="{{ $seo['og_locale'] ?? 'id_ID' }}">
@if(!empty($seo['og_updated_time']))<meta property="og:updated_time" content="{{ $seo['og_updated_time'] }}">@endif
@if(!empty($seo['article_published_time']))<meta property="article:published_time" content="{{ $seo['article_published_time'] }}">@endif
@if(!empty($seo['article_modified_time']))<meta property="article:modified_time" content="{{ $seo['article_modified_time'] }}">@endif

{{-- === TWITTER / X CARD === --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="{{ setting('twitter_handle','@hvmdigital') }}">
<meta name="twitter:creator" content="{{ setting('twitter_handle','@hvmdigital') }}">
<meta name="twitter:title" content="{{ $_cleanSeo($seo['twitter_title'] ?? ($seo['title'] ?? config('hvm.name'))) }}">
<meta name="twitter:description" content="{{ $_cleanSeo($seo['twitter_description'] ?? ($seo['description'] ?? '')) }}">
<meta name="twitter:image" content="{{ $seo['twitter_image'] ?? $_ogImg }}">
<meta name="twitter:image:alt" content="{{ $_cleanSeo($seo['og_title'] ?? ($seo['title'] ?? config('hvm.name'))) }}">
<meta name="twitter:domain" content="{{ parse_url(config('app.url'), PHP_URL_HOST) === 'localhost' ? 'hvm-digital.id' : parse_url(config('app.url'), PHP_URL_HOST) }}">

{{-- === JSON-LD SCHEMAS === --}}
@if(!empty($seo['schemas']))
    @foreach($seo['schemas'] as $schema)
    <script type="application/ld+json">
    {!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    @endforeach
@endif
