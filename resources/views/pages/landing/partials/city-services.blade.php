{{-- Interactive City Website Services Showcase (8 UI Preview Cards + Filter Tabs + Detail Modal) --}}
@php
    $kotaName = $cityConfig['name'] ?? 'Indonesia';
    $websiteSolutions = [
        [
            'id'       => 'profil',
            'cat'      => 'profil',
            'title'    => 'Profil Bisnis dan Perusahaan',
            'desc'     => "Profil, layanan, portofolio dan kontak dalam satu website resmi untuk bisnis di {$kotaName}.",
            'badge'    => 'Company Profile & Korporat',
            'duration' => '7-10 Hari Kerja',
            'ideal'    => 'PT, CV, Kontraktor, Konsultan, Manufaktur, Supplier B2B',
            'features' => [
                'Halaman Profil, Legalitas, Layanan, & Portofolio Proyek',
                'Struktur SEO Lokal siap bersaing di Google ' . $kotaName,
                'Integrasi langsung ke WhatsApp & Formulir Penawaran (RFQ)',
                'Panel Admin mudah untuk update konten mandiri',
            ],
        ],
        [
            'id'       => 'leads',
            'cat'      => 'profil',
            'title'    => 'Promosi dan Pengumpulan Leads',
            'desc'     => 'Landing page untuk iklan, penawaran, pendaftaran, atau formulir konsultasi.',
            'badge'    => 'Landing Page High Conversion',
            'duration' => '3-5 Hari Kerja',
            'ideal'    => 'Kampanye Google Ads, Meta Ads, Properti, Event, Klinik',
            'features' => [
                'Tata letak fokus persuasi & kecepatan muat di bawah 2 detik',
                'Formulir leads terstruktur & tombol CTA WhatsApp terukur',
                'Terintegrasi Google Tag Manager, GA4, & Meta Pixel',
                'Mobile-first UX untuk trafik pengguna smartphone',
            ],
        ],
        [
            'id'       => 'ecommerce',
            'cat'      => 'penjualan',
            'title'    => 'Katalog dan Toko Online',
            'desc'     => 'Katalog per kategori dengan order WhatsApp, keranjang, checkout dan pembayaran.',
            'badge'    => 'E-Commerce & Katalog B2B/B2C',
            'duration' => '14-21 Hari Kerja',
            'ideal'    => 'Retail, Distributor, Brand Fashion, Skincare, F&B, Sparepart',
            'features' => [
                'Pencarian produk, filter kategori, & varian produk lengkap',
                'Keranjang belanja, hitung ongkir otomatis, & checkout WA/Payment Gateway',
                'Manajemen stok, pesanan, & status pengiriman dari dashboard',
                'Optimasi gambar WebP agar katalog tetap ringan dibuka',
            ],
        ],
        [
            'id'       => 'booking',
            'cat'      => 'penjualan',
            'title'    => 'Booking dan Reservasi',
            'desc'     => 'Pemilihan jadwal dan reservasi untuk klinik, hotel, penyewaan, atau pelatihan.',
            'badge'    => 'Sistem Jadwal & Reservasi',
            'duration' => '10-18 Hari Kerja',
            'ideal'    => 'Klinik Kecantikan, Dokter, Hotel, Rental Mobil, Kursus',
            'features' => [
                'Kalender ketersediaan tanggal & slot jam secara real-time',
                'Pemilihan cabang, layanan, atau tenaga profesional',
                'Notifikasi konfirmasi booking ke admin & pelanggan',
                'Mencegah jadwal bentrok (double booking) otomatis',
            ],
        ],
        [
            'id'       => 'portal',
            'cat'      => 'sistem',
            'title'    => 'Membership dan Portal Pelanggan',
            'desc'     => 'Akun pengguna, konten khusus, riwayat transaksi dan area pelanggan.',
            'badge'    => 'Portal Member & LMS',
            'duration' => '14-25 Hari Kerja',
            'ideal'    => 'Kelas Online, Komunitas, Klien Agency, Distributor Reseller',
            'features' => [
                'Halaman login, registrasi, & manajemen profil akun pengguna',
                'Akses materi eksklusif, riwayat tagihan, & status layanan aktif',
                'Hak akses bertingkat sesuai paket keanggotaan (tier)',
                'Keamanan autentikasi terenkripsi & proteksi sesi',
            ],
        ],
        [
            'id'       => 'dashboard',
            'cat'      => 'sistem',
            'title'    => 'Dashboard dan Sistem Internal',
            'desc'     => 'Kelola data, laporan dan alur kerja operasional lewat sistem berbasis web.',
            'badge'    => 'Web App Custom (ERP / CRM)',
            'duration' => '21-45 Hari Kerja',
            'ideal'    => 'Operasional Pabrik, Logistik, Ekspedisi, Manajemen Proyek',
            'features' => [
                'Grafik analitik performa & rekap laporan harian/bulanan otomatis',
                'Alur kerja approval bertingkat & manajemen tugas tim',
                'Ekspor laporan Excel/PDF serta log aktivitas pengguna',
                'Arsitektur database modular sesuai SOP perusahaan Anda',
            ],
        ],
        [
            'id'       => 'multilang',
            'cat'      => 'sistem',
            'title'    => 'Multi-Lokasi dan Multi-Bahasa',
            'desc'     => 'Informasi cabang dan pilihan bahasa untuk audiens dari berbagai wilayah.',
            'badge'    => 'Multi-Cabang & Bilingual',
            'duration' => '10-16 Hari Kerja',
            'ideal'    => 'Ekspor-Impor, Perusahaan Multinasional, Franchise, Pariwisata',
            'features' => [
                'Pengalih bahasa (Indonesia / English / Mandarin) yang rapi & SEO-friendly',
                'Direktori lokasi cabang lengkap dengan peta & kontak tiap kota',
                'Struktur URL dan meta SEO terpisah per bahasa',
                'Konten dapat disesuaikan per region atau kantor cabang',
            ],
        ],
        [
            'id'       => 'integrasi',
            'cat'      => 'sistem',
            'title'    => 'Integrasi Sistem Bisnis',
            'desc'     => 'Terhubung dengan WhatsApp, payment gateway, CRM, ERP, atau API lain.',
            'badge'    => 'Integrasi API & Otomasi',
            'duration' => '7-21 Hari Kerja',
            'ideal'    => 'Bisnis Berkembang, E-Commerce Skala Besar, Korporasi',
            'features' => [
                'Sinkronisasi otomatis leads website ke CRM / Google Sheets / WA',
                'Integrasi payment gateway (Midtrans, Xendit, QRIS, Virtual Account)',
                'Koneksi REST API ke sistem ERP, akuntansi, atau kurir pengiriman',
                'Monitoring webhook & pencatatan status integrasi real-time',
            ],
        ],
    ];
@endphp

<section class="py-16 md:py-24 bg-gradient-to-b from-gray-50 via-white to-gray-50 dark:bg-none dark:bg-[#061009] border-t border-gray-200 dark:border-white/5"
         id="layanan"
         x-data="{
            activeTab: 'all',
            selectedItem: null,
            items: {{ Js::from($websiteSolutions) }},
            selectTab(tab) {
                this.activeTab = tab;
                if (this.$refs.track) { this.$refs.track.scrollLeft = 0; }
            },
            openModal(item) {
                this.selectedItem = item;
                document.body.classList.add('overflow-hidden');
            },
            closeModal() {
                this.selectedItem = null;
                document.body.classList.remove('overflow-hidden');
            }
         }"
         @keydown.escape.window="if (selectedItem) closeModal()">

    <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
        {{-- Section Heading --}}
        <div class="text-center max-w-3xl mx-auto mb-8 md:mb-10">
            <span class="inline-block text-xs font-semibold tracking-widest uppercase text-[#007a3b] dark:text-[#9acb03] mb-3">
                Layanan Website di {{ $kotaName }}
            </span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-black dark:text-white leading-tight mb-3">
                Dari Website Informasi hingga <span class="text-[#009b4b] dark:text-[#9acb03]">Sistem Bisnis</span>
            </h2>
            <p class="text-black/75 dark:text-white/65 text-sm sm:text-base font-light leading-relaxed">
                Bukan sekadar profil bisnis di {{ $kotaName }}. Fitur website bisa disesuaikan untuk promosi, penjualan, layanan pelanggan, hingga operasional.
            </p>
        </div>

        {{-- Interactive Category Tabs --}}
        <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-2.5 mb-8 md:mb-10">
            @foreach([
                'all'       => 'Semua Solusi (8)',
                'profil'    => 'Profil & Leads',
                'penjualan' => 'Toko Online & Booking',
                'sistem'    => 'Portal & Sistem Bisnis',
            ] as $tabKey => $tabLabel)
            <button type="button"
                    @click="selectTab('{{ $tabKey }}')"
                    :class="activeTab === '{{ $tabKey }}'
                        ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white border-transparent shadow-md'
                        : 'bg-white dark:bg-[#0d1f15] text-black/80 dark:text-white/80 border-gray-200 dark:border-white/10 hover:border-gray-400 dark:hover:border-[#9acb03]/40'"
                    class="px-4 py-2 rounded-full text-xs font-semibold border transition-all duration-200 cursor-pointer">
                {{ $tabLabel }}
            </button>
            @endforeach
        </div>

        <p class="text-[11px] text-black/55 dark:text-white/45 mb-3 md:hidden">Geser kartu untuk lihat preview UI &amp; tap untuk detail&nbsp;&rarr;</p>

        {{-- 8 Cards Grid (Desktop 4x2, Mobile Horizontal Swipe Carousel with scroll-px-4) --}}
        <div x-ref="track"
             class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-2 lg:grid-cols-4 md:gap-6 md:overflow-visible">
            @foreach($websiteSolutions as $sol)
            <article x-show="activeTab === 'all' || activeTab === '{{ $sol['cat'] }}'"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     @click="openModal(items.find(i => i.id === '{{ $sol['id'] }}'))"
                     role="button"
                     tabindex="0"
                     @keydown.enter.prevent="openModal(items.find(i => i.id === '{{ $sol['id'] }}'))"
                     class="group cursor-pointer w-[82vw] max-w-[325px] shrink-0 snap-start md:w-auto md:max-w-none flex flex-col focus:outline-none">

                {{-- Top Deep Forest/Emerald Interactive UI Stage --}}
                <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-[#053d33] via-[#042b23] to-[#021b16] dark:from-[#0a2d21] dark:via-[#071f17] dark:to-[#04120d] border border-emerald-900/20 dark:border-[#9acb03]/20 p-3.5 sm:p-4 shadow-md group-hover:shadow-2xl group-hover:-translate-y-1 transition-all duration-300 aspect-[16/11] flex items-center justify-center">
                    {{-- Ambient glow corners --}}
                    <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-[#7de71e]/25 blur-xl pointer-events-none group-hover:bg-[#7de71e]/40 transition-colors"></div>
                    <div class="absolute -bottom-6 -left-6 w-20 h-20 rounded-full bg-[#009b4b]/30 blur-xl pointer-events-none"></div>

                    {{-- Hover Pill Cue --}}
                    <span class="absolute top-2.5 right-2.5 z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-200 px-2 py-0.5 rounded-full bg-[#053d33]/90 border border-[#9acb03]/50 text-[#9acb03] text-[9px] font-bold tracking-wide shadow">
                        Lihat Detail
                    </span>

                    {{-- Bespoke Interactive Browser UI SVG per Solution --}}
                    @if($sol['id'] === 'profil')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="6" y="6" width="234" height="150" rx="9" fill="#ffffff"/>
                        <rect x="6" y="6" width="234" height="18" rx="9" fill="#f8fafc"/>
                        <rect x="6" y="16" width="234" height="8" fill="#f8fafc"/>
                        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/>
                        <circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/>
                        <circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
                        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Profil Perusahaan</text>
                        <rect x="134" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/>
                        <rect x="159" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/>
                        <rect x="184" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/>
                        {{-- Hero Building Banner --}}
                        <rect x="14" y="30" width="218" height="66" rx="6" fill="#e6f4ee"/>
                        <rect x="24" y="42" width="52" height="48" rx="4" fill="#075749" fill-opacity=".2"/>
                        <rect x="82" y="36" width="84" height="54" rx="4" fill="#009b4b" fill-opacity=".25"/>
                        <rect x="92" y="44" width="12" height="14" rx="2" fill="#ffffff" fill-opacity=".7"/>
                        <rect x="108" y="44" width="12" height="14" rx="2" fill="#ffffff" fill-opacity=".7"/>
                        <rect x="124" y="44" width="12" height="14" rx="2" fill="#ffffff" fill-opacity=".7"/>
                        <rect x="20" y="66" width="76" height="22" rx="5" fill="#ffffff" fill-opacity=".95"/>
                        <rect x="26" y="72" width="48" height="4" rx="2" fill="#0f172a"/>
                        <rect x="26" y="79" width="32" height="5" rx="2.5" fill="#009b4b"/>
                        {{-- Floating Badge Card --}}
                        <rect x="188" y="44" width="60" height="36" rx="7" fill="#ffffff" stroke="#e2e8f0"/>
                        <circle cx="218" cy="56" r="6" fill="#ecfdf5" stroke="#009b4b" stroke-width="1.2"/>
                        <text x="218" y="70" font-size="5.5" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Profil Bisnis</text>
                        {{-- Bottom 3 Info Cards --}}
                        <rect x="14" y="104" width="68" height="42" rx="5" fill="#f1f5f9"/>
                        <rect x="89" y="104" width="68" height="42" rx="5" fill="#f1f5f9"/>
                        <rect x="164" y="104" width="68" height="42" rx="5" fill="#f1f5f9"/>
                        <rect x="20" y="110" width="30" height="3.5" rx="1.75" fill="#053d33"/>
                        <rect x="95" y="110" width="28" height="3.5" rx="1.75" fill="#053d33"/>
                        <rect x="170" y="110" width="32" height="3.5" rx="1.75" fill="#053d33"/>
                        <rect x="20" y="120" width="56" height="20" rx="3" fill="#cbd5e1" fill-opacity=".5"/>
                        <rect x="95" y="120" width="56" height="20" rx="3" fill="#009b4b" fill-opacity=".2"/>
                        <rect x="170" y="120" width="56" height="20" rx="3" fill="#075749" fill-opacity=".2"/>
                    </svg>

                    @elseif($sol['id'] === 'leads')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="6" y="8" width="224" height="148" rx="9" fill="#ffffff"/>
                        <circle cx="16" cy="17" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="17" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="17" r="2.2" fill="#009b4b"/>
                        {{-- Left Copy Hero --}}
                        <rect x="16" y="28" width="204" height="118" rx="7" fill="#f0fdf4"/>
                        <text x="26" y="58" font-size="11.5" font-weight="800" fill="#0f172a" font-family="Montserrat, sans-serif">Solusi untuk</text>
                        <text x="26" y="73" font-size="11.5" font-weight="800" fill="#0f172a" font-family="Montserrat, sans-serif">bisnis Anda</text>
                        <rect x="26" y="82" width="68" height="4" rx="2" fill="#94a3b8" fill-opacity=".5"/>
                        <rect x="26" y="89" width="54" height="4" rx="2" fill="#94a3b8" fill-opacity=".35"/>
                        <rect x="26" y="102" width="58" height="16" rx="8" fill="#009b4b"/>
                        <text x="55" y="112.5" font-size="6.5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Konsultasi</text>
                        {{-- Consultant Portrait Accent --}}
                        <circle cx="136" cy="70" r="24" fill="#dcfce7"/>
                        <circle cx="136" cy="64" r="9" fill="#075749"/>
                        <path d="M121 90C121 81 127 77 136 77C145 77 151 81 151 90" fill="#053d33"/>
                        {{-- Floating Lead Form Overlay --}}
                        <rect x="166" y="24" width="84" height="122" rx="8" fill="#ffffff" stroke="#cbd5e1"/>
                        <text x="208" y="38" font-size="6.8" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Konsultasi Gratis</text>
                        <rect x="175" y="48" width="66" height="13" rx="3.5" fill="#f8fafc" stroke="#e2e8f0"/>
                        <rect x="175" y="67" width="66" height="13" rx="3.5" fill="#f8fafc" stroke="#e2e8f0"/>
                        <rect x="175" y="86" width="66" height="24" rx="3.5" fill="#f8fafc" stroke="#e2e8f0"/>
                        <rect x="175" y="118" width="66" height="16" rx="4" fill="#009b4b"/>
                        <text x="208" y="128.5" font-size="6.5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Kirim</text>
                    </svg>

                    @elseif($sol['id'] === 'ecommerce')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="8" y="6" width="222" height="148" rx="9" fill="#ffffff"/>
                        <circle cx="18" cy="14" r="2" fill="#cbd5e1"/><circle cx="24" cy="14" r="2" fill="#cbd5e1"/><circle cx="30" cy="14" r="2" fill="#009b4b"/>
                        {{-- Header + Search --}}
                        <rect x="14" y="22" width="210" height="16" rx="4" fill="#f8fafc"/>
                        <rect x="140" y="25" width="60" height="10" rx="5" fill="#ffffff" stroke="#e2e8f0"/>
                        <rect x="205" y="25" width="12" height="10" rx="3" fill="#009b4b"/>
                        {{-- Sidebar Filter --}}
                        <rect x="16" y="44" width="38" height="100" rx="5" fill="#f1f5f9"/>
                        <rect x="22" y="52" width="26" height="4" rx="2" fill="#009b4b" fill-opacity=".6"/>
                        <rect x="22" y="62" width="22" height="3.5" rx="1.75" fill="#94a3b8"/>
                        <rect x="22" y="71" width="24" height="3.5" rx="1.75" fill="#94a3b8"/>
                        <rect x="22" y="80" width="20" height="3.5" rx="1.75" fill="#94a3b8"/>
                        {{-- 4 Product Cards Grid --}}
                        @foreach([[60,44],[136,44],[60,96],[136,96]] as [$px,$py])
                        <rect x="{{ $px }}" y="{{ $py }}" width="68" height="46" rx="5" fill="#f8fafc" stroke="#e2e8f0" stroke-width=".8"/>
                        <rect x="{{ $px + 5 }}" y="{{ $py + 5 }}" width="58" height="24" rx="3" fill="#dcfce7"/>
                        <rect x="{{ $px + 5 }}" y="{{ $py + 33 }}" width="36" height="3.5" rx="1.75" fill="#64748b"/>
                        <rect x="{{ $px + 5 }}" y="{{ $py + 39 }}" width="24" height="3" rx="1.5" fill="#009b4b"/>
                        @endforeach
                        {{-- Floating Cart Checkout Drawer --}}
                        <rect x="172" y="66" width="80" height="84" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
                        <rect x="180" y="76" width="30" height="26" rx="4" fill="#ecfdf5"/>
                        <rect x="215" y="79" width="28" height="4" rx="2" fill="#0f172a"/>
                        <rect x="215" y="87" width="20" height="3.5" rx="1.75" fill="#009b4b"/>
                        <line x1="180" y1="112" x2="244" y2="112" stroke="#e2e8f0"/>
                        <rect x="180" y="120" width="64" height="18" rx="5" fill="#009b4b"/>
                        <text x="212" y="131.5" font-size="6.8" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Checkout</text>
                    </svg>

                    @elseif($sol['id'] === 'booking')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="8" y="6" width="222" height="148" rx="9" fill="#ffffff"/>
                        <circle cx="18" cy="14" r="2" fill="#cbd5e1"/><circle cx="24" cy="14" r="2" fill="#cbd5e1"/><circle cx="30" cy="14" r="2" fill="#009b4b"/>
                        {{-- Left Room / Clinic Preview Card --}}
                        <rect x="16" y="28" width="76" height="114" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
                        <rect x="22" y="34" width="64" height="44" rx="4" fill="#d1fae5"/>
                        <text x="22" y="92" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Klinik &amp; Layanan</text>
                        <rect x="22" y="98" width="44" height="3.5" rx="1.75" fill="#94a3b8"/>
                        <rect x="22" y="114" width="38" height="12" rx="4" fill="#053d33"/>
                        {{-- Center Calendar Picker --}}
                        <text x="104" y="38" font-size="6.8" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Pilih Tanggal</text>
                        <rect x="102" y="44" width="84" height="98" rx="6" fill="#ffffff" stroke="#e2e8f0"/>
                        @for($r=0;$r<4;$r++)
                            @for($c=0;$c<5;$c++)
                            @php $active = ($r===2 && $c===2); @endphp
                            <rect x="{{ 109 + $c*14 }}" y="{{ 56 + $r*18 }}" width="11" height="11" rx="2.5" fill="{{ $active ? '#009b4b' : '#f1f5f9' }}"/>
                            @endfor
                        @endfor
                        {{-- Right Floating Slot & Reservasi --}}
                        <rect x="176" y="54" width="76" height="72" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
                        <text x="214" y="68" font-size="6.5" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Pilih Jadwal</text>
                        <rect x="184" y="75" width="28" height="12" rx="3" fill="#053d33"/>
                        <text x="198" y="83" font-size="5.5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">10:00</text>
                        <rect x="216" y="75" width="28" height="12" rx="3" fill="#ecfdf5" stroke="#009b4b" stroke-width=".7"/>
                        <text x="230" y="83" font-size="5.5" font-weight="700" fill="#007a3b" text-anchor="middle" font-family="Montserrat, sans-serif">14:00</text>
                        <rect x="184" y="96" width="60" height="18" rx="5" fill="#009b4b"/>
                        <text x="214" y="107.5" font-size="6.5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Reservasi</text>
                    </svg>

                    @elseif($sol['id'] === 'portal')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="8" y="6" width="224" height="142" rx="9" fill="#ffffff"/>
                        <circle cx="18" cy="14" r="2" fill="#cbd5e1"/><circle cx="24" cy="14" r="2" fill="#cbd5e1"/><circle cx="30" cy="14" r="2" fill="#009b4b"/>
                        <text x="42" y="25" font-size="7.5" font-weight="800" fill="#0f172a" font-family="Montserrat, sans-serif">Portal Pelanggan</text>
                        {{-- Nav Pills --}}
                        <rect x="20" y="34" width="44" height="14" rx="4" fill="#009b4b"/>
                        <rect x="68" y="34" width="44" height="14" rx="4" fill="#f1f5f9"/>
                        <rect x="116" y="34" width="44" height="14" rx="4" fill="#f1f5f9"/>
                        {{-- Membership Emerald Card --}}
                        <rect x="20" y="56" width="96" height="72" rx="8" fill="#053d33"/>
                        <text x="32" y="75" font-size="6.5" font-weight="700" fill="#9acb03" font-family="Montserrat, sans-serif">Keanggotaan</text>
                        <rect x="32" y="88" width="52" height="14" rx="7" fill="#009b4b"/>
                        <text x="58" y="97.5" font-size="5.5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Member Aktif</text>
                        {{-- Status Rows --}}
                        <rect x="124" y="56" width="96" height="32" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
                        <text x="134" y="70" font-size="6" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Status Layanan</text>
                        <circle cx="206" cy="72" r="5" fill="#009b4b"/>
                        <rect x="124" y="94" width="96" height="32" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
                        <text x="134" y="108" font-size="6" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Riwayat Billing</text>
                        <circle cx="206" cy="110" r="5" fill="#009b4b"/>
                        {{-- Floating User Card Bottom --}}
                        <rect x="148" y="116" width="98" height="40" rx="8" fill="#ffffff" stroke="#cbd5e1"/>
                        <circle cx="168" cy="136" r="10" fill="#ecfdf5" stroke="#009b4b"/>
                        <text x="184" y="135" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Akun Anda</text>
                        <rect x="184" y="140" width="38" height="3.5" rx="1.75" fill="#7de71e"/>
                    </svg>

                    @elseif($sol['id'] === 'dashboard')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="8" y="6" width="224" height="148" rx="9" fill="#ffffff"/>
                        {{-- Dark Emerald Sidebar --}}
                        <rect x="8" y="6" width="54" height="148" rx="9" fill="#053d33"/>
                        <rect x="44" y="6" width="18" height="148" fill="#053d33"/>
                        <rect x="16" y="24" width="38" height="11" rx="3" fill="#009b4b"/>
                        <rect x="16" y="42" width="32" height="4" rx="2" fill="#ffffff" fill-opacity=".4"/>
                        <rect x="16" y="54" width="28" height="4" rx="2" fill="#ffffff" fill-opacity=".3"/>
                        <rect x="16" y="66" width="34" height="4" rx="2" fill="#ffffff" fill-opacity=".3"/>
                        {{-- Area Chart Box --}}
                        <rect x="70" y="18" width="152" height="62" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
                        <path d="M78 66L104 52L130 58L156 40L184 46L212 28L212 72L78 72Z" fill="#009b4b" fill-opacity=".16"/>
                        <polyline points="78,66 104,52 130,58 156,40 184,46 212,28" stroke="#009b4b" stroke-width="2" fill="none"/>
                        {{-- Bottom Table --}}
                        <rect x="70" y="88" width="110" height="54" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
                        <rect x="78" y="98" width="94" height="5" rx="2.5" fill="#cbd5e1"/>
                        <rect x="78" y="110" width="84" height="5" rx="2.5" fill="#e2e8f0"/>
                        <rect x="78" y="122" width="90" height="5" rx="2.5" fill="#e2e8f0"/>
                        {{-- Floating Alur Kerja Card --}}
                        <rect x="174" y="72" width="78" height="72" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
                        <text x="184" y="86" font-size="6.5" font-weight="800" fill="#0f172a" font-family="Montserrat, sans-serif">Alur Kerja</text>
                        @foreach([96, 112, 128] as $cy)
                        <rect x="184" y="{{ $cy }}" width="9" height="9" rx="2.5" fill="#009b4b"/>
                        <rect x="198" y="{{ $cy + 2.5 }}" width="44" height="4" rx="2" fill="#cbd5e1"/>
                        @endforeach
                    </svg>

                    @elseif($sol['id'] === 'multilang')
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="8" y="10" width="224" height="144" rx="9" fill="#ffffff"/>
                        <circle cx="18" cy="18" r="2" fill="#cbd5e1"/><circle cx="24" cy="18" r="2" fill="#cbd5e1"/><circle cx="30" cy="18" r="2" fill="#009b4b"/>
                        {{-- Cabang & Layanan Banner --}}
                        <rect x="18" y="34" width="204" height="54" rx="6" fill="#e6f4ee"/>
                        <rect x="26" y="42" width="82" height="14" rx="4" fill="#ffffff"/>
                        <text x="67" y="51.5" font-size="6" font-weight="700" fill="#053d33" text-anchor="middle" font-family="Montserrat, sans-serif">Cabang &amp; Layanan</text>
                        {{-- Language Switcher Floating Card --}}
                        <rect x="176" y="6" width="76" height="56" rx="7" fill="#ffffff" stroke="#cbd5e1"/>
                        <text x="186" y="21" font-size="6" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Bahasa</text>
                        <rect x="184" y="26" width="60" height="12" rx="3" fill="#ecfdf5" stroke="#009b4b" stroke-width=".7"/>
                        <text x="214" y="34.5" font-size="5.8" font-weight="700" fill="#007a3b" text-anchor="middle" font-family="Montserrat, sans-serif">Indonesia</text>
                        <text x="214" y="50" font-size="5.8" font-weight="600" fill="#64748b" text-anchor="middle" font-family="Montserrat, sans-serif">English</text>
                        {{-- 3 Location Pins Cards Bottom --}}
                        @foreach([18, 88, 158] as $lx)
                        <rect x="{{ $lx }}" y="96" width="64" height="48" rx="5" fill="#f8fafc" stroke="#e2e8f0"/>
                        <circle cx="{{ $lx + 14 }}" cy="112" r="5" fill="#009b4b"/>
                        <rect x="{{ $lx + 24 }}" y="109" width="28" height="4" rx="2" fill="#0f172a"/>
                        <rect x="{{ $lx + 10 }}" y="124" width="44" height="3.5" rx="1.75" fill="#cbd5e1"/>
                        <rect x="{{ $lx + 10 }}" y="132" width="34" height="3.5" rx="1.75" fill="#e2e8f0"/>
                        @endforeach
                    </svg>

                    @else
                    {{-- Integrasi Sistem Bisnis --}}
                    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                        <rect x="8" y="6" width="244" height="150" rx="9" fill="#ffffff"/>
                        <circle cx="18" cy="14" r="2" fill="#cbd5e1"/><circle cx="24" cy="14" r="2" fill="#cbd5e1"/><circle cx="30" cy="14" r="2" fill="#009b4b"/>
                        <text x="130" y="25" font-size="7" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Integrasi Sistem Bisnis</text>
                        {{-- Left Company Website Node --}}
                        <rect x="20" y="38" width="108" height="76" rx="7" fill="#f0fdf4" stroke="#009b4b" stroke-width="1"/>
                        <text x="74" y="54" font-size="6.5" font-weight="700" fill="#053d33" text-anchor="middle" font-family="Montserrat, sans-serif">Company Website</text>
                        <rect x="30" y="64" width="88" height="38" rx="4" fill="#d1fae5"/>
                        {{-- Connector Lines --}}
                        <path d="M128 76H152M152 44V132M152 44H172M152 72H172M152 102H172M152 132H172" stroke="#009b4b" stroke-width="1.4"/>
                        {{-- 4 Right Integration Nodes --}}
                        @foreach([[44,'CRM'],[72,'ERP'],[102,'Payment'],[132,'API']] as [$ny,$lbl])
                        <rect x="172" y="{{ $ny - 11 }}" width="66" height="22" rx="5" fill="#f8fafc" stroke="#cbd5e1"/>
                        <circle cx="185" cy="{{ $ny }}" r="4.5" fill="#009b4b"/>
                        <text x="196" y="{{ $ny + 2.5 }}" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">{{ $lbl }}</text>
                        <circle cx="228" cy="{{ $ny }}" r="3.5" fill="#7de71e"/>
                        @endforeach
                        {{-- Bottom Toggle Pill --}}
                        <rect x="34" y="122" width="82" height="20" rx="10" fill="#ffffff" stroke="#e2e8f0"/>
                        <text x="64" y="134.5" font-size="5.5" font-weight="700" fill="#007a3b" text-anchor="middle" font-family="Montserrat, sans-serif">Integrasi Aktif</text>
                        <rect x="94" y="127" width="16" height="9" rx="4.5" fill="#009b4b"/>
                        <circle cx="105" cy="131.5" r="3" fill="#ffffff"/>
                    </svg>
                    @endif
                </div>

                {{-- Card Text Below Stage --}}
                <div class="pt-4 px-1">
                    <h3 class="font-bold text-black dark:text-white text-base sm:text-[17px] leading-snug mb-1.5 group-hover:text-[#009b4b] dark:group-hover:text-[#9acb03] transition-colors">
                        {{ $sol['title'] }}
                    </h3>
                    <p class="text-black/70 dark:text-gray-400 text-xs sm:text-[13px] font-light leading-relaxed">
                        {{ $sol['desc'] }}
                    </p>
                </div>
            </article>
            @endforeach
        </div>
    </div>

    {{-- Interactive Solution Detail Modal --}}
    <div x-show="selectedItem !== null"
         style="display: none;"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[9999] flex items-end sm:items-center justify-center p-0 sm:p-4 bg-black/65 backdrop-blur-xs"
         @click.self="closeModal()">

        <div x-show="selectedItem !== null"
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-4 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             class="w-full sm:max-w-lg rounded-t-3xl sm:rounded-3xl bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/30 shadow-2xl overflow-hidden max-h-[90vh] overflow-y-auto">

            {{-- Modal Header --}}
            <div class="bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#053d33] dark:to-[#0a6d58] px-6 py-5 flex items-start justify-between gap-4">
                <div>
                    <span class="inline-block text-[10px] font-bold uppercase tracking-widest text-white/90 dark:text-[#9acb03] mb-1" x-text="selectedItem?.badge"></span>
                    <h3 class="text-xl font-bold text-white leading-snug" x-text="selectedItem?.title"></h3>
                </div>
                <button type="button" @click="closeModal()" aria-label="Tutup detail layanan"
                        class="w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 text-white flex items-center justify-center shrink-0 transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Modal Body --}}
            <div class="p-6 space-y-5">
                <p class="text-sm text-black/80 dark:text-gray-300 font-light leading-relaxed" x-text="selectedItem?.desc"></p>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="rounded-xl bg-gray-50 dark:bg-[#07160e] border border-gray-200 dark:border-white/10 p-3">
                        <span class="block text-[10px] uppercase tracking-wider text-black/55 dark:text-white/50 font-semibold mb-1">Estimasi Pengerjaan</span>
                        <span class="font-bold text-[#007a3b] dark:text-[#9acb03]" x-text="selectedItem?.duration"></span>
                    </div>
                    <div class="rounded-xl bg-gray-50 dark:bg-[#07160e] border border-gray-200 dark:border-white/10 p-3">
                        <span class="block text-[10px] uppercase tracking-wider text-black/55 dark:text-white/50 font-semibold mb-1">Area Layanan</span>
                        <span class="font-bold text-black dark:text-white">{{ $kotaName }} &amp; Nasional</span>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-black/65 dark:text-[#9acb03] mb-2.5">Fitur Utama yang Didapatkan</p>
                    <ul class="space-y-2">
                        <template x-for="(feat, idx) in (selectedItem?.features || [])" :key="idx">
                            <li class="flex items-start gap-2.5 text-xs sm:text-sm text-black/85 dark:text-gray-200 font-light leading-snug">
                                <svg class="w-4 h-4 mt-0.5 text-[#009b4b] dark:text-[#9acb03] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                                <span x-text="feat"></span>
                            </li>
                        </template>
                    </ul>
                </div>

                <div class="rounded-xl bg-emerald-50/70 dark:bg-[#07160e] border border-emerald-200/70 dark:border-[#9acb03]/20 p-3.5 text-xs">
                    <span class="font-semibold text-[#007a3b] dark:text-[#9acb03]">Cocok untuk: </span>
                    <span class="text-black/80 dark:text-gray-300" x-text="selectedItem?.ideal"></span>
                </div>

                <div class="flex flex-col sm:flex-row gap-2.5 pt-1">
                    <a :href="'https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp', '6285179982373')) }}?text=' + encodeURIComponent('Halo HVM Digital, saya tertarik membuat website ' + (selectedItem?.title || '') + ' di {{ $kotaName }}')"
                       target="_blank" rel="noopener"
                       class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white font-semibold text-sm shadow-md hover:opacity-95 transition-opacity">
                        <svg class="w-4 h-4" fill="currentColor"><use href="#icon-whatsapp"/></svg>
                        <span>Konsultasi Fitur Ini</span>
                    </a>
                    <a href="#harga-website"
                       @click="closeModal()"
                       class="inline-flex items-center justify-center px-5 py-3 rounded-xl border border-gray-300 dark:border-white/15 text-black dark:text-white text-sm font-medium hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                        Lihat Paket Harga
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
