@extends('layouts.app')
@section('content')

    @php
        $cfg = $illustrationCfg ?? \App\Services\ServiceCatalog::illustrationConfig($service->slug);
        $brandColor = '#9acb03';
        $parentCat = $parentCategory ?? (\App\Services\ServiceCatalog::categories()[\App\Services\ServiceCatalog::categoryForSlug($service->slug)] ?? null);
        $isGoogleAdsPage = $service->slug === 'jasa-google-ads';
        $isMetaAdsPage = in_array($service->slug, ['facebook-instagram-ads', 'meta-ads', 'jasa-facebook-ads', 'jasa-instagram-ads']);
        $isSeoPage = in_array($service->slug, ['jasa-seo', 'search-engine-optimization-seo', 'jasa-optimasi-seo-halaman-1', 'seo-sem']);
        $isWebsitePage = in_array($service->slug, ['jasa-website', 'pembuatan-website', 'jasa-pembuatan-website', 'jasa-pembuatan-website-profesional']);
        $isCustomAppPage = in_array($service->slug, ['aplikasi-custom-it-solution', 'jasa-pembuatan-aplikasi-mobile']);
    @endphp

    {{-- HERO --}}
    <section
        class="relative md:min-h-[84vh] flex items-center overflow-hidden pt-32 md:pt-40 pb-14 md:pb-20 bg-gradient-to-br from-gray-200 via-gray-50 to-gray-100 dark:bg-gradient-to-br dark:from-[#053d33] dark:via-[#075749] dark:to-[#0a6d58]">
        <div class="hidden dark:block absolute inset-0 opacity-[0.07] pointer-events-none"
            style="background-image:linear-gradient(rgba(154,203,3,0.4)1px,transparent 1px),linear-gradient(90deg,rgba(154,203,3,0.4)1px,transparent 1px);background-size:48px 48px;">
        </div>

        <div class="relative z-10 container mx-auto px-4 lg:px-8 max-w-7xl">
            <div class="flex flex-col md:flex-row items-center justify-between gap-10 lg:gap-12">
                {{-- Left content --}}
                <div class="w-full md:w-[54%]">
                    <nav class="flex flex-wrap items-center gap-2 text-black/65 dark:text-white/50 text-xs font-light mb-6"
                        aria-label="Breadcrumb">
                        <a href="{{ route('home') }}"
                            class="hover:text-black dark:hover:text-white transition-colors flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10.707 2.293a1 1 0 00-1.414 0l-7 7A1 1 0 003 11h1v6a1 1 0 001 1h4v-4h2v4h4a1 1 0 001-1v-6h1a1 1 0 00.707-1.707l-7-7z" />
                            </svg>
                            Beranda
                        </a>
                        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <a href="{{ route('services') }}"
                            class="hover:text-black dark:hover:text-white transition-colors">Layanan</a>
                        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <span class="text-black dark:text-[#9acb03] font-medium">{{ $service->name }}</span>
                    </nav>

                    <div
                        class="inline-flex items-center gap-2 border border-gray-300 bg-white dark:border-[#9acb03]/40 dark:bg-[#9acb03]/10 rounded-full px-4 py-1.5 mb-5 shadow-xs">
                        <span class="w-2 h-2 rounded-full animate-pulse bg-[#009b4b] dark:bg-[#9acb03]"></span>
                        <span
                            class="text-xs font-medium text-black dark:text-[#9acb03]">{{ $parentCat['title'] ?? $cfg['label'] }}</span>
                    </div>

                    @if($isGoogleAdsPage)
                        <h1
                            class="text-3xl sm:text-4xl md:text-[2.75rem] lg:text-5xl font-bold text-black dark:text-white leading-[1.12] mb-5">
                            Jasa Google Ads untuk <span class="text-[#009b4b] dark:text-[#9acb03]">Leads &amp; Penjualan
                                Nyata</span>
                        </h1>
                        <p
                            class="text-black/80 dark:text-white/75 text-sm sm:text-base md:text-lg font-light leading-relaxed mb-7 max-w-xl">
                            Ubah pencarian calon pembeli di Google menjadi chat WhatsApp, pengisian formulir penawaran, dan
                            closing penjualan terukur tanpa membuang anggaran pada klik yang tidak relevan.
                        </p>
                    @elseif($isMetaAdsPage)
                        <h1
                            class="text-3xl sm:text-4xl md:text-[2.75rem] lg:text-5xl font-bold text-black dark:text-white leading-[1.12] mb-5">
                            Jasa Meta Ads untuk <span class="text-[#009b4b] dark:text-[#9acb03]">Chat WhatsApp &amp;
                                Closing</span>
                        </h1>
                        <p
                            class="text-black/80 dark:text-white/75 text-sm sm:text-base md:text-lg font-light leading-relaxed mb-7 max-w-xl">
                            Datangkan prospek berkualitas lewat Facebook &amp; Instagram Ads dengan strategi Click-to-WhatsApp,
                            Instant Lead Form, Pixel + Conversions API, serta A/B testing materi iklan.
                        </p>
                    @elseif($isCustomAppPage)
                        <h1
                            class="text-3xl sm:text-4xl md:text-[2.75rem] lg:text-5xl font-bold text-black dark:text-white leading-[1.12] mb-5">
                            Aplikasi Custom untuk <span class="text-[#009b4b] dark:text-[#9acb03]">Sistem Kerja Terpusat</span>
                        </h1>
                        <p
                            class="text-black/80 dark:text-white/75 text-sm sm:text-base md:text-lg font-light leading-relaxed mb-7 max-w-xl">
                            Bangun sistem ERP, kasir POS, CRM, HRIS, dan aplikasi mobile sesuai 100% SOP perusahaan Anda tanpa
                            biaya langganan per user bulanan.
                        </p>
                    @else
                        @php
                            $hasProfesional = stripos($service->name, 'profesional') !== false;
                            $heroTitlePrefix = $hasProfesional
                                ? trim((string) preg_replace('/\s*profesional\s*$/i', '', $service->name))
                                : $service->name;
                        @endphp
                        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-black dark:text-white leading-[1.12] mb-5">
                            @if($hasProfesional && $heroTitlePrefix !== '' && stripos($service->name, 'profesional') !== false && preg_match('/\s*profesional\s*$/i', $service->name))
                                {{ $heroTitlePrefix }} <span class="text-black dark:text-[#9acb03]">Profesional</span>
                            @elseif($hasProfesional)
                                {{ $service->name }}
                            @else
                                {{ $service->name }} <span class="text-black dark:text-[#9acb03]">Profesional</span>
                            @endif
                        </h1>
                        <p
                            class="text-black/80 dark:text-white/75 text-sm sm:text-base md:text-lg font-light leading-relaxed mb-8 max-w-xl">
                            {{ $service->short_description }}
                        </p>
                    @endif

                    <div class="flex flex-wrap gap-3">
                        <button type="button"
                            data-wa-url="{{ wa_link('Halo HVM Digital, saya ingin konsultasi layanan ' . $service->name) }}"
                            class="w-full sm:w-auto justify-center wa-btn inline-flex items-center gap-2 font-semibold px-7 py-3.5 rounded-full text-white hover:scale-105 transition-all shadow-lg bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] cursor-pointer">
                            <svg class="w-4 h-4" fill="currentColor">
                                <use href="#icon-whatsapp" />
                            </svg>
                            Konsultasi Gratis
                        </button>
                        <a href="{{ route('services') }}"
                            class="w-full sm:w-auto justify-center inline-flex items-center gap-2 bg-white/80 dark:bg-white/5 border border-gray-300 dark:border-white/25 text-black dark:text-white font-medium px-7 py-3.5 rounded-full hover:bg-white dark:hover:bg-white/10 transition-all text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Semua Layanan
                        </a>
                    </div>

                    @if($isGoogleAdsPage)
                        <div
                            class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-black/70 dark:text-white/70 font-medium">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#009b4b] dark:text-[#9acb03]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Riset Buyer Intent
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#009b4b] dark:text-[#9acb03]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Filter Negative Keywords
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#009b4b] dark:text-[#9acb03]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Laporan ROAS Transparan
                            </span>
                        </div>
                    @elseif($isMetaAdsPage)
                        <div
                            class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-black/70 dark:text-white/70 font-medium">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#009b4b] dark:text-[#9acb03]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Meta Pixel &amp; Conversions API
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#009b4b] dark:text-[#9acb03]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                A/B Testing Reels &amp; Carousel
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#009b4b] dark:text-[#9acb03]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Saldo Akun 100% Transparan
                            </span>
                        </div>
                    @elseif($isCustomAppPage)
                        <div
                            class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-black/70 dark:text-white/70 font-medium">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#009b4b] dark:text-[#9acb03]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                100% Sesuai SOP Bisnis
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#009b4b] dark:text-[#9acb03]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Integrasi WhatsApp &amp; Payment
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#009b4b] dark:text-[#9acb03]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Hak Milik Penuh Source Code
                            </span>
                        </div>
                    @endif
                </div>

                {{-- Animated illustration - right side --}}
                <div class="hidden md:flex w-full md:w-[44%] items-center justify-center relative pointer-events-none">
                    <div class="hidden dark:block absolute w-[420px] h-[420px] rounded-full opacity-20 blur-3xl pointer-events-none"
                        style="background:radial-gradient(circle,{{ $brandColor }} 0%,transparent 70%);"></div>
                    <div class="relative z-10 w-full {{ $cfg['anim'] === 'ads' ? 'max-w-[400px] lg:max-w-[430px]' : 'max-w-[340px] lg:max-w-[380px]' }} mx-auto"
                        id="svc-illustration">
                        @include('pages.services.partials.illustration-' . $cfg['anim'])
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- GOOGLE ADS COMPARISON (Menggantikan Section Tentang Layanan Jasa Google Ads) --}}
    @if($isGoogleAdsPage)
        @include('pages.services.partials.google-ads-comparison')
    @endif

    {{-- AEO RINGKASAN + DESCRIPTION + DELIVERABLES (Dihapus pada halaman yang memiliki Showcase edukasi khusus) --}}
    @if(!$isWebsitePage && !$isCustomAppPage && !$isMetaAdsPage)
        <section class="py-14 md:py-16 bg-gradient-to-b from-gray-100 via-white to-gray-50 dark:bg-none dark:bg-[#061009]">
            <div class="container mx-auto px-4 lg:px-8 max-w-4xl space-y-8">
                @if(!empty($aeoAnswer))
                    <div
                        class="bg-gradient-to-br from-gray-50 to-white dark:bg-none dark:bg-[#0d1f15] rounded-2xl p-6 sm:p-8 border border-gray-200 dark:border-[#9acb03]/20 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <span
                                class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-black dark:text-[#9acb03]">
                                <span class="w-2 h-2 rounded-full bg-[#009b4b] dark:bg-[#9acb03]"></span>
                                Ringkasan Eksekutif Layanan
                            </span>
                            <span
                                class="text-[11px] font-medium px-3 py-1 rounded-full bg-gray-100 dark:bg-white/5 text-black/75 dark:text-white/70 border border-gray-200 dark:border-white/10">
                                Surabaya, Bekasi &amp; Seluruh Indonesia
                            </span>
                        </div>
                        <p class="text-sm sm:text-base text-black dark:text-gray-200 leading-relaxed font-normal">
                            {{ $aeoAnswer }}
                        </p>
                    </div>
                @endif

                @if($service->description && !$isGoogleAdsPage)
                    <div
                        class="bg-white dark:bg-[#0d1f15] rounded-2xl p-6 sm:p-8 border border-gray-200 dark:border-[#9acb03]/15 shadow-xs">
                        <h2 class="text-xl sm:text-2xl font-bold text-black dark:text-white mb-4">
                            Tentang Layanan {{ $service->name }}
                        </h2>
                        <div class="text-black/85 dark:text-gray-300 leading-relaxed text-sm sm:text-base font-light space-y-3">
                            {!! nl2br(e($service->description)) !!}
                        </div>
                    </div>
                @endif

                @if(!empty($deliverables) && !$isSeoPage)
                    <div
                        class="bg-white dark:bg-[#0d1f15] rounded-2xl p-6 sm:p-8 border border-gray-200 dark:border-[#9acb03]/15 shadow-xs">
                        <h2 class="text-xl sm:text-2xl font-bold text-black dark:text-white mb-5">
                            Cakupan Pekerjaan &amp; Hasil Utama
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($deliverables as $point)
                                <div
                                    class="flex items-start gap-3.5 bg-gray-50 dark:bg-[#0a1810] rounded-xl p-4 border border-gray-200/80 dark:border-white/10">
                                    <div
                                        class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <p class="text-sm text-black dark:text-gray-200 font-normal leading-snug pt-0.5">{{ $point }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!$isGoogleAdsPage && !$isSeoPage)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach([['<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>', 'Tim berpengalaman dengan portofolio nyata'], ['<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>', 'Timeline transparan dan milestone jelas'], ['<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>', 'Melayani seluruh Indonesia secara online'], ['<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>', 'Support teknis dan garansi responsif']] as [$icon, $txt])
                            <div
                                class="flex items-start gap-3.5 bg-white dark:bg-[#0d1f15] rounded-xl p-5 border border-gray-200 dark:border-[#9acb03]/10">
                                <div
                                    class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">{!! $icon !!}</svg>
                                </div>
                                <p class="text-sm text-black dark:text-gray-300 font-light leading-snug pt-1.5">{{ $txt }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- WEBSITE SPECIAL EDUCATION SECTIONS --}}
    @if($isWebsitePage)
        @include('pages.services.partials.website-education')
    @endif

    {{-- GOOGLE ADS SPECIAL EDUCATION & PLACEMENT VISUALS --}}
    @if($service->slug === 'jasa-google-ads')
        @include('pages.services.partials.google-ads-education')
    @endif

    {{-- SEO SPECIAL EDUCATION, COMPARISON & BENEFITS --}}
    @if($isSeoPage)
        @include('pages.services.partials.seo-education')
    @endif

    {{-- CUSTOM APP & IT SOLUTION SPECIAL SHOWCASE (Seragam dengan Surabaya Landing Page) --}}
    @if($isCustomAppPage)
        @include('pages.services.partials.custom-app-education')
    @endif

    {{-- META ADS (FB & IG) SHOWCASE, PLACEMENT & SEGMENTASI BISNIS --}}
    @if($isMetaAdsPage)
        @include('pages.services.partials.meta-ads-education')
    @endif

    {{-- CLIENTS (before pricing for website builder) --}}
    @if($isWebsitePage)
        <div class="py-10 md:py-12 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#041c10] dark:to-[#0d4d2a]">
            @include('pages.partials.clients')
        </div>
    @endif

    {{-- PRICING (Website, SEO & Google Ads - Semua dikelola via Admin Paket Harga) --}}
    @if($isWebsitePage)
        @include('pages.landing.partials.city-pricing', ['pricingCategory' => 'website'])
    @elseif($isSeoPage)
        @include('pages.landing.partials.city-pricing', ['pricingCategory' => 'seo'])
    @elseif($isGoogleAdsPage)
        @include('pages.landing.partials.city-pricing', ['pricingCategory' => 'ads'])
    @elseif($isMetaAdsPage)
        @include('pages.landing.partials.city-pricing', ['pricingCategory' => 'meta-ads'])
    @endif

    {{-- PORTFOLIO --}}
    @if(isset($portfolios) && $portfolios->count() > 0)
        @include('pages.partials.portfolio-grid', ['portfolios' => $portfolios, 'serviceName' => $service->name, 'serviceSlug' => $service->slug])
    @endif

    {{-- AREA (website & SEO) --}}
    @if($isWebsitePage)
        @include('pages.partials.map', [
            'subTitle' => 'Coverage Area',
            'mainTitle' => 'Jasa Website Seluruh Indonesia'
        ])
    @elseif($isSeoPage)
        @include('pages.partials.map', [
            'subTitle' => 'Coverage Area',
            'mainTitle' => 'Jasa SEO Seluruh Indonesia',
            'itemTitlePrefix' => 'Jasa SEO',
            'cityRouteType' => 'seo'
        ])
    @endif

    {{-- Other services --}}
    <section class="py-14 bg-white dark:bg-[#0a1510]">
        <div class="container mx-auto px-4 lg:px-8 max-w-5xl">
            <p class="text-center text-sm text-black/75 dark:text-gray-400 mb-6 font-light">
                @if(!empty($parentCat))
                    Layanan {{ $parentCat['title'] }} Lainnya dari HVM Digital
                @else
                    Layanan Lain HVM Digital
                @endif
            </p>
            <div class="flex flex-wrap justify-center gap-3">
                @php
                    $relatedList = $siblingServices ?? \App\Models\Service::active()->where('slug', '!=', $service->slug)->take(8)->get();
                @endphp
                @foreach($relatedList as $o)
                    <a href="{{ route('services.show', $o) }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gray-100 dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/15 text-black dark:text-[#9acb03] text-sm font-medium hover:border-gray-400 dark:hover:border-[#9acb03]/50 hover:shadow-md hover:-translate-y-0.5 transition-all">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        {{ $o->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CLIENTS & DILIPUT MEDIA --}}
    @if(!$isWebsitePage)
        <div class="py-10 md:py-12 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#041c10] dark:to-[#0d4d2a]">
            @include('pages.partials.clients')
        </div>
    @endif

    {{-- TESTIMONI KLIEN & GOOGLE REVIEWS --}}
    @include('pages.partials.testimonial-cards', [
        'sectionClass' => 'py-20 bg-white dark:bg-[#0a1510]',
        'cardClass' => 'bg-gradient-to-br from-gray-50 to-gray-100 dark:bg-none dark:bg-[#0d1f15]',
        'showSubtitle' => true,
        'heading' => 'Testimoni Klien Kami',
    ])

    {{-- CTA --}}
    <section class="py-16 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
        <div class="container mx-auto px-4 lg:px-8 text-center max-w-xl">
            <h2 class="text-2xl md:text-3xl font-bold text-white mb-4">Tertarik dengan {{ $service->name }}?</h2>
            <p class="text-white/90 dark:text-white/75 font-light mb-7 text-sm">Konsultasi gratis - tidak ada komitmen,
                tidak ada tekanan.</p>
            <button type="button"
                data-wa-url="{{ wa_link('Halo HVM Digital, saya ingin konsultasi layanan ' . $service->name) }}"
                class="wa-btn inline-flex items-center gap-3 bg-white text-black dark:text-[#075749] font-bold px-10 py-4 rounded-full hover:scale-105 hover:shadow-2xl transition-all cursor-pointer">
                <svg class="w-5 h-5" fill="currentColor">
                    <use href="#icon-whatsapp" />
                </svg>
                Mulai Konsultasi Gratis
            </button>
        </div>
    </section>

    {{-- FAQs (Paling bawah di atas Footer) --}}
    @if($faqs->count())
        <section
            class="py-20 lg:py-24 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#061009] border-t border-gray-200 dark:border-white/5">
            <div class="container mx-auto px-4 lg:px-8 max-w-4xl">
                <div class="text-center mb-12">
                    <span
                        class="inline-block text-black dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-3">Tanya
                        Jawab</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-black dark:text-white leading-tight">
                        Pertanyaan Umum Seputar {{ $service->name }}
                    </h2>
                </div>

                <div class="space-y-4">
                    @foreach($faqs as $faq)
                        <div x-data="{ open: false }"
                            class="bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-white/5 rounded-2xl overflow-hidden transition-all duration-300"
                            :class="open ? 'shadow-md border-gray-400 dark:border-[#9acb03]/30' : 'hover:border-gray-300 dark:hover:border-white/10'">
                            <button @click="open = !open"
                                class="w-full px-6 py-5 flex items-center justify-between gap-4 text-left focus:outline-none">
                                <span
                                    class="font-bold text-black dark:text-white text-base md:text-lg pr-4">{{ $faq->question }}</span>
                                <span
                                    class="w-8 h-8 shrink-0 flex items-center justify-center rounded-full bg-gray-100 dark:bg-white/5 text-black dark:text-[#9acb03] transition-transform duration-300"
                                    :class="open ? 'rotate-180' : ''">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </span>
                            </button>
                            <div x-show="open" x-collapse>
                                <div
                                    class="px-6 pb-6 text-black/80 dark:text-white/60 font-light leading-relaxed max-w-none text-sm md:text-base prose-hvm">
                                    {!! nl2br(e($faq->answer)) !!}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection