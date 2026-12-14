{{-- Why Website Showcase (Menggantikan "Kenapa Bisnis Anda Wajib Memiliki Website?" & "Jasa Pembuatan Website di [Kota]") --}}
@php
    $ctaPhotoRaw = setting('cta_section_image');
    $ctaPhotoUrl = $ctaPhotoRaw ? get_image_url($ctaPhotoRaw) : asset('images/free-discussion.webp');
    $headlineLocation = !empty($cityName) ? " di {$cityName}" : '';
    $phoneRaw = setting('whatsapp_display', '+62851-7998-2373');
    $phoneHref = 'tel:' . preg_replace('/[^0-9+]/', '', (string) $phoneRaw);
    $waHref = wa_link('Halo HVM Digital, saya butuh bantuan memilih paket website' . (!empty($cityName) ? " di {$cityName}" : ''));
@endphp

<section class="py-16 md:py-24 bg-white dark:bg-[#0a1510] border-t border-gray-200 dark:border-white/5 relative overflow-hidden">
    <div class="hidden dark:block absolute top-0 right-0 w-[420px] h-[420px] rounded-full blur-3xl opacity-10 pointer-events-none"
         style="background: radial-gradient(circle, #9acb03 0%, transparent 70%);"></div>

    <div class="container mx-auto px-4 lg:px-8 max-w-6xl relative z-10">
        {{-- Top 2-Column Split: Photo Collage Left + Content & Quick Support Card Right --}}
        <div class="flex flex-col lg:flex-row items-center justify-between gap-12 lg:gap-12 mb-12 md:mb-16">
            {{-- Left Visual Collage --}}
            <div class="w-full lg:w-[48%] max-w-[490px] mx-auto lg:mx-0">
                <div class="relative pt-4 pb-6 pl-10 sm:pl-14 pr-2 sm:pr-4">
                    {{-- Tilted Emerald Gradient Backdrop Card --}}
                    <div class="relative ml-auto w-full max-w-[360px] rounded-[28px] bg-gradient-to-br from-[#009b4b] via-[#1aa843] to-[#7de71e] dark:from-[#053d33] dark:via-[#075749] dark:to-[#0a6d58] border border-white/30 dark:border-[#9acb03]/30 shadow-[0_24px_55px_-12px_rgba(0,155,75,0.38)] dark:shadow-[0_24px_55px_-12px_rgba(0,0,0,0.65)] -rotate-2 pt-5 px-4 pb-10 flex items-end justify-center min-h-[250px] sm:min-h-[290px]">
                        {{-- Subtle internal grid lines --}}
                        <div class="absolute inset-0 rounded-[28px] opacity-10 pointer-events-none"
                             style="background-image:radial-gradient(#ffffff 1px,transparent 1px);background-size:18px 18px;"></div>

                        {{-- Consultant Photo from Foto CTA Section (#MeroketWithHVM) --}}
                        <img src="{{ $ctaPhotoUrl }}"
                             alt="Konsultan Website HVM Digital{{ $headlineLocation }}"
                             width="320" height="300"
                             loading="lazy" decoding="async"
                             class="relative z-10 w-auto max-h-[235px] sm:max-h-[275px] object-contain object-bottom rotate-2 drop-shadow-[0_18px_28px_rgba(0,0,0,0.28)] select-none"
                             onerror="this.src='{{ asset('images/free-discussion.webp') }}'">
                    </div>

                    {{-- 3 Stacked Hexagon Badges (Left Edge, Styled in HVM Theme) --}}
                    <div class="absolute left-0 top-3 sm:top-4 z-20 flex flex-col gap-2 sm:gap-2.5 items-center pointer-events-none select-none">
                        {{-- Hex 1: 300+ Klien --}}
                        <div class="relative w-[96px] h-[104px] sm:w-[114px] sm:h-[124px] flex items-center justify-center drop-shadow-[0_12px_22px_rgba(0,122,59,0.22)]">
                            <svg viewBox="0 0 110 120" class="absolute inset-0 w-full h-full">
                                <polygon points="55,4 104,31 104,89 55,116 6,89 6,31" fill="#ffffff" stroke="#009b4b" stroke-width="4" class="dark:fill-[#0d1f15] dark:stroke-[#9acb03]"/>
                            </svg>
                            <div class="relative z-10 text-center leading-tight px-2">
                                <span class="block text-[8.5px] sm:text-[9.5px] font-semibold text-black/65 dark:text-white/70">Lebih dari</span>
                                <span class="block text-xl sm:text-2xl font-black text-[#007a3b] dark:text-[#9acb03] tracking-tight my-0.5">300+</span>
                                <span class="block text-[8.5px] sm:text-[9.5px] font-bold text-black/80 dark:text-white/90">Klien Terbantu</span>
                            </div>
                        </div>

                        {{-- Hex 2: Gratis SSL & SEO --}}
                        <div class="relative w-[84px] h-[92px] sm:w-[98px] sm:h-[106px] ml-4 sm:ml-6 flex items-center justify-center drop-shadow-[0_10px_20px_rgba(0,122,59,0.2)]">
                            <svg viewBox="0 0 110 120" class="absolute inset-0 w-full h-full">
                                <defs>
                                    <linearGradient id="hexLimeGrad1" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0%" stop-color="#9acb03"/>
                                        <stop offset="100%" stop-color="#7de71e"/>
                                    </linearGradient>
                                </defs>
                                <polygon points="55,4 104,31 104,89 55,116 6,89 6,31" fill="url(#hexLimeGrad1)" stroke="#ffffff" stroke-width="3.5" class="dark:stroke-[#053d33]"/>
                            </svg>
                            <div class="relative z-10 text-center leading-tight px-2">
                                <span class="block text-[8.5px] sm:text-[9.5px] font-semibold text-[#053d33]">Gratis</span>
                                <span class="block text-base sm:text-lg font-black text-[#053d33] my-0.5">SSL</span>
                                <span class="block text-[8px] sm:text-[9px] font-bold text-[#053d33]/90">&amp; Struktur SEO</span>
                            </div>
                        </div>

                        {{-- Hex 3: Desain Responsive --}}
                        <div class="relative w-[78px] h-[85px] sm:w-[90px] sm:h-[98px] flex items-center justify-center drop-shadow-[0_10px_18px_rgba(0,122,59,0.2)]">
                            <svg viewBox="0 0 110 120" class="absolute inset-0 w-full h-full">
                                <polygon points="55,4 104,31 104,89 55,116 6,89 6,31" fill="#053d33" stroke="#9acb03" stroke-width="3.5"/>
                            </svg>
                            <div class="relative z-10 text-center leading-tight px-2">
                                <span class="block text-[10px] sm:text-[11px] font-extrabold text-[#9acb03]">Desain</span>
                                <span class="block text-[8.5px] sm:text-[9.5px] font-semibold text-white">Responsive</span>
                            </div>
                        </div>
                    </div>

                    {{-- Floating Bottom Testimonial Quote Pill --}}
                    <div class="relative z-30 -mt-5 ml-auto max-w-[330px] sm:max-w-[355px] mr-1 sm:mr-3">
                        <div class="bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/35 rounded-full px-3.5 sm:px-4 py-2 sm:py-2.5 shadow-[0_14px_35px_rgba(0,0,0,0.14)] flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-full bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.999v10h-9.999z"/></svg>
                            </span>
                            <span class="text-[11px] sm:text-xs font-bold text-black dark:text-white truncate">
                                Ternyata Bagus Banget Websitenya
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Copy + Quick Help Box --}}
            <div class="w-full lg:w-[52%]">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 text-[#007a3b] border border-emerald-200 dark:bg-[#9acb03]/15 dark:text-[#9acb03] dark:border-[#9acb03]/30 text-xs font-semibold mb-4">
                    <span class="w-2 h-2 rounded-full bg-[#009b4b] dark:bg-[#9acb03]"></span>
                    Mengapa Penting Punya Website
                </span>

                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-black dark:text-white leading-tight mb-5">
                    Kenapa Pembisnis{{ $headlineLocation }} <span class="text-[#009b4b] dark:text-[#9acb03]">Harus Punya Website?</span>
                </h2>

                <div class="space-y-4 text-black/80 dark:text-white/75 text-sm sm:text-base font-light leading-relaxed mb-6">
                    <p>
                        Sebelum menghubungi vendor atau supplier, calon pembeli B2B maupun ritel selalu mencari dan membandingkan lebih dulu lewat internet: melihat profil perusahaan, portofolio layanan, dan cara menghubunginya.
                    </p>
                    <p>
                        Kalau informasi resmi itu tidak ada, mereka tidak akan menunggu. Yang langsung mereka hubungi adalah kompetitor yang websitenya lebih mudah ditemukan dan lebih meyakinkan.
                    </p>
                </div>

                {{-- Quick Support Callout Card (Sesuai Referensi + Jalur Kontak Resmi HVM) --}}
                <div class="rounded-2xl p-4 sm:p-5 bg-gradient-to-br from-emerald-50/90 via-gray-50 to-white dark:bg-none dark:bg-[#0d1f15] border border-emerald-200/80 dark:border-[#9acb03]/25 shadow-sm">
                    <div class="flex items-start gap-3.5 mb-3.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-black dark:text-white text-sm sm:text-base mb-1">Butuh Bantuan Cepat?</h3>
                            <p class="text-black/75 dark:text-white/65 text-xs sm:text-[13px] font-light leading-relaxed">
                                Hubungi sekarang. Tim kami siap bantu pilih paket website sesuai kebutuhan bisnis Anda. Mudah dan cepat.
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5 sm:pl-[54px]">
                        <a href="{{ $phoneHref }}"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white dark:bg-[#07160f] border border-gray-200 dark:border-white/15 text-black dark:text-white text-xs font-semibold hover:border-[#009b4b] dark:hover:border-[#9acb03] transition-colors shadow-2xs">
                            <svg class="w-3.5 h-3.5 text-[#009b4b] dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>{{ $phoneRaw }}</span>
                        </a>
                        <a href="{{ $waHref }}"
                           target="_blank" rel="noopener"
                           onclick="trackWaClick('why-website-support')"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white text-xs font-semibold hover:scale-[1.02] transition-transform shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="currentColor"><use href="#icon-whatsapp"/></svg>
                            <span>WhatsApp Official</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom 3 Feature Cards (Mobile Swipeable, Desktop 3 Columns) --}}
        @php
            $webValueCards = [
                [
                    'id'    => 'office-24h',
                    'title' => 'Kantor Online yang Buka 24 Jam',
                    'desc'  => 'Calon pembeli bisa melihat profil, produk, dan cara menghubungi Anda kapan saja, termasuk di luar jam kerja.',
                ],
                [
                    'id'    => 'trust-b2b',
                    'title' => 'Lebih Dipercaya Pembeli B2B',
                    'desc'  => 'Website dengan domain resmi membuat bisnis terlihat kredibel dan serius saat calon pembeli membandingkan pilihan.',
                ],
                [
                    'id'    => 'seo-google',
                    'title' => 'Mudah Ditemukan di Google',
                    'desc'  => 'Struktur SEO Friendly membantu produk dan layanan Anda muncul saat calon pembeli mencarinya lewat Google.',
                ],
            ];
        @endphp

        <p class="text-[11px] text-black/55 dark:text-white/45 mb-3 md:hidden">Geser keunggulan website ke samping&nbsp;&rarr;</p>
        <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-3 md:gap-6 md:overflow-visible">
            @foreach($webValueCards as $card)
            <div class="group w-[82vw] max-w-[330px] shrink-0 snap-start md:w-auto md:max-w-none bg-gradient-to-b from-gray-50 to-white dark:bg-none dark:bg-[#0d1f15] rounded-2xl p-6 sm:p-7 border border-gray-200 dark:border-[#9acb03]/15 hover:border-[#009b4b]/50 dark:hover:border-[#9acb03]/45 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 text-center flex flex-col items-center">
                <div class="w-16 h-16 mb-4 flex items-center justify-center group-hover:scale-105 transition-transform">
                    @if($card['id'] === 'office-24h')
                    <svg viewBox="0 0 64 64" fill="none" class="w-14 h-14">
                        <rect x="8" y="13" width="38" height="30" rx="5" fill="#ffffff" stroke="#0f172a" stroke-width="2"/>
                        <line x1="8" y1="22" x2="46" y2="22" stroke="#0f172a" stroke-width="2"/>
                        <circle cx="14" cy="17.5" r="1.5" fill="#009b4b"/>
                        <circle cx="19" cy="17.5" r="1.5" fill="#7de71e"/>
                        <rect x="14" y="28" width="18" height="4" rx="2" fill="#009b4b" fill-opacity=".35"/>
                        <rect x="14" y="35" width="14" height="3.5" rx="1.75" fill="#94a3b8" fill-opacity=".45"/>
                        <circle cx="45" cy="41" r="10.5" fill="#7de71e" stroke="#0f172a" stroke-width="2"/>
                        <path d="M45 36V41.5L49 44" stroke="#053d33" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    @elseif($card['id'] === 'trust-b2b')
                    <svg viewBox="0 0 64 64" fill="none" class="w-14 h-14">
                        <rect x="14" y="10" width="32" height="42" rx="6" fill="#ffffff" stroke="#0f172a" stroke-width="2"/>
                        <circle cx="24" cy="21" r="4" fill="#009b4b"/>
                        <line x1="20" y1="31" x2="39" y2="31" stroke="#94a3b8" stroke-width="2.2" stroke-linecap="round"/>
                        <line x1="20" y1="37" x2="34" y2="37" stroke="#cbd5e1" stroke-width="2.2" stroke-linecap="round"/>
                        <path d="M44 31L53 35V42C53 47.5 49 51.5 44 53C39 51.5 35 47.5 35 42V35L44 31Z" fill="#7de71e" stroke="#0f172a" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M40.5 42L43 44.5L48 39.5" stroke="#053d33" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    @else
                    <svg viewBox="0 0 64 64" fill="none" class="w-14 h-14">
                        <rect x="8" y="13" width="42" height="30" rx="5" fill="#ecfdf5" stroke="#0f172a" stroke-width="2"/>
                        <line x1="8" y1="22" x2="50" y2="22" stroke="#0f172a" stroke-width="2"/>
                        <polyline points="14,36 22,30 28,33 36,26" stroke="#009b4b" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="49" cy="14" r="4" fill="#7de71e" stroke="#0f172a" stroke-width="1.6"/>
                        <circle cx="42" cy="40" r="8" fill="#ffffff" stroke="#009b4b" stroke-width="2.4"/>
                        <line x1="48" y1="46" x2="56" y2="54" stroke="#0f172a" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                    @endif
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
