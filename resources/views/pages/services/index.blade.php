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

{{-- ===== LAYANAN TERKATEGORISASI (Interactive UI Cards + Search + Quick Preview Modal) ===== --}}
@php
    $cleanText = fn($v) => str_replace([' — ', '—'], [' - ', '-'], (string) $v);
    $servicePreviewPayloads = [];
    foreach ($groupedServices as $gKey => $gVal) {
        foreach ($gVal['items'] as $itemSvc) {
            $delivs = is_array($itemSvc->deliverables) ? $itemSvc->deliverables : [];
            if (empty($delivs)) {
                $delivs = [
                    'Audit kebutuhan dan pemetaan strategi sesuai target bisnis',
                    'Eksekusi profesional dengan standar kualitas industri terkini',
                    'Pelaporan progres transparan dan evaluasi KPI berkala',
                ];
            }
            $servicePreviewPayloads[] = [
                'id'       => $itemSvc->id,
                'slug'     => $itemSvc->slug,
                'name'     => $cleanText($itemSvc->name),
                'category' => $gVal['title'],
                'catKey'   => $gKey,
                'desc'     => $cleanText($itemSvc->short_description),
                'price'    => $itemSvc->price_start ? 'Mulai Rp ' . number_format($itemSvc->price_start, 0, ',', '.') : null,
                'features' => array_map($cleanText, array_slice($delivs, 0, 4)),
                'url'      => route('services.show', $itemSvc),
                'waMsg'    => 'Halo HVM Digital, saya ingin konsultasi layanan ' . $cleanText($itemSvc->name),
            ];
        }
    }
@endphp
<section class="py-14 md:py-20 bg-gradient-to-b from-gray-100 via-white to-gray-50 dark:bg-none dark:bg-[#061009]"
         x-data="{
            activeTab: 'all',
            searchQuery: '',
            selectedService: null,
            previews: @js($servicePreviewPayloads),
            matches(name, desc) {
                const q = this.searchQuery.trim().toLowerCase();
                if (!q) return true;
                return name.toLowerCase().includes(q) || desc.toLowerCase().includes(q);
            },
            openPreview(slug) {
                this.selectedService = this.previews.find(p => p.slug === slug) || null;
                if (this.selectedService) document.body.style.overflow = 'hidden';
            },
            closePreview() {
                this.selectedService = null;
                document.body.style.overflow = '';
            }
         }"
         x-init="
            const hash = window.location.hash.replace('#', '');
            if (['digital-marketing', 'ai-otomasi', 'core-website-seo'].includes(hash)) { activeTab = hash; }
         "
         @keydown.escape.window="closePreview()">
    <div class="container mx-auto px-4 lg:px-8 max-w-7xl">

        {{-- Interactive Search & Category Filter Bar --}}
        <div class="mb-10 md:mb-12 space-y-5">
            <div class="max-w-lg mx-auto relative">
                <input type="text"
                       x-model="searchQuery"
                       placeholder="Cari layanan: Google Ads, SEO, TikTok, AI Chatbot, Website..."
                       aria-label="Cari layanan HVM Digital"
                       class="w-full bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-white/15 text-black dark:text-white placeholder-black/45 dark:placeholder-white/40 text-sm pl-11 pr-10 py-3.5 rounded-full focus:outline-none focus:border-[#009b4b] dark:focus:border-[#9acb03] shadow-xs transition-all">
                <svg class="w-4.5 h-4.5 text-black/45 dark:text-white/40 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <button type="button"
                        x-cloak
                        x-show="searchQuery.length > 0"
                        @click="searchQuery = ''"
                        aria-label="Hapus pencarian"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-gray-100 dark:bg-white/10 text-black/70 dark:text-white/70 flex items-center justify-center hover:bg-gray-200 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-2.5">
                <button type="button"
                        @click="activeTab = 'all'"
                        :class="activeTab === 'all'
                            ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white border-transparent shadow-lg'
                            : 'bg-white dark:bg-[#0d1f15] text-black dark:text-white/80 border-gray-200 dark:border-white/10 hover:border-gray-400 dark:hover:border-[#9acb03]/40'"
                        class="inline-flex items-center gap-2 px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-semibold border transition-all duration-300 cursor-pointer">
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
                            class="inline-flex items-center gap-2 px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-semibold border transition-all duration-300 cursor-pointer">
                        <span>{{ $cleanText($group['title']) }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold"
                              :class="activeTab === '{{ $catKey }}' ? 'bg-white/25 text-white' : 'bg-gray-100 dark:bg-white/10 text-black dark:text-[#9acb03]'">
                            {{ $group['items']->count() }}
                        </span>
                    </button>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- Category Groups --}}
        <div class="space-y-14 md:space-y-18">
            @foreach($groupedServices as $catKey => $group)
                @if($group['items']->count() > 0)
                <div id="{{ $catKey }}"
                     x-show="activeTab === 'all' || activeTab === '{{ $catKey }}'"
                     x-transition:enter="transition ease-out duration-250"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0">

                    {{-- Category Header Banner --}}
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-5 mb-7 border-b border-gray-200 dark:border-white/10">
                        <div class="max-w-2xl">
                            <span class="inline-block text-xs font-semibold tracking-widest uppercase text-black dark:text-[#9acb03] mb-1.5">
                                {{ $cleanText($group['eyebrow']) }}
                            </span>
                            <h2 class="text-2xl sm:text-3xl font-bold text-black dark:text-white tracking-tight">
                                {{ $cleanText($group['title']) }}
                            </h2>
                            <p class="text-black/75 dark:text-white/65 text-sm font-light leading-relaxed mt-1.5">
                                {{ $cleanText($group['description']) }}
                            </p>
                        </div>
                        <div class="shrink-0 flex items-center gap-3">
                            <p class="text-[11px] text-black/55 dark:text-white/45 md:hidden">Geser kartu untuk lihat bentuk UI&nbsp;&rarr;</p>
                            <span class="hidden md:inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gray-100 dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/25 text-xs font-semibold text-black dark:text-[#9acb03]">
                                {{ $group['items']->count() }} Layanan Tersedia
                            </span>
                        </div>
                    </div>

                    {{-- Responsive Cards: Mobile Swipe Carousel when All / Grid when Filtered --}}
                    <div :class="(activeTab === 'all' && searchQuery.trim() === '')
                            ? 'flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-6 lg:gap-7 md:overflow-visible'
                            : 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7'"
                         class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-6 lg:gap-7 md:overflow-visible">
                        @foreach($group['items'] as $svc)
                        <article x-show="matches(@js($cleanText($svc->name)), @js($cleanText($svc->short_description)))"
                                 :class="(activeTab === 'all' && searchQuery.trim() === '') ? 'w-[82vw] max-w-[330px] shrink-0 snap-start md:w-auto md:max-w-none' : 'w-full'"
                                 class="group w-[82vw] max-w-[330px] shrink-0 snap-start md:w-auto md:max-w-none flex flex-col">

                            <a href="{{ route('services.show', $svc) }}" class="block focus:outline-none">
                                @include('pages.partials.service-ui-card', ['service' => $svc])
                            </a>

                            <div class="pt-4 flex-1 flex flex-col">
                                <h3 class="font-bold text-black dark:text-white text-base sm:text-lg leading-snug mb-1.5 group-hover:text-[#009b4b] dark:group-hover:text-[#9acb03] transition-colors">
                                    <a href="{{ route('services.show', $svc) }}">{{ $cleanText($svc->name) }}</a>
                                </h3>
                                <p class="text-black/75 dark:text-gray-400 text-xs sm:text-[13px] font-light leading-relaxed mb-3.5 line-clamp-2">
                                    {{ $cleanText($svc->short_description) }}
                                </p>

                                <div class="mt-auto flex items-center justify-between gap-2 pt-1">
                                    <a href="{{ route('services.show', $svc) }}"
                                       class="inline-flex items-center gap-1.5 text-[#007a3b] dark:text-[#9acb03] text-xs font-semibold">
                                        <span>Pelajari lebih lanjut</span>
                                        <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                    <button type="button"
                                            @click="openPreview('{{ $svc->slug }}')"
                                            class="text-[11px] font-semibold px-3 py-1 rounded-full bg-gray-100 hover:bg-[#009b4b]/10 text-black/75 hover:text-[#007a3b] dark:bg-white/5 dark:text-white/75 dark:hover:text-[#9acb03] border border-gray-200 dark:border-white/10 transition-colors cursor-pointer">
                                        Intip Cakupan
                                    </button>
                                </div>
                            </div>
                        </article>
                        @endforeach
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Interactive Quick-Preview Service Modal --}}
    <div x-cloak
         x-show="selectedService !== null"
         style="display: none;"
         x-transition.opacity.duration.200ms
         class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/65 backdrop-blur-sm"
         @click.self="closePreview()">
        <div class="w-full max-w-lg rounded-3xl bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/25 shadow-2xl overflow-hidden max-h-[88vh] flex flex-col">
            <div class="p-5 sm:p-6 border-b border-gray-100 dark:border-white/10 flex items-start justify-between gap-4">
                <div>
                    <span class="inline-block text-[10px] font-bold uppercase tracking-widest text-[#007a3b] dark:text-[#9acb03] mb-1" x-text="selectedService?.category"></span>
                    <h3 class="text-lg sm:text-xl font-bold text-black dark:text-white leading-snug" x-text="selectedService?.name"></h3>
                </div>
                <button type="button"
                        @click="closePreview()"
                        aria-label="Tutup detail layanan"
                        class="w-8 h-8 rounded-full bg-gray-100 dark:bg-white/10 text-black dark:text-white flex items-center justify-center shrink-0 hover:bg-gray-200 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-5 sm:p-6 space-y-4 overflow-y-auto">
                <p class="text-xs sm:text-sm text-black/80 dark:text-gray-300 font-light leading-relaxed" x-text="selectedService?.desc"></p>

                <template x-if="selectedService?.price">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-emerald-50 dark:bg-[#9acb03]/10 border border-emerald-200 dark:border-[#9acb03]/25 text-xs font-semibold text-[#007a3b] dark:text-[#9acb03]">
                        <span>Estimasi Investasi:</span>
                        <span x-text="selectedService?.price"></span>
                    </div>
                </template>

                <div class="space-y-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-black/60 dark:text-white/55">Cakupan Pekerjaan Utama</p>
                    <ul class="space-y-2">
                        <template x-for="(feat, fIdx) in (selectedService?.features || [])" :key="fIdx">
                            <li class="flex items-start gap-2.5 text-xs sm:text-sm text-black/85 dark:text-gray-200 font-light">
                                <span class="w-5 h-5 rounded-full bg-emerald-50 dark:bg-[#9acb03]/15 text-[#009b4b] dark:text-[#9acb03] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span x-text="feat"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
            <div class="p-4 sm:p-5 bg-gray-50 dark:bg-black/25 border-t border-gray-100 dark:border-white/10 flex flex-col sm:flex-row gap-2.5">
                <a :href="selectedService?.url || '#'"
                   class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-gray-300 dark:border-white/15 bg-white dark:bg-white/5 text-black dark:text-white text-xs sm:text-sm font-semibold hover:bg-gray-100 transition-colors">
                    <span>Halaman Detail</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <button type="button"
                        :data-wa-url="'https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp', '6285179982373')) }}?text=' + encodeURIComponent(selectedService?.waMsg || 'Halo HVM Digital, saya ingin konsultasi layanan')"
                        @click="closePreview()"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white text-xs sm:text-sm font-semibold shadow-md hover:opacity-95 transition-opacity cursor-pointer">
                    <svg class="w-4 h-4" fill="currentColor"><use href="#icon-whatsapp"/></svg>
                    <span>Konsultasi Gratis</span>
                </button>
            </div>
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
