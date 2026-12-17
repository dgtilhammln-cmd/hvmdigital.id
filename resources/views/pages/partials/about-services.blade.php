{{-- About Us + Services --}}

{{-- About Us section removed as requested --}}

{{-- === OUR SERVICES === --}}
<section class="pt-16 md:pt-20 pb-24 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#061009]">
    <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-12 items-stretch mb-12 pb-10 border-b border-gray-200/80 dark:border-white/10">
            {{-- Kiri: Eyebrow & Stacked Headline --}}
            <div class="lg:col-span-6 flex flex-col justify-center">
                <span class="inline-block text-xs sm:text-sm font-semibold text-black dark:text-[#9acb03] mb-2.5 tracking-wide uppercase">
                    Apa yang Kami Tawarkan
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-[2.2rem] xl:text-[2.5rem] font-bold text-black dark:text-white leading-[1.16] tracking-tight">
                    Strategi Tepat<br>
                    Hasil Nyata<br>
                    Pertumbuhan Terukur
                </h2>
            </div>

            {{-- Kanan: Value Statement + Sub-caption & Pill CTA --}}
            <div class="lg:col-span-6 flex flex-col justify-between gap-6">
                <p class="text-base sm:text-lg lg:text-[1.15rem] font-normal text-black/80 dark:text-white/90 leading-relaxed">
                    Kami memadukan desain website berkonversi tinggi, SEO, dan pemasaran berbasis data agar brand Anda tumbuh berkelanjutan.
                </p>
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <p class="text-xs font-light text-black/65 dark:text-white/50 leading-snug">
                        Bangun Brand Anda<br>
                        Bersama HVM Digital
                    </p>
                    <button type="button"
                       data-wa-url="{{ wa_link(setting('wa_message_default', 'Halo HVM Digital, saya ingin konsultasi layanan digital')) }}"
                       onclick="trackWaClick('services-header')"
                       class="group inline-flex items-center gap-3 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white font-semibold text-xs sm:text-sm pl-5 pr-2 py-2 rounded-full shadow-[0_10px_25px_rgba(0,155,75,0.3)] dark:shadow-[0_10px_25px_rgba(154,203,3,0.25)] hover:scale-105 transition-all duration-300 cursor-pointer">
                        <span>Konsultasi Gratis</span>
                        <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white text-[#009b4b] dark:text-[#075749] flex items-center justify-center shadow-sm group-hover:translate-x-0.5 transition-transform">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </span>
                    </button>
                </div>
            </div>
        </div>
        <p class="text-[11px] text-black/55 dark:text-white/45 mb-3 md:hidden">Geser layanan untuk lihat bentuk UI &amp; tap untuk detail&nbsp;&rarr;</p>
        <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-6 lg:gap-7 md:overflow-visible">
            @foreach($services as $service)
            @php
                $svcKey = strtolower($service->slug . ' ' . $service->name);
                $uiKind = 'default';
                if (str_contains($svcKey, 'website') || str_contains($svcKey, 'jasa-web')) {
                    $uiKind = 'website';
                } elseif (str_contains($svcKey, 'seo') || str_contains($svcKey, 'search engine')) {
                    $uiKind = 'seo';
                } elseif (str_contains($svcKey, 'geo') || str_contains($svcKey, 'generative')) {
                    $uiKind = 'geo';
                } elseif (str_contains($svcKey, 'aplikasi') || str_contains($svcKey, 'custom') || str_contains($svcKey, 'erp') || str_contains($svcKey, 'sistem')) {
                    $uiKind = 'app';
                } elseif (str_contains($svcKey, 'branding') || str_contains($svcKey, 'desain') || str_contains($svcKey, 'design')) {
                    $uiKind = 'branding';
                } elseif (str_contains($svcKey, 'content') || str_contains($svcKey, 'sosial') || str_contains($svcKey, 'social')) {
                    $uiKind = 'content';
                } elseif (str_contains($svcKey, 'ads') || str_contains($svcKey, 'iklan') || str_contains($svcKey, 'marketing')) {
                    $uiKind = 'ads';
                }
            @endphp
            <a href="{{ route('services.show', $service->slug) }}"
               class="group w-[82vw] max-w-[330px] shrink-0 snap-start md:w-auto md:max-w-none flex flex-col focus:outline-none">

                {{-- Deep Forest Interactive UI Stage (Matches Showcase Card Style) --}}
                <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-[#053d33] via-[#042b23] to-[#021b16] dark:from-[#0a2d21] dark:via-[#071f17] dark:to-[#04120d] border border-emerald-900/20 dark:border-[#9acb03]/20 p-3.5 sm:p-4 shadow-md group-hover:shadow-2xl group-hover:-translate-y-1 transition-all duration-300 aspect-[16/10] flex items-center justify-center">
                    <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-[#7de71e]/25 blur-xl pointer-events-none group-hover:bg-[#7de71e]/40 transition-colors"></div>
                    <div class="absolute -bottom-6 -left-6 w-20 h-20 rounded-full bg-[#009b4b]/30 blur-xl pointer-events-none"></div>

                    <span class="absolute top-2.5 right-2.5 z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-200 px-2.5 py-0.5 rounded-full bg-[#053d33]/90 border border-[#9acb03]/50 text-[#9acb03] text-[9px] font-bold tracking-wide shadow">
                        Lihat Layanan
                    </span>

                    @if($uiKind === 'website')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="6" y="6" width="234" height="150" rx="9" fill="#ffffff"/>
                        <rect x="6" y="6" width="234" height="18" rx="9" fill="#f8fafc"/>
                        <rect x="6" y="16" width="234" height="8" fill="#f8fafc"/>
                        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
                        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Website Perusahaan</text>
                        <rect x="140" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/><rect x="165" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/><rect x="190" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/>
                        <rect x="14" y="30" width="218" height="66" rx="6" fill="#e6f4ee"/>
                        <rect x="24" y="40" width="52" height="46" rx="4" fill="#075749" fill-opacity=".2"/>
                        <rect x="82" y="36" width="84" height="52" rx="4" fill="#009b4b" fill-opacity=".22"/>
                        <rect x="92" y="44" width="12" height="13" rx="2" fill="#ffffff" fill-opacity=".75"/>
                        <rect x="108" y="44" width="12" height="13" rx="2" fill="#ffffff" fill-opacity=".75"/>
                        <rect x="124" y="44" width="12" height="13" rx="2" fill="#ffffff" fill-opacity=".75"/>
                        <rect x="20" y="65" width="76" height="21" rx="5" fill="#ffffff" fill-opacity=".95"/>
                        <rect x="26" y="71" width="46" height="4" rx="2" fill="#0f172a"/>
                        <rect x="26" y="78" width="32" height="4.5" rx="2.25" fill="#009b4b"/>
                        <rect x="14" y="104" width="68" height="42" rx="5" fill="#f1f5f9"/>
                        <rect x="89" y="104" width="68" height="42" rx="5" fill="#f1f5f9"/>
                        <rect x="164" y="104" width="68" height="42" rx="5" fill="#f1f5f9"/>
                        <rect x="20" y="111" width="30" height="3.5" rx="1.75" fill="#053d33"/>
                        <rect x="95" y="111" width="28" height="3.5" rx="1.75" fill="#053d33"/>
                        <rect x="170" y="111" width="32" height="3.5" rx="1.75" fill="#053d33"/>
                        <rect x="20" y="120" width="56" height="19" rx="3" fill="#cbd5e1" fill-opacity=".5"/>
                        <rect x="95" y="120" width="56" height="19" rx="3" fill="#009b4b" fill-opacity=".2"/>
                        <rect x="170" y="120" width="56" height="19" rx="3" fill="#075749" fill-opacity=".2"/>
                        <rect x="188" y="44" width="64" height="38" rx="8" fill="#ffffff" stroke="#e2e8f0"/>
                        <circle cx="220" cy="57" r="6" fill="#ecfdf5" stroke="#009b4b" stroke-width="1.2"/>
                        <text x="220" y="72" font-size="5.5" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">SEO Ready</text>
                    </svg>

                    @elseif($uiKind === 'seo')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
                        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
                        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Google Search #1</text>
                        {{-- Search Bar --}}
                        <rect x="16" y="26" width="204" height="16" rx="8" fill="#f8fafc" stroke="#e2e8f0"/>
                        <rect x="26" y="32" width="94" height="4" rx="2" fill="#0f172a"/>
                        <circle cx="206" cy="34" r="4.5" fill="#ecfdf5" stroke="#009b4b" stroke-width="1.2"/>
                        {{-- Rank #1 Highlighted Result --}}
                        <rect x="16" y="48" width="184" height="42" rx="6" fill="#e6f4ee" stroke="#009b4b" stroke-opacity=".5"/>
                        <rect x="24" y="55" width="32" height="9" rx="4.5" fill="#009b4b"/>
                        <text x="40" y="61.5" font-size="5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">RANK #1</text>
                        <rect x="62" y="57" width="84" height="5" rx="2.5" fill="#053d33"/>
                        <rect x="24" y="69" width="144" height="3.5" rx="1.75" fill="#009b4b" fill-opacity=".35"/>
                        <rect x="24" y="76" width="112" height="3.5" rx="1.75" fill="#009b4b" fill-opacity=".25"/>
                        {{-- Rank #2 & #3 Muted Results --}}
                        <rect x="16" y="96" width="184" height="22" rx="5" fill="#f1f5f9"/>
                        <rect x="24" y="102" width="66" height="4" rx="2" fill="#94a3b8"/>
                        <rect x="24" y="110" width="112" height="3" rx="1.5" fill="#cbd5e1"/>
                        <rect x="16" y="124" width="184" height="22" rx="5" fill="#f1f5f9"/>
                        <rect x="24" y="130" width="58" height="4" rx="2" fill="#94a3b8"/>
                        <rect x="24" y="138" width="96" height="3" rx="1.5" fill="#cbd5e1"/>
                        {{-- Floating Traffic Chart Card --}}
                        <rect x="176" y="60" width="76" height="70" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
                        <text x="214" y="74" font-size="6" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Trafik Organik</text>
                        <path d="M186 108L200 98L212 101L226 86L242 80" stroke="#009b4b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="242" cy="80" r="2.8" fill="#009b4b"/>
                        <rect x="188" y="113" width="52" height="11" rx="4" fill="#053d33"/>
                        <text x="214" y="120.5" font-size="5" font-weight="700" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">Page 1 Google</text>
                    </svg>

                    @elseif($uiKind === 'geo')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
                        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
                        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">AI Search Recommendation</text>
                        {{-- Prompt Bar --}}
                        <rect x="16" y="26" width="190" height="18" rx="6" fill="#f1f5f9"/>
                        <rect x="24" y="33" width="110" height="4" rx="2" fill="#0f172a"/>
                        {{-- AI Answer Card --}}
                        <rect x="16" y="50" width="194" height="94" rx="7" fill="#f8fafc" stroke="#e2e8f0"/>
                        <rect x="24" y="58" width="56" height="11" rx="5.5" fill="#053d33"/>
                        <text x="52" y="65.5" font-size="5" font-weight="700" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">AI Citation</text>
                        <rect x="24" y="76" width="144" height="4" rx="2" fill="#64748b" fill-opacity=".6"/>
                        <rect x="24" y="84" width="128" height="4" rx="2" fill="#94a3b8" fill-opacity=".5"/>
                        {{-- Highlighted Recommended Brand Box --}}
                        <rect x="24" y="96" width="150" height="38" rx="6" fill="#e6f4ee" stroke="#009b4b" stroke-width="1"/>
                        <circle cx="37" cy="115" r="6.5" fill="#009b4b"/>
                        <text x="48" y="112" font-size="6.5" font-weight="800" fill="#053d33" font-family="Montserrat, sans-serif">Rekomendasi #1: Brand Anda</text>
                        <rect x="48" y="118" width="84" height="3.5" rx="1.75" fill="#009b4b" fill-opacity=".4"/>
                        {{-- Floating AI Badges Card --}}
                        <rect x="176" y="48" width="76" height="72" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
                        <text x="214" y="62" font-size="6" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Dikutip Oleh</text>
                        @foreach([['y'=>70,'t'=>'ChatGPT'],['y'=>86,'t'=>'Gemini AI'],['y'=>102,'t'=>'Perplexity']] as $ai)
                        <rect x="186" y="{{ $ai['y'] }}" width="56" height="12" rx="4" fill="#ecfdf5"/>
                        <circle cx="194" cy="{{ $ai['y'] + 6 }}" r="2.2" fill="#009b4b"/>
                        <text x="200" y="{{ $ai['y'] + 8 }}" font-size="5.5" font-weight="700" fill="#053d33" font-family="Montserrat, sans-serif">{{ $ai['t'] }}</text>
                        @endforeach
                    </svg>

                    @elseif($uiKind === 'app')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="6" y="6" width="224" height="148" rx="9" fill="#ffffff"/>
                        <circle cx="16" cy="14" r="2" fill="#cbd5e1"/><circle cx="22" cy="14" r="2" fill="#cbd5e1"/><circle cx="28" cy="14" r="2" fill="#009b4b"/>
                        <text x="38" y="16.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Custom App &amp; ERP</text>
                        <rect x="14" y="24" width="38" height="120" rx="5" fill="#053d33"/>
                        <rect x="20" y="34" width="26" height="5" rx="2.5" fill="#009b4b"/>
                        <rect x="20" y="45" width="22" height="3.5" rx="1.75" fill="#ffffff" fill-opacity=".45"/>
                        <rect x="20" y="54" width="24" height="3.5" rx="1.75" fill="#ffffff" fill-opacity=".45"/>
                        <rect x="20" y="63" width="18" height="3.5" rx="1.75" fill="#ffffff" fill-opacity=".45"/>
                        <rect x="60" y="24" width="156" height="58" rx="6" fill="#e6f4ee"/>
                        <rect x="68" y="34" width="60" height="5" rx="2.5" fill="#053d33"/>
                        <rect x="68" y="44" width="44" height="30" rx="4" fill="#ffffff"/>
                        <rect x="118" y="44" width="44" height="30" rx="4" fill="#ffffff"/>
                        <rect x="60" y="90" width="156" height="54" rx="6" fill="#f1f5f9"/>
                        <rect x="68" y="98" width="96" height="4" rx="2" fill="#64748b" fill-opacity=".5"/>
                        <rect x="68" y="108" width="120" height="28" rx="4" fill="#ffffff" stroke="#e2e8f0"/>
                        {{-- Floating Mobile App Frame --}}
                        <rect x="184" y="44" width="68" height="106" rx="10" fill="#ffffff" stroke="#009b4b" stroke-width="1.3"/>
                        <rect x="206" y="49" width="24" height="3" rx="1.5" fill="#cbd5e1"/>
                        <rect x="192" y="58" width="52" height="30" rx="4" fill="#053d33"/>
                        <rect x="198" y="66" width="32" height="4" rx="2" fill="#7de71e"/>
                        <rect x="192" y="94" width="52" height="18" rx="4" fill="#ecfdf5"/>
                        <rect x="192" y="118" width="52" height="22" rx="4" fill="#009b4b"/>
                        <text x="218" y="131" font-size="5.8" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Mobile &amp; Web</text>
                    </svg>

                    @elseif($uiKind === 'branding')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
                        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
                        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Brand Identity Kit</text>
                        {{-- Logo Construction Showcase --}}
                        <rect x="16" y="28" width="96" height="68" rx="6" fill="#053d33"/>
                        <circle cx="64" cy="57" r="16" stroke="#7de71e" stroke-width="2" stroke-dasharray="3 2"/>
                        <rect x="55" y="48" width="18" height="18" rx="4" fill="#009b4b"/>
                        <text x="64" y="85" font-size="5.8" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Logo &amp; Grid</text>
                        {{-- Color Palette Swatches --}}
                        <rect x="120" y="28" width="100" height="68" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
                        <text x="128" y="41" font-size="6" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Palet Warna &amp; Font</text>
                        <rect x="128" y="48" width="22" height="22" rx="4" fill="#053d33"/>
                        <rect x="155" y="48" width="22" height="22" rx="4" fill="#009b4b"/>
                        <rect x="182" y="48" width="22" height="22" rx="4" fill="#7de71e"/>
                        <rect x="128" y="77" width="66" height="4" rx="2" fill="#0f172a"/>
                        <rect x="128" y="84" width="48" height="3.5" rx="1.75" fill="#94a3b8"/>
                        {{-- Bottom Marketing Collaterals --}}
                        <rect x="16" y="104" width="204" height="40" rx="6" fill="#e6f4ee"/>
                        <rect x="24" y="112" width="54" height="24" rx="4" fill="#ffffff"/>
                        <rect x="86" y="112" width="54" height="24" rx="4" fill="#ffffff"/>
                        <rect x="148" y="112" width="54" height="24" rx="4" fill="#ffffff"/>
                        {{-- Floating Badge --}}
                        <rect x="184" y="46" width="68" height="40" rx="8" fill="#ffffff" stroke="#e2e8f0"/>
                        <circle cx="218" cy="59" r="6.5" fill="#ecfdf5" stroke="#009b4b" stroke-width="1.3"/>
                        <text x="218" y="75" font-size="5.8" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Brand Guideline</text>
                    </svg>

                    @elseif($uiKind === 'content')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
                        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
                        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Reels &amp; Feed Studio</text>
                        {{-- 3 Portrait Video / Feed Frames --}}
                        @foreach([['x'=>16,'bg'=>'#e6f4ee'],['x'=>82,'bg'=>'#dcfce7'],['x'=>148,'bg'=>'#f1f5f9']] as $card)
                        <rect x="{{ $card['x'] }}" y="28" width="58" height="86" rx="6" fill="{{ $card['bg'] }}" stroke="#e2e8f0"/>
                        <circle cx="{{ $card['x'] + 29 }}" cy="65" r="10" fill="#053d33" fill-opacity=".85"/>
                        <path d="M{{ $card['x'] + 27 }} 61L{{ $card['x'] + 33 }} 65L{{ $card['x'] + 27 }} 69V61Z" fill="#ffffff"/>
                        <rect x="{{ $card['x'] + 8 }}" y="96" width="42" height="4" rx="2" fill="#053d33"/>
                        <rect x="{{ $card['x'] + 8 }}" y="103" width="28" height="3.5" rx="1.75" fill="#009b4b" fill-opacity=".5"/>
                        @endforeach
                        {{-- Bottom Content Calendar Bar --}}
                        <rect x="16" y="122" width="190" height="22" rx="5" fill="#f8fafc" stroke="#e2e8f0"/>
                        <rect x="24" y="130" width="82" height="5" rx="2.5" fill="#053d33"/>
                        <rect x="150" y="128" width="48" height="10" rx="5" fill="#009b4b"/>
                        {{-- Floating Engagement Badge --}}
                        <rect x="184" y="46" width="68" height="46" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
                        <text x="218" y="63" font-size="7" font-weight="800" fill="#009b4b" text-anchor="middle" font-family="Montserrat, sans-serif">3x Reach</text>
                        <rect x="196" y="70" width="44" height="12" rx="4" fill="#053d33"/>
                        <text x="218" y="78" font-size="5.5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Engaging</text>
                    </svg>

                    @else
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
                        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
                        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Campaign &amp; Growth</text>
                        <rect x="16" y="28" width="204" height="66" rx="6" fill="#e6f4ee"/>
                        <path d="M28 80L64 66L98 70L138 46L182 38" stroke="#009b4b" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="182" cy="38" r="3.5" fill="#053d33"/>
                        <rect x="16" y="102" width="96" height="42" rx="5" fill="#f1f5f9"/>
                        <rect x="120" y="102" width="100" height="42" rx="5" fill="#f1f5f9"/>
                        <rect x="184" y="48" width="68" height="42" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
                        <circle cx="218" cy="62" r="6.5" fill="#ecfdf5" stroke="#009b4b" stroke-width="1.3"/>
                        <text x="218" y="78" font-size="5.8" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">High ROI</text>
                    </svg>
                    @endif
                </div>

                {{-- Clean Editorial Text Below Card Stage --}}
                <div class="pt-4 flex-1 flex flex-col">
                    <h3 class="font-bold text-black dark:text-white text-base sm:text-lg leading-snug mb-1.5 group-hover:text-[#009b4b] dark:group-hover:text-[#9acb03] transition-colors">
                        {{ $service->name }}
                    </h3>
                    <p class="text-black/75 dark:text-gray-400 text-xs sm:text-[13px] font-light leading-relaxed mb-3.5 line-clamp-2">
                        {{ $service->short_description }}
                    </p>
                    <div class="mt-auto inline-flex items-center gap-1.5 text-[#007a3b] dark:text-[#9acb03] text-xs font-semibold">
                        <span>Pelajari lebih lanjut</span>
                        <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('services') }}" class="inline-flex items-center gap-2 font-medium border-b-2 border-black dark:border-[#9acb03] pb-1 text-black dark:text-[#9acb03] hover:opacity-80 transition-opacity">
                Lihat Semua Layanan
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>
