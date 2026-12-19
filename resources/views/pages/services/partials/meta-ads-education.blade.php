{{-- ===== META ADS (FACEBOOK & INSTAGRAM ADS) IMPACT, PLACEMENTS & BUSINESS FIT ===== --}}

{{-- 1. PERBANDINGAN: BOOST POST VS META ADS MANAGER HVM DIGITAL --}}
<section class="py-14 md:py-20 bg-white dark:bg-[#0a1510] border-t border-gray-200 dark:border-white/5">
    <div class="container mx-auto px-4 lg:px-8 max-w-6xl space-y-6 md:space-y-8">
        <div class="text-center max-w-2xl mx-auto mb-2">
            <span class="inline-block text-xs font-semibold tracking-widest uppercase text-black dark:text-[#9acb03] mb-2">
                Perbedaan Cara Beriklan
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-black dark:text-white leading-tight">
                Sekadar Boost Post vs <span class="text-[#009b4b] dark:text-[#9acb03]">Meta Ads Manager HVM Digital</span>
            </h2>
            <p class="text-black/75 dark:text-white/60 text-sm font-light mt-2.5">
                Klik tombol &ldquo;Promosikan Postingan&rdquo; di aplikasi IG/FB memang mudah, tetapi algoritma hanya mengejar like, bukan pembeli serius.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
            {{-- Card 1: Boost Post Sendiri --}}
            <div class="rounded-3xl p-6 sm:p-8 bg-gradient-to-br from-amber-50/80 via-gray-50 to-orange-50/70 dark:bg-none dark:bg-[#0d1a14] border border-amber-200/70 dark:border-white/10 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3.5 mb-5">
                        <span class="w-10 h-10 rounded-xl bg-white dark:bg-white/10 border border-amber-200/80 dark:border-white/10 flex items-center justify-center shrink-0 shadow-2xs text-amber-600 dark:text-amber-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </span>
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400">Kurang Terarah</span>
                            <h3 class="text-lg sm:text-xl font-bold text-black dark:text-white tracking-tight">
                                Tombol Boost Post / Tanpa Tracking
                            </h3>
                        </div>
                    </div>

                    <ul class="space-y-3 mb-6">
                        @foreach([
                            'Banyak yang like dan tanya harga di komentar, tapi sedikit yang beli',
                            'Tidak terpasang Meta Pixel & Conversions API sehingga data tidak terekam',
                            'Tidak bisa memfilter audiens Lookalike atau retargeting pengunjung web',
                            'Materi konten hanya satu versi tanpa A/B testing angle jualan',
                        ] as $point)
                        <li class="flex items-start gap-2.5 text-sm text-black/80 dark:text-white/75 font-normal leading-snug">
                            <svg class="w-4 h-4 mt-0.5 text-amber-600 dark:text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <span>{{ $point }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-2xl bg-white/80 dark:bg-black/20 border border-amber-200/60 dark:border-white/10 p-4 flex items-center justify-between gap-3">
                    <span class="text-xs font-medium text-black/70 dark:text-white/60">Hasil Umum:</span>
                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300">Ramai Views, Minim Closing</span>
                </div>
            </div>

            {{-- Card 2: Dikelola Tim Meta Ads HVM Digital --}}
            <div class="rounded-3xl p-6 sm:p-8 bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#053d33] dark:to-[#075749] border border-transparent dark:border-[#9acb03]/30 shadow-xl flex flex-col justify-between text-white">
                <div>
                    <div class="flex items-center gap-3.5 mb-5">
                        <span class="w-10 h-10 rounded-xl bg-white/20 dark:bg-[#9acb03]/20 border border-white/25 dark:border-[#9acb03]/30 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-white dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-white/90 dark:text-[#9acb03]">Berorientasi ROAS</span>
                            <h3 class="text-lg sm:text-xl font-bold text-white tracking-tight">
                                Meta Ads Manager &amp; Funnel Closing
                            </h3>
                        </div>
                    </div>

                    <ul class="space-y-3 mb-6">
                        @foreach([
                            'Fokus objektif konversi: Chat WhatsApp (CTWA), Instant Lead Form, & Purchase',
                            'Setup Meta Pixel + Conversions API (CAPI) agar algoritma mencari pembeli serupa',
                            'Retargeting otomatis bagi audiens yang sudah tonton video atau buka website',
                            'A/B testing angle hook, poster, & video Reels agar Cost Per Lead terus turun',
                        ] as $point)
                        <li class="flex items-start gap-2.5 text-sm text-white/95 font-normal leading-snug">
                            <svg class="w-4 h-4 mt-0.5 text-white dark:text-[#9acb03] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>{{ $point }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-2xl bg-white/15 dark:bg-[#9acb03]/15 border border-white/25 dark:border-[#9acb03]/25 p-4 flex items-center justify-between gap-3">
                    <span class="text-xs font-medium text-white/90">Hasil Terukur:</span>
                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-white text-black dark:bg-[#9acb03] dark:text-[#053d33]">Leads Berkualitas &amp; Skalabel</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== 2. 4 PILAR DAMPAK BISNIS META ADS ===== --}}
<section class="py-16 md:py-20 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#061009] border-t border-gray-200 dark:border-white/5">
    <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
        <div class="max-w-3xl mx-auto text-center mb-10 md:mb-12">
            <span class="inline-block text-xs font-semibold tracking-widest uppercase text-black dark:text-[#9acb03] mb-3">
                Fokus Pada Dampak &amp; Konversi
            </span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-black dark:text-white leading-tight mb-3">
                Strategi Facebook &amp; Instagram Ads yang <span class="text-[#009b4b] dark:text-[#9acb03]">Menghasilkan Closing</span>
            </h2>
            <p class="text-black/75 dark:text-white/65 text-sm sm:text-base font-light">
                Tidak peduli produk Anda menyasar konsumen langsung (B2C) maupun pengadaan korporat (B2B), struktur iklan dibangun dari niat beli target pasar Anda.
            </p>
        </div>

        <p class="text-[11px] text-black/55 dark:text-white/45 mb-3 md:hidden">Geser keunggulan strategi ke samping&nbsp;&rarr;</p>

        <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-2 lg:grid-cols-4 md:gap-5 md:overflow-visible">
            @foreach([
                ['Presisi Audiens', 'Targeting Minat & Lookalike', 'Menjangkau target berdasarkan kota/radius lokasi, perilaku belanja online, jabatan bisnis, hingga Lookalike dari daftar pelanggan Anda.', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                ['Anti Cookie Block', 'Pixel & Conversions API', 'Pengiriman sinyal konversi server-side ke Meta menjaga akurasi data meski pengguna memakai browser/iOS dengan privasi ketat.', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                ['Creative Testing', 'Uji Visual & Hook Reels', 'Kombinasi iklan statis, Carousel produk, dan video vertikal Reels diuji secara paralel untuk menemukan materi dengan biaya lead termurah.', 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z'],
                ['100% Transparan', 'Akun & Budget Milik Klien', 'Akun Meta Business Manager dan kartu pembayaran tetap atas nama perusahaan Anda, disertai laporan biaya per chat/lead dan ROAS berkala.', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
            ] as [$badge, $title, $desc, $icon])
            <div class="group w-[82vw] max-w-[325px] shrink-0 snap-start md:w-auto md:max-w-none bg-white dark:bg-[#0d1f15] rounded-2xl p-6 border border-gray-200 dark:border-[#9acb03]/15 hover:border-[#009b4b]/50 dark:hover:border-[#9acb03]/45 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-5">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] shadow-md group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="{{ $icon }}"/></svg>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-emerald-50 text-[#007a3b] border border-emerald-200/80 dark:bg-[#9acb03]/15 dark:text-[#9acb03] dark:border-[#9acb03]/25">
                            {{ $badge }}
                        </span>
                    </div>
                    <h3 class="font-bold text-black dark:text-white text-base mb-2.5 leading-snug">{{ $title }}</h3>
                    <p class="text-black/75 dark:text-gray-400 text-xs sm:text-sm font-light leading-relaxed">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== 3. SHOWCASE INTERAKTIF 6 PEMOSISIAN IKLAN META ADS ===== --}}
@php
    $metaPlacements = [
        [
            'id'    => 'ig-feed',
            'group' => 'instagram',
            'title' => 'Instagram Feed & Carousel',
            'badge' => 'Instagram Placement',
            'desc'  => 'Menampilkan banyak foto produk, spesifikasi proyek, atau testimoni dalam format geser (swipe) interaktif.',
            'best'  => 'Katalog Fashion/Skincare, Properti, Menu F&B, Showcase Produk Pabrik',
        ],
        [
            'id'    => 'ig-reels',
            'group' => 'instagram',
            'title' => 'Instagram Reels & Stories',
            'badge' => 'Vertical Fullscreen',
            'desc'  => 'Video vertikal layar penuh yang menangkap perhatian audiens muda maupun eksekutif secara natural tanpa terasa seperti iklan kaku.',
            'best'  => 'Demo Mesin Industri, Review Produk, Promo Klinik, Suasana Kafe/Outlet',
        ],
        [
            'id'    => 'fb-feed',
            'group' => 'facebook',
            'title' => 'Facebook Feed & Marketplace',
            'badge' => 'Facebook Placement',
            'desc'  => 'Sangat kuat menjangkau pengambil keputusan usia 28-55+ tahun, pemilik usaha, dan pembeli grosir di seluruh daerah Indonesia.',
            'best'  => 'Distributor Material, Mesin B2B, Supplier Grosir, Properti & Jasa Kontraktor',
        ],
        [
            'id'    => 'ctwa',
            'group' => 'whatsapp',
            'title' => 'Click-to-WhatsApp (CTWA)',
            'badge' => 'Direct Chat Closing',
            'desc'  => 'Klik tombol iklan langsung membuka WhatsApp admin/CS dengan template pesan otomatis sehingga prospek siap dilayani.',
            'best'  => 'Jasa B2B, Klinik Kecantikan, Supplier Grosir, Reservasi Katering/Event',
        ],
        [
            'id'    => 'lead-form',
            'group' => 'whatsapp',
            'title' => 'Instant Lead Form',
            'badge' => 'Zero-Friction Leads',
            'desc'  => 'Formulir pendaftaran otomatis terisi nama & nomor WhatsApp langsung di dalam FB/IG tanpa menunggu loading halaman luar.',
            'best'  => 'Pendaftaran Kursus, Kemitraan/Franchise, Pengajuan RFQ B2B & Developer',
        ],
        [
            'id'    => 'retargeting',
            'group' => 'facebook',
            'title' => 'Dynamic Retargeting Catalog',
            'badge' => 'Warm Audience Recovery',
            'desc'  => 'Mengingatkan ulang pengunjung website atau yang pernah chat tetapi belum checkout agar kembali menyelesaikan order.',
            'best'  => 'Toko Online, B2B Portal, Brand Kosmetik, Rental & Jasa Layanan Bernilai Tinggi',
        ],
    ];
@endphp
<section class="py-16 md:py-20 bg-white dark:bg-[#0a1510] border-t border-gray-200 dark:border-white/5"
         id="pemosisian-meta-ads"
         x-data="{
            adGroup: 'all',
            selectedPlace: null,
            places: @js($metaPlacements),
            selectGroup(val) {
                this.adGroup = val;
                this.$nextTick(() => { if (this.$refs.placeTrack) this.$refs.placeTrack.scrollTo({ left: 0, behavior: 'smooth' }); });
            },
            openPlace(item) { this.selectedPlace = item; document.body.style.overflow = 'hidden'; },
            closePlace() { this.selectedPlace = null; document.body.style.overflow = ''; }
         }"
         @keydown.escape.window="if (selectedPlace) closePlace()">
    <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
        <div class="max-w-3xl mx-auto text-center mb-8 md:mb-10">
            <span class="inline-block text-xs font-semibold tracking-widest uppercase text-black dark:text-[#9acb03] mb-3">
                Pemosisian &amp; Format Iklan
            </span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-black dark:text-white leading-tight mb-3">
                Di Mana Iklan Facebook &amp; Instagram Anda Tampil
            </h2>
            <p class="text-black/75 dark:text-white/65 text-sm sm:text-base font-light">
                Klik format placement untuk melihat kegunaan terbaiknya bagi funnel bisnis Anda.
            </p>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-2.5 mb-8">
            @foreach([
                'all'       => 'Semua Format (6)',
                'instagram' => 'Instagram Feed & Reels',
                'facebook'  => 'Facebook & Retargeting',
                'whatsapp'  => 'WhatsApp & Lead Form',
            ] as $pKey => $pLabel)
            <button type="button"
                    @click="selectGroup('{{ $pKey }}')"
                    :class="adGroup === '{{ $pKey }}'
                        ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white border-transparent shadow-md'
                        : 'bg-gray-100 dark:bg-[#0d1f15] text-black/80 dark:text-white/80 border-gray-200 dark:border-white/10 hover:border-gray-400 dark:hover:border-[#9acb03]/40'"
                    class="px-4 py-2 rounded-full text-xs font-semibold border transition-all duration-200 cursor-pointer">
                {{ $pLabel }}
            </button>
            @endforeach
        </div>

        <p class="text-[11px] text-black/55 dark:text-white/45 mb-3 md:hidden">Geser placement ke samping &amp; tap untuk detail&nbsp;&rarr;</p>

        <div x-ref="placeTrack"
             class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-6 md:overflow-visible">
            @foreach($metaPlacements as $place)
            <article x-show="adGroup === 'all' || adGroup === '{{ $place['group'] }}'"
                     @click="openPlace(places.find(i => i.id === '{{ $place['id'] }}'))"
                     role="button" tabindex="0"
                     @keydown.enter.prevent="openPlace(places.find(i => i.id === '{{ $place['id'] }}'))"
                     class="group cursor-pointer w-[82vw] max-w-[330px] shrink-0 snap-start md:w-auto md:max-w-none flex flex-col focus:outline-none">
                <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-[#053d33] via-[#042b23] to-[#021b16] dark:from-[#0a2d21] dark:via-[#071f17] dark:to-[#04120d] border border-emerald-900/20 dark:border-[#9acb03]/20 p-3.5 sm:p-4 shadow-md group-hover:shadow-2xl group-hover:-translate-y-1 transition-all duration-300 aspect-[16/10] flex items-center justify-center">
                    <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-[#7de71e]/25 blur-xl pointer-events-none"></div>

                    @if($place['id'] === 'ig-feed')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="30" y="8" width="144" height="148" rx="10" fill="#ffffff"/>
                        <circle cx="45" cy="21" r="6" fill="#E1306C" fill-opacity=".18" stroke="#E1306C" stroke-width="1.2"/>
                        <rect x="56" y="17" width="46" height="4" rx="2" fill="#0f172a"/>
                        <text x="56" y="27" font-size="4.8" fill="#64748b" font-family="Montserrat, sans-serif">Sponsored</text>
                        <rect x="38" y="34" width="128" height="82" rx="6" fill="#e6f4ee"/>
                        <rect x="48" y="44" width="52" height="58" rx="4" fill="#053d33"/>
                        <rect x="106" y="44" width="50" height="58" rx="4" fill="#ffffff" stroke="#cbd5e1"/>
                        <rect x="38" y="122" width="128" height="22" rx="5" fill="#009b4b"/>
                        <text x="102" y="135.5" font-size="5.8" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Pesan Sekarang</text>
                        <rect x="166" y="46" width="84" height="54" rx="8" fill="#ffffff" stroke="#E1306C" stroke-width="1.2"/>
                        <text x="208" y="66" font-size="6.2" font-weight="800" fill="#E1306C" text-anchor="middle" font-family="Montserrat, sans-serif">Instagram</text>
                        <text x="208" y="81" font-size="5.4" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Feed Carousel</text>
                    </svg>

                    @elseif($place['id'] === 'ig-reels')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="84" y="8" width="92" height="150" rx="14" fill="#053d33" stroke="#9acb03" stroke-width="1.2"/>
                        <polygon points="124,62 124,84 142,73" fill="#7de71e"/>
                        <rect x="94" y="114" width="72" height="10" rx="3" fill="#ffffff" fill-opacity=".2"/>
                        <rect x="94" y="130" width="72" height="16" rx="4" fill="#E1306C"/>
                        <text x="130" y="140.5" font-size="5.5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Swipe Up CTA</text>
                        <rect x="16" y="48" width="76" height="54" rx="8" fill="#ffffff" stroke="#e2e8f0"/>
                        <text x="54" y="69" font-size="6" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">IG Reels</text>
                        <rect x="26" y="77" width="56" height="13" rx="4" fill="#fdf2f8"/>
                        <text x="54" y="86" font-size="5.2" font-weight="700" fill="#db2777" text-anchor="middle" font-family="Montserrat, sans-serif">9:16 Video</text>
                    </svg>

                    @elseif($place['id'] === 'fb-feed')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="14" y="10" width="204" height="146" rx="9" fill="#ffffff"/>
                        <circle cx="30" cy="24" r="7" fill="#1877F2"/>
                        <text x="30" y="27" font-size="8.5" font-weight="800" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">f</text>
                        <rect x="44" y="19" width="66" height="4" rx="2" fill="#0f172a"/>
                        <text x="44" y="29" font-size="4.8" fill="#64748b" font-family="Montserrat, sans-serif">Bersponsor - Target Bisnis</text>
                        <rect x="24" y="38" width="184" height="72" rx="6" fill="#eff6ff"/>
                        <rect x="34" y="48" width="84" height="52" rx="5" fill="#053d33"/>
                        <text x="76" y="76" font-size="6" font-weight="700" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">Katalog B2B / Retail</text>
                        <rect x="24" y="118" width="184" height="26" rx="5" fill="#f8fafc" stroke="#e2e8f0"/>
                        <rect x="136" y="124" width="64" height="14" rx="4" fill="#1877F2"/>
                        <text x="168" y="133.5" font-size="5.2" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Minta Penawaran</text>
                        <rect x="174" y="42" width="76" height="52" rx="8" fill="#ffffff" stroke="#1877F2" stroke-width="1.2"/>
                        <text x="212" y="63" font-size="5.8" font-weight="800" fill="#1877F2" text-anchor="middle" font-family="Montserrat, sans-serif">Facebook</text>
                        <text x="212" y="77" font-size="5.2" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Feed &amp; Market</text>
                    </svg>

                    @elseif($place['id'] === 'ctwa')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="14" y="12" width="160" height="142" rx="9" fill="#ffffff"/>
                        <rect x="24" y="24" width="140" height="72" rx="6" fill="#ecfdf5"/>
                        <text x="94" y="62" font-size="7" font-weight="800" fill="#053d33" text-anchor="middle" font-family="Montserrat, sans-serif">Promo &amp; Katalog Jasa</text>
                        <rect x="24" y="106" width="140" height="32" rx="6" fill="#25D366"/>
                        <text x="94" y="125" font-size="6.8" font-weight="800" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Kirim Pesan WhatsApp</text>
                        <rect x="164" y="38" width="84" height="84" rx="10" fill="#053d33" stroke="#7de71e"/>
                        <circle cx="206" cy="64" r="11" fill="#25D366"/>
                        <text x="206" y="88" font-size="5.8" font-weight="800" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">Chat Masuk</text>
                        <text x="206" y="100" font-size="5.2" font-weight="600" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Auto Template WA</text>
                    </svg>

                    @elseif($place['id'] === 'lead-form')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="34" y="10" width="152" height="146" rx="10" fill="#ffffff"/>
                        <rect x="44" y="22" width="132" height="24" rx="5" fill="#053d33"/>
                        <text x="110" y="37" font-size="6.2" font-weight="700" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">Formulir Cepat FB/IG</text>
                        <rect x="44" y="54" width="132" height="16" rx="4" fill="#f8fafc" stroke="#cbd5e1"/>
                        <text x="52" y="64.5" font-size="5.2" fill="#475569" font-family="Montserrat, sans-serif">Nama Lengkap (Auto-Fill)</text>
                        <rect x="44" y="76" width="132" height="16" rx="4" fill="#f8fafc" stroke="#cbd5e1"/>
                        <text x="52" y="86.5" font-size="5.2" fill="#475569" font-family="Montserrat, sans-serif">No. WhatsApp Aktif (Auto-Fill)</text>
                        <rect x="44" y="98" width="132" height="16" rx="4" fill="#f8fafc" stroke="#cbd5e1"/>
                        <text x="52" y="108.5" font-size="5.2" fill="#475569" font-family="Montserrat, sans-serif">Kebutuhan / Skala Order</text>
                        <rect x="44" y="122" width="132" height="22" rx="5" fill="#009b4b"/>
                        <text x="110" y="135.5" font-size="6" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Kirim Sekarang</text>
                    </svg>

                    @else
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="14" y="12" width="204" height="142" rx="9" fill="#ffffff"/>
                        <text x="26" y="28" font-size="6.2" font-weight="800" fill="#053d33" font-family="Montserrat, sans-serif">Dynamic Retargeting Loop</text>
                        <rect x="26" y="40" width="76" height="44" rx="5" fill="#f8fafc" stroke="#e2e8f0"/>
                        <text x="64" y="64" font-size="5.5" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Kunjungi Web</text>
                        <path d="M102 62H128" stroke="#009b4b" stroke-width="1.6"/>
                        <rect x="128" y="40" width="76" height="44" rx="5" fill="#053d33"/>
                        <text x="166" y="64" font-size="5.5" font-weight="700" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">Tampil Iklan Lagi</text>
                        <rect x="26" y="96" width="178" height="42" rx="6" fill="#ecfdf5" stroke="#009b4b" stroke-opacity=".35"/>
                        <text x="115" y="120" font-size="7" font-weight="800" fill="#007a3b" text-anchor="middle" font-family="Montserrat, sans-serif">Closing Lebih Tinggi - ROAS Naik</text>
                    </svg>
                    @endif
                </div>

                <div class="pt-3.5 px-1">
                    <h3 class="text-black dark:text-white font-bold text-base mb-1.5 group-hover:text-[#009b4b] dark:group-hover:text-[#9acb03] transition-colors">
                        {{ $place['title'] }}
                    </h3>
                    <p class="text-black/75 dark:text-white/60 text-xs sm:text-sm font-light leading-relaxed">
                        {{ $place['desc'] }}
                    </p>
                </div>
            </article>
            @endforeach
        </div>
    </div>

    {{-- Modal Detail Placement --}}
    <div x-cloak x-show="selectedPlace" @click.self="closePlace()"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-xs">
        <div x-show="selectedPlace" class="relative w-full max-w-md rounded-3xl bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/30 shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#053d33] dark:to-[#075749] p-6 text-white relative">
                <button type="button" @click="closePlace()" aria-label="Tutup"
                        class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center text-white cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <span class="inline-block text-[10px] font-bold uppercase tracking-widest bg-white/20 px-3 py-1 rounded-full mb-2" x-text="selectedPlace?.badge"></span>
                <h3 class="text-xl font-bold text-white pr-8" x-text="selectedPlace?.title"></h3>
            </div>
            <div class="p-6 space-y-4">
                <p class="text-sm text-black/80 dark:text-gray-300 font-light leading-relaxed" x-text="selectedPlace?.desc"></p>
                <div class="rounded-xl bg-gray-50 dark:bg-[#08150e] border border-gray-200 dark:border-white/10 p-4">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-[#009b4b] dark:text-[#9acb03] mb-1">Paling Cocok Untuk:</span>
                    <p class="text-xs sm:text-sm font-medium text-black dark:text-white leading-snug" x-text="selectedPlace?.best"></p>
                </div>
                <a :href="'https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp', '6285179982373')) }}?text=' + encodeURIComponent('Halo HVM Digital, saya ingin konsultasi Meta Ads placement: ' + (selectedPlace?.title || ''))"
                   target="_blank" rel="noopener noreferrer"
                   class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white font-semibold text-sm px-5 py-3.5 rounded-xl">
                    <svg class="w-4 h-4" fill="currentColor"><use href="#icon-whatsapp"/></svg>
                    <span>Konsultasi Funnel Ini</span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ===== 4. COCOK UNTUK USAHA & PERUSAHAAN APA SAJA? (UMKM, BRAND & B2B/MANUFAKTUR) ===== --}}
@php
    $businessSegments = [
        [
            'seg'       => 'umkm',
            'badge'     => 'UMKM & Bisnis Lokal',
            'title'     => 'F&B, Kafe, Restoran & Katering',
            'objective' => 'Click-to-WhatsApp & Geo-Radius',
            'desc'      => 'Promosikan menu baru, paket bundling makan siang/acara, atau promo outlet ke pengguna Instagram/Facebook dalam radius 3-15 km di sekitar cabang.',
            'icon'      => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'seg'       => 'umkm',
            'badge'     => 'UMKM & Layanan Lokal',
            'title'     => 'Klinik Kecantikan, Kesehatan & Jasa',
            'objective' => 'Click-to-WhatsApp Booking',
            'desc'      => 'Mengisi jadwal konsultasi treatment klinik, salon, bengkel, hingga home-service dengan calon pasien yang langsung chat admin WhatsApp.',
            'icon'      => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
        ],
        [
            'seg'       => 'umkm',
            'badge'     => 'UMKM & Edukasi',
            'title'     => 'Kursus, Pelatihan, Wedding & Event',
            'objective' => 'Instant Lead Form FB/IG',
            'desc'      => 'Mengumpulkan pendaftaran kelas, workshop, konsultasi pernikahan, maupun reservasi venue secara cepat dari formulir bawaan Facebook/IG.',
            'icon'      => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        ],
        [
            'seg'       => 'brand',
            'badge'     => 'Brand & Retail',
            'title'     => 'Fashion, Skincare & Toko Online',
            'objective' => 'Web Conversion & Dynamic Retargeting',
            'desc'      => 'Meningkatkan pembelian langsung di website/toko online dengan kombinasi Reels testimoni, Carousel varian, dan retargeting keranjang belanja.',
            'icon'      => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
        ],
        [
            'seg'       => 'brand',
            'badge'     => 'Brand & Investasi',
            'title'     => 'Properti, Developer & Otomotif',
            'objective' => 'Qualified Lead Form & WA',
            'desc'      => 'Menjaring calon pembeli rumah, ruko, atau kendaraan dengan pertanyaan penyaring budget/domisili agar tim marketing fokus follow-up prospek serius.',
            'icon'      => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        ],
        [
            'seg'       => 'brand',
            'badge'     => 'Brand Kemitraan',
            'title'     => 'Franchise, Keagenan & Reseller',
            'objective' => 'Lead Form Proposal Kemitraan',
            'desc'      => 'Memperluas jaringan cabang dan mitra penjualan di berbagai kota dengan menargetkan audiens berprofil pemilik usaha & investor.',
            'icon'      => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6',
        ],
        [
            'seg'       => 'b2b',
            'badge'     => 'Perusahaan B2B',
            'title'     => 'Distributor & Supplier Grosir',
            'objective' => 'Lead Form B2B & Pricelist WA',
            'desc'      => 'Menjangkau pemilik toko bangunan, apotek, bengkel, maupun sektor Horeca (hotel, restoran, katering) yang membutuhkan pasokan barang rutin.',
            'icon'      => 'M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 001-1v-4a1 1 0 01.816-.983L18 8.5V11M2 13h10',
        ],
        [
            'seg'       => 'b2b',
            'badge'     => 'Perusahaan Industri',
            'title'     => 'Manufaktur, Pabrikasi & Mesin Industri',
            'objective' => 'RFQ & Retargeting Pengunjung Web',
            'desc'      => 'Menampilkan video demo mesin, spesifikasi teknis produk manufaktur, dan katalog kepada pengambil keputusan pengadaan serta engineer pabrik.',
            'icon'      => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z',
        ],
        [
            'seg'       => 'b2b',
            'badge'     => 'Korporat & Jasa B2B',
            'title'     => 'Kontraktor, Logistik & Konsultan',
            'objective' => 'Awareness Korporat & Retargeting',
            'desc'      => 'Memperkuat kredibilitas proyek perusahaan di hadapan direksi/klien yang sebelumnya menemukan website Anda lewat Google Search atau SEO.',
            'icon'      => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
        ],
    ];
@endphp
<section class="py-16 md:py-20 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#061009] border-t border-gray-200 dark:border-white/5"
         id="kecocokan-bisnis-meta-ads"
         x-data="{
            seg: 'all',
            selectSeg(val) {
                this.seg = val;
                this.$nextTick(() => { if (this.$refs.segTrack) this.$refs.segTrack.scrollTo({ left: 0, behavior: 'smooth' }); });
            }
         }">
    <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
        <div class="max-w-3xl mx-auto text-center mb-8 md:mb-10">
            <span class="inline-block text-xs font-semibold tracking-widest uppercase text-black dark:text-[#9acb03] mb-3">
                Segmentasi Industri
            </span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-black dark:text-white leading-tight mb-3">
                Cocok Untuk Bisnis &amp; Perusahaan Apa Saja?
            </h2>
            <p class="text-black/75 dark:text-white/65 text-sm sm:text-base font-light">
                Dari UMKM kuliner &amp; klinik lokal, brand e-commerce, hingga distributor, supplier grosir, dan manufaktur B2B semuanya bisa mengoptimalkan Meta Ads dengan pendekatan funnel yang tepat.
            </p>
        </div>

        {{-- Segment Filter Tabs --}}
        <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-2.5 mb-8 md:mb-10">
            @foreach([
                'all'   => 'Semua Kategori (9)',
                'umkm'  => 'UMKM (F&B, Klinik, Jasa)',
                'brand' => 'Brand Retail & Properti',
                'b2b'   => 'Distributor, Supplier & Manufaktur',
            ] as $sKey => $sLabel)
            <button type="button"
                    @click="selectSeg('{{ $sKey }}')"
                    :class="seg === '{{ $sKey }}'
                        ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white border-transparent shadow-md'
                        : 'bg-white dark:bg-[#0d1f15] text-black/80 dark:text-white/80 border-gray-200 dark:border-white/10 hover:border-gray-400 dark:hover:border-[#9acb03]/40'"
                    class="px-4 py-2 rounded-full text-xs font-semibold border transition-all duration-200 cursor-pointer">
                {{ $sLabel }}
            </button>
            @endforeach
        </div>

        <p class="text-[11px] text-black/55 dark:text-white/45 mb-3 md:hidden">Geser kategori bisnis ke samping&nbsp;&rarr;</p>

        <div x-ref="segTrack"
             class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-5 md:overflow-visible">
            @foreach($businessSegments as $biz)
            <article x-show="seg === 'all' || seg === '{{ $biz['seg'] }}'"
                     class="w-[82vw] max-w-[335px] shrink-0 snap-start md:w-auto md:max-w-none bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-white/10 hover:border-[#009b4b]/50 dark:hover:border-[#9acb03]/40 rounded-2xl p-6 transition-all duration-300 hover:shadow-xl flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center text-white shadow-sm bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="{{ $biz['icon'] }}"/></svg>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-gray-100 text-black/75 dark:bg-white/10 dark:text-[#9acb03]">
                            {{ $biz['badge'] }}
                        </span>
                    </div>

                    <h3 class="font-bold text-black dark:text-white text-base sm:text-lg mb-2 leading-snug">
                        {{ $biz['title'] }}
                    </h3>
                    <p class="text-xs sm:text-sm text-black/75 dark:text-white/60 font-light leading-relaxed mb-4">
                        {{ $biz['desc'] }}
                    </p>
                </div>

                <div class="pt-3 border-t border-gray-100 dark:border-white/10 flex items-center justify-between gap-2">
                    <span class="text-[10px] uppercase tracking-wider font-semibold text-black/50 dark:text-white/45">Rekomendasi Funnel:</span>
                    <span class="text-[11px] font-bold text-[#009b4b] dark:text-[#9acb03] text-right">{{ $biz['objective'] }}</span>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== 5. PROSES OPTIMASI META ADS (STYLE IDENTIK city-process.blade.php) ===== --}}
<section class="py-16 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:bg-gradient-to-br dark:from-[#053d33] dark:to-[#075749]">
    <div class="container mx-auto px-4 lg:px-8 max-w-6xl">
        <div class="text-center mb-12">
            <span class="inline-block text-white/90 dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-3">Alur Optimasi</span>
            <h2 class="text-2xl md:text-3xl font-bold text-white mb-3">Cara Kami Mengelola Iklan Meta Anda</h2>
            <p class="text-white/90 dark:text-white/60 font-light text-sm">Terstruktur berbasis data tracking agar biaya per prospek semakin efisien</p>
        </div>

        @php
            $metaSteps = [
                ['num' => '01', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01', 'title' => 'Audit & Setup Pixel/CAPI', 'desc' => 'Memastikan Business Manager aman, Pixel & Conversions API aktif merekam event WhatsApp/Lead/Purchase.'],
                ['num' => '02', 'icon' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z', 'title' => 'Angle Hook & Ad Creative', 'desc' => 'Menyiapkan kombinasi angle copywriting problem-solution serta format gambar/Reels yang relevan dengan pasar.'],
                ['num' => '03', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'A/B Testing & Filter Lead', 'desc' => 'Menguji segmen audiens dingin (Cold) dan retargeting (Warm), mematikan iklan boros, dan menekan CPL.'],
                ['num' => '04', 'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6', 'title' => 'Scaling & Report ROAS', 'desc' => 'Meningkatkan anggaran pada materi iklan pemenang (winning ad) disertai laporan transparan berkala.'],
            ];
        @endphp

        <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar sm:mx-0 sm:px-0 sm:scroll-px-0 sm:py-0 sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:gap-5 sm:overflow-visible">
            @foreach($metaSteps as $i => $step)
            <div class="relative w-[78vw] max-w-[300px] shrink-0 snap-start sm:w-auto sm:max-w-none bg-gradient-to-br from-white via-gray-50 to-gray-100 dark:bg-none dark:bg-white/5 border border-white/60 dark:border-white/10 rounded-2xl p-6 sm:p-7 shadow-lg hover:shadow-2xl dark:hover:bg-white/10 dark:hover:border-[#9acb03]/30 transition-all group">
                @if($i < count($metaSteps) - 1)
                <div class="hidden lg:block absolute top-10 -right-2.5 w-5 h-0.5 bg-white/50 dark:bg-[#9acb03]/20 z-10"></div>
                @endif
                <div class="text-5xl font-bold mb-4 text-black/15 dark:text-[#9acb03]/20">{{ $step['num'] }}</div>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-4 bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:bg-none dark:bg-[#9acb03]/15">
                    <svg class="w-5 h-5 text-white dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $step['icon'] }}"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-black dark:text-white mb-2 text-sm">{{ $step['title'] }}</h3>
                <p class="text-black/80 dark:text-white/60 text-xs font-light leading-relaxed">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== 6. KONSULTASI FUNNEL META ADS GRATIS ===== --}}
@include('pages.landing.partials.city-consultation', ['serviceType' => 'meta-ads'])
