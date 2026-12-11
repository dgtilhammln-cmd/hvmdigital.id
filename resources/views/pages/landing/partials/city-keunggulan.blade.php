{{-- Free Discussion Showcase + Portfolio CTA (Clean 3-Column Layout for All Cities) --}}
@php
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
                     alt="Free Discussion Private 30 Menit - Jasa Website {{ $cityConfig['name'] }} HVM Digital"
                     class="w-full h-full object-cover"
                     width="800" height="1000"
                     loading="lazy" decoding="async">
            </div>

            {{-- Image 2: 30 Menit Ngapain Aja --}}
            <div class="w-full min-w-0 rounded-2xl overflow-hidden shadow-xl aspect-[4/5] bg-gray-100 dark:bg-[#0d1f15]">
                <img src="{{ asset('images/30menit-card.webp') }}"
                     alt="Konsultasi Gratis 30 Menit HVM Digital - Jasa Website {{ $cityConfig['name'] }}"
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
                        Ratusan website profesional telah kami kerjakan. Konsultasi via WA dan lihat portfolio yang relevan untuk industri bisnis Anda di {{ $cityConfig['name'] }}.
                    </p>
                </div>
                <div class="space-y-3">
                    @php $waPortfolio = 'https://wa.me/'.setting('whatsapp','6285179982373').'?text='.urlencode('Halo HVM Digital, saya ingin melihat portfolio website untuk bisnis saya di '.$cityConfig['name']); @endphp
                    <a href="{{ $waPortfolio }}" target="_blank" onclick="trackWaClick('portfolio-cta')"
                       class="wa-btn flex items-center justify-center gap-2.5 bg-white text-black dark:text-[#075749] font-semibold text-sm px-5 py-3.5 rounded-full hover:scale-[1.02] hover:shadow-xl transition-all duration-200">
                        <svg class="w-4 h-4 shrink-0 text-black dark:text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        Cek Portfolio via WhatsApp
                    </a>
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
