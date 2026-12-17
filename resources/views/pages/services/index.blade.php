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
        <button type="button" data-wa-url="{{ wa_link('Halo HVM Digital, saya ingin konsultasi layanan digital dan AI') }}"
           class="w-full sm:w-auto justify-center inline-flex items-center gap-2.5 font-semibold px-8 py-4 rounded-full text-white dark:text-[#053d33] bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#9acb03] dark:to-[#b8e832] hover:scale-105 transition-all shadow-xl cursor-pointer">
            <svg class="w-5 h-5" fill="currentColor"><use href="#icon-whatsapp"/></svg>
            Konsultasi Gratis via WhatsApp
        </button>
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

{{-- ===== CLIENTS & DILIPUT MEDIA ===== --}}
<div class="py-10 md:py-12 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#041c10] dark:to-[#0d4d2a]">
    @include('pages.partials.clients')
</div>

{{-- ===== TESTIMONI (GOOGLE MAPS LIVE & AGENCY RATING) ===== --}}
@include('pages.partials.testimonial-cards', [
    'sectionClass' => 'py-20 bg-white dark:bg-[#0a1510]',
    'cardClass'    => 'bg-gradient-to-br from-gray-50 to-gray-100 dark:bg-none dark:bg-[#0d1f15]',
    'showSubtitle' => true,
    'heading'      => 'Testimoni Klien Kami',
])

{{-- ===== CTA ===== --}}
<section class="py-16 sm:py-20 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
    <div class="container mx-auto px-4 lg:px-8 text-center max-w-2xl">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-white mb-4">Butuh Paket Custom Digital Marketing atau AI?</h2>
        <p class="text-white/90 dark:text-white/80 font-light leading-relaxed mb-8 text-sm sm:text-base">
            Konsultasi gratis 30 menit bersama tim strategis HVM Digital di Surabaya dan Bekasi untuk merancang solusi paling efisien bagi bisnis Anda.
        </p>
        <button type="button" data-wa-url="{{ wa_link('Halo HVM Digital, saya ingin konsultasi gratis mengenai layanan Digital Marketing dan AI') }}"
           class="w-full sm:w-auto justify-center inline-flex items-center gap-3 bg-white text-black dark:text-[#075749] font-bold px-8 sm:px-10 py-4 rounded-full hover:scale-105 hover:shadow-2xl transition-all text-sm sm:text-base cursor-pointer">
            <svg class="w-5 h-5" fill="currentColor"><use href="#icon-whatsapp"/></svg>
            Mulai Konsultasi Gratis
        </button>
    </div>
</section>

{{-- ===== FAQs (Paling bawah di atas Footer) ===== --}}
@if(isset($faqs) && $faqs->count())
<section class="py-20 lg:py-24 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#061009] border-t border-gray-200 dark:border-white/5">
    <div class="container mx-auto px-4 lg:px-8 max-w-4xl">
        <div class="text-center mb-12">
            <span class="inline-block text-black dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-3">Tanya Jawab</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-black dark:text-white leading-tight">
                Pertanyaan Umum Seputar Layanan HVM Digital
            </h2>
        </div>

        <div class="space-y-4">
            @foreach($faqs as $faq)
            <div x-data="{ open: false }"
                 class="bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-white/5 rounded-2xl overflow-hidden transition-all duration-300"
                 :class="open ? 'shadow-md border-gray-400 dark:border-[#9acb03]/30' : 'hover:border-gray-300 dark:hover:border-white/10'">
                <button @click="open = !open" class="w-full px-6 py-5 flex items-center justify-between gap-4 text-left focus:outline-none">
                    <span class="font-bold text-black dark:text-white text-base md:text-lg pr-4">{{ $faq->question }}</span>
                    <span class="w-8 h-8 shrink-0 flex items-center justify-center rounded-full bg-gray-100 dark:bg-white/5 text-black dark:text-[#9acb03] transition-transform duration-300" :class="open ? 'rotate-180' : ''">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </span>
                </button>
                <div x-show="open" x-collapse>
                    <div class="px-6 pb-6 text-black/80 dark:text-white/60 font-light leading-relaxed max-w-none text-sm md:text-base prose-hvm">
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
