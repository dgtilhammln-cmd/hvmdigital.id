{{-- ===== PRIVATE CONSULTATION SECTION ===== --}}
<section class="py-16 md:py-20 bg-white dark:bg-[#0a1510]" id="konsultasi-gratis">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">

                {{-- Left - Visual --}}
                <div class="relative">
                    {{-- Main card --}}
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#053d33] dark:via-[#075749] dark:to-[#0a6d58]"
                         style="min-height:340px;">
                        <div class="hidden dark:block absolute inset-0 opacity-[0.06]"
                             style="background-image:linear-gradient(rgba(154,203,3,0.5) 1px,transparent 1px),linear-gradient(90deg,rgba(154,203,3,0.5) 1px,transparent 1px);background-size:32px 32px;"></div>

                        {{-- Private Discussion badge --}}
                        <div class="absolute top-6 left-6 z-10">
                            <span class="inline-flex items-center gap-2 bg-white/20 dark:bg-[#9acb03]/20 border border-white/30 dark:border-[#9acb03]/40 text-white dark:text-[#9acb03] text-xs font-semibold px-4 py-1.5 rounded-full">
                                <span class="w-2 h-2 rounded-full bg-white dark:bg-[#9acb03] animate-pulse"></span>
                                Private Discussion
                            </span>
                        </div>

                        <div class="p-8 pt-20 pb-8">
                            {{-- Meeting mode options --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                                {{-- Online --}}
                                <div class="bg-white/15 dark:bg-white/8 border border-white/25 dark:border-white/15 rounded-2xl p-5 hover:border-white/40 dark:hover:border-[#9acb03]/40 transition-colors">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-9 h-9 rounded-xl bg-white/20 dark:bg-[#9acb03]/20 flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5 text-white dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-white text-sm">Online</p>
                                            <p class="text-white/80 dark:text-white/40 text-[11px]">WhatsApp · Zoom · Google Meet</p>
                                        </div>
                                    </div>
                                    <p class="text-white/85 dark:text-white/50 text-xs font-light leading-relaxed">Konsultasi kapan saja, dari mana saja - fleksibel dan efisien.</p>
                                </div>
                                {{-- Offline --}}
                                <div class="bg-white/15 dark:bg-white/8 border border-white/25 dark:border-white/15 rounded-2xl p-5 hover:border-white/40 dark:hover:border-[#9acb03]/40 transition-colors">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-9 h-9 rounded-xl bg-white/20 dark:bg-[#9acb03]/20 flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5 text-white dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-white text-sm">Offline</p>
                                            <p class="text-white/80 dark:text-white/40 text-[11px]">Surabaya & sekitarnya</p>
                                        </div>
                                    </div>
                                    <p class="text-white/85 dark:text-white/50 text-xs font-light leading-relaxed">Bertemu langsung di lokasi Anda atau kantor kami di Surabaya.</p>
                                </div>
                            </div>

                            {{-- Free badge --}}
                            <div class="flex items-center justify-between bg-white/15 dark:bg-[#9acb03]/10 border border-white/25 dark:border-[#9acb03]/25 rounded-xl px-5 py-3">
                                <div>
                                    <p class="text-white font-semibold text-sm">Sesi Konsultasi Gratis</p>
                                    <p class="text-white/80 dark:text-white/40 text-xs font-light">Durasi 30–60 menit · Tanpa komitmen</p>
                                </div>
                                <span class="text-white dark:text-[#9acb03] font-bold text-xl">GRATIS</span>
                            </div>
                        </div>

                        {{-- Floating user avatars (matching Hero Home) --}}
                        @php
                            $consultSlide = \App\Models\HeroSlide::where('is_active', true)->orderBy('order')->first();
                            $consultAvatars = [
                                ($consultSlide && $consultSlide->avatar_1) ? get_image_url($consultSlide->avatar_1) : 'https://i.pravatar.cc/100?img=1',
                                ($consultSlide && $consultSlide->avatar_2) ? get_image_url($consultSlide->avatar_2) : 'https://i.pravatar.cc/100?img=2',
                                ($consultSlide && $consultSlide->avatar_3) ? get_image_url($consultSlide->avatar_3) : 'https://i.pravatar.cc/100?img=3',
                            ];
                        @endphp
                        <div class="absolute top-5 right-5 flex -space-x-2">
                            @foreach($consultAvatars as $avatarUrl)
                            <img src="{{ $avatarUrl }}" alt="Klien HVM Digital" width="32" height="32" loading="lazy"
                                 class="w-8 h-8 rounded-full border-2 border-white dark:border-[#053d33] object-cover bg-gray-200">
                            @endforeach
                            <div class="w-8 h-8 rounded-full bg-white/25 dark:bg-[#9acb03]/20 border-2 border-white dark:border-[#053d33] flex items-center justify-center backdrop-blur-xs">
                                <span class="text-white dark:text-[#9acb03] text-[9px] font-bold">100+</span>
                            </div>
                        </div>
                    </div>

                    {{-- Decorative glow (dark only) --}}
                    <div class="hidden dark:block absolute -bottom-4 -right-4 w-40 h-40 bg-[#9acb03]/10 rounded-full blur-2xl pointer-events-none"></div>
                </div>

                {{-- Right - Content --}}
                <div>
                    <span class="inline-block text-black dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-4">Langkah Pertama</span>
                    <h2 class="text-2xl md:text-3xl font-bold text-black dark:text-white mb-5 leading-tight">
                        Konsultasi Gratis<br>
                        <span class="text-black dark:text-[#9acb03]">Tanpa Komitmen, Tanpa Tekanan</span>
                    </h2>
                    <p class="text-black/80 dark:text-gray-400 text-sm font-light leading-relaxed mb-6">
                        Kami percaya bahwa kolaborasi terbaik dimulai dari pemahaman mendalam. Sesi konsultasi kami bukan sekadar presentasi - ini adalah <strong class="text-black dark:text-[#9acb03] font-semibold">diskusi privat</strong> tentang bisnis Anda: tantangan, target pasar, dan solusi digital yang paling efektif.
                    </p>

                    @php
                        $consultKota = $cityConfig['name'] ?? 'Indonesia';
                        $consultType = $serviceType ?? 'website';
                        $isSeoConsult = $consultType === 'seo';
                        $isAppConsult = $consultType === 'app';
                        $isMetaConsult = $consultType === 'meta-ads';

                        if ($isSeoConsult) {
                            $consultBullets = [
                                'Audit kondisi SEO website & kompetitor Anda saat ini',
                                'Rekomendasi strategi kata kunci buyer intent & target halaman 1 Google',
                                'Estimasi timeline ranking dan paket SEO yang paling efisien',
                                'Konsultasi bisa online (WA/Zoom) maupun offline di Surabaya',
                            ];
                            $consultWaMsg = 'Halo HVM Digital, saya ingin konsultasi gratis jasa SEO untuk bisnis saya di ' . $consultKota;
                        } elseif ($isAppConsult) {
                            $consultBullets = [
                                'Bedah alur kerja SOP divisi & titik masalah operasional Anda',
                                'Rekomendasi arsitektur modul, role user, & integrasi API yang tepat',
                                'Estimasi timeline sprint pengerjaan & penawaran biaya transparan',
                                'Konsultasi bisa online (WA/Zoom) maupun offline di Surabaya',
                            ];
                            $consultWaMsg = 'Halo HVM Digital, saya ingin konsultasi gratis pembuatan Aplikasi Custom / IT Solution untuk bisnis saya';
                        } elseif ($isMetaConsult) {
                            $consultBullets = [
                                'Review akun iklan, struktur audiens, & materi konten FB/IG Anda',
                                'Pemetaan funnel tepat: Click-to-WhatsApp, Lead Form, atau Website Conversion',
                                'Estimasi budget iklan harian & setup Pixel + Conversions API (CAPI)',
                                'Konsultasi bisa online (WA/Zoom) maupun offline di Surabaya',
                            ];
                            $consultWaMsg = 'Halo HVM Digital, saya ingin konsultasi gratis kampanye Facebook & Instagram Ads untuk bisnis saya';
                        } else {
                            $consultBullets = [
                                'Analisis kebutuhan digital bisnis Anda secara mendalam',
                                'Rekomendasi strategi website yang sesuai budget & target',
                                'Estimasi timeline dan harga yang transparan',
                                'Konsultasi bisa online (WA/Zoom) maupun offline di Surabaya',
                            ];
                            $consultWaMsg = 'Halo HVM Digital, saya ingin konsultasi gratis untuk website bisnis saya di ' . $consultKota;
                        }
                    @endphp
                    <ul class="space-y-3 mb-8">
                        @foreach($consultBullets as $item)
                        <li class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-gradient-to-br from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03]/20 dark:text-[#9acb03] flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </div>
                            <span class="text-black/85 dark:text-gray-300 text-sm font-light">{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>

                    <button type="button" data-wa-url="{{ wa_link($consultWaMsg) }}"
                       class="wa-btn inline-flex items-center gap-2.5 font-semibold px-8 py-4 rounded-full text-white hover:scale-105 transition-all shadow-lg bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] cursor-pointer">
                        <svg class="w-5 h-5" fill="currentColor"><use href="#icon-whatsapp"/></svg>
                        Mulai Konsultasi Gratis Sekarang
                    </button>
                    <p class="text-black/70 dark:text-gray-600 text-xs mt-3 font-light">
                        Atau hubungi: {{ setting('whatsapp_display', '+62851-7998-2373') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
