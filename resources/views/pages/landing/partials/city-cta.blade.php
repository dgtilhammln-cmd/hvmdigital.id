@php $isSeoCta = ($serviceType ?? 'website') === 'seo'; @endphp
<section class="py-20" style="background: linear-gradient(135deg, #009b4b, #7de71e);">
    <div class="container mx-auto px-4 lg:px-8 text-center">
        <span
            class="inline-block text-xs font-semibold tracking-widest uppercase text-white/80 mb-4">#MeroketWithHVM</span>
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
            Konsultasi {{ $isSeoCta ? 'Jasa SEO' : 'Jasa Website' }} Area <span>{{ $cityConfig['name'] }}</span>?
        </h2>
        <p class="text-white/85 font-light text-lg max-w-lg mx-auto mb-8">Konsultasi GRATIS sekarang! Tim HVM Digital
            siap membantu Anda berkembang.</p>
        @php
            $waCtaMsg = $isSeoCta
                ? 'Halo HVM Digital, saya ingin konsultasi jasa SEO di ' . $cityConfig['name']
                : 'Halo HVM Digital, saya ingin konsultasi jasa website di ' . $cityConfig['name'];
            $waCta = 'https://wa.me/' . setting('whatsapp', '6285179982373') . '?text=' . urlencode($waCtaMsg);
        @endphp
        <button type="button" data-wa-url="{{ $waCta }}" onclick="trackWaClick('landing-cta-bottom')"
            class="wa-btn inline-flex items-center gap-3 bg-white text-black font-semibold px-10 py-4 rounded-full text-lg hover:scale-105 hover:shadow-2xl transition-all duration-300 cursor-pointer">
            <svg class="w-6 h-6 text-[#009b4b]" fill="currentColor"><use href="#icon-whatsapp"/></svg>
            Konsultasi Gratis!
        </button>
        {{-- phone number removed per user request --}}
    </div>
</section>