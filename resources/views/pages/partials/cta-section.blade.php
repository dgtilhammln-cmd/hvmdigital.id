{{-- === CTA SECTION === --}}
@php
$ctaImage = setting('cta_section_image');
$waOffice = 'https://wa.me/'.setting('whatsapp','6285179982373').'?text='.urlencode('Halo HVM Digital, saya ingin konsultasi gratis untuk project website bisnis saya');
@endphp
<section class="py-16 md:py-20 bg-white dark:bg-[#0a1510]">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="relative rounded-3xl overflow-hidden shadow-2xl max-w-6xl mx-auto bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
            
            {{-- Subtle glow background --}}
            <div class="absolute top-0 right-1/4 w-72 h-72 rounded-full opacity-20 blur-3xl pointer-events-none" style="background:radial-gradient(circle,#ffffff,transparent);"></div>
            <div class="absolute inset-0 opacity-[0.05] pointer-events-none" style="background-image: linear-gradient(rgba(255,255,255,0.5) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.5) 1px, transparent 1px); background-size: 24px 24px;"></div>

            <div class="flex flex-col lg:flex-row items-center justify-between gap-8 p-8 md:p-10 relative z-10">
                
                {{-- Left: Admin-uploadable photo / Team Visual --}}
                <div class="w-full lg:w-1/4 relative flex items-center justify-center shrink-0">
                    @if($ctaImage)
                    <img src="{{ get_image_url($ctaImage) }}"
                         alt="Tim HVM Digital Siap Membantu Bisnis Anda"
                         class="max-w-full h-auto max-h-[240px] object-contain object-center hover:scale-105 transition-transform duration-500"
                         loading="lazy">
                    @else
                    {{-- Placeholder when no image uploaded --}}
                    <div class="w-full min-h-[180px] rounded-2xl flex flex-col items-center justify-center p-6 text-center bg-white/10 border border-white/20">
                        <svg class="w-12 h-12 text-white/60 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="text-white/60 text-[11px] font-light leading-snug">Upload foto CS / Tim di Admin → Settings → Foto CTA Section</p>
                    </div>
                    @endif
                </div>

                {{-- Middle: Minimalist CTA Text --}}
                <div class="flex-1 text-center lg:text-left px-0 lg:px-4">
                    <h2 class="text-2xl md:text-3xl font-bold text-white mb-3 tracking-tight">
                        Konsultasi Gratis Sekarang
                    </h2>
                    <p class="text-sm md:text-base text-white/90 font-light leading-relaxed max-w-xl mx-auto lg:mx-0">
                        Tim HVM Digital siap mewujudkan website impian bisnis Anda. Hubungi tim representatif kami sekarang untuk sesi konsultasi gratis & penawaran terbaik!
                    </p>
                </div>

                {{-- Right: Single Office Button --}}
                <div class="flex w-full sm:w-auto shrink-0 justify-center">
                    <a href="{{ $waOffice }}" target="_blank" rel="noopener" onclick="trackWaClick('cta-office')"
                       class="wa-btn w-full sm:w-auto inline-flex items-center justify-center gap-3 font-bold px-8 py-4 rounded-xl bg-white text-black dark:text-[#075749] hover:bg-gray-100 hover:scale-105 transition-all shadow-[0_10px_25px_rgba(0,0,0,0.25)] text-base">
                        <svg class="w-6 h-6 fill-current text-black dark:text-[#075749]" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        Chat WhatsApp Office
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>
