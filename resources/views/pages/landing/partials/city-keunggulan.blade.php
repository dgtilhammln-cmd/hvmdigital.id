{{-- Free Discussion Showcase + Portfolio CTA (Clean 3-Column Layout for All Cities) --}}
@php
    $isSeoKeunggulan = ($serviceType ?? 'website') === 'seo';
    $svcLabelKeunggulan = $isSeoKeunggulan ? 'Jasa SEO' : 'Jasa Website';
    $heroSlide = \App\Models\HeroSlide::where('is_active', true)->orderBy('order')->first();
    $clientAvatars = [
        ($heroSlide && $heroSlide->avatar_1) ? get_image_url($heroSlide->avatar_1) : 'https://i.pravatar.cc/100?img=1',
        ($heroSlide && $heroSlide->avatar_2) ? get_image_url($heroSlide->avatar_2) : 'https://i.pravatar.cc/100?img=2',
        ($heroSlide && $heroSlide->avatar_3) ? get_image_url($heroSlide->avatar_3) : 'https://i.pravatar.cc/100?img=3',
    ];
@endphp
<section class="py-14 md:py-20 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#061009]">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 items-stretch">
            {{-- Image 1: Free Discussion --}}
            <div class="w-full min-w-0 rounded-2xl overflow-hidden shadow-xl aspect-[4/5] bg-gray-100 dark:bg-[#0d1f15]">
                <img src="{{ asset('images/free-discussion.webp') }}"
                     alt="Free Discussion Private 30 Menit - {{ $svcLabelKeunggulan }} {{ $cityConfig['name'] }} HVM Digital"
                     class="w-full h-full object-cover"
                     width="800" height="1000"
                     loading="lazy" decoding="async">
            </div>

            {{-- Image 2: 30 Menit Ngapain Aja --}}
            <div class="w-full min-w-0 rounded-2xl overflow-hidden shadow-xl aspect-[4/5] bg-gray-100 dark:bg-[#0d1f15]">
                <img src="{{ asset('images/30menit-card.webp') }}"
                     alt="Konsultasi Gratis 30 Menit HVM Digital - {{ $svcLabelKeunggulan }} {{ $cityConfig['name'] }}"
                     class="w-full h-full object-cover"
                     width="800" height="1000"
                     loading="lazy" decoding="async">
            </div>

            {{-- CTA Card --}}
            <div class="w-full min-w-0 rounded-2xl p-6 lg:p-7 flex flex-col justify-between bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] shadow-xl">
                <div class="mb-5">
                    <span class="inline-block text-white/90 text-xs font-semibold tracking-widest uppercase mb-2.5">Siap Mulai?</span>
                    <h3 class="text-xl lg:text-2xl font-bold text-white leading-snug mb-3">
                        Lihat Portfolio Kami<br>untuk Bisnis {{ $cityConfig['name'] }}
                    </h3>
                    <p class="text-white/90 font-light text-sm leading-relaxed">
                        @if($isSeoKeunggulan)
                            Berbagai proyek optimasi SEO dan pengembangan website telah kami kerjakan. Konsultasi via WA dan lihat hasil nyata yang relevan untuk industri bisnis Anda di {{ $cityConfig['name'] }}.
                        @else
                            Ratusan website profesional telah kami kerjakan. Konsultasi via WA dan lihat portfolio yang relevan untuk industri bisnis Anda di {{ $cityConfig['name'] }}.
                        @endif
                    </p>
                </div>
                <div class="space-y-3">
                    @php
                        $waPortfolioMsg = $isSeoKeunggulan
                            ? 'Halo HVM Digital, saya ingin melihat case study & portfolio SEO untuk bisnis saya di ' . $cityConfig['name']
                            : 'Halo HVM Digital, saya ingin melihat portfolio website untuk bisnis saya di ' . $cityConfig['name'];
                        $waPortfolio = 'https://wa.me/'.setting('whatsapp','6285179982373').'?text='.urlencode($waPortfolioMsg);
                    @endphp
                    <button type="button" data-wa-url="{{ $waPortfolio }}" onclick="trackWaClick('portfolio-cta')"
                       class="wa-btn w-full flex items-center justify-center gap-2.5 bg-white text-black dark:text-[#075749] font-semibold text-sm px-5 py-3.5 rounded-full hover:scale-[1.02] hover:shadow-xl transition-all duration-200 cursor-pointer">
                        <svg class="w-4 h-4 shrink-0 text-black dark:text-green-600" fill="currentColor"><use href="#icon-whatsapp"/></svg>
                        Cek Portfolio via WhatsApp
                    </button>
                    <a href="{{ route('portfolio') }}"
                       class="flex items-center justify-center gap-2 border-2 border-white/50 text-white font-light px-5 py-3 rounded-full hover:border-white hover:bg-white/10 transition-all text-sm">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Lihat Semua Portfolio
                    </a>
                </div>
                <div class="mt-5 pt-4 border-t border-white/20 flex items-center gap-3">
                    <div class="flex -space-x-2">
                        @foreach($clientAvatars as $avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="Klien HVM Digital" width="32" height="32" loading="lazy"
                             class="w-8 h-8 rounded-full border-2 border-white dark:border-[#0a1f12] object-cover bg-gray-200">
                        @endforeach
                    </div>
                    <p class="text-white/95 text-xs font-light">100+ bisnis bergabung</p>
                </div>
            </div>
        </div>
    </div>
</section>
