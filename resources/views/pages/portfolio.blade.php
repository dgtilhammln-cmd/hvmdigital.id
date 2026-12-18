@extends('layouts.app')
@section('content')

    {{-- HERO --}}
    <section
        class="relative pt-40 pb-20 overflow-hidden bg-gradient-to-br from-gray-300 via-gray-100 to-gray-200 dark:bg-gradient-to-br dark:from-[#053d33] dark:via-[#075749] dark:to-[#0a6d58]">
        <div class="hidden dark:block absolute inset-0 opacity-[0.07] pointer-events-none"
            style="background-image:linear-gradient(rgba(154,203,3,0.4)1px,transparent 1px),linear-gradient(90deg,rgba(154,203,3,0.4)1px,transparent 1px);background-size:48px 48px;">
        </div>
        <div class="hidden dark:block absolute top-0 right-0 w-96 h-96 rounded-full opacity-20 blur-3xl pointer-events-none"
            style="background:radial-gradient(circle,#9acb03,transparent);"></div>
        <div class="relative z-10 container mx-auto px-4 lg:px-8 text-center max-w-3xl">
            <nav class="flex items-center justify-center gap-2 text-black/65 dark:text-white/40 text-xs font-light mb-6"
                aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-black dark:hover:text-white transition-colors">Beranda</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-black dark:text-[#9acb03] font-medium dark:font-normal">Portfolio</span>
            </nav>
            <span
                class="inline-block text-black dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-4">Hasil
                Nyata</span>
            <h1 class="text-3xl md:text-5xl font-bold text-black dark:text-white mb-4 leading-tight">
                Portfolio HVM Digital
            </h1>
            <p class="text-black/80 dark:text-white/60 text-base font-light max-w-2xl mx-auto mb-8">
                Karya nyata yang telah kami bangun untuk klien di seluruh Indonesia, mulai dari firma hukum, perusahaan
                engineering, properti, hingga F&B.
            </p>
            {{-- Quick stats --}}
            <div class="flex flex-wrap items-center justify-center gap-6">
                @foreach([['100+', 'Klien Aktif'], ['300+', 'Project Selesai'], ['35+', 'Kota Layanan']] as [$n, $l])
                    <div class="text-center">
                        <div class="text-2xl font-bold text-black dark:text-[#9acb03]">{{ $n }}</div>
                        <div class="text-black/70 dark:text-white/40 text-xs font-light">{{ $l }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FILTER BAR (Khusus Layanan) --}}
    <section
        class="sticky top-0 z-30 bg-white dark:bg-[#0a1510] border-b border-gray-200 dark:border-[#9acb03]/10 shadow-sm">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 py-3.5">
                {{-- Pill kelompok layanan --}}
                <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar max-w-full pb-0.5 sm:pb-0">
                    <span class="text-xs text-black/70 dark:text-gray-400 font-light mr-1 hidden sm:block shrink-0">Layanan:</span>
                    <a href="{{ route('portfolio') }}"
                        class="px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-all shrink-0
                              {{ !$activeGroup && !$serviceSlug
                                  ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03] dark:text-[#053d33] shadow-md'
                                  : 'bg-gray-100 border border-gray-200 dark:border-transparent dark:bg-[#0d1f15] text-black dark:text-[#9acb03] hover:bg-gray-200 dark:hover:bg-[#075749]/20' }}">
                        Semua Layanan
                    </a>
                    @foreach($groupedServices as $catKey => $group)
                        @if($group['items']->count() > 0)
                        <a href="{{ route('portfolio', ['grup' => $catKey]) }}"
                            class="px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-all shrink-0
                                  {{ ($activeGroup ?? '') === $catKey && !$serviceSlug
                                      ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03] dark:text-[#053d33] shadow-md'
                                      : 'bg-gray-100 border border-gray-200 dark:border-transparent dark:bg-[#0d1f15] text-black dark:text-[#9acb03] hover:bg-gray-200 dark:hover:bg-[#075749]/20' }}">
                            {{ $group['title'] }}
                        </a>
                        @endif
                    @endforeach
                </div>

                <div class="w-px h-5 bg-gray-200 dark:bg-gray-700 hidden sm:block"></div>

                {{-- Dropdown pilih layanan spesifik --}}
                <form method="GET" action="{{ route('portfolio') }}" class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                    <select name="layanan" onchange="this.form.submit()" aria-label="Filter berdasarkan Layanan"
                        class="w-full sm:w-auto bg-gray-100 dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/25 rounded-full px-3.5 py-1.5 text-xs font-semibold text-black dark:text-[#9acb03] outline-none cursor-pointer">
                        <option value="">Pilih Layanan Spesifik...</option>
                        @foreach($groupedServices as $group)
                            @if($group['items']->count() > 0)
                                <optgroup label="{{ $group['title'] }}">
                                    @foreach($group['items'] as $svc)
                                        <option value="{{ $svc->slug }}" @selected(($serviceSlug ?? '') === $svc->slug)>
                                            {{ $svc->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                        @endforeach
                    </select>
                </form>

                {{-- Result count --}}
                <div class="ml-auto shrink-0">
                    <span class="text-xs text-black/70 dark:text-gray-400 font-light">{{ $portfolios->total() }} proyek ditemukan</span>
                </div>
            </div>
        </div>
    </section>

    {{-- PORTFOLIO GRID --}}
    <section class="py-14 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#061009]" itemscope
        itemtype="https://schema.org/ItemList">
        <meta itemprop="name" content="Portfolio HVM Digital">
        <div class="container mx-auto px-4 lg:px-8">

            @if($portfolios->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 md:gap-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($portfolios as $i => $p)
                        @php
                            $thumbImg = $p->featured_image_thumb ?: $p->featured_image;
                            $thumbSrc = $thumbImg ? get_image_url($thumbImg) : asset('images/portfolio/portoweb1.webp');
                            $primarySvc = $p->services->first()?->name ?? $p->service?->name ?? $p->category;
                            $linkedService = $p->services->first() ?? $p->service;
                            $badgeLabel = $p->city ?: ($linkedService?->name ?: ($p->category ?: 'Indonesia'));
                            $cardName = $p->client ?: $p->title;
                            $detailHref = route('portfolio.show', $p);
                        @endphp
                        <article class="group bg-white dark:bg-[#0d1f15] rounded-2xl overflow-hidden border border-gray-200/90 dark:border-white/10 shadow-[0_12px_35px_rgba(0,0,0,0.07)] hover:shadow-[0_20px_45px_rgba(0,155,75,0.18)] dark:shadow-none hover:-translate-y-1 transition-all duration-300 flex flex-col"
                            itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <meta itemprop="position" content="{{ $i + 1 }}">
                            <meta itemprop="name" content="{{ $p->title }}">
                            <link itemprop="url" href="{{ route('portfolio.show', $p) }}">
                            <link itemprop="url" href="{{ $detailHref }}">

                            {{-- Laptop Mockup 16:10 Stage --}}
                            <a href="{{ route('portfolio.show', $p) }}" class="block bg-gray-50 dark:bg-[#11261b] px-5 pt-6 pb-8">
                                <div class="w-full max-w-[260px] mx-auto">
                            {{-- Top White Stage with Laptop Mockup --}}
                            <a href="{{ $detailHref }}" class="block bg-white dark:bg-[#11261b] px-5 pt-6 pb-8 flex items-center justify-center">
                                <div class="w-full max-w-[230px] mx-auto">
                                    <div class="bg-zinc-900 rounded-t-xl p-[6px] sm:p-[7px] border border-zinc-700/80 shadow-md relative">
                                        <div class="w-1 h-1 rounded-full bg-zinc-600 mx-auto mb-[3px]"></div>
                                        <div class="aspect-[16/10] w-full rounded-[4px] overflow-hidden bg-gray-100">
                                            <img src="{{ $thumbSrc }}"
                                                alt="{{ $p->title }}{{ $primarySvc ? ' - ' . $primarySvc : '' }} | Portfolio HVM Digital"
                                                alt="{{ $p->title }} - Portofolio HVM Digital{{ $p->city ? ' ' . $p->city : '' }}"
                                                title="{{ $p->title }}"
                                                class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                                                loading="lazy" width="480" height="300"
                                                loading="lazy" width="400" height="250"
                                                onerror="this.src='{{ asset('images/portfolio/portoweb1.webp') }}'">
                                        </div>
                                    </div>
                                    <div class="relative mx-auto w-[108%] -ml-[4%] h-2.5 bg-gradient-to-b from-gray-200 via-gray-300 to-gray-400 dark:from-zinc-500 dark:via-zinc-600 dark:to-zinc-700 rounded-b-lg shadow-sm">
                                        <div class="w-10 h-1 bg-gray-400/80 dark:bg-zinc-400/60 rounded-b mx-auto"></div>
                                    </div>
                                </div>
                            </a>

                            {{-- Bottom Card Info --}}
                            <div class="p-5 pt-0 flex-1 flex flex-col justify-between bg-white dark:bg-[#0d1f15] relative">
                                @if($primarySvc)
                                <div class="-mt-3.5 mb-3 flex justify-center">
                                    <span class="inline-flex items-center max-w-full truncate text-[10px] font-semibold bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:from-[#075749] dark:to-[#9acb03] px-3 py-1 rounded-full shadow-xs">
                                        {{ $primarySvc }}
                                    </span>
                            {{-- Bottom Info Card --}}
                            <div class="bg-gradient-to-b from-gray-100 to-gray-200/80 dark:bg-none dark:bg-[#09160e] px-5 pb-6 pt-0 flex-1 flex flex-col items-center justify-between text-center relative">
                                <div class="-mt-3.5 mb-3 relative z-10 inline-flex items-center gap-1.5 px-4 py-1 rounded-md text-[11px] font-semibold text-white bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] shadow-sm">
                                    <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>{{ $badgeLabel }}</span>
                                </div>
                                @endif

                                <div class="text-center mb-4">
                                    @if($p->client)
                                    <p class="text-[#009b4b] dark:text-[#9acb03] text-[10px] font-bold uppercase tracking-wider mb-1">
                                        {{ $p->client }}
                                    </p>
                                    @endif
                                    <h2 class="font-bold text-black dark:text-white text-sm sm:text-base leading-snug line-clamp-2">
                                        <a href="{{ route('portfolio.show', $p) }}" class="hover:text-[#009b4b] dark:hover:text-[#9acb03] transition-colors">{{ $p->title }}</a>
                                    </h2>
                                </div>
                                <h2 class="font-semibold text-black dark:text-white text-sm sm:text-base mb-4 line-clamp-1" title="{{ $p->title }}">
                                    <a href="{{ $detailHref }}" class="hover:underline">{{ $cardName }}</a>
                                </h2>

                                <div class="flex items-center justify-center gap-2 pt-2 border-t border-gray-100 dark:border-white/10">
                                    <a href="{{ route('portfolio.show', $p) }}"
                                       class="inline-flex items-center justify-center gap-1.5 text-xs font-semibold bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:from-[#075749] dark:to-[#9acb03] px-4 py-2 rounded-full hover:opacity-95 transition-opacity">
                                        <span>Lihat Detail</span>
                                    </a>
                                    @if($p->url)
                                    <a href="{{ str_starts_with($p->url, 'http') ? $p->url : 'https://' . $p->url }}"
                                       target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center justify-center gap-1 text-xs font-medium bg-gray-100 dark:bg-white/10 hover:bg-gray-200 dark:hover:bg-white/20 text-black dark:text-white px-3 py-2 rounded-full transition-colors">
                                        <span>Live</span>
                                    </a>
                                    @endif
                                </div>
                                <a href="{{ $detailHref }}"
                                   class="group/btn w-full inline-flex items-center justify-center gap-1.5 py-2 px-4 rounded-full border border-[#009b4b] dark:border-[#9acb03] text-black dark:text-white text-xs sm:text-sm font-medium hover:bg-gradient-to-r hover:from-[#009b4b] hover:to-[#7de71e] hover:text-white hover:border-transparent dark:hover:from-[#075749] dark:hover:to-[#9acb03] dark:hover:text-[#053d33] transition-all duration-300">
                                    <span class="text-[#009b4b] dark:text-[#9acb03] group-hover/btn:text-white dark:group-hover/btn:text-[#053d33] font-bold transition-colors">&raquo;</span>
                                    <span>Lihat Detail</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($portfolios->hasPages())
                    <div class="mt-10 flex justify-center">
                        {{ $portfolios->withQueryString()->links('vendor.pagination.hvm') }}
                    </div>
                @endif
            @else
                <div class="text-center py-20">
                    <p class="text-black/70 dark:text-white/50 text-base font-light mb-4">Belum ada proyek portofolio untuk filter ini.</p>
                    <a href="{{ route('portfolio') }}"
                       class="inline-flex items-center gap-2 bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03] dark:text-[#053d33] font-semibold text-xs px-5 py-2.5 rounded-full transition-all">
                        Lihat Semua Portofolio
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- CTA --}}
    <section class="pt-16 pb-24 sm:py-16 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
        <div class="container mx-auto px-4 lg:px-8 text-center max-w-xl">
            <h2 class="text-2xl md:text-3xl font-bold text-white mb-4">Siap Membangun Website Anda?</h2>
            <p class="text-white/90 dark:text-white/75 font-light mb-7 text-sm">Konsultasi gratis - ceritakan kebutuhan Anda, kami siapkan solusinya.</p>
            <button type="button" data-wa-url="{{ wa_link('Halo HVM Digital, saya melihat portfolio Anda dan ingin konsultasi') }}"
               class="w-full sm:w-auto justify-center wa-btn inline-flex items-center gap-3 bg-white text-black dark:text-[#075749] font-bold px-10 py-4 rounded-full hover:scale-105 hover:shadow-2xl transition-all cursor-pointer">
                <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"><use href="#icon-whatsapp"/></svg>
                Mulai Konsultasi Gratis
            </button>
        </div>
    </section>
@endsection