<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="generator" content="Laravel">

    {{-- Favicon --}}
    @php
        $faviconUrl = setting('favicon') ? get_image_url(setting('favicon')) : asset('favicon.ico');
        $faviconExt = pathinfo($faviconUrl, PATHINFO_EXTENSION);
        $faviconType = 'image/x-icon';
        if ($faviconExt === 'png') $faviconType = 'image/png';
        elseif ($faviconExt === 'svg') $faviconType = 'image/svg+xml';
        elseif ($faviconExt === 'webp') $faviconType = 'image/webp';
        elseif (in_array($faviconExt, ['jpg', 'jpeg'])) $faviconType = 'image/jpeg';
    @endphp
<link rel="icon" href="{{ $faviconUrl }}" type="{{ $faviconType }}">
<link rel="apple-touch-icon" href="{{ $faviconUrl }}">
<link rel="shortcut icon" href="{{ $faviconUrl }}" type="{{ $faviconType }}">

    {{-- Google Fonts Preconnect & Non-Blocking Montserrat (4 core weights for Core Web Vitals) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
    </noscript>

    {{-- Google Tag Manager & Meta Pixel (Consent Mode v2 + Lazy Loading Tracking) --}}
    @php $gtmId = setting('gtm_id'); $pixelId = setting('meta_pixel_id'); @endphp
    @if($gtmId || $pixelId)
    <link rel="preconnect" href="https://www.googletagmanager.com">
    <link rel="preconnect" href="https://connect.facebook.net">
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){window.dataLayer.push(arguments);}
        (function(){
            var st = null;
            try {
                var m = document.cookie.match(/(?:^|; )hvm_cookie_consent=([^;]*)/);
                st = m ? JSON.parse(decodeURIComponent(m[1])) : JSON.parse(localStorage.getItem('hvm_cookie_consent') || 'null');
            } catch (e) {}
            gtag('consent', 'default', {
                analytics_storage: (st && st.analytics) ? 'granted' : 'denied',
                ad_storage: (st && st.marketing) ? 'granted' : 'denied',
                ad_user_data: (st && st.marketing) ? 'granted' : 'denied',
                ad_personalization: (st && st.marketing) ? 'granted' : 'denied'
            });
        })();

        document.addEventListener('DOMContentLoaded', function() {
            let trackingLoaded = false;
            let pixelLoaded = false;

            function initPixel() {
                if (pixelLoaded) return;
                const st = window.HvmCookies ? window.HvmCookies.getConsent() : null;
                if (!st || !st.marketing) return;
                pixelLoaded = true;
                @if($pixelId)
                !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
                fbq('init','{{ $pixelId }}');
                fbq('track','PageView');
                @endif
            }

            function initTracking() {
                if (trackingLoaded) return;
                trackingLoaded = true;
 
                // --- Google Tag Manager (mengikuti Google Consent Mode v2) ---
                @if($gtmId)
                (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $gtmId }}');
                @endif

                initPixel();

                // Clean up event listeners
                ['scroll','mousemove','touchstart','keydown'].forEach(event => {
                    window.removeEventListener(event, initTracking, { passive: true });
                });
            }

            window.addEventListener('hvm-cookie-consent-updated', function(ev) {
                if (ev.detail && ev.detail.marketing) {
                    initPixel();
                }
            });

            // Trigger tracking on first user interaction or after 3.5 seconds fallback
            ['scroll','mousemove','touchstart','keydown'].forEach(event => {
                window.addEventListener(event, initTracking, { passive: true, once: true });
            });
            setTimeout(initTracking, 3500);
        });
    </script>
    @endif
    
    {{-- Theme: default light; apply .dark only if explicitly chosen --}}
    <script>
        (function(){
            var t=localStorage.getItem('hvm-theme');
            if(t==='dark'){document.documentElement.classList.add('dark');}
        })();
    </script>

    @include('layouts.partials.seo-meta')

    <style>[x-cloak]{display:none!important;}</style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="font-montserrat antialiased bg-surface text-fg" x-data="{ mobileMenu: false, scrolled: false }" x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 50)">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[99999] focus:px-4 focus:py-2.5 focus:rounded-xl focus:bg-[#009b4b] focus:text-white focus:text-sm focus:font-semibold focus:shadow-lg focus:outline-none">
        Lewati ke konten utama
    </a>
    {{-- Shared SVG Symbols (Lightweight DOM) --}}
    <svg class="hidden" aria-hidden="true">
        <symbol id="icon-whatsapp" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
        </symbol>
        <symbol id="icon-star" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
        </symbol>
        <symbol id="icon-google-g" viewBox="0 0 24 24">
            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
            <path fill="#34A853" d="M12 24c3.3 0 6.08-1.09 8.1-2.96l-3.88-3.05c-1.1.74-2.51 1.18-4.22 1.18-3.25 0-6-2.19-6.98-5.14H1.01v3.14C3.05 21.22 7.21 24 12 24Z"/>
            <path fill="#FBBC05" d="M5.02 14.03c-.25-.74-.39-1.54-.39-2.36 0-.82.14-1.62.39-2.36V6.17H1.01A11.98 11.98 0 0 0 0 11.67c0 1.94.46 3.77 1.01 5.5l4.01-3.14Z"/>
            <path fill="#EA4335" d="M12 4.86c1.8 0 3.41.62 4.68 1.83l3.51-3.51C18.07 1.19 15.3 0 12 0 7.21 0 3.05 2.78 1.01 6.83l4.01 3.14C6 7.05 8.75 4.86 12 4.86Z"/>
        </symbol>
        <symbol id="icon-chevron-right" viewBox="0 0 24 24">
            <path stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </symbol>
        <symbol id="icon-chevron-down" viewBox="0 0 24 24">
            <path stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </symbol>
        <symbol id="icon-sun" viewBox="0 0 24 24">
            <path d="M12 2.25a.75.75 0 01.75.75v2.25a.75.75 0 01-1.5 0V3a.75.75 0 01.75-.75zM7.5 12a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM18.894 6.166a.75.75 0 00-1.06-1.06l-1.591 1.59a.75.75 0 101.06 1.061l1.591-1.59zM21.75 12a.75.75 0 01-.75.75h-2.25a.75.75 0 010-1.5H21a.75.75 0 01.75.75zM17.834 18.894a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 10-1.061 1.06l1.59 1.591zM12 18a.75.75 0 01.75.75V21a.75.75 0 01-1.5 0v-2.25A.75.75 0 0112 18zM7.166 17.834a.75.75 0 00-1.06 1.06l1.59 1.591a.75.75 0 001.061-1.06l-1.59-1.591zM6 12a.75.75 0 01-.75.75H3a.75.75 0 010-1.5h2.25A.75.75 0 016 12zM6.166 6.166a.75.75 0 00-1.06 1.06l1.59 1.591a.75.75 0 001.061-1.06L6.166 6.166z"/>
        </symbol>
        <symbol id="icon-moon" viewBox="0 0 24 24">
            <path fill-rule="evenodd" d="M9.528 1.718a.75.75 0 01.162.819A8.97 8.97 0 009 6a9 9 0 009 9 8.97 8.97 0 003.463-.69.75.75 0 01.981.98 10.503 10.503 0 01-9.694 6.46c-5.799 0-10.5-4.701-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 01.818.162z" clip-rule="evenodd"/>
        </symbol>
    </svg>
    {{-- GTM noscript --}}
    @if($gtmId ?? null)
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    {{-- Navbar --}}
    @include('layouts.partials.header')

    {{-- Main Content --}}
    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('layouts.partials.footer')

    {{-- WhatsApp Floating Button --}}
    @include('layouts.partials.wa-button')

    {{-- Lead Popup CRM --}}
    @include('layouts.partials.lead-popup')

    {{-- Cookie Consent Banner & Attribution --}}
    @include('layouts.partials.cookie-banner')

    @stack('scripts')
</body>
</html>
