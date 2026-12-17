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

    {{-- FILTER BAR --}}
    <section
        class="sticky top-0 z-30 bg-white dark:bg-[#0a1510] border-b border-gray-200 dark:border-[#9acb03]/10 shadow-sm">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="flex flex-wrap items-center gap-3 py-4 overflow-x-auto">
                {{-- Region filter --}}
                <div class="flex items-center gap-1 shrink-0">
                    <span class="text-xs text-black/70 dark:text-gray-400 font-light mr-1 hidden sm:block">Wilayah:</span>
                    @foreach([null => 'Semua', 'barat' => 'Indonesia Barat', 'tengah' => 'Indonesia Tengah', 'timur' => 'Indonesia Timur'] as $val => $label)
                                <a href="{{ route('portfolio', array_filter(['wilayah' => $val ?: null, 'kategori' => $category, 'layanan' => $serviceSlug ?? null])) }}"
                                    class="px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-all
                                          {{ ($region ?? '') === (string) $val
                        ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#075749] shadow-md'
                        : 'bg-gray-100 border border-gray-200 dark:border-transparent dark:bg-[#0d1f15] text-black dark:text-[#9acb03] hover:bg-gray-200 dark:hover:bg-[#075749]/10' }}">
                                    {{ $label }}
                                </a>
                    @endforeach
                </div>
                <div class="w-px h-5 bg-gray-200 dark:bg-gray-700 hidden sm:block"></div>
                {{-- Layanan filter dropdown --}}
                <form method="GET" action="{{ route('portfolio') }}" class="flex items-center gap-2 shrink-0">
                    @if($region)<input type="hidden" name="wilayah" value="{{ $region }}">@endif
                    @if($category)<input type="hidden" name="kategori" value="{{ $category }}">@endif
                    <select name="layanan" onchange="this.form.submit()" aria-label="Filter berdasarkan Layanan"
                        class="bg-gray-100 dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/25 rounded-full px-3.5 py-1.5 text-xs font-semibold text-black dark:text-[#9acb03] outline-none cursor-pointer">
                        <option value="">Semua Layanan</option>
                        @foreach($services as $svc)
                            <option value="{{ $svc->slug }}" @selected(($serviceSlug ?? '') === $svc->slug)>{{ $svc->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
                <div class="w-px h-5 bg-gray-200 dark:bg-gray-700 hidden sm:block"></div>
                {{-- Category filter --}}
                <div class="flex items-center gap-1 flex-wrap">
                    <span class="text-xs text-black/70 dark:text-gray-400 font-light mr-1 hidden sm:block">Kategori:</span>
                    <a href="{{ route('portfolio', array_filter(['wilayah' => $region, 'kategori' => null, 'layanan' => $serviceSlug ?? null])) }}"
                        class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all whitespace-nowrap
                              {{ !$category ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03] dark:text-[#053d33] shadow-md' : 'bg-gray-100 border border-gray-200 dark:border-transparent dark:bg-[#0d1f15] text-black dark:text-[#9acb03] hover:bg-gray-200 dark:hover:bg-[#9acb03]/10' }}">
                        Semua Kategori
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('portfolio', array_filter(['wilayah' => $region, 'kategori' => $cat, 'layanan' => $serviceSlug ?? null])) }}"
                            class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all whitespace-nowrap
                                  {{ $category === $cat ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03] dark:text-[#053d33] shadow-md' : 'bg-gray-100 border border-gray-200 dark:border-transparent dark:bg-[#0d1f15] text-black dark:text-[#9acb03] hover:bg-gray-200 dark:hover:bg-[#9acb03]/10' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
                {{-- Result count --}}
                <div class="ml-auto shrink-0 hidden md:block">
                    <span class="text-xs text-black/70 dark:text-gray-400 font-light">{{ $portfolios->total() }} proyek
                        ditemukan</span>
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
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-5">
                    @foreach($portfolios as $i => $p)
                        <article class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl
                                        transition-all duration-500 hover:-translate-y-2 cursor-pointer" style="aspect-ratio:9/16;"
                            itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <meta itemprop="position" content="{{ $i + 1 }}">
                            <meta itemprop="name" content="{{ $p->title }}">
                            <link itemprop="url" href="{{ route('portfolio.show', $p) }}">
                            {{-- Image --}}
                            <img src="{{ asset($p->featured_image_thumb ?: $p->featured_image) }}"
                                alt="{{ $p->title }}{{ $p->city ? ' - ' . $p->city : '' }} | Portfolio HVM Digital"
                                title="{{ $p->title }}"
                                class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                loading="lazy" width="360" height="640"
                                onerror="this.src='{{ asset('images/portfolio/portoweb1.webp') }}'">
                            {{-- Gradient always-on --}}
                            <div class="absolute inset-0"
                                style="background:linear-gradient(to top,rgba(0,0,0,0.95) 0%,rgba(0,0,0,0.6) 40%,rgba(0,0,0,0.1) 70%,transparent 100%);">
                            </div>
                            {{-- City badge only - top-left --}}
                            @if($p->city)
                                <div class="absolute top-3 left-3 z-10">
                                    <span
                                        class="inline-flex items-center gap-1 text-[10px] font-semibold bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03] dark:text-[#053d33] px-2.5 py-1 rounded-full leading-none">
                                        <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        {{ $p->city }}
                                    </span>
                                </div>
                            @endif
                            {{-- Bottom content --}}
                            <div class="absolute bottom-0 left-0 right-0 p-4 z-10">
                                @if($p->client)
                                    <p class="text-white/90 dark:text-[#9acb03] text-[10px] font-bold uppercase tracking-wider mb-1.5">
                                        {{ $p->client }}</p>
                                @endif
                                <h2 class="font-bold text-white text-sm leading-snug mb-2 line-clamp-2">
                                    <a href="{{ route('portfolio.show', $p) }}" class="hover:underline">{{ $p->title }}</a>
                                </h2>
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('portfolio.show', $p) }}"
                                       class="inline-flex items-center gap-1 text-[11px] font-semibold bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03] dark:text-[#053d33] px-3 py-1.5 rounded-full transition-colors">
                                        <span>Lihat Detail</span>
                                    </a>
                                    @if($p->url)
                                    <a href="{{ str_starts_with($p->url, 'http') ? $p->url : 'https://' . $p->url }}"
                                       target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1 text-[11px] font-medium bg-white/15 hover:bg-white/25 text-white px-2.5 py-1.5 rounded-full backdrop-blur-xs transition-colors">
                                        <span>Live</span>
                                    </a>
                                    @endif
                                </div>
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