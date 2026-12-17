@extends('layouts.app')

@section('content')

    {{-- ===== HERO ===== --}}
    <section
        class="relative pt-40 pb-20 overflow-hidden bg-gradient-to-br from-gray-300 via-gray-100 to-gray-200 dark:bg-gradient-to-br dark:from-[#053d33] dark:via-[#075749] dark:to-[#0a6d58]">
        <div class="hidden dark:block absolute inset-0 opacity-[0.07]"
            style="background-image:linear-gradient(rgba(154,203,3,0.4) 1px,transparent 1px),linear-gradient(90deg,rgba(154,203,3,0.4) 1px,transparent 1px);background-size:48px 48px;">
        </div>
        <div class="hidden dark:block absolute top-0 right-0 w-96 h-96 rounded-full opacity-20 blur-3xl pointer-events-none"
            style="background:radial-gradient(circle,#9acb03,transparent);"></div>
        <div class="relative container mx-auto px-4 lg:px-8 text-center max-w-3xl">
            <nav class="flex items-center justify-center gap-2 text-black/65 dark:text-white/40 text-xs font-light mb-6"
                aria-label="Breadcrumb">
                <a href="{{ route('home') }}"
                    class="hover:text-black dark:hover:text-white transition-colors">Beranda</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-black dark:text-[#9acb03] font-medium dark:font-normal">Kontak</span>
            </nav>
            <span
                class="inline-block text-black dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-4">Hubungi
                Kami</span>
            <h1 class="text-3xl md:text-5xl font-bold text-black dark:text-white leading-tight mb-5">
                Konsultasi Gratis<br>
                <span
                    class="text-black dark:text-transparent dark:bg-clip-text dark:bg-gradient-to-br dark:from-[#9acb03] dark:to-[#b8e832]">Bersama
                    HVM Digital</span>
            </h1>
            <p class="text-black/80 dark:text-white/60 text-base md:text-lg font-light leading-relaxed">Siap bantu bisnis
                Anda tumbuh secara digital. Hubungi kami sekarang, gratis dan tanpa komitmen.</p>
        </div>
    </section>

    {{-- ===== CONTACT INFO + FORM ===== --}}
    @php
        $contactEmail = str_ireplace('bisnis@hvmdigital.id', 'bisnis@hvm-digital.id', setting('email', 'bisnis@hvm-digital.id'));
        $gMapsUrl = setting('google_maps_url', 'https://maps.app.goo.gl/Go9K4eZvAqbxz3iS6');
    @endphp
    <section class="py-16 md:py-20 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#061009]">
        <div class="container mx-auto px-4 lg:px-8 max-w-6xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-stretch">

                {{-- Kiri (5 cols): Info Kontak & Jam Operasional --}}
                <div class="lg:col-span-5 flex flex-col justify-between gap-6">
                    <div>
                        <span class="inline-block text-black dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-2.5">Saluran Resmi</span>
                        <h2 class="text-2xl md:text-3xl font-bold text-black dark:text-white mb-3">Cara Menghubungi Kami</h2>
                        <p class="text-black/80 dark:text-gray-400 text-sm font-light leading-relaxed mb-6">
                            Tim HVM Digital siap membantu Anda menemukan solusi digital terbaik untuk bisnis Anda.
                        </p>

                        <div class="space-y-4">
                            {{-- WhatsApp --}}
                            <button type="button" data-wa-url="{{ wa_link('Halo HVM Digital, saya ingin konsultasi') }}"
                               class="w-full text-left flex items-center gap-4 bg-white dark:bg-[#0d1f15] rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-white/10 hover:border-gray-400 dark:hover:border-[#9acb03]/50 hover:shadow-lg transition-all group cursor-pointer">
                                <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
                                    <svg class="w-5 h-5 text-white" fill="currentColor"><use href="#icon-whatsapp"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs text-black/65 dark:text-gray-400 font-light mb-0.5">WhatsApp (Respon Cepat)</p>
                                    <p class="font-semibold text-black dark:text-white dark:group-hover:text-[#9acb03] transition-colors truncate">
                                        {{ setting('whatsapp_display', '+62851-7998-2373') }}
                                    </p>
                                </div>
                            </button>

                            {{-- Email --}}
                            <a href="mailto:{{ $contactEmail }}"
                               class="flex items-center gap-4 bg-white dark:bg-[#0d1f15] rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-white/10 hover:border-gray-400 dark:hover:border-[#9acb03]/50 hover:shadow-lg transition-all group">
                                <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs text-black/65 dark:text-gray-400 font-light mb-0.5">Email Resmi</p>
                                    <p class="font-semibold text-black dark:text-white dark:group-hover:text-[#9acb03] transition-colors truncate">
                                        {{ $contactEmail }}
                                    </p>
                                </div>
                            </a>

                            {{-- Lokasi Surabaya --}}
                            <div class="flex items-start gap-4 bg-white dark:bg-[#0d1f15] rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-white/10">
                                <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-black/65 dark:text-gray-400 font-light mb-0.5">Kantor Surabaya (Pusat)</p>
                                    <p class="font-semibold text-black dark:text-white text-sm leading-snug">
                                        {{ setting('address_surabaya', 'Jl. Rungkut Lor VII Dalam, Rungkut, Surabaya, Jawa Timur') }}
                                    </p>
                                </div>
                            </div>

                            {{-- Lokasi Bekasi --}}
                            <div class="flex items-start gap-4 bg-white dark:bg-[#0d1f15] rounded-2xl p-4 sm:p-5 border border-gray-200 dark:border-white/10">
                                <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-black/65 dark:text-gray-400 font-light mb-0.5">Kantor Bekasi (Jabodetabek)</p>
                                    <p class="font-semibold text-black dark:text-white text-sm leading-snug">
                                        {{ setting('address_bekasi', 'Sentra Bisnis Kota Harapan Indah Blok SS No 11, Bekasi') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Jam Operasional --}}
                    <div class="bg-white dark:bg-[#0d1f15] rounded-2xl p-5 border border-gray-200 dark:border-white/10">
                        <h3 class="font-semibold text-black dark:text-white mb-3 flex items-center gap-2 text-sm">
                            <svg class="w-4 h-4 text-black dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Jam Operasional
                        </h3>
                        <div class="space-y-2 text-xs sm:text-sm">
                            <div class="flex justify-between text-black/80 dark:text-gray-400">
                                <span>Senin - Jumat</span>
                                <span class="font-medium text-black dark:text-white">08.00 - 17.00 WIB</span>
                            </div>
                            <div class="flex justify-between text-black/80 dark:text-gray-400">
                                <span>Sabtu</span>
                                <span class="font-medium text-black dark:text-white">09.00 - 14.00 WIB</span>
                            </div>
                            <div class="flex justify-between text-black/80 dark:text-gray-400">
                                <span>WhatsApp Konsultasi</span>
                                <span class="font-semibold text-black dark:text-[#9acb03]">24 Jam</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kanan (7 cols): Form Konsultasi Cepat + Google Maps Agency Card (Seimbang penuh tanpa area kosong) --}}
                <div class="lg:col-span-7 flex flex-col justify-between gap-6">
                    {{-- Quick Lead Consultation Form --}}
                    <div class="bg-white dark:bg-[#0d1f15] rounded-3xl p-6 sm:p-8 border border-gray-200 dark:border-white/10 shadow-xl"
                         x-data="{
                            name: '',
                            company: '',
                            phone: '',
                            needs: '',
                            submitting: false,
                            errorMsg: '',
                            async submitLead() {
                                this.errorMsg = '';
                                if (!this.name.trim() || !this.company.trim() || !this.phone.trim() || !this.needs.trim()) {
                                    this.errorMsg = 'Mohon lengkapi seluruh kolom yang wajib diisi.';
                                    return;
                                }
                                this.submitting = true;
                                try {
                                    const token = window.getHvmCsrfToken ? await window.getHvmCsrfToken() : (document.querySelector('meta[name=csrf-token]')?.content || '');
                                    const res = await fetch('{{ route('track.lead') }}', {
                                        method: 'POST',
                                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                                        body: JSON.stringify({
                                            name: this.name,
                                            company: this.company,
                                            phone: this.phone,
                                            needs: this.needs,
                                            source_url: window.location.href
                                        })
                                    });
                                    const data = await res.json();
                                    if (res.ok && data.redirect_url) {
                                        window.open(data.redirect_url, '_blank');
                                    } else {
                                        this.errorMsg = data.message || 'Gagal mengirim data, silakan coba lagi.';
                                    }
                                } catch (e) {
                                    this.errorMsg = 'Terjadi gangguan jaringan. Silakan klik tombol WhatsApp langsung.';
                                } finally {
                                    this.submitting = false;
                                }
                            }
                         }">
                        <div class="flex items-start justify-between gap-4 mb-6">
                            <div>
                                <span class="inline-block text-black dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-1.5">Respon Cepat 1x24 Jam</span>
                                <h2 class="text-2xl font-bold text-black dark:text-white">Mulai Konsultasi Gratis</h2>
                                <p class="text-black/75 dark:text-gray-400 text-xs sm:text-sm font-light mt-1">
                                    Isi ringkas kebutuhan bisnis Anda agar langsung terhubung ke tim konsultan via WhatsApp.
                                </p>
                            </div>
                        </div>

                        <div x-show="errorMsg !== ''" x-cloak
                             class="mb-4 px-4 py-3 rounded-xl bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/30 text-red-600 dark:text-red-300 text-xs font-medium"
                             x-text="errorMsg"></div>

                        <form @submit.prevent="submitLead()" class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-black dark:text-white/80 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                                    <input type="text" x-model="name" required placeholder="Nama Anda"
                                           class="w-full rounded-xl bg-gray-100/90 dark:bg-white/5 border border-gray-200 dark:border-white/10 px-4 py-3 text-sm text-black dark:text-white placeholder-gray-400 dark:placeholder-white/40 focus:outline-none focus:bg-white dark:focus:bg-[#102719] focus:border-[#009b4b] dark:focus:border-[#9acb03] transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-black dark:text-white/80 mb-1.5">Nama Perusahaan / Bisnis <span class="text-red-500">*</span></label>
                                    <input type="text" x-model="company" required placeholder="PT / CV / Brand Anda"
                                           class="w-full rounded-xl bg-gray-100/90 dark:bg-white/5 border border-gray-200 dark:border-white/10 px-4 py-3 text-sm text-black dark:text-white placeholder-gray-400 dark:placeholder-white/40 focus:outline-none focus:bg-white dark:focus:bg-[#102719] focus:border-[#009b4b] dark:focus:border-[#9acb03] transition-all">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-black dark:text-white/80 mb-1.5">Nomor WhatsApp <span class="text-red-500">*</span></label>
                                <input type="tel" x-model="phone" required placeholder="08xxxxxxxxxx"
                                       class="w-full rounded-xl bg-gray-100/90 dark:bg-white/5 border border-gray-200 dark:border-white/10 px-4 py-3 text-sm text-black dark:text-white placeholder-gray-400 dark:placeholder-white/40 focus:outline-none focus:bg-white dark:focus:bg-[#102719] focus:border-[#009b4b] dark:focus:border-[#9acb03] transition-all">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-black dark:text-white/80 mb-1.5">Kebutuhan Project <span class="text-red-500">*</span></label>
                                <textarea x-model="needs" rows="3" required placeholder="Contoh: Pembuatan website company profile + optimasi SEO lokal..."
                                          class="w-full rounded-xl bg-gray-100/90 dark:bg-white/5 border border-gray-200 dark:border-white/10 px-4 py-3 text-sm text-black dark:text-white placeholder-gray-400 dark:placeholder-white/40 focus:outline-none focus:bg-white dark:focus:bg-[#102719] focus:border-[#009b4b] dark:focus:border-[#9acb03] transition-all resize-none"></textarea>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                                <button type="submit" :disabled="submitting"
                                        class="w-full flex items-center justify-center gap-2.5 font-bold px-6 py-3.5 rounded-2xl text-white text-sm transition-all hover:scale-[1.02] hover:shadow-xl bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] cursor-pointer disabled:opacity-60">
                                    <svg class="w-4 h-4 shrink-0" fill="currentColor"><use href="#icon-whatsapp"/></svg>
                                    <span x-text="submitting ? 'Mengirim...' : 'Kirim & Chat WhatsApp'">Kirim &amp; Chat WhatsApp</span>
                                </button>
                                <a href="mailto:{{ $contactEmail }}?subject=Konsultasi%20Layanan%20HVM%20Digital"
                                   class="w-full flex items-center justify-center gap-2.5 font-semibold px-6 py-3.5 rounded-2xl border-2 border-gray-200 hover:border-black text-black dark:text-[#9acb03] dark:border-[#9acb03]/25 dark:hover:border-[#9acb03] text-sm transition-all hover:scale-[1.02]">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    Kirim Email
                                </a>
                            </div>
                        </form>
                    </div>

                    {{-- Verified Google Maps & Rating Agency Card --}}
                    <div class="bg-white dark:bg-[#0d1f15] rounded-3xl p-5 sm:p-6 border border-gray-200 dark:border-white/10 shadow-md flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-gray-50 dark:bg-white border border-gray-200 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                                    <path fill="#34A853" d="M12 24c3.3 0 6.08-1.09 8.1-2.96l-3.88-3.05c-1.1.74-2.51 1.18-4.22 1.18-3.25 0-6-2.19-6.98-5.14H1.01v3.14C3.05 21.22 7.21 24 12 24Z"/>
                                    <path fill="#FBBC05" d="M5.02 14.03c-.25-.74-.39-1.54-.39-2.36 0-.82.14-1.62.39-2.36V6.17H1.01A11.98 11.98 0 0 0 0 11.67c0 1.94.46 3.77 1.01 5.5l4.01-3.14Z"/>
                                    <path fill="#EA4335" d="M12 4.86c1.8 0 3.41.62 4.68 1.83l3.51-3.51C18.07 1.19 15.3 0 12 0 7.21 0 3.05 2.78 1.01 6.83l4.01 3.14C6 7.05 8.75 4.86 12 4.86Z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 mb-0.5">
                                    <span class="text-xs font-bold uppercase tracking-wider text-black dark:text-white">Google Business Profile</span>
                                    <span class="text-xs font-extrabold text-black dark:text-[#9acb03]">5.0 ★</span>
                                </div>
                                <p class="text-xs text-black/70 dark:text-gray-400 font-light">
                                    Ulasan Klien Terverifikasi &bull; Kunjungi Kantor Surabaya via Maps
                                </p>
                            </div>
                        </div>
                        <a href="{{ $gMapsUrl }}" target="_blank" rel="noopener"
                           class="w-full sm:w-auto text-center shrink-0 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-gray-100 dark:bg-white/10 hover:bg-gradient-to-r hover:from-[#009b4b] hover:to-[#7de71e] hover:text-white text-black dark:text-white text-xs font-semibold transition-all">
                            <span>Buka Google Maps</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ===== FAQ ===== --}}
    <section class="py-16 bg-white dark:bg-[#0a1f12] border-t border-gray-200 dark:border-white/10">
        <div class="container mx-auto px-4 lg:px-8 max-w-3xl">
            <div class="text-center mb-10">
                <h2 class="text-2xl md:text-3xl font-bold text-black dark:text-white">Pertanyaan yang Sering Diajukan</h2>
            </div>
            <div class="space-y-4">
                @php
                    $faqs = [
                        ['q' => 'Berapa biaya konsultasi?', 'a' => 'Konsultasi dengan tim HVM Digital sepenuhnya GRATIS. Kami akan membantu Anda menentukan solusi terbaik sesuai kebutuhan dan anggaran bisnis Anda.'],
                        ['q' => 'Berapa lama proses pengerjaan website?', 'a' => 'Proses pengerjaan tergantung kompleksitas proyek. Landing page sederhana: 3–5 hari kerja. Website perusahaan: 7–14 hari kerja. Website e-commerce: 14–30 hari kerja.'],
                        ['q' => 'Apakah ada garansi setelah website selesai?', 'a' => 'Ya! Kami memberikan garansi maintenance gratis selama 30 hari setelah website diluncurkan. Jika ada bug atau masalah teknis, kami siap menangani tanpa biaya tambahan.'],
                        ['q' => 'Bagaimana cara pembayaran?', 'a' => 'Kami menerima berbagai metode pembayaran: transfer bank, e-wallet (GoPay, OVO, Dana), dan kartu kredit. Untuk proyek, biasanya DP 50% di awal dan pelunasan setelah website selesai.'],
                    ];
                @endphp
                @foreach($faqs as $faq)
                    <details class="bg-gray-50 dark:bg-[#0d1f15] rounded-2xl border border-gray-200 dark:border-white/5 group">
                        <summary
                            class="flex items-center justify-between p-5 cursor-pointer font-semibold text-black dark:text-white list-none">
                            {{ $faq['q'] }}
                            <svg class="w-5 h-5 text-black dark:text-[#9acb03] shrink-0 transition-transform group-open:rotate-180"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </summary>
                        <p class="px-5 pb-5 text-black/80 dark:text-gray-400 text-sm font-light leading-relaxed">{{ $faq['a'] }}
                        </p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

@endsection