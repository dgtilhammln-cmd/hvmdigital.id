{{-- ===== GOOGLE ADS IMPACT & AD PLACEMENT VISUAL SHOWCASE ===== --}}

{{-- Section 1: Fokus Dampak Bisnis Nyata --}}
<section class="py-16 md:py-24 bg-white dark:bg-[#0a1510] border-t border-gray-200 dark:border-white/5 relative overflow-hidden">
    <div class="hidden dark:block absolute top-0 right-0 w-[420px] h-[420px] rounded-full blur-3xl opacity-10 pointer-events-none"
         style="background: radial-gradient(circle, #9acb03 0%, transparent 70%);"></div>

    <div class="container mx-auto px-4 lg:px-8 max-w-7xl relative z-10">
        <div class="max-w-3xl mx-auto text-center mb-10 md:mb-14">
            <span class="inline-block text-xs font-semibold tracking-widest uppercase text-black dark:text-[#9acb03] mb-3">
                Berbasis Dampak &amp; ROI
            </span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-black dark:text-white leading-tight mb-4">
                Bukan Sekadar Ramai Klik, Fokus Kami Adalah
                <span class="text-[#009b4b] dark:text-[#9acb03]">Leads &amp; Closing Nyata</span>
            </h2>
            <p class="text-black/75 dark:text-white/65 text-sm sm:text-base font-light leading-relaxed">
                Setiap rupiah anggaran iklan dirancang untuk mendatangkan calon pembeli berintensitas tinggi yang siap menghubungi WhatsApp, mengisi formulir penawaran, atau langsung bertransaksi.
            </p>
        </div>

        @php
            $impactPillars = [
                [
                    'metric' => 'Posisi #1',
                    'title'  => 'Menangkap Pembeli Siap Transaksi',
                    'desc'   => 'Bisnis Anda tampil paling atas tepat saat calon pelanggan mengetik kata kunci pembelian di Google hari ini, tanpa menunggu berbulan-bulan.',
                    'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
                ],
                [
                    'metric' => 'Anti Bocor',
                    'title'  => 'Filter Klik Tidak Relevan',
                    'desc'   => 'Penyaringan negative keywords mingguan, pembatasan lokasi GEO-targeting, dan penjadwalan jam tayang mencegah anggaran habis oleh pencari info gratis.',
                    'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
                ],
                [
                    'metric' => 'Akurat 100%',
                    'title'  => 'Pelacakan Konversi End-to-End',
                    'desc'   => 'Integrasi Google Tag Manager, GA4, dan Enhanced Conversions mencatat klik WhatsApp, kirim formulir, hingga checkout sebagai data optimasi algoritma.',
                    'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
                ],
                [
                    'metric' => 'Transparan',
                    'title'  => 'Kendali Saldo & Laporan ROAS',
                    'desc'   => 'Saldo iklan dibayar langsung ke akun Google Ads atas nama bisnis Anda sendiri, lengkap dengan laporan CPL, CPC, dan ROAS yang mudah dipahami.',
                    'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                ],
            ];
        @endphp

        <p class="text-[11px] text-black/55 dark:text-white/45 mb-3 md:hidden">Geser keunggulan dampak ke samping&nbsp;&rarr;</p>
        <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-2 lg:grid-cols-4 md:gap-6 md:overflow-visible">
            @foreach($impactPillars as $pillar)
            <div class="group w-[82vw] max-w-[325px] shrink-0 snap-start md:w-auto md:max-w-none bg-gradient-to-br from-gray-50 to-white dark:bg-none dark:bg-[#0d1f15] rounded-2xl p-6 border border-gray-200 dark:border-[#9acb03]/15 hover:border-[#009b4b]/50 dark:hover:border-[#9acb03]/45 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-5">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] shadow-md group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $pillar['icon'] !!}</svg>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-emerald-50 text-[#007a3b] border border-emerald-200/80 dark:bg-[#9acb03]/15 dark:text-[#9acb03] dark:border-[#9acb03]/25">
                            {{ $pillar['metric'] }}
                        </span>
                    </div>
                    <h3 class="font-bold text-black dark:text-white text-base mb-2.5 dark:group-hover:text-[#9acb03] transition-colors leading-snug">
                        {{ $pillar['title'] }}
                    </h3>
                    <p class="text-black/75 dark:text-gray-400 text-xs sm:text-sm font-light leading-relaxed">
                        {{ $pillar['desc'] }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Section 2: Pemosisian & Visualisasi Format Iklan Google Ads (6 Placements Wireframe Showcase) --}}
<section class="py-16 md:py-24 bg-gradient-to-b from-gray-100 via-gray-50 to-white dark:bg-none dark:bg-[#061009] border-t border-gray-200 dark:border-white/5"
         id="pemosisian-google-ads"
         x-data="{
            adGroup: 'all',
            selectGroup(val) {
                this.adGroup = val;
                if (this.$refs.adTrack) { this.$refs.adTrack.scrollLeft = 0; }
            }
         }">
    <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
        <div class="max-w-3xl mx-auto text-center mb-8 md:mb-10">
            <span class="inline-block text-xs font-semibold tracking-widest uppercase text-black dark:text-[#9acb03] mb-3">
                Pemosisian &amp; Format Iklan
            </span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-black dark:text-white leading-tight mb-4">
                Di Mana Iklan Google Ads Anda Tampil &amp;
                <span class="text-[#009b4b] dark:text-[#9acb03]">Bagaimana Gambarannya</span>
            </h2>
            <p class="text-black/75 dark:text-white/65 text-sm sm:text-base font-light leading-relaxed">
                Setiap penempatan iklan Google Ads memiliki titik psikologis calon pembeli yang berbeda. Bagian berwarna kuning emas menandai posisi tepat iklan bisnis Anda muncul.
            </p>
        </div>

        {{-- Filter Kategori Penempatan (Responsive & Mobile Friendly) --}}
        <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-2.5 mb-8 md:mb-12">
            @foreach([
                'all'             => 'Semua Posisi (6)',
                'search-shopping' => 'Search & Shopping',
                'display-video'   => 'Display & YouTube',
                'ai-app'          => 'Performance Max & App',
            ] as $key => $label)
            <button type="button"
                    @click="selectGroup('{{ $key }}')"
                    :class="adGroup === '{{ $key }}'
                        ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white border-transparent shadow-md'
                        : 'bg-white dark:bg-[#0d1f15] text-black/80 dark:text-white/80 border-gray-200 dark:border-white/10 hover:border-gray-400 dark:hover:border-[#9acb03]/40'"
                    class="px-4 py-2 rounded-full text-xs font-semibold border transition-all duration-200 cursor-pointer">
                {{ $label }}
            </button>
            @endforeach
        </div>

        <p class="text-[11px] text-black/55 dark:text-white/45 mb-3 md:hidden">Geser kartu ke samping untuk melihat posisi iklan lainnya&nbsp;&rarr;</p>

        @php
            $placements = [
                [
                    'id'        => 'search',
                    'group'     => 'search-shopping',
                    'badge'     => 'Posisi #1 Hasil Pencarian',
                    'title'     => 'Search Ads',
                    'url'       => 'google.com/search',
                    'desc'      => 'Iklan teks yang tampil di baris paling atas hasil pencarian Google tepat saat calon pembeli mengetik kata kunci produk atau jasa Anda.',
                    'impact'    => 'Terbaik untuk leads WhatsApp & penawaran B2B/jasa cepat closing.',
                ],
                [
                    'id'        => 'display',
                    'group'     => 'display-video',
                    'badge'     => 'Banner Portal & Situs Mitra',
                    'title'     => 'Display Ads',
                    'url'       => 'portal-berita.id',
                    'desc'      => 'Iklan banner visual yang tampil di jutaan portal berita, blog industri, dan aplikasi mitra Google untuk menjangkau ulang pengunjung website.',
                    'impact'    => 'Efektif membangun awareness luas dan kampanye Retargeting.',
                ],
                [
                    'id'        => 'shopping',
                    'group'     => 'search-shopping',
                    'badge'     => 'Etalase Produk Bergambar',
                    'title'     => 'Shopping Ads',
                    'url'       => 'google.com/shopping',
                    'desc'      => 'Menampilkan foto, harga, dan nama produk langsung di bagian teratas pencarian bagi bisnis retail maupun toko online e-commerce.',
                    'impact'    => 'Menyaring pembeli yang sudah cocok harga sebelum mereka mengeklik.',
                ],
                [
                    'id'        => 'youtube',
                    'group'     => 'display-video',
                    'badge'     => 'Pre-Roll & In-Stream Video',
                    'title'     => 'YouTube Ads',
                    'url'       => 'youtube.com/watch',
                    'desc'      => 'Iklan video berdurasi terarah yang muncul di pemutar YouTube beserta tombol CTA untuk memperkenalkan solusi Anda secara visual.',
                    'impact'    => 'Membangun kredibilitas produk sekaligus mengarahkan trafik tertarget.',
                ],
                [
                    'id'        => 'pmax',
                    'group'     => 'ai-app',
                    'badge'     => 'Otomasi AI Multi-Channel',
                    'title'     => 'Performance Max Ads',
                    'url'       => 'Google AI Ecosystem',
                    'desc'      => 'Kampanye berbasis AI Google yang otomatis menayangkan iklan di Search, Maps, YouTube, Gmail, Discover, dan Display sekaligus.',
                    'impact'    => 'Memaksimalkan volume konversi di setiap titik sentuh calon pelanggan.',
                ],
                [
                    'id'        => 'app',
                    'group'     => 'ai-app',
                    'badge'     => 'Play Store & Jaringan Aplikasi',
                    'title'     => 'App Ads',
                    'url'       => 'play.google.com',
                    'desc'      => 'Mempromosikan aplikasi Android maupun iOS Anda di Google Search, Play Store, YouTube, Discover, dan Display Network secara otomatis.',
                    'impact'    => 'Meningkatkan jumlah instalasi dan pengguna aktif dengan CPI terkontrol.',
                ],
            ];
        @endphp

        <div x-ref="adTrack"
             class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-6 md:overflow-visible">
            @foreach($placements as $item)
            <article x-show="adGroup === 'all' || adGroup === '{{ $item['group'] }}'"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="group w-[84vw] max-w-[335px] shrink-0 snap-start md:w-auto md:max-w-none bg-white dark:bg-[#0d1f15] rounded-2xl p-5 sm:p-6 border border-gray-200 dark:border-[#9acb03]/15 hover:border-[#009b4b]/50 dark:hover:border-[#9acb03]/50 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                <div>
                    {{-- Wireframe Mockup Stage (Crisp SVG Browser Preview) --}}
                    <div class="rounded-xl bg-gray-100/90 dark:bg-[#08160e] border border-gray-200/80 dark:border-white/10 p-3 mb-5">
                        <div class="rounded-lg bg-white dark:bg-[#0e2419] border border-gray-200 dark:border-white/10 overflow-hidden shadow-2xs">
                            {{-- Mini Browser Top Bar --}}
                            <div class="px-3 py-2 border-b border-gray-100 dark:border-white/10 flex items-center justify-between gap-2 bg-gray-50/80 dark:bg-[#0a1a12]">
                                <div class="flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-300 dark:bg-white/25"></span>
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-300 dark:bg-white/25"></span>
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#009b4b]/60 dark:bg-[#9acb03]/60"></span>
                                </div>
                                <span class="text-[9px] font-medium text-black/45 dark:text-white/40 truncate">{{ $item['url'] }}</span>
                            </div>

                            {{-- Wireframe SVG Body matching each Google Ads Placement --}}
                            <div class="p-3">
                                @if($item['id'] === 'search')
                                <svg viewBox="0 0 240 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
                                    {{-- Search input bar --}}
                                    <rect x="8" y="4" width="136" height="10" rx="5" fill="#9ca3af" fill-opacity=".28"/>
                                    {{-- Sponsored Ad #1 Block --}}
                                    <rect x="4" y="20" width="232" height="38" rx="6" fill="#f59e0b" fill-opacity=".1" stroke="#f59e0b" stroke-width="1" stroke-opacity=".55"/>
                                    <rect x="12" y="27" width="22" height="9" rx="2.5" fill="#f59e0b"/>
                                    <text x="23" y="34" font-size="6" fill="#111827" font-weight="800" text-anchor="middle" font-family="Montserrat, sans-serif">Ad</text>
                                    <rect x="40" y="28" width="96" height="7" rx="3.5" fill="#009b4b" fill-opacity=".75"/>
                                    <rect x="12" y="42" width="188" height="4.5" rx="2" fill="#9ca3af" fill-opacity=".42"/>
                                    <rect x="12" y="50" width="142" height="4" rx="2" fill="#9ca3af" fill-opacity=".28"/>
                                    {{-- Organic Result #2 --}}
                                    <rect x="12" y="68" width="94" height="5.5" rx="2.5" fill="#9ca3af" fill-opacity=".45"/>
                                    <rect x="12" y="77" width="194" height="4" rx="2" fill="#9ca3af" fill-opacity=".24"/>
                                    <rect x="12" y="84" width="150" height="4" rx="2" fill="#9ca3af" fill-opacity=".18"/>
                                    {{-- Organic Result #3 --}}
                                    <rect x="12" y="96" width="84" height="5.5" rx="2.5" fill="#9ca3af" fill-opacity=".35"/>
                                    <rect x="12" y="105" width="166" height="4" rx="2" fill="#9ca3af" fill-opacity=".2"/>
                                </svg>

                                @elseif($item['id'] === 'display')
                                <svg viewBox="0 0 240 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
                                    {{-- Main portal article thumbnail & lines --}}
                                    <rect x="8" y="6" width="136" height="52" rx="6" fill="#9ca3af" fill-opacity=".25"/>
                                    <rect x="8" y="66" width="136" height="6" rx="3" fill="#9ca3af" fill-opacity=".4"/>
                                    <rect x="8" y="77" width="136" height="4.5" rx="2" fill="#9ca3af" fill-opacity=".25"/>
                                    <rect x="8" y="86" width="118" height="4.5" rx="2" fill="#9ca3af" fill-opacity=".22"/>
                                    <rect x="8" y="95" width="128" height="4.5" rx="2" fill="#9ca3af" fill-opacity=".18"/>
                                    <rect x="8" y="104" width="92" height="4.5" rx="2" fill="#9ca3af" fill-opacity=".15"/>
                                    {{-- Highlighted Sidebar Banner Ad --}}
                                    <rect x="154" y="6" width="78" height="106" rx="7" fill="#f59e0b"/>
                                    <rect x="163" y="15" width="24" height="9" rx="3" fill="#ffffff" fill-opacity=".9"/>
                                    <text x="175" y="21.5" font-size="6" fill="#92400e" font-weight="800" text-anchor="middle" font-family="Montserrat, sans-serif">Iklan</text>
                                    <rect x="163" y="78" width="54" height="6" rx="3" fill="#ffffff"/>
                                    <rect x="163" y="89" width="38" height="5" rx="2.5" fill="#ffffff" fill-opacity=".75"/>
                                    <rect x="163" y="99" width="44" height="6" rx="3" fill="#053d33" fill-opacity=".85"/>
                                </svg>

                                @elseif($item['id'] === 'shopping')
                                <svg viewBox="0 0 240 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
                                    {{-- Search strip --}}
                                    <rect x="8" y="4" width="120" height="8" rx="4" fill="#9ca3af" fill-opacity=".26"/>
                                    {{-- 4 Product Cards in Shopping Carousel --}}
                                    @foreach([8, 65, 122, 179] as $xPos)
                                    <rect x="{{ $xPos }}" y="18" width="52" height="46" rx="5" fill="#9ca3af" fill-opacity=".22"/>
                                    <circle cx="{{ $xPos + 26 }}" cy="41" r="10" fill="#9ca3af" fill-opacity=".28"/>
                                    <rect x="{{ $xPos }}" y="69" width="44" height="4.5" rx="2" fill="#9ca3af" fill-opacity=".38"/>
                                    <rect x="{{ $xPos }}" y="77" width="34" height="6.5" rx="3" fill="#f59e0b"/>
                                    <rect x="{{ $xPos }}" y="87" width="26" height="4" rx="2" fill="#9ca3af" fill-opacity=".22"/>
                                    @endforeach
                                    {{-- Organic results underneath --}}
                                    <line x1="8" y1="98" x2="232" y2="98" stroke="#9ca3af" stroke-opacity=".2"/>
                                    <rect x="8" y="104" width="142" height="5" rx="2.5" fill="#9ca3af" fill-opacity=".35"/>
                                    <rect x="8" y="112" width="190" height="4" rx="2" fill="#9ca3af" fill-opacity=".2"/>
                                </svg>

                                @elseif($item['id'] === 'youtube')
                                <svg viewBox="0 0 240 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
                                    {{-- Main Video Stage --}}
                                    <rect x="8" y="6" width="152" height="86" rx="7" fill="#9ca3af" fill-opacity=".32"/>
                                    <circle cx="84" cy="44" r="14" fill="#ffffff" fill-opacity=".9"/>
                                    <path d="M80 38L92 44L80 50V38Z" fill="#009b4b"/>
                                    {{-- Highlighted In-Stream Ad CTA --}}
                                    <rect x="16" y="69" width="66" height="14" rx="4" fill="#f59e0b"/>
                                    <text x="49" y="78" font-size="6.5" fill="#111827" font-weight="800" text-anchor="middle" font-family="Montserrat, sans-serif">Iklan &amp; CTA</text>
                                    {{-- Video Title Lines --}}
                                    <rect x="8" y="99" width="108" height="6" rx="3" fill="#9ca3af" fill-opacity=".38"/>
                                    {{-- Ad Yellow Progress Bar --}}
                                    <rect x="8" y="109" width="152" height="4" rx="2" fill="#9ca3af" fill-opacity=".2"/>
                                    <rect x="8" y="109" width="62" height="4" rx="2" fill="#f59e0b"/>
                                    {{-- Up Next Playlist Column --}}
                                    <rect x="168" y="6" width="64" height="23" rx="4" fill="#9ca3af" fill-opacity=".24"/>
                                    <rect x="168" y="34" width="64" height="23" rx="4" fill="#9ca3af" fill-opacity=".24"/>
                                    <rect x="168" y="62" width="64" height="23" rx="4" fill="#9ca3af" fill-opacity=".24"/>
                                    <rect x="168" y="90" width="64" height="22" rx="4" fill="#9ca3af" fill-opacity=".2"/>
                                </svg>

                                @elseif($item['id'] === 'pmax')
                                <svg viewBox="0 0 240 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
                                    {{-- Quadrant 1: Search --}}
                                    <rect x="8" y="6" width="108" height="50" rx="6" fill="#9ca3af" fill-opacity=".14" stroke="#9ca3af" stroke-opacity=".25"/>
                                    <rect x="16" y="14" width="14" height="7" rx="2" fill="#f59e0b"/>
                                    <rect x="34" y="15" width="54" height="5" rx="2.5" fill="#9ca3af" fill-opacity=".45"/>
                                    <rect x="16" y="27" width="88" height="4.5" rx="2" fill="#9ca3af" fill-opacity=".3"/>
                                    <rect x="16" y="36" width="68" height="4.5" rx="2" fill="#9ca3af" fill-opacity=".22"/>
                                    {{-- Quadrant 2: YouTube --}}
                                    <rect x="124" y="6" width="108" height="50" rx="6" fill="#9ca3af" fill-opacity=".28"/>
                                    <circle cx="178" cy="27" r="10" fill="#ffffff" fill-opacity=".88"/>
                                    <path d="M175 23L184 27L175 31V23Z" fill="#009b4b"/>
                                    <rect x="132" y="42" width="32" height="6" rx="2" fill="#f59e0b"/>
                                    {{-- Quadrant 3: Google Maps Pin --}}
                                    <rect x="8" y="64" width="108" height="50" rx="6" fill="#9ca3af" fill-opacity=".16" stroke="#9ca3af" stroke-opacity=".25"/>
                                    <path d="M10 104L42 84L76 98L114 74" stroke="#ffffff" stroke-width="2" stroke-opacity=".55"/>
                                    <path d="M62 72C57.5 72 54 75.5 54 80C54 86 62 94 62 94C62 94 70 86 70 80C70 75.5 66.5 72 62 72Z" fill="#f59e0b"/>
                                    <circle cx="62" cy="80" r="3" fill="#ffffff"/>
                                    {{-- Quadrant 4: Discover & Gmail --}}
                                    <rect x="124" y="64" width="108" height="50" rx="6" fill="#9ca3af" fill-opacity=".14" stroke="#9ca3af" stroke-opacity=".25"/>
                                    <rect x="132" y="72" width="14" height="7" rx="2" fill="#f59e0b"/>
                                    <rect x="150" y="73" width="62" height="5" rx="2.5" fill="#9ca3af" fill-opacity=".45"/>
                                    <rect x="132" y="85" width="90" height="4.5" rx="2" fill="#9ca3af" fill-opacity=".3"/>
                                    <rect x="132" y="94" width="70" height="4.5" rx="2" fill="#9ca3af" fill-opacity=".22"/>
                                </svg>

                                @else
                                {{-- App Ads --}}
                                <svg viewBox="0 0 240 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
                                    {{-- App Icon + Details --}}
                                    <rect x="10" y="8" width="44" height="44" rx="9" fill="#9ca3af" fill-opacity=".25"/>
                                    <circle cx="32" cy="25" r="7" fill="#9ca3af" fill-opacity=".45"/>
                                    <path d="M21 43C21 37 26 34 32 34C38 34 43 37 43 43" fill="#9ca3af" fill-opacity=".45"/>
                                    <rect x="64" y="12" width="84" height="7" rx="3.5" fill="#9ca3af" fill-opacity=".48"/>
                                    <rect x="64" y="23" width="54" height="4.5" rx="2" fill="#9ca3af" fill-opacity=".28"/>
                                    {{-- Highlighted Install CTA --}}
                                    <rect x="64" y="34" width="58" height="14" rx="4" fill="#f59e0b"/>
                                    <text x="93" y="43" font-size="6.5" fill="#111827" font-weight="800" text-anchor="middle" font-family="Montserrat, sans-serif">Install App</text>
                                    {{-- Screenshots & Recommendations --}}
                                    <rect x="10" y="62" width="54" height="50" rx="5" fill="#9ca3af" fill-opacity=".24"/>
                                    <rect x="70" y="62" width="54" height="50" rx="5" fill="#9ca3af" fill-opacity=".24"/>
                                    <rect x="130" y="62" width="54" height="50" rx="5" fill="#9ca3af" fill-opacity=".24"/>
                                    {{-- Right list bars --}}
                                    <rect x="192" y="62" width="38" height="6" rx="2" fill="#9ca3af" fill-opacity=".32"/>
                                    <rect x="192" y="73" width="38" height="6" rx="2" fill="#9ca3af" fill-opacity=".24"/>
                                    <rect x="192" y="84" width="38" height="6" rx="2" fill="#9ca3af" fill-opacity=".2"/>
                                    <rect x="192" y="95" width="30" height="6" rx="2" fill="#9ca3af" fill-opacity=".16"/>
                                </svg>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Placement Pill --}}
                    <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 dark:bg-[#9acb03]/15 dark:text-[#9acb03] dark:border-[#9acb03]/30 mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#f59e0b] dark:bg-[#9acb03]"></span>
                        {{ $item['badge'] }}
                    </span>

                    <h3 class="font-bold text-black dark:text-white text-lg mb-2 dark:group-hover:text-[#9acb03] transition-colors">
                        {{ $item['title'] }}
                    </h3>
                    <p class="text-black/75 dark:text-gray-300 text-xs sm:text-sm font-light leading-relaxed mb-4">
                        {{ $item['desc'] }}
                    </p>
                </div>

                <div class="pt-3.5 border-t border-gray-100 dark:border-white/10">
                    <p class="text-[11px] font-medium text-[#007a3b] dark:text-[#9acb03] leading-snug">
                        Dampak: <span class="font-normal text-black/80 dark:text-white/75">{{ $item['impact'] }}</span>
                    </p>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Section 3: Alur Optimasi Google Ads untuk ROI Maksimal --}}
<section class="py-16 md:py-20 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:bg-gradient-to-br dark:from-[#053d33] dark:to-[#075749]">
    <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
        <div class="text-center mb-10 md:mb-12 max-w-2xl mx-auto">
            <span class="inline-block text-white/90 dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-3">
                Metodologi Teruji
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-white mb-3">
                Bagaimana Kami Mengubah Budget Iklan Jadi Profit
            </h2>
            <p class="text-white/90 dark:text-white/70 font-light text-sm">
                Empat tahapan kerja terstruktur untuk menekan biaya per prospek dan memaksimalkan tingkat closing.
            </p>
        </div>

        @php
            $adsSteps = [
                [
                    'num'   => '01',
                    'title' => 'Audit Pasar & Buyer Intent',
                    'desc'  => 'Memetakan kata kunci transaksi paling menguntungkan, strategi iklan kompetitor, serta kesiapan halaman tujuan (landing page).',
                ],
                [
                    'num'   => '02',
                    'title' => 'Arsitektur & Tracking Konversi',
                    'desc'  => 'Menyusun kampanye terpisah per layanan beserta daftar negative keywords dan pelacakan klik WhatsApp / formulir di GA4.',
                ],
                [
                    'num'   => '03',
                    'title' => 'Optimasi Bidding & A/B Copy',
                    'desc'  => 'Memantau search term harian, menghentikan kata kunci boros, dan menguji headline paling menarik untuk mendongkrak CTR.',
                ],
                [
                    'num'   => '04',
                    'title' => 'Scaling Budget & Laporan ROAS',
                    'desc'  => 'Mengalihkan anggaran hanya ke kampanye pemenang dan menyajikan laporan performa transparan tiap minggu maupun bulanan.',
                ],
            ];
        @endphp

        <p class="text-[11px] text-white/85 dark:text-[#9acb03] text-center mb-3 sm:hidden">Geser tahapan kerja ke samping&nbsp;&rarr;</p>
        <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar sm:mx-0 sm:px-0 sm:scroll-px-0 sm:py-0 sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:gap-5 sm:overflow-visible">
            @foreach($adsSteps as $step)
            <div class="w-[80vw] max-w-[305px] shrink-0 snap-start sm:w-auto sm:max-w-none bg-gradient-to-br from-white via-gray-50 to-gray-100 dark:bg-none dark:bg-white/5 border border-white/60 dark:border-white/10 rounded-2xl p-6 shadow-lg hover:shadow-2xl dark:hover:bg-white/10 dark:hover:border-[#9acb03]/35 transition-all">
                <div class="text-4xl font-extrabold text-black/15 dark:text-[#9acb03]/25 mb-3">{{ $step['num'] }}</div>
                <h3 class="font-bold text-black dark:text-white text-sm sm:text-base mb-2">{{ $step['title'] }}</h3>
                <p class="text-black/80 dark:text-white/65 text-xs font-light leading-relaxed">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
