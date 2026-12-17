{{-- Why Website Showcase - Simple, Elegant & Corporate Style --}}
@php
    $ctaPhotoRaw = setting('cta_section_image');
    $ctaPhotoUrl = $ctaPhotoRaw ? get_image_url($ctaPhotoRaw) : asset('images/free-discussion.webp');
    $headlineLocation = !empty($cityName) ? " di {$cityName}" : '';
    $phoneRaw = setting('whatsapp_display', '+62851-7998-2373');
    $phoneHref = 'tel:' . preg_replace('/[^0-9+]/', '', (string) $phoneRaw);
    $waHref = wa_link('Halo HVM Digital, saya ingin konsultasi paket website' . (!empty($cityName) ? " di {$cityName}" : ''));
@endphp

<section class="py-16 md:py-24 bg-white dark:bg-[#0a1510] border-t border-gray-200 dark:border-white/5 relative overflow-hidden">
    <div class="hidden dark:block absolute top-0 right-0 w-[420px] h-[420px] rounded-full blur-3xl opacity-10 pointer-events-none"
         style="background: radial-gradient(circle, #9acb03 0%, transparent 70%);"></div>

    <div class="container mx-auto px-4 lg:px-8 max-w-6xl relative z-10">
        {{-- Top 2-Column Split: Clean Corporate Visual Left + Executive Copy Right --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center mb-12 md:mb-16">
            {{-- Left Corporate Frame with Foto CTA Section --}}
            <div class="lg:col-span-5">
                <div class="rounded-3xl bg-gradient-to-b from-gray-50 to-gray-100/80 dark:from-[#0d1f15] dark:to-[#08160e] border border-gray-200/90 dark:border-[#9acb03]/20 p-6 sm:p-7 shadow-sm">
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-wider text-[#007a3b] dark:text-[#9acb03]">
                            <span class="w-2 h-2 rounded-full bg-[#009b4b] dark:bg-[#9acb03]"></span>
                            Tim Konsultan HVM Digital
                        </span>
                        <span class="text-[11px] font-medium text-black/55 dark:text-white/50">Resmi &amp; Berpengalaman</span>
                    </div>

                    <div class="rounded-2xl bg-gradient-to-br from-[#009b4b]/10 via-white to-[#7de71e]/10 dark:from-[#075749]/35 dark:via-[#0a1f12] dark:to-[#053d33]/50 border border-emerald-200/60 dark:border-[#9acb03]/15 pt-4 px-4 flex items-end justify-center overflow-hidden">
                        <img src="{{ $ctaPhotoUrl }}"
                             alt="Konsultan Website HVM Digital{{ $headlineLocation }}"
                             width="340" height="280"
                             loading="lazy" decoding="async"
                             class="w-auto max-h-[240px] sm:max-h-[270px] object-contain object-bottom drop-shadow-md"
                             onerror="this.src='{{ asset('images/free-discussion.webp') }}'">
                    </div>

                    {{-- Clean 3-Metric Corporate Divider Footer --}}
                    <div class="mt-5 pt-5 border-t border-gray-200/80 dark:border-white/10 grid grid-cols-3 gap-2 text-center">
                        <div>
                            <div class="text-base sm:text-lg font-extrabold text-black dark:text-white leading-tight">300+</div>
                            <div class="text-[11px] text-black/60 dark:text-white/55 font-light mt-0.5">Klien Terbantu</div>
                        </div>
                        <div class="border-x border-gray-200/80 dark:border-white/10 px-1">
                            <div class="text-base sm:text-lg font-extrabold text-[#007a3b] dark:text-[#9acb03] leading-tight">Gratis</div>
                            <div class="text-[11px] text-black/60 dark:text-white/55 font-light mt-0.5">SSL &amp; SEO Dasar</div>
                        </div>
                        <div>
                            <div class="text-base sm:text-lg font-extrabold text-black dark:text-white leading-tight">100%</div>
                            <div class="text-[11px] text-black/60 dark:text-white/55 font-light mt-0.5">Responsive</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Executive Copy + Quick Consultation Bar --}}
            <div class="lg:col-span-7">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-black dark:text-white leading-tight mb-5">
                    Kenapa Pembisnis{{ $headlineLocation }} <span class="text-[#009b4b] dark:text-[#9acb03]">Membutuhkan Website Resmi?</span>
                </h2>

                <div class="space-y-4 text-black/80 dark:text-white/75 text-sm sm:text-base font-light leading-relaxed mb-7">
                    <p>
                        Sebelum menghubungi vendor atau supplier, calon pembeli B2B maupun ritel selalu melakukan riset lewat Google terlebih dahulu: memeriksa profil perusahaan, layanan, portofolio proyek, dan kejelasan kontak resmi.
                    </p>
                    <p>
                        Tanpa website yang rapi dan mudah ditemukan, calon pelanggan potensial tidak akan menunggu dan cenderung langsung memilih kompetitor yang tampil lebih kredibel.
                    </p>
                </div>

                {{-- Minimal Corporate Support Bar --}}
                <div class="rounded-2xl p-5 bg-gray-50 dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/20 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-black dark:text-white text-sm sm:text-base mb-0.5">Butuh Rekomendasi Paket Website?</h3>
                        <p class="text-black/70 dark:text-white/60 text-xs font-light">
                            Konsultasikan target bisnis Anda secara gratis bersama tim kami.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                        <a href="{{ $phoneHref }}"
                           class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-white dark:bg-[#07160f] border border-gray-200 dark:border-white/15 text-black dark:text-white text-xs font-semibold hover:border-[#009b4b] dark:hover:border-[#9acb03] transition-colors">
                            <svg class="w-3.5 h-3.5 text-[#009b4b] dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>{{ $phoneRaw }}</span>
                        </a>
                        <button type="button"
                           data-wa-url="{{ $waHref }}"
                           onclick="trackWaClick('why-website-support')"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white text-xs font-semibold hover:opacity-95 transition-opacity shadow-sm cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="currentColor"><use href="#icon-whatsapp"/></svg>
                            <span>WhatsApp Official</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom 3 Corporate Value Pillars (Clean, Simple & Mobile Swipeable) --}}
        @php
            $webValueCards = [
                [
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                    'title' => 'Kantor Online Aktif 24 Jam',
                    'desc'  => 'Calon pembeli dapat melihat profil perusahaan, layanan, serta formulir penawaran kapan saja di luar jam kerja.',
                ],
                [
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
                    'title' => 'Kredibilitas Pembeli & B2B',
                    'desc'  => 'Website dengan domain resmi memperkuat kepercayaan mitra bisnis saat membandingkan vendor atau evaluasi tender.',
                ],
                [
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>',
                    'title' => 'Mudah Ditemukan di Google',
                    'desc'  => 'Arsitektur SEO-ready membantu produk dan jasa bisnis Anda muncul ketika calon pembeli mencarinya di Google.',
                ],
            ];
        @endphp

        <p class="text-[11px] text-black/55 dark:text-white/45 mb-3 md:hidden">Geser keunggulan website ke samping&nbsp;&rarr;</p>
        <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-3 md:gap-6 md:overflow-visible">
            @foreach($webValueCards as $card)
            <div class="group w-[82vw] max-w-[330px] shrink-0 snap-start md:w-auto md:max-w-none bg-gradient-to-b from-gray-50 to-white dark:bg-none dark:bg-[#0d1f15] rounded-2xl p-6 sm:p-7 border border-gray-200 dark:border-[#9acb03]/15 hover:border-[#009b4b]/45 dark:hover:border-[#9acb03]/45 shadow-xs hover:shadow-lg transition-all duration-300">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white flex items-center justify-center mb-5 shadow-sm group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $card['icon'] !!}</svg>
                </div>
                <h3 class="font-bold text-black dark:text-white text-base mb-2 leading-snug">
                    {{ $card['title'] }}
                </h3>
                <p class="text-black/75 dark:text-gray-400 text-xs sm:text-sm font-light leading-relaxed">
                    {{ $card['desc'] }}
                </p>
            </div>
            @endforeach
        </div>
    </div>
</section>
