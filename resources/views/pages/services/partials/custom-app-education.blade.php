{{-- Custom App & IT Solution Education, Interactive Modules, 3 Flagship Implementations, Process & Tiers --}}

{{-- ===== 1. PERBANDINGAN: CARA LAMA VS SISTEM CUSTOM HVM DIGITAL ===== --}}
<section class="py-14 md:py-20 bg-white dark:bg-[#0a1510] border-t border-gray-200 dark:border-white/5">
    <div class="container mx-auto px-4 lg:px-8 max-w-6xl space-y-6 md:space-y-8">
        <div class="text-center max-w-2xl mx-auto mb-2">
            <span
                class="inline-block text-xs font-semibold tracking-widest uppercase text-black dark:text-[#9acb03] mb-2">
                Efisiensi Operasional Nyata
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-black dark:text-white leading-tight">
                Spreadsheet Manual vs <span class="text-[#009b4b] dark:text-[#9acb03]">Sistem Custom HVM Digital</span>
            </h2>
            <p class="text-black/75 dark:text-white/60 text-sm font-light mt-2.5">
                Hentikan kebiasaan menginput ulang data antar divisi atau memaksakan SOP perusahaan mengikuti software
                SaaS yang kaku.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
            {{-- Card 1: Cara Lama --}}
            <div
                class="rounded-3xl p-6 sm:p-8 bg-gradient-to-br from-amber-50/80 via-gray-50 to-orange-50/70 dark:bg-none dark:bg-[#0d1a14] border border-amber-200/70 dark:border-white/10 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3.5 mb-5">
                        <span
                            class="w-10 h-10 rounded-xl bg-white dark:bg-white/10 border border-amber-200/80 dark:border-white/10 flex items-center justify-center shrink-0 shadow-2xs text-amber-600 dark:text-amber-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </span>
                        <div>
                            <span
                                class="block text-[10px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400">Cara
                                Lama</span>
                            <h3 class="text-lg sm:text-xl font-bold text-black dark:text-white tracking-tight">
                                Excel Terpisah &amp; Software Kaku
                            </h3>
                        </div>
                    </div>

                    <ul class="space-y-3 mb-6">
                        @foreach([
                                'Data stok, penjualan, dan keuangan tersebar di banyak file Excel',
                                'Input manual berulang antar admin memicu selisih hitung & salah kirim',
                                'SOP perusahaan terpaksa ikut alur aplikasi paket jadi yang kaku',
                                'Biaya langganan per user terus membengkak saat jumlah staf bertambah',
                            ] as $point)
                            <li
                                class="flex items-start gap-2.5 text-sm text-black/80 dark:text-white/75 font-normal leading-snug">
                                <svg class="w-4 h-4 mt-0.5 text-amber-600 dark:text-amber-400 shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div
                    class="rounded-2xl bg-white/80 dark:bg-black/20 border border-amber-200/60 dark:border-white/10 p-4 flex items-center justify-between gap-3">
                    <span class="text-xs font-medium text-black/70 dark:text-white/60">Dampak Operasional:</span>
                    <span
                        class="text-xs font-bold px-3 py-1 rounded-full bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300">Rekap
                        Lambat &amp; Rawan Selisih</span>
                </div>
            </div>

            {{-- Card 2: Solusi Custom HVM Digital --}}
            <div
                class="rounded-3xl p-6 sm:p-8 bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#053d33] dark:to-[#075749] border border-transparent dark:border-[#9acb03]/30 shadow-xl flex flex-col justify-between text-white">
                <div>
                    <div class="flex items-center gap-3.5 mb-5">
                        <span
                            class="w-10 h-10 rounded-xl bg-white/20 dark:bg-[#9acb03]/20 border border-white/25 dark:border-[#9acb03]/30 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-white dark:text-[#9acb03]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                        <div>
                            <span
                                class="block text-[10px] font-bold uppercase tracking-wider text-white/90 dark:text-[#9acb03]">Solusi
                                Terpusat</span>
                            <h3 class="text-lg sm:text-xl font-bold text-white tracking-tight">
                                Aplikasi Custom HVM Digital
                            </h3>
                        </div>
                    </div>

                    <ul class="space-y-3 mb-6">
                        @foreach([
                                '100% alur approval, form, dan laporan mengikuti SOP perusahaan Anda',
                                'Satu database terpusat real-time untuk seluruh cabang & divisi',
                                'Terhubung otomatis dengan WhatsApp, Payment Gateway, & ekspor PDF/Excel',
                                'Sistem dan source code menjadi aset penuh perusahaan tanpa biaya per user',
                            ] as $point)
                            <li class="flex items-start gap-2.5 text-sm text-white/95 font-normal leading-snug">
                                <svg class="w-4 h-4 mt-0.5 text-white dark:text-[#9acb03] shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div
                    class="rounded-2xl bg-white/15 dark:bg-[#9acb03]/15 border border-white/25 dark:border-[#9acb03]/25 p-4 flex items-center justify-between gap-3">
                    <span class="text-xs font-medium text-white/90">Dampak Operasional:</span>
                    <span
                        class="text-xs font-bold px-3 py-1 rounded-full bg-white text-black dark:bg-[#9acb03] dark:text-[#053d33]">Kontrol
                        Penuh Real-Time</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== 2. INTERACTIVE SHOWCASE: JENIS SISTEM YANG DAPAT DIBANGUN ===== --}}
@php
    $customAppModules = [
        [
            'id' => 'erp',
            'cat' => 'operasional',
            'title' => 'Sistem ERP & Manajemen Gudang',
            'desc' => 'Kontrol stok multi-cabang, alur PO/DO, mutasi gudang, hingga approval berjenjang dalam satu sistem.',
            'badge' => 'Enterprise Resource Planning',
            'duration' => '4-8 Minggu',
            'ideal' => 'Distributor, Pabrik, Kontraktor, Supplier B2B Multi-Cabang',
            'features' => [
                'Tracking stok masuk/keluar per gudang & cabang secara real-time',
                'Alur pengajuan PO, surat jalan, faktur, dan approval manajer bertingkat',
                'Laporan HPP, piutang/hutang, dan export laporan Excel / PDF instan',
                'Hak akses staf dibatasi per divisi lengkap dengan log aktivitas (audit trail)',
            ],
        ],
        [
            'id' => 'pos',
            'cat' => 'penjualan',
            'title' => 'Aplikasi Kasir & Inventory (POS)',
            'desc' => 'Sistem kasir multi-outlet dengan pemotongan stok otomatis, QRIS, cetak struk thermal, dan rekap shift.',
            'badge' => 'Smart POS & Outlet System',
            'duration' => '3-5 Minggu',
            'ideal' => 'Retail, Toko Bahan Bangunan, Klinik, Apotek, F&B Multi-Outlet',
            'features' => [
                'Layar kasir cepat dengan scanner barcode, QRIS, dan cetak struk thermal',
                'Potong stok otomatis per transaksi atau resep/komposisi bahan baku',
                'Rekap tutup kasir per shift untuk mencegah selisih setoran harian',
                'Dasbor pantau omzet seluruh cabang langsung dari smartphone pemilik',
            ],
        ],
        [
            'id' => 'crm',
            'cat' => 'penjualan',
            'title' => 'CRM, Sales Pipeline & Portal Klien',
            'desc' => 'Kelola prospek dari iklan, follow-up sales, pembuatan quotation 1 klik, hingga portal histori klien.',
            'badge' => 'Sales CRM & B2B Portal',
            'duration' => '3-6 Minggu',
            'ideal' => 'Perusahaan B2B, Jasa Konsultan, Properti, Agensi, Supplier',
            'features' => [
                'Kanban pipeline prospek dari lead masuk, follow-up, penawaran, hingga closing',
                'Generator penawaran harga (Quotation) & invoice PDF otomatis berlogo perusahaan',
                'Database pelanggan aman tersimpan di server perusahaan (tidak terbawa saat sales keluar)',
                'Pengingat jadwal follow-up & notifikasi WhatsApp otomatis ke tim sales',
            ],
        ],
        [
            'id' => 'hris',
            'cat' => 'operasional',
            'title' => 'HRIS, Absensi GPS & Payroll',
            'desc' => 'Absensi foto & radius GPS karyawan kantor maupun lapangan, pengajuan cuti/lembur, hingga hitung gaji.',
            'badge' => 'Human Resource System',
            'duration' => '3-6 Minggu',
            'ideal' => 'Perusahaan dengan Tim Lapangan, Teknisi, Pabrik, & Multi-Shift',
            'features' => [
                'Absensi berbasis radius koordinat GPS + validasi foto selfie real-time',
                'Pengajuan izin, sakit, cuti, dan klaim reimbursement online tanpa kertas',
                'Rekap keterlambatan & lembur otomatis tersambung ke perhitungan slip gaji',
                'Mendukung jadwal kerja shift pabrik, outlet, maupun jam kantor reguler',
            ],
        ],
        [
            'id' => 'mobile',
            'cat' => 'mobile',
            'title' => 'Aplikasi Mobile Android & iOS',
            'desc' => 'Aplikasi native/hybrid untuk kurir, teknisi lapangan, mitra reseller, maupun pelanggan setia Anda.',
            'badge' => 'Android & iOS App',
            'duration' => '5-10 Minggu',
            'ideal' => 'Logistik, Layanan Home-Service, Komunitas, Membership Pelanggan',
            'features' => [
                'Terhubung real-time ke sistem web admin terpusat melalui REST API',
                'Notifikasi push instan untuk update status order atau tugas lapangan',
                'Upload bukti foto serah terima, tanda tangan digital, & tracking tugas',
                'Siap rilis ke Google Play Store, Apple App Store, atau distribusi internal APK',
            ],
        ],
        [
            'id' => 'api',
            'cat' => 'mobile',
            'title' => 'Integrasi API, Payment & Fitur AI',
            'desc' => 'Hubungkan website atau aplikasi perusahaan ke WhatsApp API, Payment Gateway, akuntansi, dan asisten AI.',
            'badge' => 'API Middleware & AI Automation',
            'duration' => '2-4 Minggu',
            'ideal' => 'Perusahaan dengan Banyak Sistem Terpisah yang Ingin Disinkronkan',
            'features' => [
                'Integrasi pembayaran otomatis (QRIS, Virtual Account, E-Wallet, Kartu)',
                'Notifikasi transaksi & tagihan jatuh tempo otomatis ke WhatsApp pelanggan',
                'Sinkronisasi data antar aplikasi eksisting melalui REST API & Webhook',
                'Penambahan fitur cerdas AI untuk rangkuman data, pencarian dokumen, & CS bot',
            ],
        ],
    ];
@endphp
<section
    class="py-16 md:py-20 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#061009] border-t border-gray-200 dark:border-white/5"
    id="solusi-aplikasi" x-data="{
            activeTab: 'all',
            selected: null,
            items: @js($customAppModules),
            openModal(item) { this.selected = item; document.body.style.overflow = 'hidden'; },
            closeModal() { this.selected = null; document.body.style.overflow = ''; },
            selectTab(tab) {
                this.activeTab = tab;
                this.$nextTick(() => { if (this.$refs.track) this.$refs.track.scrollTo({ left: 0, behavior: 'smooth' }); });
            }
         }" @keydown.escape.window="if (selected) closeModal()">
    <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
        <div class="text-center max-w-3xl mx-auto mb-8 md:mb-10">
            <span
                class="inline-block text-black dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-3">
                Arsitektur Sesuai Kebutuhan
            </span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-black dark:text-white mb-3 leading-tight">
                Jenis Aplikasi yang Bisa Kami Bangun
            </h2>
            <p class="text-black/80 dark:text-gray-400 text-sm sm:text-base font-light">
                Klik kartu di bawah untuk melihat cakupan modul, estimasi pengerjaan, dan kecocokannya dengan alur
                bisnis Anda.
            </p>
        </div>

        {{-- Interactive Filter Tabs --}}
        <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-2.5 mb-8 md:mb-10">
            @foreach([
                    'all' => 'Semua Solusi (6)',
                    'operasional' => 'Operasional, ERP & HRIS',
                    'penjualan' => 'Kasir POS & CRM',
                    'mobile' => 'Mobile App & API/AI',
                ] as $tabKey => $tabLabel)
                <button type="button" @click="selectTab('{{ $tabKey }}')"
                    :class="activeTab === '{{ $tabKey }}'
                                            ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white border-transparent shadow-md'
                                            : 'bg-white dark:bg-[#0d1f15] text-black/80 dark:text-white/80 border-gray-200 dark:border-white/10 hover:border-gray-400 dark:hover:border-[#9acb03]/40'"
                    class="px-4 py-2 rounded-full text-xs font-semibold border transition-all duration-200 cursor-pointer">
                    {{ $tabLabel }}
                </button>
            @endforeach
        </div>

        <p class="text-[11px] text-black/55 dark:text-white/45 mb-3 md:hidden">Geser kartu ke samping &amp; tap untuk
            lihat detail modul&nbsp;&rarr;</p>

        {{-- 6 Cards Grid (Mobile Swipe Carousel, Desktop 3-Column Grid) --}}
        <div x-ref="track"
            class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-6 md:overflow-visible">
            @foreach($customAppModules as $mod)
                <article x-show="activeTab === 'all' || activeTab === '{{ $mod['cat'] }}'"
                    x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    @click="openModal(items.find(i => i.id === '{{ $mod['id'] }}'))" role="button" tabindex="0"
                    @keydown.enter.prevent="openModal(items.find(i => i.id === '{{ $mod['id'] }}'))"
                    class="group cursor-pointer w-[82vw] max-w-[330px] shrink-0 snap-start md:w-auto md:max-w-none flex flex-col focus:outline-none">

                    {{-- Deep Forest Interactive UI Stage (Seragam Surabaya) --}}
                    <div
                        class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-[#053d33] via-[#042b23] to-[#021b16] dark:from-[#0a2d21] dark:via-[#071f17] dark:to-[#04120d] border border-emerald-900/20 dark:border-[#9acb03]/20 p-3.5 sm:p-4 shadow-md group-hover:shadow-2xl group-hover:-translate-y-1 transition-all duration-300 aspect-[16/10] flex items-center justify-center">
                        <div
                            class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-[#7de71e]/25 blur-xl pointer-events-none group-hover:bg-[#7de71e]/40 transition-colors">
                        </div>
                        <div
                            class="absolute -bottom-6 -left-6 w-20 h-20 rounded-full bg-[#009b4b]/30 blur-xl pointer-events-none">
                        </div>

                        @if($mod['id'] === 'erp')
                            <svg viewBox="0 0 260 165" fill="none"
                                class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                                <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff" />
                                <circle cx="16" cy="15" r="2.2" fill="#cbd5e1" />
                                <circle cx="23" cy="15" r="2.2" fill="#cbd5e1" />
                                <circle cx="30" cy="15" r="2.2" fill="#009b4b" />
                                <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a"
                                    font-family="Montserrat, sans-serif">ERP &amp; Gudang Terpusat</text>
                                <rect x="14" y="27" width="40" height="120" rx="5" fill="#053d33" />
                                @foreach([36, 52, 68, 84] as $sy)
                                    <rect x="20" y="{{ $sy }}" width="28" height="8" rx="3" fill="#ffffff"
                                        fill-opacity="{{ $sy === 36 ? '.9' : '.2' }}" />
                                @endforeach
                                <rect x="60" y="27" width="76" height="44" rx="5" fill="#e6f4ee" />
                                <text x="68" y="42" font-size="5.5" font-weight="700" fill="#053d33"
                                    font-family="Montserrat, sans-serif">Stok 4 Gudang</text>
                                <text x="68" y="59" font-size="9.5" font-weight="800" fill="#009b4b"
                                    font-family="Montserrat, sans-serif">Sync Real-Time</text>
                                <rect x="142" y="27" width="76" height="44" rx="5" fill="#f8fafc" stroke="#e2e8f0" />
                                <text x="150" y="42" font-size="5.5" font-weight="700" fill="#0f172a"
                                    font-family="Montserrat, sans-serif">PO &amp; Approval</text>
                                <rect x="150" y="50" width="48" height="12" rx="4" fill="#009b4b" />
                                <rect x="60" y="77" width="158" height="70" rx="5" fill="#f8fafc" stroke="#e2e8f0" />
                                <rect x="68" y="86" width="140" height="13" rx="3" fill="#ffffff" />
                                <rect x="68" y="104" width="140" height="13" rx="3" fill="#ffffff" />
                                <rect x="68" y="122" width="140" height="13" rx="3" fill="#ecfdf5" />
                                <rect x="178" y="64" width="74" height="48" rx="8" fill="#ffffff" stroke="#009b4b"
                                    stroke-width="1.2" />
                                <text x="215" y="82" font-size="5.8" font-weight="800" fill="#0f172a" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">Multi-Cabang</text>
                                <rect x="190" y="90" width="50" height="13" rx="4" fill="#053d33" />
                                <text x="215" y="98.5" font-size="5.2" font-weight="700" fill="#7de71e" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">Audit Trail</text>
                            </svg>

                        @elseif($mod['id'] === 'pos')
                            <svg viewBox="0 0 260 165" fill="none"
                                class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                                <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff" />
                                <circle cx="16" cy="15" r="2.2" fill="#cbd5e1" />
                                <circle cx="23" cy="15" r="2.2" fill="#cbd5e1" />
                                <circle cx="30" cy="15" r="2.2" fill="#009b4b" />
                                <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a"
                                    font-family="Montserrat, sans-serif">Kasir &amp; Outlet POS</text>
                                @foreach([[14, 28], [74, 28], [14, 80], [74, 80]] as [$px, $py])
                                    <rect x="{{ $px }}" y="{{ $py }}" width="54" height="46" rx="5" fill="#f8fafc"
                                        stroke="#e2e8f0" />
                                    <rect x="{{ $px + 5 }}" y="{{ $py + 5 }}" width="44" height="22" rx="3" fill="#e6f4ee" />
                                    <rect x="{{ $px + 5 }}" y="{{ $py + 31 }}" width="30" height="3.5" rx="1.75" fill="#0f172a" />
                                    <rect x="{{ $px + 5 }}" y="{{ $py + 37 }}" width="22" height="3" rx="1.5" fill="#009b4b" />
                                @endforeach
                                <rect x="136" y="28" width="84" height="118" rx="6" fill="#053d33" />
                                <text x="144" y="40" font-size="5.8" font-weight="700" fill="#ffffff"
                                    font-family="Montserrat, sans-serif">Struk Kasir #042</text>
                                <rect x="144" y="48" width="68" height="12" rx="3" fill="#ffffff" fill-opacity=".12" />
                                <rect x="144" y="64" width="68" height="12" rx="3" fill="#ffffff" fill-opacity=".12" />
                                <text x="144" y="99" font-size="6" font-weight="700" fill="#7de71e"
                                    font-family="Montserrat, sans-serif">Total: Rp 245.000</text>
                                <rect x="144" y="108" width="68" height="14" rx="4" fill="#009b4b" />
                                <text x="178" y="117" font-size="5.5" font-weight="700" fill="#ffffff" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">QRIS &amp; Cetak</text>
                                <rect x="180" y="38" width="72" height="46" rx="8" fill="#ffffff" stroke="#009b4b"
                                    stroke-width="1.2" />
                                <text x="216" y="54" font-size="5.8" font-weight="800" fill="#0f172a" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">Stok Outlet</text>
                                <rect x="190" y="61" width="52" height="13" rx="4" fill="#ecfdf5" />
                                <text x="216" y="69.5" font-size="5.2" font-weight="700" fill="#007a3b" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">Shift Aman</text>
                            </svg>

                        @elseif($mod['id'] === 'crm')
                            <svg viewBox="0 0 260 165" fill="none"
                                class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                                <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff" />
                                <circle cx="16" cy="15" r="2.2" fill="#cbd5e1" />
                                <circle cx="23" cy="15" r="2.2" fill="#cbd5e1" />
                                <circle cx="30" cy="15" r="2.2" fill="#009b4b" />
                                <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a"
                                    font-family="Montserrat, sans-serif">CRM &amp; Sales Pipeline</text>
                                @foreach([['x' => 14, 't' => 'Prospek'], ['x' => 84, 't' => 'Penawaran'], ['x' => 154, 't' => 'Closing']] as $col)
                                    <rect x="{{ $col['x'] }}" y="28" width="64" height="116" rx="5" fill="#f8fafc"
                                        stroke="#e2e8f0" />
                                    <text x="{{ $col['x'] + 7 }}" y="40" font-size="5.5" font-weight="700" fill="#053d33"
                                        font-family="Montserrat, sans-serif">{{ $col['t'] }}</text>
                                    <rect x="{{ $col['x'] + 6 }}" y="48" width="52" height="24" rx="4" fill="#e6f4ee" />
                                    <rect x="{{ $col['x'] + 6 }}" y="77" width="52" height="24" rx="4" fill="#ffffff"
                                        stroke="#cbd5e1" />
                                    <rect x="{{ $col['x'] + 6 }}" y="106" width="52" height="24" rx="4" fill="#ffffff"
                                        stroke="#cbd5e1" />
                                @endforeach
                                <rect x="174" y="48" width="78" height="62" rx="8" fill="#ffffff" stroke="#009b4b"
                                    stroke-width="1.2" />
                                <text x="213" y="64" font-size="5.8" font-weight="800" fill="#0f172a" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">Auto Quotation</text>
                                <rect x="184" y="72" width="58" height="11" rx="3" fill="#ecfdf5" />
                                <text x="213" y="79.5" font-size="5" font-weight="700" fill="#007a3b" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">PDF 1 Klik</text>
                                <rect x="184" y="88" width="58" height="13" rx="4" fill="#053d33" />
                                <text x="213" y="96.5" font-size="5.2" font-weight="700" fill="#7de71e" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">Notif WA Sales</text>
                            </svg>

                        @elseif($mod['id'] === 'hris')
                            <svg viewBox="0 0 260 165" fill="none"
                                class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                                <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff" />
                                <circle cx="16" cy="15" r="2.2" fill="#cbd5e1" />
                                <circle cx="23" cy="15" r="2.2" fill="#cbd5e1" />
                                <circle cx="30" cy="15" r="2.2" fill="#009b4b" />
                                <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a"
                                    font-family="Montserrat, sans-serif">HRIS, Absensi GPS &amp; Payroll</text>
                                <rect x="14" y="28" width="96" height="116" rx="6" fill="#053d33" />
                                <circle cx="62" cy="64" r="22" fill="#009b4b" fill-opacity=".28" stroke="#7de71e"
                                    stroke-dasharray="3 2" />
                                <circle cx="62" cy="64" r="7" fill="#7de71e" />
                                <text x="62" y="102" font-size="6" font-weight="700" fill="#ffffff" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">Check-In Radius 50m</text>
                                <rect x="28" y="112" width="68" height="16" rx="4" fill="#009b4b" />
                                <text x="62" y="122" font-size="5.5" font-weight="700" fill="#ffffff" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">Lokasi Terverifikasi</text>
                                <rect x="118" y="28" width="102" height="54" rx="6" fill="#f8fafc" stroke="#e2e8f0" />
                                <text x="128" y="42" font-size="5.8" font-weight="700" fill="#0f172a"
                                    font-family="Montserrat, sans-serif">Cuti &amp; Lembur</text>
                                <rect x="128" y="50" width="80" height="10" rx="3" fill="#e6f4ee" />
                                <rect x="128" y="64" width="64" height="10" rx="3" fill="#ffffff" stroke="#cbd5e1" />
                                <rect x="118" y="88" width="102" height="56" rx="6" fill="#e6f4ee" />
                                <text x="128" y="104" font-size="5.8" font-weight="700" fill="#053d33"
                                    font-family="Montserrat, sans-serif">Slip Gaji Otomatis</text>
                                <text x="128" y="122" font-size="8.5" font-weight="800" fill="#009b4b"
                                    font-family="Montserrat, sans-serif">PDF Ready</text>
                            </svg>

                        @elseif($mod['id'] === 'mobile')
                            <svg viewBox="0 0 260 165" fill="none"
                                class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                                <rect x="24" y="14" width="82" height="140" rx="12" fill="#ffffff" stroke="#e2e8f0" />
                                <rect x="49" y="19" width="32" height="4" rx="2" fill="#cbd5e1" />
                                <rect x="32" y="29" width="66" height="40" rx="6" fill="#053d33" />
                                <rect x="39" y="38" width="36" height="4.5" rx="2.25" fill="#7de71e" />
                                <rect x="39" y="47" width="46" height="3.5" rx="1.75" fill="#ffffff" fill-opacity=".6" />
                                <rect x="32" y="75" width="30" height="32" rx="5" fill="#e6f4ee" />
                                <rect x="68" y="75" width="30" height="32" rx="5" fill="#f1f5f9" />
                                <rect x="32" y="114" width="66" height="28" rx="5" fill="#f8fafc" stroke="#e2e8f0" />
                                <rect x="94" y="8" width="90" height="150" rx="14" fill="#ffffff" stroke="#009b4b"
                                    stroke-width="1.3" />
                                <rect x="123" y="14" width="32" height="5" rx="2.5" fill="#0f172a" />
                                <rect x="102" y="25" width="74" height="48" rx="7" fill="#e6f4ee" />
                                <text x="110" y="41" font-size="6.5" font-weight="800" fill="#053d33"
                                    font-family="Montserrat, sans-serif">Mobile App</text>
                                <rect x="110" y="53" width="44" height="10" rx="5" fill="#009b4b" />
                                <rect x="102" y="80" width="74" height="28" rx="5" fill="#f1f5f9" />
                                <rect x="102" y="114" width="74" height="32" rx="5" fill="#053d33" />
                                <text x="139" y="133" font-size="5.8" font-weight="700" fill="#7de71e" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">Sync Web Admin</text>
                                <rect x="174" y="44" width="78" height="72" rx="8" fill="#ffffff" stroke="#e2e8f0" />
                                <text x="213" y="60" font-size="6" font-weight="800" fill="#0f172a" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">Android &amp; iOS</text>
                                <rect x="184" y="68" width="58" height="15" rx="4" fill="#ecfdf5" />
                                <text x="213" y="78" font-size="5.3" font-weight="700" fill="#053d33" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">Play Store</text>
                                <rect x="184" y="89" width="58" height="15" rx="4" fill="#0f172a" />
                                <text x="213" y="99" font-size="5.3" font-weight="700" fill="#ffffff" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">App Store</text>
                            </svg>

                        @else
                            <svg viewBox="0 0 260 165" fill="none"
                                class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                                <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff" />
                                <circle cx="16" cy="15" r="2.2" fill="#cbd5e1" />
                                <circle cx="23" cy="15" r="2.2" fill="#cbd5e1" />
                                <circle cx="30" cy="15" r="2.2" fill="#009b4b" />
                                <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a"
                                    font-family="Montserrat, sans-serif">Integrasi API, Payment &amp; AI</text>
                                <rect x="14" y="30" width="80" height="114" rx="7" fill="#e6f4ee" stroke="#009b4b"
                                    stroke-opacity=".35" />
                                <text x="54" y="62" font-size="6.5" font-weight="800" fill="#053d33" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">Sistem Anda</text>
                                <rect x="26" y="72" width="56" height="14" rx="4" fill="#053d33" />
                                <text x="54" y="81" font-size="5.2" font-weight="700" fill="#7de71e" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">REST API Hub</text>
                                @foreach([[140, 30, 'WhatsApp API'], [140, 60, 'Payment QRIS/VA'], [140, 90, 'Software Akuntansi'], [140, 120, 'AI &amp; Otomasi']] as [$bx, $by, $bl])
                                    <path d="M94 79H140" stroke="#009b4b" stroke-width="1.4" stroke-opacity=".4" />
                                    <rect x="{{ $bx }}" y="{{ $by }}" width="82" height="24" rx="5" fill="#f8fafc"
                                        stroke="#cbd5e1" />
                                    <circle cx="{{ $bx + 12 }}" cy="{{ $by + 12 }}" r="3.5" fill="#009b4b" />
                                    <text x="{{ $bx + 21 }}" y="{{ $by + 14 }}" font-size="5.4" font-weight="700" fill="#0f172a"
                                        font-family="Montserrat, sans-serif">{{ $bl }}</text>
                                @endforeach
                                <rect x="182" y="42" width="70" height="44" rx="8" fill="#053d33" stroke="#9acb03" />
                                <text x="217" y="61" font-size="6" font-weight="800" fill="#7de71e" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">Real-Time</text>
                                <text x="217" y="73" font-size="5.2" font-weight="600" fill="#ffffff" text-anchor="middle"
                                    font-family="Montserrat, sans-serif">200 OK Sync</text>
                            </svg>
                        @endif
                    </div>

                    {{-- Title & Short Description Below Stage (Seragam city-services, tanpa badge penutup) --}}
                    <div class="pt-3.5 px-1">
                        <h3
                            class="text-black dark:text-white font-bold text-base mb-1.5 group-hover:text-[#009b4b] dark:group-hover:text-[#9acb03] transition-colors">
                            {{ $mod['title'] }}
                        </h3>
                        <p class="text-black/75 dark:text-white/60 text-xs sm:text-sm font-light leading-relaxed">
                            {{ $mod['desc'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    {{-- Interactive Solution Detail Modal --}}
    <div x-cloak x-show="selected" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" @click.self="closeModal()"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-xs">
        <div x-show="selected" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            class="relative w-full max-w-lg rounded-3xl bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/30 shadow-2xl overflow-hidden">
            <div
                class="bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#053d33] dark:to-[#075749] p-6 text-white relative">
                <button type="button" @click="closeModal()" aria-label="Tutup detail"
                    class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center text-white transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <span
                    class="inline-block text-[10px] font-bold uppercase tracking-widest bg-white/20 dark:bg-[#9acb03]/20 dark:text-[#9acb03] px-3 py-1 rounded-full mb-2.5"
                    x-text="selected?.badge"></span>
                <h3 class="text-xl sm:text-2xl font-bold text-white leading-snug pr-8" x-text="selected?.title"></h3>
                <p class="text-white/90 text-xs sm:text-sm font-light mt-1.5" x-text="selected?.desc"></p>
            </div>

            <div class="p-6 space-y-5 max-h-[65vh] overflow-y-auto">
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div
                        class="rounded-xl bg-gray-50 dark:bg-[#08150e] border border-gray-200/80 dark:border-white/10 p-3">
                        <span
                            class="block text-black/50 dark:text-white/40 text-[10px] uppercase font-semibold mb-0.5">Estimasi
                            Pengerjaan</span>
                        <span class="font-bold text-black dark:text-[#9acb03]" x-text="selected?.duration"></span>
                    </div>
                    <div
                        class="rounded-xl bg-gray-50 dark:bg-[#08150e] border border-gray-200/80 dark:border-white/10 p-3">
                        <span
                            class="block text-black/50 dark:text-white/40 text-[10px] uppercase font-semibold mb-0.5">Cocok
                            Untuk</span>
                        <span class="font-semibold text-black dark:text-white line-clamp-2"
                            x-text="selected?.ideal"></span>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-black/60 dark:text-white/50 mb-3">Modul
                        &amp; Kapabilitas Utama:</p>
                    <ul class="space-y-2.5">
                        <template x-for="(feat, idx) in (selected?.features || [])" :key="idx">
                            <li class="flex items-start gap-2.5 text-sm text-black/85 dark:text-gray-200 font-light">
                                <span
                                    class="w-5 h-5 rounded-full bg-emerald-50 dark:bg-[#9acb03]/15 text-[#009b4b] dark:text-[#9acb03] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <span x-text="feat"></span>
                            </li>
                        </template>
                    </ul>
                </div>

                <div class="pt-2 flex flex-col sm:flex-row gap-2.5">
                    <a :href="'https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp', '6285179982373')) }}?text=' + encodeURIComponent('Halo HVM Digital, saya ingin konsultasi pembuatan ' + (selected?.title || 'Aplikasi Custom'))"
                        target="_blank" rel="noopener noreferrer"
                        class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white font-semibold text-sm px-5 py-3.5 rounded-xl hover:scale-[1.02] transition-all shadow-md">
                        <svg class="w-4 h-4 shrink-0" fill="currentColor">
                            <use href="#icon-whatsapp" />
                        </svg>
                        <span>Konsultasi Sistem Ini</span>
                    </a>
                    <button type="button" @click="closeModal()"
                        class="px-5 py-3.5 rounded-xl bg-gray-100 dark:bg-white/5 text-black/80 dark:text-white/80 text-sm font-medium hover:bg-gray-200 dark:hover:bg-white/10 transition-colors cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== 3. SHOWCASE 3 APLIKASI TERIMPLEMENTASI (MENGUBAH 3 PROYEK JADI KEKUATAN) ===== --}}
<section class="py-16 md:py-20 bg-white dark:bg-[#0a1510] border-t border-gray-200 dark:border-white/5">
    <div class="container mx-auto px-4 lg:px-8 max-w-6xl">
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-12">
            <span
                class="inline-block text-xs font-semibold tracking-widest uppercase text-black dark:text-[#9acb03] mb-3">
                Studi Kasus Nyata
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-black dark:text-white mb-3 leading-tight">
                3 Aplikasi Custom yang Telah Berjalan
            </h2>
            <p class="text-black/80 dark:text-gray-400 text-sm font-light">
                Setiap sistem kami rancang fokus memotong pekerjaan manual berulang dan memberikan data akurat secara
                real-time bagi pemilik bisnis.
            </p>
            <p class="text-[11px] text-black/55 dark:text-white/45 mt-3 md:hidden">Geser studi kasus ke
                samping&nbsp;&rarr;</p>
        </div>

        @php
            $flagshipCases = [
                [
                    'num' => '01',
                    'sector' => 'Sektor Distribusi & Gudang',
                    'title' => 'Sistem Inventory, Surat Jalan & Laporan Cabang',
                    'problem' => 'Stok gudang pusat dan cabang sering selisih karena rekap masih mengandalkan file Excel harian.',
                    'stack' => 'Laravel 13 · Multi-Warehouse · Export PDF/Excel',
                    'impact' => 'Rekap stok & pengiriman antarcabang sinkron real-time.',
                ],
                [
                    'num' => '02',
                    'sector' => 'Sektor Retail & Operasional Outlet',
                    'title' => 'Aplikasi Kasir (POS) & Kontrol Shift Harian',
                    'problem' => 'Pemilik usaha kesulitan memantau omzet harian per kasir dan riwayat pemotongan stok saat tidak berada di outlet.',
                    'stack' => 'Web POS · Barcode & Thermal · Audit Shift',
                    'impact' => 'Selisih kasir harian terkendali & laporan omzet masuk otomatis.',
                ],
                [
                    'num' => '03',
                    'sector' => 'Sektor Jasa & Penjualan B2B',
                    'title' => 'Portal CRM, Quotation PDF & Tracking Order',
                    'problem' => 'Prospek klien tersebar di ponsel staf sales dan pembuatan penawaran harga memakan waktu lama.',
                    'stack' => 'Pipeline CRM · Auto Quotation · Integrasi WhatsApp',
                    'impact' => 'Follow-up prospek 2x lebih cepat dan database aman terpusat.',
                ],
            ];
        @endphp

        <div
            class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-3 md:gap-6 md:overflow-visible">
            @foreach($flagshipCases as $case)
                <article
                    class="w-[84vw] max-w-[340px] shrink-0 snap-start md:w-auto md:max-w-none bg-gradient-to-b from-gray-50 to-white dark:bg-none dark:bg-[#0d1f15] rounded-2xl border border-gray-200 dark:border-[#9acb03]/20 p-6 flex flex-col justify-between shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-[#009b4b] border border-emerald-200/80 dark:bg-[#9acb03]/15 dark:text-[#9acb03] dark:border-[#9acb03]/30">
                                {{ $case['sector'] }}
                            </span>
                            <span
                                class="text-xs font-extrabold text-black/25 dark:text-[#9acb03]/40">#{{ $case['num'] }}</span>
                        </div>

                        <h3 class="text-lg font-bold text-black dark:text-white leading-snug mb-3">
                            {{ $case['title'] }}
                        </h3>

                        <p class="text-xs sm:text-sm text-black/75 dark:text-white/65 font-light leading-relaxed mb-4">
                            <strong class="font-semibold text-black dark:text-white">Tantangan:</strong>
                            {{ $case['problem'] }}
                        </p>
                    </div>

                    <div class="space-y-3 pt-4 border-t border-gray-200/80 dark:border-white/10">
                        <div class="text-[11px] font-medium text-black/65 dark:text-white/55">
                            {{ $case['stack'] }}
                        </div>
                        <div
                            class="rounded-xl bg-emerald-50/90 dark:bg-[#08150e] border border-emerald-200/70 dark:border-[#9acb03]/25 p-3">
                            <span
                                class="block text-[10px] font-bold uppercase tracking-wider text-[#009b4b] dark:text-[#9acb03] mb-0.5">Hasil
                                Dampak</span>
                            <p class="text-xs font-semibold text-black dark:text-white leading-snug">{{ $case['impact'] }}
                            </p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== 4. 4 PILAR KEAMANAN, INTEGRASI & KEPEMILIKAN SISTEM ===== --}}
<section
    class="py-16 md:py-20 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#061009] border-t border-gray-200 dark:border-white/5">
    <div class="container mx-auto px-4 lg:px-8 max-w-6xl">
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-12">
            <span
                class="inline-block text-xs font-semibold tracking-widest uppercase text-black dark:text-[#9acb03] mb-3">
                Standar Arsitektur
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-black dark:text-white mb-3">
                Aman, Skalabel &amp; 100% Milik Perusahaan Anda
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach([
                    ['<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>', 'Role & Audit Trail', 'Hak akses tiap divisi dibatasi ketat. Setiap perubahan data penting tercatat otomatis oleh sistem.'],
                    ['<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>', 'Migrasi Data Excel', 'Data pelanggan, stok, dan riwayat lama dari Excel dapat langsung diimpor ke sistem baru dengan rapi.'],
                    ['<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>', 'Enkripsi & Backup', 'Arsitektur Laravel modern dengan validasi keamanan ketat, backup database terjadwal, & proteksi akses.'],
                    ['<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>', 'Bebas Biaya Per User', 'Hak milik penuh atas aplikasi & source code sesuai kesepakatan tanpa biaya langganan kursi bulanan.'],
                ] as [$icon, $title, $desc])
                <div
                    class="bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-white/5 hover:border-gray-400 dark:hover:border-[#9acb03]/40 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg flex flex-col">
                    <div
                        class="w-11 h-11 rounded-xl flex items-center justify-center text-white mb-4 shadow-sm bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $icon !!}</svg>
                    </div>
                    <h3 class="font-bold text-black dark:text-white text-base mb-2">{{ $title }}</h3>
                    <p class="text-xs sm:text-sm text-black/75 dark:text-white/60 font-light leading-relaxed">{{ $desc }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== 5. PROSES KERJA KAMI (STYLE IDENTIK city-process.blade.php) ===== --}}
<section
    class="py-16 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:bg-gradient-to-br dark:from-[#053d33] dark:to-[#075749]">
    <div class="container mx-auto px-4 lg:px-8 max-w-6xl">
        <div class="text-center mb-12">
            <span
                class="inline-block text-white/90 dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-3">Alur
                Kerja</span>
            <h2 class="text-2xl md:text-3xl font-bold text-white mb-3">Proses Pembangunan Aplikasi</h2>
            <p class="text-white/90 dark:text-white/60 font-light text-sm">Transparan, bertahap dengan demo rutin, dan
                berorientasi siap pakai</p>
        </div>

        @php
            $appSteps = [
                ['num' => '01', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01', 'title' => 'Bedah SOP & Prototype', 'desc' => 'Pemetaan alur kerja antar divisi, desain database, dan mockup tampilan sebelum masuk tahap coding.'],
                ['num' => '02', 'icon' => 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4', 'title' => 'Sprint Development', 'desc' => 'Pengembangan modular di atas Laravel / Mobile API disertai sesi review berkala agar hasil akurat.'],
                ['num' => '03', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'UAT & Migrasi Data', 'desc' => 'Pengujian bersama tim perusahaan Anda, perbaikan skenario lapangan, serta impor data Excel awal.'],
                ['num' => '04', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Training & Support', 'desc' => 'Pelatihan admin & operator, panduan pemakaian, serta dukungan maintenance pasca-peluncuran.'],
            ];
        @endphp

        <div
            class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar sm:mx-0 sm:px-0 sm:scroll-px-0 sm:py-0 sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:gap-5 sm:overflow-visible">
            @foreach($appSteps as $i => $step)
                <div
                    class="relative w-[78vw] max-w-[300px] shrink-0 snap-start sm:w-auto sm:max-w-none bg-gradient-to-br from-white via-gray-50 to-gray-100 dark:bg-none dark:bg-white/5 border border-white/60 dark:border-white/10 rounded-2xl p-6 sm:p-7 shadow-lg hover:shadow-2xl dark:hover:bg-white/10 dark:hover:border-[#9acb03]/30 transition-all group">
                    @if($i < count($appSteps) - 1)
                        <div class="hidden lg:block absolute top-10 -right-2.5 w-5 h-0.5 bg-white/50 dark:bg-[#9acb03]/20 z-10">
                        </div>
                    @endif
                    <div class="text-5xl font-bold mb-4 text-black/15 dark:text-[#9acb03]/20">{{ $step['num'] }}</div>
                    <div
                        class="w-10 h-10 rounded-xl flex items-center justify-center mb-4 bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:bg-none dark:bg-[#9acb03]/15">
                        <svg class="w-5 h-5 text-white dark:text-[#9acb03]" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="{{ $step['icon'] }}" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-black dark:text-white mb-2 text-sm">{{ $step['title'] }}</h3>
                    <p class="text-black/80 dark:text-white/60 text-xs font-light leading-relaxed">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== 6. SKEMA INVESTASI & SKALA PEMBANGUNAN (3 TIER STYLE IDENTIK city-pricing) ===== --}}
<section
    class="py-16 md:py-20 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#061009] border-t border-gray-200 dark:border-white/5"
    id="skema-aplikasi">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-10 md:mb-12">
            <span
                class="inline-block text-black dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-3">Skema
                Implementasi</span>
            <h2 class="text-2xl md:text-3xl font-bold text-black dark:text-white mb-3">Pilih Skala Sistem Sesuai
                Kebutuhan</h2>
            <p class="text-black/80 dark:text-gray-400 text-sm font-light max-w-xl mx-auto">
                Investasi disesuaikan secara adil dengan kompleksitas modul dan alur SOP bisnis Anda tanpa biaya
                tambahan per pengguna.
            </p>
            <p class="text-[11px] text-black/55 dark:text-white/45 mt-3 md:hidden">Geser skema ke samping&nbsp;&rarr;
            </p>
        </div>

        @php
            $appTiers = [
                [
                    'style' => 'standard',
                    'badge' => null,
                    'name' => 'Sistem Divisi / MVP',
                    'headline' => 'Fokus 1 Alur Inti',
                    'note' => 'Cocok untuk mendigitalkan 1 divisi prioritas (stok, absensi, atau CRM).',
                    'features' => [
                        '1-2 Role pengguna (Admin & Staf)',
                        'Dasbor rekap data & filter laporan',
                        'Impor data Excel awal & export PDF',
                        'Desain responsif (Desktop & Smartphone)',
                        'Garansi bug & support 30 hari',
                    ],
                    'cta' => 'Konsultasi Skema MVP',
                ],
                [
                    'style' => 'professional',
                    'badge' => 'Paling Banyak Dipilih',
                    'name' => 'Sistem Bisnis Terintegrasi',
                    'headline' => 'Multi-Divisi & Cabang',
                    'note' => 'Ideal untuk perusahaan yang ingin menghubungkan gudang, sales, kasir, & keuangan.',
                    'features' => [
                        'Semua fitur MVP, ditambah:',
                        'Multi-role & approval berjenjang antar divisi',
                        'Sinkronisasi data antar cabang real-time',
                        'Notifikasi WhatsApp & integrasi Payment Gateway',
                        'Audit log aktivitas & training tim operasional',
                    ],
                    'cta' => 'Ajukan Penawaran Sistem',
                ],
                [
                    'style' => 'custom',
                    'badge' => 'Skala Korporat',
                    'name' => 'Enterprise & Mobile App',
                    'headline' => 'Web + Android/iOS + AI',
                    'note' => 'Arsitektur custom penuh untuk operasional skala besar, API eksternal, & aplikasi mobile.',
                    'features' => [
                        'Semua fitur Bisnis Terintegrasi, ditambah:',
                        'Aplikasi Mobile Android / iOS terhubung API',
                        'Integrasi sistem eksisting / akuntansi / webhook',
                        'Modul otomasi AI & analitik direksi khusus',
                        'Dedicated support & SLA pemeliharaan prioritas',
                    ],
                    'cta' => 'Diskusi Arsitektur',
                ],
            ];
        @endphp

        <div
            class="flex overflow-x-auto snap-x snap-mandatory gap-4 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:grid md:grid-cols-2 lg:grid-cols-3 max-w-6xl lg:mx-auto md:gap-5 xl:gap-6 pt-6 md:pt-8 pb-6 items-stretch md:overflow-visible">
            @foreach($appTiers as $tier)
                @php
                    $isCustom = $tier['style'] === 'custom';
                    $isPro = $tier['style'] === 'professional';

                    $cardClass = 'w-[84vw] max-w-[335px] shrink-0 snap-start md:w-auto md:max-w-none flex flex-col rounded-2xl p-6 transition-all duration-300 hover:shadow-xl hover:-translate-y-1 relative ';
                    if ($isCustom) {
                        $cardClass .= 'border border-transparent dark:border-[#9acb03]/10 bg-gradient-to-b from-[#009b4b] to-[#7de71e] dark:from-[#053d33] dark:to-[#075749]';
                    } elseif ($isPro) {
                        $cardClass .= 'border-2 border-[#009b4b] dark:border-[#9acb03] bg-white dark:bg-[#0d1f15] shadow-2xl';
                    } else {
                        $cardClass .= 'border border-gray-200 dark:border-white/5 bg-white dark:bg-[#0d1f15] hover:border-gray-400 dark:hover:border-white/10 shadow-sm';
                    }
                @endphp
                <div class="{{ $cardClass }}">
                    @if($tier['badge'])
                        <div
                            class="absolute -top-3.5 left-1/2 -translate-x-1/2 {{ $isCustom ? 'bg-white text-black dark:bg-[#9acb03] dark:text-[#053d33]' : 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:from-[#075749] dark:to-[#9acb03]' }} text-xs font-bold px-4 py-1 rounded-full shadow-lg whitespace-nowrap">
                            {{ $tier['badge'] }}
                        </div>
                    @endif

                    <div class="mb-5">
                        <span
                            class="text-xs font-semibold uppercase tracking-wider {{ $isCustom ? 'text-white dark:text-[#9acb03]' : 'text-[#009b4b] dark:text-[#9acb03]' }} {{ $tier['badge'] ? 'mt-2 inline-block' : '' }}">
                            {{ $tier['name'] }}
                        </span>
                        <div class="text-2xl font-bold mt-2 {{ $isCustom ? 'text-white' : 'text-black dark:text-white' }}">
                            {{ $tier['headline'] }}
                        </div>
                        <span
                            class="inline-block text-[11px] font-semibold mt-2 px-2.5 py-0.5 rounded-full {{ $isCustom ? 'bg-white/20 text-white border border-white/25' : 'bg-[#009b4b]/10 text-[#00823e] border border-[#009b4b]/25 dark:bg-[#9acb03]/15 dark:text-[#9acb03] dark:border-[#9acb03]/30' }}">
                            Custom Quote Sesuai Scope Modul
                        </span>
                        <p
                            class="text-xs font-light mt-2.5 leading-relaxed {{ $isCustom ? 'text-white/90 dark:text-white/75' : 'text-black/75 dark:text-gray-400' }}">
                            {{ $tier['note'] }}
                        </p>
                    </div>

                    <ul
                        class="space-y-2.5 flex-1 mb-6 pt-4 border-t {{ $isCustom ? 'border-white/20 dark:border-white/10' : 'border-gray-200 dark:border-white/5' }}">
                        @foreach($tier['features'] as $feat)
                            <li
                                class="flex items-start gap-2 text-xs font-light {{ $isCustom ? 'text-white/95 dark:text-white/85' : 'text-black/80 dark:text-gray-300' }}">
                                <div
                                    class="w-4 h-4 rounded-full flex items-center justify-center shrink-0 mt-0.5 {{ $isCustom ? 'bg-white/20 dark:bg-white/10' : 'bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]' }}">
                                    <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <span>{{ $feat }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <button type="button"
                        data-wa-url="{{ wa_link('Halo HVM Digital, saya ingin konsultasi & estimasi untuk Aplikasi Custom skema: ' . $tier['name']) }}"
                        class="wa-btn block w-full text-center text-xs font-bold py-3 rounded-xl border transition-all cursor-pointer {{ $isCustom ? 'bg-white text-black hover:bg-gray-100 dark:bg-[#9acb03] dark:text-[#053d33] dark:hover:bg-[#b8e832] shadow-lg border-transparent' : ($isPro ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:from-[#075749] dark:to-[#9acb03] border-transparent shadow-lg hover:scale-[1.02]' : 'border-gray-300 dark:border-[#9acb03]/40 text-black dark:text-[#9acb03] hover:bg-gradient-to-r hover:from-[#009b4b] hover:to-[#7de71e] hover:text-white hover:border-transparent dark:hover:bg-[#9acb03] dark:hover:text-[#053d33]') }}">
                        {{ $tier['cta'] }}
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== 7. KONSULTASI & PEMETAAN SOP GRATIS (STYLE IDENTIK city-consultation) ===== --}}
@include('pages.landing.partials.city-consultation', ['serviceType' => 'app'])