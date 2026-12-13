@extends('layouts.app')
@section('content')

{{-- HERO --}}
<section class="relative pt-36 pb-16 overflow-hidden bg-gradient-to-br from-gray-300 via-gray-100 to-gray-200 dark:bg-gradient-to-br dark:from-[#053d33] dark:via-[#075749] dark:to-[#0a6d58]">
    <div class="relative z-10 container mx-auto px-4 lg:px-8 max-w-4xl text-center">
        <nav class="flex items-center justify-center gap-2 text-black/65 dark:text-white/50 text-xs font-light mb-6" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-black dark:hover:text-white transition-colors">Beranda</a>
            <svg class="w-3 h-3" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-black dark:text-[#9acb03] font-medium">Kebijakan Privasi &amp; Cookie</span>
        </nav>
        <h1 class="text-3xl md:text-5xl font-bold text-black dark:text-white mb-4 leading-tight">
            Kebijakan Privasi &amp; Penggunaan Cookie
        </h1>
        <p class="text-black/80 dark:text-white/70 text-sm md:text-base font-light max-w-2xl mx-auto">
            Transparansi pengelolaan data pengunjung sesuai Undang-Undang Perlindungan Data Pribadi (UU PDP No. 27 Tahun 2022) Indonesia.
        </p>
    </div>
</section>

{{-- CONTENT --}}
<section class="py-14 bg-white dark:bg-[#0a1510]">
    <div class="container mx-auto px-4 lg:px-8 max-w-4xl">
        <div class="prose-hvm bg-gray-50 dark:bg-[#0d1f15] border border-gray-200 dark:border-white/10 rounded-3xl p-6 sm:p-10 shadow-sm space-y-6">
            <div>
                <h2>1. Jenis Cookie yang Kami Gunakan</h2>
                <p>HVM Digital (hvm-digital.id) menggunakan cookie dan penyimpanan lokal browser secara terbatas untuk menjaga keamanan situs, memahami sumber kedatangan pengunjung, dan meningkatkan relevansi layanan konsultasi.</p>
                <ul>
                    <li><strong>Cookie Esensial (Wajib Aktif):</strong> Diperlukan agar situs berfungsi normal, seperti token keamanan formulir (CSRF), sesi login, serta preferensi tema Tampilan Terang/Gelap.</li>
                    <li><strong>Cookie Analitik &amp; Atribusi:</strong> Membantu kami mencatat asal kunjungan (misalnya Google Search, ChatGPT/AI Search, media sosial, atau tautan referral) serta halaman yang pertama kali diakses guna meningkatkan kualitas artikel dan layanan.</li>
                    <li><strong>Cookie Pemasaran &amp; Retargeting:</strong> Digunakan untuk Google Tag Manager / Meta Pixel bila aktif, hanya dijalankan apabila Anda memberikan persetujuan eksplisit.</li>
                </ul>
            </div>

            <div>
                <h2>2. Data yang Anda Kirimkan Secara Sukarela</h2>
                <p>Saat Anda mengisi formulir konsultasi atau menghubungi kami via WhatsApp (Nama, Nomor Telepon/WhatsApp, Nama Perusahaan/Bisnis, dan Kebutuhan Layanan), data tersebut hanya digunakan oleh tim spesialis HVM Digital untuk menindaklanjuti permintaan proyek Anda dan tidak diperjualbelikan kepada pihak ketiga mana pun.</p>
            </div>

            <div>
                <h2>3. Kontrol &amp; Pencabutan Persetujuan</h2>
                <p>Anda berhak menentukan kategori cookie mana yang diizinkan atau mencabut persetujuan kapan saja melalui tombol pengaturan di bawah ini.</p>
                <div class="pt-2">
                    <button type="button" onclick="window.openHvmCookieSettings && window.openHvmCookieSettings()"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white font-semibold text-sm shadow-md hover:opacity-95 transition-opacity cursor-pointer">
                        Atur Preferensi Cookie Sekarang
                    </button>
                </div>
            </div>

            <div>
                <h2>4. Kontak Pengendali Data</h2>
                <p>Jika Anda ingin meminta salinan, pembaruan, atau penghapusan data pribadi Anda, hubungi kami melalui email <a href="mailto:bisnis@hvm-digital.id">bisnis@hvm-digital.id</a> atau halaman <a href="{{ route('contact') }}">Kontak Kami</a>.</p>
            </div>
        </div>
    </div>
</section>

@endsection
