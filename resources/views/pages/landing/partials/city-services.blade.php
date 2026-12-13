<section class="py-20 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:bg-none dark:bg-[#061009]" id="layanan">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-white mb-3">Layanan Website di {{ $cityConfig['name'] }}</h2>
            <p class="text-white/90 dark:text-gray-400 font-light max-w-2xl mx-auto">Solusi lengkap berbagai jenis website profesional, toko online, hingga sistem web custom untuk seluruh sektor bisnis di {{ $cityConfig['name'] }}</p>
        </div>
        @php
        $services2 = [
            ['Website Company Profile', 'Tampilkan profil resmi, legalitas, layanan, dan kredibilitas perusahaan secara profesional.', 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 00-1-1h-2a1 1 0 00-1 1v5m4 0H9'],
            ['Toko Online / E-commerce', 'Jual produk 24/7 lengkap dengan katalog, keranjang belanja, ongkir otomatis, dan payment gateway.', 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z'],
            ['Landing Page Konversi Tinggi', 'Halaman promosi terfokus untuk kampanye Google Ads & Meta Ads dengan CTA langsung ke WhatsApp.', 'M13 10V3L4 14h7v7l9-11h-7z'],
            ['Website Portfolio & Agensi', 'Pamerkan hasil karya, proyek arsitektur, fotografi, dan studi kasus klien secara visual.', 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
            ['Aplikasi Web Custom (ERP / CRM)', 'Sistem manajemen stok, invoicing, dashboard internal, dan alur kerja custom sesuai SOP bisnis.', 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4'],
            ['Website Portal Berita & Blog', 'Platform publikasi artikel, berita daerah, dan konten edukasi ramah SEO dengan struktur kategori rapi.', 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z'],
            ['Website Properti & Real Estate', 'Listing perumahan, apartemen, ruko, kalkulator KPR, tur lokasi, dan kontak agen properti.', 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
            ['Website Tour, Travel & Hotel', 'Paket wisata, kalender ketersediaan kamar, sistem reservasi online, dan tampilan bilingual.', 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['Website Klinik, RS & Apotek', 'Jadwal praktik dokter, booking antrean klinik, informasi layanan medis, dan katalog kesehatan.', 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
            ['Website Sekolah, Kampus & LMS', 'Portal PPDB online, profil akademik, pengumuman siswa, kelas kursus online, dan sertifikat digital.', 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z'],
            ['Website Restoran, Cafe & F&B', 'Menu digital QR, reservasi meja, paket catering, foto hidangan HD, dan integrasi pemesanan.', 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
            ['Website Kontraktor & Arsitektur', 'Showcase proyek konstruksi, profil tenaga ahli, spesifikasi tender, dan permintaan penawaran (RFQ).', 'M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z'],
            ['Website Pabrik & Katalog B2B', 'Katalog mesin, bahan baku industri, sertifikasi ISO, dan form penawaran pengadaan korporasi.', 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
            ['Website Firma Hukum & Konsultan', 'Profil partner pengacara, notaris, pajak, area praktik hukum, dan penjadwalan konsultasi.', 'M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3'],
            ['Website Logistik & Ekspor-Impor', 'Cek tarif pengiriman, tracking resi muatan, layanan kargo darat-laut-udara, dan profil armada.', 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
            ['Website Otomotif, Dealer & Rental', 'Katalog unit mobil/motor, spesifikasi cicilan, booking test drive, serta form sewa armada.', 'M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1'],
            ['Website Event, Seminar & Tiket', 'Registrasi peserta event, penjualan tiket QR code, jadwal pembicara, dan halaman sponsor.', 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z'],
            ['Website Yayasan, Komunitas & Donasi', 'Portal transparansi program sosial, donasi online, pendaftaran member, dan galeri kegiatan.', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ];
        @endphp
        <p class="text-[11px] text-white/85 dark:text-[#9acb03] text-center mb-3 md:hidden">Geser ke samping untuk jenis website lainnya&nbsp;&rarr;</p>
        <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-5 md:overflow-visible">
            @foreach($services2 as $svc)
            <div class="w-[80vw] max-w-[315px] shrink-0 snap-start md:w-auto md:max-w-none bg-gradient-to-br from-white via-gray-50 to-gray-100 dark:bg-none dark:bg-[#0d1f15] rounded-2xl p-6 sm:p-7 border border-white/60 dark:border-[#9acb03]/10 hover:border-white dark:hover:border-[#9acb03]/40 shadow-lg hover:shadow-2xl hover:-translate-y-0.5 transition-all group">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-5 bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:bg-none dark:bg-[#9acb03]/15">
                    <svg class="w-6 h-6 text-white dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $svc[2] }}"/></svg>
                </div>
                <h3 class="font-semibold text-black dark:text-white mb-2">{{ $svc[0] }}</h3>
                <p class="text-black/80 dark:text-gray-400 text-sm font-light leading-relaxed">{{ $svc[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
