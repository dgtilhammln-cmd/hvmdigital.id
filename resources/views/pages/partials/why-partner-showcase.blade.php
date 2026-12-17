@php
    $processHeading = setting('home_process_heading', 'HVM Digital membantu Anda');
    $processDefaults = \App\Http\Controllers\Admin\PageManagementController::defaultHomeProcessItems();
    $processItems = [];
    foreach ($processDefaults as $idx => $def) {
        $imgPath = setting("home_process_{$idx}_image");
        $processItems[$idx] = [
            'title'   => setting("home_process_{$idx}_title", $def['title']),
            'caption' => setting("home_process_{$idx}_caption", $def['caption']),
            'image'   => $imgPath ? get_image_url($imgPath) : null,
        ];
    }
    $totalSteps = count($processItems);
@endphp

<section id="home-process-showcase"
         class="relative bg-[#f4f6f7] dark:bg-[#0a1510] border-y border-gray-200/70 dark:border-white/5 overflow-x-clip lg:h-[290vh]"
         x-data="{
            active: 1,
            total: {{ $totalSteps }},
            progress: 0,
            updateFromScroll() {
                if (window.innerWidth < 1024) return;
                const rect = this.$root.getBoundingClientRect();
                const scrollable = this.$root.offsetHeight - window.innerHeight;
                if (scrollable <= 0) return;
                const scrolled = Math.min(Math.max(-rect.top, 0), scrollable);
                const p = scrolled / scrollable;
                this.progress = p;
                const step = Math.min(this.total, Math.max(1, Math.floor(p * this.total * 0.999) + 1));
                this.active = step;
            },
            selectStep(idx) {
                this.active = idx;
                if (window.innerWidth >= 1024) {
                    const secTop = window.scrollY + this.$root.getBoundingClientRect().top;
                    const scrollable = this.$root.offsetHeight - window.innerHeight;
                    if (scrollable > 0) {
                        const targetProgress = (idx - 0.5) / this.total;
                        window.scrollTo({ top: secTop + (scrollable * targetProgress), behavior: 'smooth' });
                    }
                }
            }
         }"
         x-init="updateFromScroll(); window.addEventListener('scroll', () => updateFromScroll(), { passive: true }); window.addEventListener('resize', () => updateFromScroll(), { passive: true });">

    <div class="py-16 sm:py-20 lg:py-0 lg:pt-16 lg:sticky lg:top-0 lg:min-h-screen lg:flex lg:items-center">
        <div class="container mx-auto px-4 lg:px-8 max-w-6xl w-full">

            {{-- Centered Section Heading (Standard Theme Black/White, Not Green) --}}
            <h2 class="text-2xl sm:text-4xl lg:text-[40px] font-bold tracking-tight text-black dark:text-white text-center mb-8 sm:mb-12 leading-tight">
                {{ $processHeading }}
            </h2>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-12 xl:gap-14 items-center">

                {{-- Left Column: 5 Interactive Scroll-Linked / Clickable Points --}}
                <div class="lg:col-span-5 flex flex-col space-y-2.5 sm:space-y-3 lg:space-y-4 xl:space-y-5">
                    @foreach($processItems as $idx => $item)
                    <button type="button"
                            @click="selectStep({{ $idx }})"
                            :aria-pressed="(active === {{ $idx }}).toString()"
                            :class="active === {{ $idx }}
                                ? 'text-black dark:text-white font-semibold bg-white lg:bg-transparent dark:bg-[#11241a] lg:dark:bg-transparent border-[#009b4b]/35 dark:border-[#9acb03]/35 shadow-xs lg:shadow-none'
                                : 'text-black/35 dark:text-white/35 hover:text-black/70 dark:hover:text-white/75 font-normal bg-white/50 lg:bg-transparent dark:bg-white/[0.02] lg:dark:bg-transparent border-gray-200/70 lg:border-transparent dark:border-white/5 lg:dark:border-transparent'"
                            class="{{ $idx === 1 ? 'text-black dark:text-white font-semibold bg-white lg:bg-transparent dark:bg-[#11241a] lg:dark:bg-transparent border-[#009b4b]/35 dark:border-[#9acb03]/35 shadow-xs lg:shadow-none' : 'text-black/35 dark:text-white/35 font-normal bg-white/50 lg:bg-transparent dark:bg-white/[0.02] lg:dark:bg-transparent border-gray-200/70 lg:border-transparent dark:border-white/5 lg:dark:border-transparent' }} group w-full text-left flex items-start gap-3 px-4 py-3 lg:px-0 lg:py-0.5 rounded-xl lg:rounded-none border lg:border-0 transition-all duration-200 cursor-pointer">
                        <span class="mt-1.5 w-1 h-5 rounded-full shrink-0 transition-all duration-300 hidden lg:block"
                              :class="active === {{ $idx }} ? 'bg-gradient-to-b from-[#009b4b] to-[#7de71e] dark:from-[#9acb03] dark:to-[#b8e832] opacity-100 scale-y-100' : 'opacity-0 scale-y-50'"></span>
                        <span class="lg:hidden mt-0.5 w-6 h-6 rounded-full text-[11px] font-bold flex items-center justify-center shrink-0 transition-colors"
                              :class="active === {{ $idx }} ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:from-[#075749] dark:to-[#9acb03]' : 'bg-gray-200/80 dark:bg-white/10 text-black/60 dark:text-white/50'">
                            {{ $idx }}
                        </span>
                        <span class="text-sm sm:text-base lg:text-[19px] xl:text-[20px] leading-snug">
                            {{ $item['title'] }}
                        </span>
                    </button>
                    @endforeach

                    {{-- Subtle Desktop Scroll Indicator --}}
                    <div class="hidden lg:flex items-center gap-3 pt-2 text-[11px] text-black/45 dark:text-white/40 font-light">
                        <div class="h-1 w-28 rounded-full bg-black/10 dark:bg-white/10 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] transition-all duration-150"
                                 :style="'width: ' + Math.round((active / total) * 100) + '%'"></div>
                        </div>
                        <span x-text="'0' + active + ' / 0' + total">01 / 05</span>
                    </div>
                </div>

                {{-- Right Column: Showcase Stage (Uploaded WebP or Dedicated Thematic UI per Point) --}}
                <div class="lg:col-span-7">
                    <div class="relative w-full aspect-[16/10] flex items-center justify-center">
                        @foreach($processItems as $idx => $item)
                        <div x-cloak
                             x-show="active === {{ $idx }}"
                             @if($idx !== 1) style="display: none;" @endif
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-2 scale-[0.98]"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             class="w-full h-full flex items-center justify-center">
                            @if($item['image'])
                                <img src="{{ $item['image'] }}"
                                     alt="{{ $item['title'] }}"
                                     loading="{{ $idx === 1 ? 'eager' : 'lazy' }}"
                                     decoding="async"
                                     class="w-full h-full object-contain rounded-2xl">
                            @elseif($idx === 1)
                                {{-- UI Poin 1: Wireframe & Blueprint Strategy Mapping --}}
                                <div class="w-full h-full rounded-2xl bg-[#fbfaf6] dark:bg-[#0d1c14] border border-gray-200 dark:border-white/10 shadow-[0_14px_40px_rgba(0,0,0,0.06)] dark:shadow-[0_18px_50px_rgba(0,0,0,0.45)] p-4 sm:p-6 flex flex-col justify-between overflow-hidden">
                                    <div class="flex items-center justify-between text-[10px] sm:text-xs font-semibold text-black/60 dark:text-white/55 border-b border-dashed border-gray-300 dark:border-white/10 pb-2.5">
                                        <span>STRATEGY &amp; WIREFRAME BLUEPRINT</span>
                                        <span class="px-2 py-0.5 rounded bg-black/5 dark:bg-white/10 text-black dark:text-[#9acb03]">Step 01</span>
                                    </div>
                                    <div class="grid grid-cols-12 gap-3 my-auto py-2 items-center">
                                        <div class="col-span-5 space-y-2">
                                            <div class="p-2 sm:p-2.5 rounded-lg border border-dashed border-gray-400 dark:border-white/20 bg-white dark:bg-white/5">
                                                <p class="text-[10px] sm:text-[11px] font-bold text-black dark:text-white">Gaya Visual &amp; Positioning</p>
                                                <p class="text-[9px] sm:text-[10px] text-black/60 dark:text-white/50">Modern / Corporate / High-Trust</p>
                                            </div>
                                            <div class="p-2 sm:p-2.5 rounded-lg border border-dashed border-gray-400 dark:border-white/20 bg-white dark:bg-white/5">
                                                <p class="text-[10px] sm:text-[11px] font-bold text-black dark:text-white">Target Audiens &amp; Funnel</p>
                                                <p class="text-[9px] sm:text-[10px] text-black/60 dark:text-white/50">B2B Decision Makers &rarr; Leads WA</p>
                                            </div>
                                            <div class="flex gap-1.5">
                                                <span class="h-4 w-4 rounded-full bg-[#009b4b] border border-black/10"></span>
                                                <span class="h-4 w-4 rounded-full bg-[#7de71e] border border-black/10"></span>
                                                <span class="h-4 w-4 rounded-full bg-gray-900 dark:bg-white border border-black/10"></span>
                                                <span class="text-[10px] text-black/60 dark:text-white/60 ml-1">Palet Brand</span>
                                            </div>
                                        </div>
                                        <div class="col-span-7 bg-white dark:bg-[#08130d] rounded-xl border border-gray-300 dark:border-white/15 p-2.5 sm:p-3 space-y-2 shadow-xs">
                                            <div class="h-10 sm:h-12 rounded-lg bg-gradient-to-r from-[#009b4b]/15 to-[#7de71e]/20 border border-[#009b4b]/25 p-2 flex items-center justify-between">
                                                <div class="space-y-1 w-2/3">
                                                    <div class="h-2 w-4/5 rounded bg-black/70 dark:bg-white/80"></div>
                                                    <div class="h-1.5 w-3/5 rounded bg-black/25 dark:bg-white/30"></div>
                                                </div>
                                                <span class="px-2 py-0.5 rounded-full text-[8px] font-bold bg-[#009b4b] text-white">CTA</span>
                                            </div>
                                            <div class="grid grid-cols-3 gap-1.5">
                                                <div class="h-8 rounded border border-gray-200 dark:border-white/10 bg-gray-50 dark:bg-white/5 flex items-center justify-center text-[8px] text-black/55 dark:text-white/50">Value</div>
                                                <div class="h-8 rounded border border-gray-200 dark:border-white/10 bg-gray-50 dark:bg-white/5 flex items-center justify-center text-[8px] text-black/55 dark:text-white/50">Portfolio</div>
                                                <div class="h-8 rounded border border-gray-200 dark:border-white/10 bg-gray-50 dark:bg-white/5 flex items-center justify-center text-[8px] text-black/55 dark:text-white/50">Testimoni</div>
                                            </div>
                                            <div class="h-5 rounded bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10 flex items-center px-2 justify-between text-[8px] text-black/60 dark:text-white/50">
                                                <span>SEO Architecture &bull; Sitemap</span>
                                                <span class="text-[#009b4b] dark:text-[#9acb03] font-bold">Ready</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between text-[10px] text-black/50 dark:text-white/45 pt-1 border-t border-gray-200/70 dark:border-white/10">
                                        <span>Hero &bull; Layanan &bull; Bukti Sosial &bull; Konversi</span>
                                        <span>1440px / 768px / 375px</span>
                                    </div>
                                </div>
                            @elseif($idx === 2)
                                {{-- UI Poin 2: Custom Standout Design 3-Showcase Stack --}}
                                <div class="w-full h-full relative flex items-center justify-center">
                                    <div class="grid grid-cols-12 w-full h-[88%] items-center relative">
                                        {{-- Left Background Mockup --}}
                                        <div class="col-span-4 h-[84%] -mr-4 rounded-xl bg-[#0b2a1d] border border-white/15 shadow-lg p-3 flex flex-col justify-between text-white overflow-hidden">
                                            <div class="flex gap-1"><span class="w-1.5 h-1.5 rounded-full bg-white/40"></span><span class="w-1.5 h-1.5 rounded-full bg-white/40"></span></div>
                                            <div>
                                                <p class="text-[9px] text-[#9acb03] font-bold uppercase">Corporate B2B</p>
                                                <p class="text-[11px] font-bold leading-tight mt-0.5">PT Teknik &amp; Konstruksi</p>
                                            </div>
                                            <div class="grid grid-cols-2 gap-1 text-[8px] opacity-80">
                                                <div class="bg-white/10 rounded p-1.5"><b>100+</b><br>Proyek</div>
                                                <div class="bg-white/10 rounded p-1.5"><b>15 Thn</b><br>Pengalaman</div>
                                            </div>
                                        </div>
                                        {{-- Center Standout Mockup --}}
                                        <div class="col-span-5 h-full z-10 rounded-xl bg-white dark:bg-[#11241a] border border-gray-200 dark:border-[#9acb03]/30 shadow-2xl overflow-hidden flex flex-col">
                                            <div class="h-1/2 bg-gradient-to-br from-[#075749] via-[#009b4b] to-[#7de71e] p-3.5 text-white flex flex-col justify-between">
                                                <div class="flex justify-between items-center text-[9px] opacity-90">
                                                    <span class="font-bold">BRAND.ID</span>
                                                    <span class="px-2 py-0.5 rounded-full bg-white/20">Custom UI</span>
                                                </div>
                                                <div>
                                                    <p class="text-xs sm:text-sm font-bold leading-tight">Exclusive Web Experience</p>
                                                    <p class="text-[9px] opacity-90 mt-0.5">Desain unik sesuai karakter bisnis</p>
                                                </div>
                                            </div>
                                            <div class="flex-1 p-3 flex flex-col justify-between">
                                                <div class="grid grid-cols-3 gap-1.5">
                                                    <div class="h-9 rounded bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10"></div>
                                                    <div class="h-9 rounded bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10"></div>
                                                    <div class="h-9 rounded bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10"></div>
                                                </div>
                                                <div class="flex items-center justify-between text-[9px] text-black/65 dark:text-white/60">
                                                    <span>Mobile-First &bull; Dark &amp; Light</span>
                                                    <span class="font-bold text-[#009b4b] dark:text-[#9acb03]">Premium</span>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Right Background Mockup --}}
                                        <div class="col-span-4 col-start-9 h-[84%] -ml-4 rounded-xl bg-gradient-to-b from-slate-100 to-white dark:from-[#0f2419] dark:to-[#09150f] border border-gray-200 dark:border-white/10 shadow-lg p-3 flex flex-col justify-between overflow-hidden">
                                            <div class="text-right text-[9px] font-semibold text-black/50 dark:text-white/45">Landing Page</div>
                                            <div class="text-center space-y-1">
                                                <div class="w-10 h-10 mx-auto rounded-full bg-gradient-to-br from-[#009b4b]/20 to-[#7de71e]/30 border border-[#009b4b]/30 flex items-center justify-center text-[#009b4b] dark:text-[#9acb03] font-bold text-xs">5.0</div>
                                                <p class="text-[10px] font-bold text-black dark:text-white">High Conversion</p>
                                            </div>
                                            <div class="h-6 rounded-lg bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white text-[9px] font-semibold flex items-center justify-center">Konsultasi</div>
                                        </div>
                                    </div>
                                </div>
                            @elseif($idx === 3)
                                {{-- UI Poin 3: Speed, Security & Easy CMS Management --}}
                                <div class="w-full h-full rounded-2xl bg-white dark:bg-[#0d1c14] border border-gray-200 dark:border-white/10 shadow-[0_14px_40px_rgba(0,0,0,0.06)] dark:shadow-[0_18px_50px_rgba(0,0,0,0.45)] p-4 sm:p-6 flex flex-col justify-between">
                                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-white/10 pb-3">
                                        <span class="text-xs font-bold text-black dark:text-white">Performa, Keamanan &amp; CMS Admin</span>
                                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2.5 py-0.5 rounded-full bg-[#009b4b]/10 text-[#009b4b] dark:bg-[#9acb03]/15 dark:text-[#9acb03]">SSL &amp; CDN Aktif</span>
                                    </div>
                                    <div class="grid grid-cols-3 gap-2.5 my-auto">
                                        <div class="p-3 rounded-xl bg-gray-50 dark:bg-white/5 border border-gray-200/70 dark:border-white/10 text-center">
                                            <div class="text-xl sm:text-2xl font-bold text-[#009b4b] dark:text-[#9acb03]">96</div>
                                            <p class="text-[10px] font-medium text-black/70 dark:text-white/65 mt-0.5">Skor Speed</p>
                                        </div>
                                        <div class="p-3 rounded-xl bg-gray-50 dark:bg-white/5 border border-gray-200/70 dark:border-white/10 text-center">
                                            <div class="text-xl sm:text-2xl font-bold text-black dark:text-white">1.1s</div>
                                            <p class="text-[10px] font-medium text-black/70 dark:text-white/65 mt-0.5">Load WebP</p>
                                        </div>
                                        <div class="p-3 rounded-xl bg-gray-50 dark:bg-white/5 border border-gray-200/70 dark:border-white/10 text-center">
                                            <div class="text-xl sm:text-2xl font-bold text-black dark:text-white">HTTPS</div>
                                            <p class="text-[10px] font-medium text-black/70 dark:text-white/65 mt-0.5">Proteksi Berlapis</p>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2.5 pt-2">
                                        <div class="p-2.5 rounded-xl bg-gray-50 dark:bg-white/5 border border-gray-200/70 dark:border-white/10 flex items-center justify-between text-[11px]">
                                            <span class="font-medium text-black dark:text-white">Edit Artikel &amp; Produk</span>
                                            <span class="text-[#009b4b] dark:text-[#9acb03] font-bold">1 Klik</span>
                                        </div>
                                        <div class="p-2.5 rounded-xl bg-gray-50 dark:bg-white/5 border border-gray-200/70 dark:border-white/10 flex items-center justify-between text-[11px]">
                                            <span class="font-medium text-black dark:text-white">Auto Kompresi WebP</span>
                                            <span class="text-[#009b4b] dark:text-[#9acb03] font-bold">Aktif</span>
                                        </div>
                                    </div>
                                </div>
                            @elseif($idx === 4)
                                {{-- UI Poin 4: Responsive Priority Support & Maintenance --}}
                                <div class="w-full h-full rounded-2xl bg-white dark:bg-[#0d1c14] border border-gray-200 dark:border-white/10 shadow-[0_14px_40px_rgba(0,0,0,0.06)] dark:shadow-[0_18px_50px_rgba(0,0,0,0.45)] p-4 sm:p-6 flex flex-col justify-between">
                                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-white/10 pb-3">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2.5 h-2.5 rounded-full bg-[#009b4b] dark:bg-[#9acb03]"></span>
                                            <span class="text-xs font-bold text-black dark:text-white">Priority Technical Support</span>
                                        </div>
                                        <span class="text-[10px] font-medium text-black/55 dark:text-white/50">Uptime 99.9% &bull; Backup Rutin</span>
                                    </div>
                                    <div class="space-y-2.5 my-auto text-xs">
                                        <div class="ml-auto max-w-[82%] rounded-2xl rounded-tr-sm bg-gray-100 dark:bg-white/10 px-3.5 py-2.5 text-black/85 dark:text-white/90">
                                            Halo tim HVM, tolong bantu update banner promo baru dan cek tracking konversi form ya.
                                        </div>
                                        <div class="mr-auto max-w-[85%] rounded-2xl rounded-tl-sm bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#136f45] px-3.5 py-2.5 text-white shadow-xs">
                                            Siap! Sudah langsung kami perbarui beserta optimasi gambar WebP dan konversi GTM sudah terverifikasi masuk.
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between text-[11px] text-black/60 dark:text-white/55 pt-2 border-t border-gray-100 dark:border-white/10">
                                        <span>Respon rata-rata: <strong class="text-black dark:text-white">&lt; 15 menit</strong></span>
                                        <span class="font-semibold text-[#009b4b] dark:text-[#9acb03]">Tiket Terselesaikan &check;</span>
                                    </div>
                                </div>
                            @else
                                {{-- UI Poin 5: Business Productivity, System Efficiency & Revenue Growth --}}
                                <div class="w-full h-full rounded-2xl bg-white dark:bg-[#0d1c14] border border-gray-200 dark:border-white/10 shadow-[0_14px_40px_rgba(0,0,0,0.06)] dark:shadow-[0_18px_50px_rgba(0,0,0,0.45)] p-4 sm:p-6 flex flex-col justify-between">
                                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-white/10 pb-3">
                                        <span class="text-xs font-bold text-black dark:text-white">Dampak Produktivitas &amp; Omzet Bisnis</span>
                                        <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-[#009b4b]/10 text-[#009b4b] dark:bg-[#9acb03]/15 dark:text-[#9acb03]">+148% Pertumbuhan Leads</span>
                                    </div>
                                    <div class="grid grid-cols-12 gap-3 my-auto items-end">
                                        <div class="col-span-7 bg-gray-50 dark:bg-white/5 rounded-xl border border-gray-200/70 dark:border-white/10 p-3">
                                            <div class="flex items-end justify-between gap-2 h-20 sm:h-24 pt-2">
                                                <div class="w-full rounded-t bg-black/15 dark:bg-white/15 h-[32%]"></div>
                                                <div class="w-full rounded-t bg-black/20 dark:bg-white/25 h-[46%]"></div>
                                                <div class="w-full rounded-t bg-[#009b4b]/50 dark:bg-[#9acb03]/50 h-[62%]"></div>
                                                <div class="w-full rounded-t bg-[#009b4b]/75 dark:bg-[#9acb03]/75 h-[78%]"></div>
                                                <div class="w-full rounded-t bg-gradient-to-t from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] h-full"></div>
                                            </div>
                                            <p class="text-[10px] text-black/60 dark:text-white/55 mt-2">Tren Pertumbuhan Prospek &amp; Closing</p>
                                        </div>
                                        <div class="col-span-5 space-y-2">
                                            <div class="p-2.5 rounded-xl bg-gray-50 dark:bg-white/5 border border-gray-200/70 dark:border-white/10">
                                                <p class="text-[10px] text-black/60 dark:text-white/50">Efisiensi Kerja</p>
                                                <p class="text-sm font-bold text-black dark:text-white">3x Lebih Cepat</p>
                                            </div>
                                            <div class="p-2.5 rounded-xl bg-gray-50 dark:bg-white/5 border border-gray-200/70 dark:border-white/10">
                                                <p class="text-[10px] text-black/60 dark:text-white/50">CRM &amp; WhatsApp</p>
                                                <p class="text-sm font-bold text-[#009b4b] dark:text-[#9acb03]">Tercatat Otomatis</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between text-[10px] text-black/60 dark:text-white/55 pt-2 border-t border-gray-100 dark:border-white/10">
                                        <span>Integrasi GA4, Pixel, CRM Leads &amp; Katalog RFQ</span>
                                        <span class="font-semibold text-black dark:text-white">Terukur 24/7</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    {{-- Caption Directly Below Visual --}}
                    <div class="mt-4 sm:mt-5 min-h-[3rem]">
                        @foreach($processItems as $idx => $item)
                        <p x-cloak
                           x-show="active === {{ $idx }}"
                           @if($idx !== 1) style="display: none;" @endif
                           class="text-sm sm:text-[15px] text-black/70 dark:text-white/65 font-light leading-relaxed max-w-2xl">
                            {{ $item['caption'] }}
                        </p>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
