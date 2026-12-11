@extends('layouts.app')

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative pt-36 pb-16 md:pt-40 md:pb-20 overflow-hidden bg-gradient-to-br from-gray-200 via-gray-50 to-gray-100 dark:bg-gradient-to-br dark:from-[#053d33] dark:via-[#075749] dark:to-[#0a6d58]">
    <div class="hidden dark:block absolute inset-0 opacity-[0.07] pointer-events-none" style="background-image:linear-gradient(rgba(154,203,3,0.4) 1px,transparent 1px),linear-gradient(90deg,rgba(154,203,3,0.4) 1px,transparent 1px);background-size:48px 48px;"></div>
    <div class="hidden dark:block absolute top-0 right-0 w-96 h-96 rounded-full opacity-20 blur-3xl pointer-events-none" style="background:radial-gradient(circle,#9acb03,transparent);"></div>
    <div class="relative container mx-auto px-4 lg:px-8 text-center max-w-4xl">
        <nav class="flex items-center justify-center gap-2 text-black/65 dark:text-white/50 text-xs font-light mb-6" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-black dark:hover:text-white transition-colors">Beranda</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-black dark:text-[#9acb03] font-medium">Layanan</span>
        </nav>
        <span class="inline-block text-black dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-3">One-Stop Digital & AI Solution</span>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-black dark:text-white leading-tight mb-5">
            Solusi Digital Marketing, AI &amp; Website<br>
            <span class="text-black dark:text-transparent dark:bg-clip-text dark:bg-gradient-to-br dark:from-[#9acb03] dark:to-[#b8e832]">HVM Digital Indonesia</span>
        </h1>
        <p class="text-black/80 dark:text-white/70 text-sm sm:text-base md:text-lg font-light leading-relaxed mb-8 max-w-2xl mx-auto">
            Ekosistem layanan lengkap untuk perusahaan dan UMKM di Surabaya, Bekasi, Jakarta, serta seluruh Indonesia: akuisisi pelanggan via Digital Marketing, efisiensi lewat AI &amp; Otomasi, hingga fondasi Website &amp; SEO.
        </p>
        <a href="{{ wa_link('Halo HVM Digital, saya ingin konsultasi layanan digital dan AI') }}" target="_blank" rel="noopener"
           class="w-full sm:w-auto justify-center inline-flex items-center gap-2.5 font-semibold px-8 py-4 rounded-full text-white dark:text-[#053d33] bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#9acb03] dark:to-[#b8e832] hover:scale-105 transition-all shadow-xl">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            Konsultasi Gratis via WhatsApp
        </a>
    </div>
</section>

{{-- ===== LAYANAN TERKATEGORISASI ===== --}}
@php
    $serviceIcons = \App\Services\ServiceCatalog::iconPaths();
@endphp
<section class="py-16 md:py-20 bg-gradient-to-b from-gray-100 via-white to-gray-50 dark:bg-none dark:bg-[#061009]"
         x-data="{ activeTab: 'all' }"
         x-init="
            const hash = window.location.hash.replace('#', '');
            if (['digital-marketing', 'ai-otomasi', 'core-website-seo'].includes(hash)) { activeTab = hash; }
         ">
    <div class="container mx-auto px-4 lg:px-8 max-w-7xl">

        {{-- Filter Category Tabs (Wrapped cleanly, zero horizontal overflow) --}}
        <div class="flex flex-wrap items-center justify-center gap-2.5 sm:gap-3 mb-12 md:mb-14">
            <button type="button"
                    @click="activeTab = 'all'"
                    :class="activeTab === 'all'
                        ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white border-transparent shadow-lg'
                        : 'bg-white dark:bg-[#0d1f15] text-black dark:text-white/80 border-gray-200 dark:border-white/10 hover:border-gray-400 dark:hover:border-[#9acb03]/40'"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold border transition-all duration-300 cursor-pointer">
                <span>Semua Layanan</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold"
                      :class="activeTab === 'all' ? 'bg-white/25 text-white' : 'bg-gray-100 dark:bg-white/10 text-black dark:text-[#9acb03]'">
                    {{ $services->count() }}
                </span>
            </button>

            @foreach($groupedServices as $catKey => $group)
                @if($group['items']->count() > 0)
                <button type="button"
                        @click="activeTab = '{{ $catKey }}'"
                        :class="activeTab === '{{ $catKey }}'
                            ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white border-transparent shadow-lg'
                            : 'bg-white dark:bg-[#0d1f15] text-black dark:text-white/80 border-gray-200 dark:border-white/10 hover:border-gray-400 dark:hover:border-[#9acb03]/40'"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold border transition-all duration-300 cursor-pointer">
                    <span>{{ $group['title'] }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold"
                          :class="activeTab === '{{ $catKey }}' ? 'bg-white/25 text-white' : 'bg-gray-100 dark:bg-white/10 text-black dark:text-[#9acb03]'">
                        {{ $group['items']->count() }}
                    </span>
                </button>
                @endif
            @endforeach
        </div>

        {{-- Category Groups --}}
        <div class="space-y-16 md:space-y-20">
            @foreach($groupedServices as $catKey => $group)
                @if($group['items']->count() > 0)
                <div id="{{ $catKey }}"
                     x-show="activeTab === 'all' || activeTab === '{{ $catKey }}'"
                     x-transition:enter="transition ease-out duration-250"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0">

                    {{-- Category Header Banner --}}
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-6 mb-8 border-b border-gray-200 dark:border-white/10">
                        <div class="max-w-2xl">
                            <span class="inline-block text-xs font-semibold tracking-widest uppercase text-black dark:text-[#9acb03] mb-2">
                                {{ $group['eyebrow'] }}
                            </span>
                            <h2 class="text-2xl sm:text-3xl font-bold text-black dark:text-white tracking-tight">
                                {{ $group['title'] }}
                            </h2>
                            <p class="text-black/75 dark:text-white/65 text-sm font-light leading-relaxed mt-2">
                                {{ $group['description'] }}
                            </p>
                        </div>
                        <div class="shrink-0">
                            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gray-100 dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/25 text-xs font-semibold text-black dark:text-[#9acb03]">
                                {{ $group['items']->count() }} Layanan Tersedia
                            </span>
                        </div>
                    </div>

                    {{-- Cards Grid --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
                        @foreach($group['items'] as $svc)
                        <a href="{{ route('services.show', $svc) }}"
                           class="group bg-gradient-to-br from-white via-white to-gray-50 dark:bg-none dark:bg-[#0d1f15] rounded-2xl p-6 sm:p-7 border border-gray-200 dark:border-[#9acb03]/15 hover:border-[#009b4b]/50 dark:hover:border-[#9acb03]/50 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col no-underline">
                            <div class="flex items-start justify-between gap-3 mb-5">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] transition-all duration-300 shrink-0 shadow-sm group-hover:scale-105">
                                    <svg class="w-6 h-6 text-white transition-colors"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        {!! $serviceIcons[$svc->icon ?? 'default'] ?? $serviceIcons['default'] !!}
                                    </svg>
                                </div>
                                <span class="text-[11px] font-medium px-2.5 py-1 rounded-full bg-gray-100 dark:bg-white/5 text-black/70 dark:text-[#9acb03] border border-gray-200 dark:border-white/10">
                                    {{ $group['title'] }}
                                </span>
                            </div>

                            <h3 class="font-bold text-black dark:text-white text-lg mb-2.5 dark:group-hover:text-[#9acb03] transition-colors leading-snug">
                                {{ $svc->name }}
                            </h3>
                            <p class="text-black/80 dark:text-gray-300 text-sm font-light leading-relaxed flex-grow mb-5">
                                {{ $svc->short_description }}
                            </p>

                            <div class="pt-4 border-t border-gray-100 dark:border-white/10 flex items-center justify-between gap-2 mt-auto">
                                <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-black dark:text-[#9acb03] group-hover:gap-2.5 transition-all">
                                    Pelajari Layanan
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

{{-- ===== CTA ===== --}}
<section class="py-16 md:py-20 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
    <div class="container mx-auto px-4 lg:px-8 text-center max-w-2xl">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-white mb-4">Butuh Paket Custom Digital Marketing atau AI?</h2>
        <p class="text-white/90 dark:text-white/80 font-light leading-relaxed mb-8 text-sm sm:text-base">
            Konsultasi gratis 30 menit bersama tim strategis HVM Digital di Surabaya dan Bekasi untuk merancang solusi paling efisien bagi bisnis Anda.
        </p>
        <a href="{{ wa_link('Halo HVM Digital, saya ingin konsultasi gratis mengenai layanan Digital Marketing dan AI') }}" target="_blank" rel="noopener"
           class="w-full sm:w-auto justify-center inline-flex items-center gap-3 bg-white text-black dark:text-[#075749] font-bold px-8 sm:px-10 py-4 rounded-full hover:scale-105 hover:shadow-2xl transition-all text-sm sm:text-base">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            Mulai Konsultasi Gratis
        </a>
    </div>
</section>

@endsection
