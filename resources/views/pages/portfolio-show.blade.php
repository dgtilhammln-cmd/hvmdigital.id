@extends('layouts.app')

@section('content')
@php
    $rawImg       = $portfolio->featured_image ?: $portfolio->featured_image_thumb;
    $heroImg      = $rawImg ? get_image_url($rawImg) : asset('images/portfolio/portoweb1.webp');
    $heroSrcset   = $rawImg ? image_srcset($rawImg, [640, 960, 1200]) : '';
    $liveUrl      = $portfolio->url ? (str_starts_with($portfolio->url, 'http') ? $portfolio->url : 'https://' . $portfolio->url) : null;
    $domainHost   = $portfolio->domain_host;
    $linkedSvcs   = $portfolio->services->count() ? $portfolio->services : ($portfolio->service ? collect([$portfolio->service]) : collect());
    $customSpecs  = is_array($portfolio->tech_specs) ? array_values(array_filter($portfolio->tech_specs, fn($r) => !empty($r['label']) && !empty($r['value']))) : [];
@endphp

{{-- ===== HERO ===== --}}
<section class="relative pt-32 md:pt-40 pb-14 md:pb-20 overflow-hidden bg-gradient-to-br from-gray-200 via-gray-50 to-gray-100 dark:bg-gradient-to-br dark:from-[#053d33] dark:via-[#075749] dark:to-[#0a6d58]">
    <div class="hidden dark:block absolute inset-0 opacity-[0.07] pointer-events-none"
         style="background-image:linear-gradient(rgba(154,203,3,0.4) 1px,transparent 1px),linear-gradient(90deg,rgba(154,203,3,0.4) 1px,transparent 1px);background-size:48px 48px;"></div>

    <div class="relative container mx-auto px-4 lg:px-8 max-w-6xl">
        <nav class="flex flex-wrap items-center gap-2 text-black/65 dark:text-white/50 text-xs font-light mb-6" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-black dark:hover:text-white transition-colors">Beranda</a>
            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('portfolio') }}" class="hover:text-black dark:hover:text-white transition-colors">Portfolio</a>
            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-black dark:text-[#9acb03] font-medium truncate max-w-[240px] sm:max-w-sm">{{ $portfolio->client ?: $portfolio->title }}</span>
        </nav>

        <div class="flex flex-wrap items-center gap-2.5 mb-5">
            @if($portfolio->city)
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-semibold bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03]/20 dark:text-[#9acb03] border border-transparent dark:border-[#9acb03]/30 shadow-xs">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                {{ $portfolio->city }}
            </span>
            @endif
            @if($domainHost)
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-medium bg-white dark:bg-white/10 text-black dark:text-white border border-gray-300 dark:border-white/15 shadow-xs">
                <svg class="w-3.5 h-3.5 text-[#009b4b] dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9"/></svg>
                {{ $domainHost }}
            </span>
            @endif
            @foreach($linkedSvcs as $svc)
            <a href="{{ route('services.show', $svc) }}"
               class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium bg-white dark:bg-white/10 text-black dark:text-[#9acb03] border border-gray-300 dark:border-white/15 hover:border-[#009b4b] dark:hover:border-[#9acb03] transition-colors">
                {{ $svc->name }}
            </a>
            @endforeach
        </div>

        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-black dark:text-white leading-tight mb-4 max-w-4xl">
            {{ $portfolio->title }}
        </h1>

        @if($portfolio->client)
        <p class="text-black/80 dark:text-white/75 text-base sm:text-lg font-light mb-8">
            Klien: <strong class="font-semibold text-black dark:text-[#9acb03]">{{ $portfolio->client }}</strong>
            @if($portfolio->city) &middot; {{ $portfolio->city }} @endif
        </p>
        @endif

        <div class="flex flex-wrap items-center gap-3">
            @if($liveUrl)
            <a href="{{ $liveUrl }}" target="_blank" rel="noopener noreferrer"
               class="w-full sm:w-auto justify-center inline-flex items-center gap-2 font-semibold px-7 py-3.5 rounded-full text-white bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] hover:scale-105 transition-all shadow-lg text-sm">
                <span>Kunjungi Website Live</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
            @endif
            <button type="button" data-wa-url="{{ wa_link('Halo HVM Digital, saya tertarik membuat project serupa portofolio: '.$portfolio->title) }}"
               class="w-full sm:w-auto justify-center wa-btn inline-flex items-center gap-2 font-semibold px-7 py-3.5 rounded-full bg-white dark:bg-white/10 text-black dark:text-white border border-gray-300 dark:border-white/25 hover:bg-gray-100 dark:hover:bg-white/15 transition-all text-sm cursor-pointer">
                <svg class="w-4 h-4 text-[#009b4b] dark:text-[#9acb03]" fill="currentColor"><use href="#icon-whatsapp"/></svg>
                <span>Konsultasi Project Serupa</span>
            </button>
        </div>
    </div>
</section>

{{-- ===== SHOWCASE PREVIEW + RINGKASAN TEKNIS WEB ===== --}}
<section class="py-14 md:py-20 bg-gradient-to-b from-gray-100 via-white to-gray-50 dark:bg-none dark:bg-[#061009]">
    <div class="container mx-auto px-4 lg:px-8 max-w-6xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

            {{-- Kiri: Visual Mockup + Deskripsi Proyek (7 Kolom) --}}
            <div class="lg:col-span-7 space-y-8">
                {{-- Laptop Mockup Frame --}}
                <div class="bg-white dark:bg-[#0d1f15] rounded-3xl p-6 sm:p-10 border border-gray-200 dark:border-[#9acb03]/15 shadow-sm">
                    <div class="w-full max-w-xl mx-auto">
                        <div class="bg-zinc-900 rounded-t-2xl p-2 sm:p-3 border border-zinc-700/80 shadow-xl">
                            <div class="flex items-center justify-between px-2 pb-2">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-zinc-600"></span>
                                    <span class="w-2 h-2 rounded-full bg-zinc-600"></span>
                                    <span class="w-2 h-2 rounded-full bg-zinc-600"></span>
                                </div>
                                @if($domainHost)
                                <span class="text-[10px] text-zinc-400 font-mono truncate max-w-[180px] sm:max-w-xs">{{ $domainHost }}</span>
                                @endif
                                <span class="w-4"></span>
                            </div>
                            <div class="aspect-[16/10] w-full rounded-lg overflow-hidden bg-gray-100">
                                <img src="{{ $heroImg }}"
                                     @if($heroSrcset) srcset="{{ $heroSrcset }}" sizes="(max-width: 1024px) 100vw, 600px" @endif
                                     alt="{{ $portfolio->title }} - Portofolio HVM Digital"
                                     width="960" height="600"
                                     loading="eager" fetchpriority="high" decoding="async"
                                     class="w-full h-full object-cover object-top"
                                     onerror="this.src='{{ asset('images/portfolio/portoweb1.webp') }}'">
                            </div>
                        </div>
                        <div class="relative mx-auto w-[106%] -ml-[3%] h-3.5 bg-gradient-to-b from-gray-200 via-gray-300 to-gray-400 dark:from-zinc-500 dark:via-zinc-600 dark:to-zinc-700 rounded-b-xl shadow-md">
                            <div class="w-16 h-1 bg-gray-400/80 dark:bg-zinc-400/60 rounded-b mx-auto"></div>
                        </div>
                    </div>
                </div>

                {{-- Tentang Proyek --}}
                <div class="bg-white dark:bg-[#0d1f15] rounded-2xl p-6 sm:p-8 border border-gray-200 dark:border-[#9acb03]/15 shadow-xs">
                    <h2 class="text-xl sm:text-2xl font-bold text-black dark:text-white mb-4">
                        Tentang Proyek {{ $portfolio->client ?: $portfolio->title }}
                    </h2>
                    @if($portfolio->description)
                    <div class="text-black/85 dark:text-gray-300 text-sm sm:text-base font-light leading-relaxed space-y-3">
                        {!! nl2br(e($portfolio->description)) !!}
                    </div>
                    @else
                    <p class="text-black/80 dark:text-gray-300 text-sm sm:text-base font-light leading-relaxed">
                        Proyek {{ $portfolio->title }} dirancang dan dikembangkan oleh tim HVM Digital dengan fokus pada kecepatan akses, desain modern yang responsif di seluruh perangkat, serta struktur ramah SEO dan AEO untuk mendukung pertumbuhan bisnis klien.
                    </p>
                    @endif

                    @if($linkedSvcs->count())
                    <div class="mt-6 pt-5 border-t border-gray-100 dark:border-white/10">
                        <p class="text-xs font-semibold uppercase tracking-wider text-black/60 dark:text-white/50 mb-3">Layanan yang Diterapkan</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($linkedSvcs as $svc)
                            <a href="{{ route('services.show', $svc) }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-gray-100 dark:bg-[#0a1f12] border border-gray-200 dark:border-[#9acb03]/20 text-xs font-semibold text-black dark:text-[#9acb03] hover:border-[#009b4b] transition-colors">
                                <span>{{ $svc->name }}</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Kanan: Card Ringkasan Teknis Web (Custom Fields) (5 Kolom) --}}
            <aside class="lg:col-span-5">
                <div class="sticky top-28 bg-white dark:bg-[#0d1f15] rounded-3xl border border-gray-200 dark:border-[#9acb03]/20 shadow-[0_18px_45px_rgba(0,0,0,0.06)] dark:shadow-xl overflow-hidden">
                    {{-- Header Card --}}
                    <div class="bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] px-6 py-5 text-white">
                        <span class="inline-block text-[10px] font-bold tracking-widest uppercase text-white/90 mb-1">Spesifikasi &amp; Arsitektur</span>
                        <h2 class="text-xl font-bold text-white">Ringkasan Teknis Web</h2>
                    </div>

                    <div class="p-6 space-y-4">
                        <dl class="divide-y divide-gray-100 dark:divide-white/10">
                            @if($portfolio->client)
                            <div class="py-3 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1">
                                <dt class="text-xs font-medium text-black/60 dark:text-white/50">Klien / Brand</dt>
                                <dd class="text-sm font-semibold text-black dark:text-white sm:text-right">{{ $portfolio->client }}</dd>
                            </div>
                            @endif

                            @if($domainHost)
                            <div class="py-3 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1">
                                <dt class="text-xs font-medium text-black/60 dark:text-white/50">Domain Website</dt>
                                <dd class="text-sm font-semibold text-black dark:text-[#9acb03] sm:text-right break-all">
                                    @if($liveUrl)
                                    <a href="{{ $liveUrl }}" target="_blank" rel="noopener noreferrer" class="hover:underline">{{ $domainHost }}</a>
                                    @else
                                    {{ $domainHost }}
                                    @endif
                                </dd>
                            </div>
                            @endif

                            @if($portfolio->city)
                            <div class="py-3 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1">
                                <dt class="text-xs font-medium text-black/60 dark:text-white/50">Lokasi Klien</dt>
                                <dd class="text-sm font-semibold text-black dark:text-white sm:text-right">{{ $portfolio->city }}</dd>
                            </div>
                            @endif

                            @if($portfolio->category)
                            <div class="py-3 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1">
                                <dt class="text-xs font-medium text-black/60 dark:text-white/50">Kategori Proyek</dt>
                                <dd class="text-sm font-semibold text-black dark:text-white sm:text-right">{{ $portfolio->category }}</dd>
                            </div>
                            @endif

                            {{-- Custom Fields Dinamis dari Admin --}}
                            @if(count($customSpecs) > 0)
                                @foreach($customSpecs as $spec)
                                <div class="py-3 flex flex-col sm:flex-row sm:justify-between sm:items-start gap-1">
                                    <dt class="text-xs font-medium text-black/60 dark:text-white/50 shrink-0">{{ $spec['label'] }}</dt>
                                    <dd class="text-sm font-semibold text-black dark:text-white sm:text-right">{{ $spec['value'] }}</dd>
                                </div>
                                @endforeach
                            @else
                                <div class="py-3 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1">
                                    <dt class="text-xs font-medium text-black/60 dark:text-white/50">Standar Desain</dt>
                                    <dd class="text-sm font-semibold text-black dark:text-white sm:text-right">Responsive Mobile-First</dd>
                                </div>
                                <div class="py-3 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1">
                                    <dt class="text-xs font-medium text-black/60 dark:text-white/50">Struktur SEO</dt>
                                    <dd class="text-sm font-semibold text-black dark:text-white sm:text-right">Technical SEO &amp; Schema Ready</dd>
                                </div>
                            @endif
                        </dl>

                        <div class="pt-3 border-t border-gray-100 dark:border-white/10 space-y-2.5">
                            <button type="button" data-wa-url="{{ wa_link('Halo HVM Digital, saya ingin membangun project dengan spesifikasi seperti ' . $portfolio->title) }}"
                               class="wa-btn w-full inline-flex items-center justify-center gap-2 font-bold px-5 py-3.5 rounded-xl text-white bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] hover:scale-[1.02] transition-all shadow-md text-sm cursor-pointer">
                                <svg class="w-4 h-4" fill="currentColor"><use href="#icon-whatsapp"/></svg>
                                <span>Ingin Hasil Seperti Ini? Konsultasi</span>
                            </button>
                            <a href="{{ route('portfolio') }}"
                               class="w-full inline-flex items-center justify-center gap-2 font-medium px-5 py-3 rounded-xl bg-gray-100 dark:bg-white/5 text-black dark:text-white hover:bg-gray-200 dark:hover:bg-white/10 transition-colors text-xs">
                                <span>Lihat Semua Portofolio</span>
                            </a>
                        </div>
                    </div>
                </div>
            </aside>

        </div>
    </div>
</section>

{{-- ===== PORTOFOLIO LAINNYA ===== --}}
@if(isset($relatedPortfolios) && $relatedPortfolios->count() > 0)
@include('pages.partials.portfolio-grid', ['portfolios' => $relatedPortfolios, 'cityName' => null, 'serviceName' => 'Lainnya HVM Digital'])
@endif

{{-- ===== CLIENTS & DILIPUT MEDIA ===== --}}
<div class="py-10 md:py-12 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#041c10] dark:to-[#0d4d2a]">
    @include('pages.partials.clients')
</div>

{{-- ===== TESTIMONI 50+ PERUSAHAAN ===== --}}
@include('pages.partials.testimonial-cards', [
    'sectionClass' => 'py-20 bg-white dark:bg-[#0a1510]',
    'cardClass'    => 'bg-gradient-to-br from-gray-50 to-gray-100 dark:bg-none dark:bg-[#0d1f15]',
    'showSubtitle' => true,
    'heading'      => 'Testimoni 50+ Perusahaan & Klien Kami',
])

{{-- ===== CTA ===== --}}
<section class="pt-16 pb-24 sm:pb-20 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
    <div class="container mx-auto px-4 lg:px-8 text-center max-w-2xl">
        <h2 class="text-2xl sm:text-3xl font-bold text-white mb-4">Siap Wujudkan Website &amp; Sistem Digital Bisnis Anda?</h2>
        <p class="text-white/90 dark:text-white/80 font-light mb-7 text-sm sm:text-base">
            Konsultasi gratis bersama tim engineer dan strategist HVM Digital untuk solusi yang tepat guna.
        </p>
        <button type="button" data-wa-url="{{ wa_link('Halo HVM Digital, saya ingin konsultasi pembuatan project digital setelah melihat portofolio '.$portfolio->title) }}"
           class="w-full sm:w-auto justify-center wa-btn inline-flex items-center gap-3 bg-white text-black dark:text-[#075749] font-bold px-10 py-4 rounded-full hover:scale-105 hover:shadow-2xl transition-all cursor-pointer">
            <svg class="w-5 h-5" fill="currentColor"><use href="#icon-whatsapp"/></svg>
            <span>Mulai Konsultasi Gratis</span>
        </button>
    </div>
</section>

@endsection
