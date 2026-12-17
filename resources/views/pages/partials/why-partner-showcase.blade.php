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
            updateFromScroll() {
                if (window.innerWidth < 1024) return;
                const rect = this.$root.getBoundingClientRect();
                const scrollable = this.$root.offsetHeight - window.innerHeight;
                if (scrollable <= 0) return;
                const scrolled = Math.min(Math.max(-rect.top, 0), scrollable);
                const p = scrolled / scrollable;
                this.active = Math.min(this.total, Math.max(1, Math.floor(p * this.total * 0.999) + 1));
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

            {{-- Centered Section Heading (Standard Black/White Theme) --}}
            <h2 class="text-2xl sm:text-4xl lg:text-[40px] font-bold tracking-tight text-black dark:text-white text-center mb-8 sm:mb-12 leading-tight">
                {{ $processHeading }}
            </h2>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-12 xl:gap-14 items-center">

                {{-- Left Column: 5 Interactive Scroll-Linked Points --}}
                <div class="lg:col-span-5 flex flex-col space-y-2.5 sm:space-y-3 lg:space-y-4 xl:space-y-5">
                    @foreach($processItems as $idx => $item)
                    <button type="button"
                            @click="selectStep({{ $idx }})"
                            :aria-pressed="(active === {{ $idx }}).toString()"
                            :class="active === {{ $idx }}
                                ? 'text-black dark:text-white font-semibold bg-white lg:bg-transparent dark:bg-[#11241a] lg:dark:bg-transparent border-gray-300 dark:border-[#9acb03]/35 shadow-xs lg:shadow-none'
                                : 'text-black/35 dark:text-white/35 hover:text-black/70 dark:hover:text-white/75 font-normal bg-white/50 lg:bg-transparent dark:bg-white/[0.02] lg:dark:bg-transparent border-gray-200/70 lg:border-transparent dark:border-white/5 lg:dark:border-transparent'"
                            class="group w-full text-left flex items-start gap-3 px-4 py-3 lg:px-0 lg:py-0.5 rounded-xl lg:rounded-none border lg:border-0 transition-all duration-300 cursor-pointer">
                        <span class="mt-1.5 w-1 h-5 rounded-full shrink-0 transition-all duration-300 hidden lg:block"
                              :class="active === {{ $idx }} ? 'bg-black dark:bg-[#9acb03] opacity-100 scale-y-100' : 'opacity-0 scale-y-50'"></span>
                        <span class="lg:hidden mt-0.5 w-6 h-6 rounded-full text-[11px] font-bold flex items-center justify-center shrink-0 transition-colors"
                              :class="active === {{ $idx }} ? 'bg-black text-white dark:bg-[#9acb03] dark:text-[#075749]' : 'bg-gray-200/80 dark:bg-white/10 text-black/60 dark:text-white/50'">
                            {{ $idx }}
                        </span>
                        <span class="text-sm sm:text-base lg:text-[19px] xl:text-[20px] leading-snug">
                            {{ $item['title'] }}
                        </span>
                    </button>
                    @endforeach

                    {{-- Subtle Desktop Scroll Step Indicator --}}
                    <div class="hidden lg:flex items-center gap-3 pt-2 text-[11px] text-black/45 dark:text-white/40 font-light">
                        <div class="h-1 w-28 rounded-full bg-black/10 dark:bg-white/10 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] transition-all duration-300 ease-out"
                                 :style="'width: ' + Math.round((active / total) * 100) + '%'"></div>
                        </div>
                        <span x-text="'0' + active + ' / 0' + total">01 / 05</span>
                    </div>
                </div>

                {{-- Right Column: Smooth Crossfade Showcase inside Uniform 16:10 Ratio Stage --}}
                <div class="lg:col-span-7">
                    <div class="relative w-full aspect-[16/10] overflow-hidden rounded-2xl">
                        @foreach($processItems as $idx => $item)
                        <div :class="active === {{ $idx }}
                                ? 'opacity-100 translate-y-0 scale-100 z-10 pointer-events-auto'
                                : 'opacity-0 translate-y-2 scale-[0.985] z-0 pointer-events-none'"
                             class="absolute inset-0 w-full h-full transition-all duration-500 ease-out flex items-center justify-center">
                            @if($item['image'])
                                <img src="{{ $item['image'] }}"
                                     alt="{{ $item['title'] }}"
                                     loading="{{ $idx === 1 ? 'eager' : 'lazy' }}"
                                     decoding="async"
                                     class="w-full h-full object-contain rounded-2xl">
                            @elseif($idx === 1)
                                {{-- Poin 1: Wireframe & Architecture Sketch Board (Uniform Canvas) --}}
                                <div class="w-full h-full rounded-2xl bg-[#fbfaf6] dark:bg-[#0e1e16] border border-gray-200/90 dark:border-white/10 shadow-[0_12px_34px_rgba(15,23,42,0.06)] dark:shadow-[0_16px_42px_rgba(0,0,0,0.45)] p-4 sm:p-6 flex flex-col justify-between">
                                    <div class="flex items-center justify-between text-[10px] sm:text-xs font-medium text-slate-500 dark:text-white/50 pb-2 border-b border-dashed border-slate-300 dark:border-white/10">
                                        <span>Wireframe &amp; Arsitektur Bisnis</span>
                                        <span>01 / Blueprint</span>
                                    </div>
                                    <div class="grid grid-cols-12 gap-3 my-auto items-center">
                                        <div class="col-span-4 space-y-2">
                                            <div class="p-2 sm:p-2.5 rounded-lg border border-slate-300 dark:border-white/15 bg-white dark:bg-white/5">
                                                <p class="text-[10px] sm:text-[11px] font-semibold text-slate-800 dark:text-white leading-tight">Modern / Corporate</p>
                                                <p class="text-[8px] sm:text-[9px] text-slate-500 dark:text-white/50 mt-0.5">Karakter Visual Brand</p>
                                            </div>
                                            <div class="p-2 sm:p-2.5 rounded-lg border border-slate-300 dark:border-white/15 bg-white dark:bg-white/5">
                                                <p class="text-[10px] sm:text-[11px] font-semibold text-slate-800 dark:text-white leading-tight">Target Audiens &amp; CTA</p>
                                                <p class="text-[8px] sm:text-[9px] text-slate-500 dark:text-white/50 mt-0.5">Fokus Pengunjung &rarr; Leads</p>
                                            </div>
                                            <div class="p-2 sm:p-2.5 rounded-lg border border-slate-300 dark:border-white/15 bg-white dark:bg-white/5 hidden sm:block">
                                                <p class="text-[10px] font-semibold text-slate-800 dark:text-white leading-tight">Desktop &amp; Mobile</p>
                                                <p class="text-[9px] text-slate-500 dark:text-white/50 mt-0.5">1440px / 768px / 375px</p>
                                            </div>
                                        </div>
                                        <div class="col-span-5 bg-white dark:bg-[#09150f] rounded-xl border border-slate-300 dark:border-white/15 p-2.5 space-y-1.5 shadow-2xs">
                                            <div class="h-10 sm:h-12 rounded-lg bg-slate-100 dark:bg-white/10 p-2 flex items-center justify-between">
                                                <div class="space-y-1 w-2/3">
                                                    <div class="h-2 w-4/5 rounded bg-slate-700 dark:bg-white/75"></div>
                                                    <div class="h-1.5 w-3/5 rounded bg-slate-300 dark:bg-white/30"></div>
                                                </div>
                                                <span class="h-3 w-7 rounded-full bg-slate-700 dark:bg-[#9acb03]"></span>
                                            </div>
                                            <div class="grid grid-cols-3 gap-1.5">
                                                <div class="h-8 rounded border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5"></div>
                                                <div class="h-8 rounded border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5"></div>
                                                <div class="h-8 rounded border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5"></div>
                                            </div>
                                            <div class="h-7 rounded border border-dashed border-slate-300 dark:border-white/15 flex items-center justify-center text-[8px] sm:text-[9px] text-slate-500 dark:text-white/50">
                                                Portfolio &bull; Testimoni &bull; FAQ
                                            </div>
                                        </div>
                                        <div class="col-span-3 space-y-1.5 text-[9px] sm:text-[10px] text-slate-600 dark:text-white/60">
                                            <div class="p-2 rounded-lg bg-white dark:bg-white/5 border border-slate-200 dark:border-white/10 space-y-1">
                                                <div class="font-semibold text-slate-800 dark:text-white text-[9px]">Struktur Halaman</div>
                                                <div>Hero Banner</div>
                                                <div>Layanan</div>
                                                <div>Testimoni</div>
                                                <div>Konversi CTA</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between text-[10px] text-slate-500 dark:text-white/45 pt-2 border-t border-slate-200/80 dark:border-white/10">
                                        <span>Pemetaan User Flow &amp; Copywriting</span>
                                        <span class="font-medium text-slate-700 dark:text-white/75">Siap Masuk Tahap Desain</span>
                                    </div>
                                </div>
                            @elseif($idx === 2)
                                {{-- Poin 2: Clean 3-Mockup Standout Design Gallery (Soft Harmonious Palette) --}}
                                <div class="w-full h-full rounded-2xl bg-gradient-to-br from-slate-50 to-gray-100 dark:from-[#0e1e16] dark:to-[#08120d] border border-gray-200/90 dark:border-white/10 shadow-[0_12px_34px_rgba(15,23,42,0.06)] dark:shadow-[0_16px_42px_rgba(0,0,0,0.45)] p-4 sm:p-6 flex items-center justify-center">
                                    <div class="grid grid-cols-12 w-full h-full items-center relative">
                                        {{-- Left Website Preview --}}
                                        <div class="col-span-4 h-[78%] -mr-3 rounded-xl bg-white dark:bg-[#13261c] border border-gray-200 dark:border-white/10 shadow-md overflow-hidden flex flex-col">
                                            <div class="h-1/2 bg-[#0f2922] p-3 flex flex-col justify-between text-white">
                                                <span class="text-[8px] tracking-widest uppercase text-white/70">Corporate Profile</span>
                                                <p class="text-[11px] font-bold leading-tight">Akbar &amp; Partners</p>
                                            </div>
                                            <div class="flex-1 p-2.5 space-y-1.5">
                                                <div class="h-2 w-2/3 rounded bg-gray-200 dark:bg-white/15"></div>
                                                <div class="h-1.5 w-full rounded bg-gray-100 dark:bg-white/10"></div>
                                                <div class="h-1.5 w-4/5 rounded bg-gray-100 dark:bg-white/10"></div>
                                            </div>
                                        </div>
                                        {{-- Center Standout Website Preview --}}
                                        <div class="col-span-5 h-[92%] z-10 rounded-xl bg-white dark:bg-[#162d21] border border-gray-200 dark:border-white/15 shadow-xl overflow-hidden flex flex-col">
                                            <div class="h-[52%] bg-gradient-to-br from-[#0d4d38] to-[#1a7a52] p-3.5 text-white flex flex-col justify-between">
                                                <div class="flex items-center justify-between text-[8px] text-white/80">
                                                    <span class="font-semibold">EXCLUSIVE UI</span>
                                                    <span class="px-2 py-0.5 rounded-full bg-white/15">Custom Design</span>
                                                </div>
                                                <div>
                                                    <p class="text-xs sm:text-sm font-bold leading-snug">Identitas Brand Kredibel</p>
                                                    <p class="text-[9px] text-white/80 mt-0.5">Visual eksklusif, bukan template pasaran</p>
                                                </div>
                                            </div>
                                            <div class="flex-1 p-3 flex flex-col justify-between">
                                                <div class="grid grid-cols-3 gap-1.5">
                                                    <div class="h-9 sm:h-10 rounded-lg bg-gray-100 dark:bg-white/10"></div>
                                                    <div class="h-9 sm:h-10 rounded-lg bg-gray-100 dark:bg-white/10"></div>
                                                    <div class="h-9 sm:h-10 rounded-lg bg-gray-100 dark:bg-white/10"></div>
                                                </div>
                                                <div class="flex items-center justify-between text-[9px] text-gray-500 dark:text-white/55">
                                                    <span>UI/UX Responsif</span>
                                                    <span class="font-semibold text-[#007a3b] dark:text-[#9acb03]">Brand Authority</span>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Right Website Preview --}}
                                        <div class="col-span-4 col-start-9 h-[78%] -ml-3 rounded-xl bg-white dark:bg-[#13261c] border border-gray-200 dark:border-white/10 shadow-md overflow-hidden flex flex-col">
                                            <div class="h-1/2 bg-slate-100 dark:bg-white/5 p-3 flex flex-col justify-between">
                                                <span class="text-[8px] font-semibold text-slate-500 dark:text-white/50">B2B Landing Page</span>
                                                <p class="text-[11px] font-bold text-slate-800 dark:text-white leading-tight">Industrial Solutions</p>
                                            </div>
                                            <div class="flex-1 p-2.5 flex flex-col justify-between">
                                                <div class="h-2 w-3/4 rounded bg-gray-200 dark:bg-white/15"></div>
                                                <div class="h-5 rounded-md bg-[#0d4d38] dark:bg-[#9acb03] text-white dark:text-[#075749] text-[8px] font-semibold flex items-center justify-center">Minta Penawaran</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @elseif($idx === 3)
                                {{-- Poin 3: Monitor Preview + 3 Glass Badges ("Cepat", "Aman", "Mudah Dikelola") --}}
                                <div class="w-full h-full rounded-2xl bg-gradient-to-br from-slate-50 to-gray-100 dark:from-[#0e1e16] dark:to-[#08120d] border border-gray-200/90 dark:border-white/10 shadow-[0_12px_34px_rgba(15,23,42,0.06)] dark:shadow-[0_16px_42px_rgba(0,0,0,0.45)] p-4 sm:p-6 relative flex items-center justify-center">
                                    {{-- Center Clean Monitor Browser Frame --}}
                                    <div class="w-[76%] h-[82%] rounded-xl bg-white dark:bg-[#09150f] border-2 border-slate-800 dark:border-white/25 shadow-lg overflow-hidden flex flex-col">
                                        <div class="px-3 py-1.5 bg-slate-50 dark:bg-white/5 border-b border-gray-200 dark:border-white/10 flex items-center justify-between text-[8px] text-slate-500 dark:text-white/50">
                                            <span class="font-semibold text-slate-800 dark:text-white">CLIENT WEBSITE</span>
                                            <span>Home &bull; Produk &bull; Artikel &bull; Kontak</span>
                                        </div>
                                        <div class="flex-1 p-4 flex flex-col justify-between bg-gradient-to-b from-white to-slate-50 dark:from-[#09150f] dark:to-[#0d1f15]">
                                            <div class="text-center max-w-[85%] mx-auto space-y-1">
                                                <p class="text-[11px] sm:text-xs font-bold text-slate-900 dark:text-white uppercase tracking-tight">Performa Website Bisnis Optimal</p>
                                                <p class="text-[8px] sm:text-[9px] text-slate-500 dark:text-white/50">Arsitektur ringan, keamanan SSL, dan kontrol CMS mandiri</p>
                                            </div>
                                            <div class="h-14 sm:h-16 rounded-lg bg-gradient-to-r from-[#0d4d38]/10 via-[#009b4b]/15 to-[#0d4d38]/10 border border-[#009b4b]/20 flex items-center justify-around px-3 text-center">
                                                <div><div class="text-xs font-bold text-[#075749] dark:text-[#9acb03]">96+</div><div class="text-[8px] text-slate-500 dark:text-white/50">Speed</div></div>
                                                <div><div class="text-xs font-bold text-slate-800 dark:text-white">SSL</div><div class="text-[8px] text-slate-500 dark:text-white/50">Proteksi</div></div>
                                                <div><div class="text-xs font-bold text-slate-800 dark:text-white">CMS</div><div class="text-[8px] text-slate-500 dark:text-white/50">1 Klik Edit</div></div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Floating Soft Glass Pills Matching Reference #3 --}}
                                    <div class="absolute top-5 left-4 sm:left-6 flex items-center gap-2 px-3 sm:px-3.5 py-2 rounded-full bg-white/95 dark:bg-[#13291e]/95 border border-emerald-200/80 dark:border-[#9acb03]/30 shadow-md backdrop-blur-sm">
                                        <span class="w-6 h-6 rounded-full bg-emerald-50 dark:bg-[#9acb03]/15 text-[#007a3b] dark:text-[#9acb03] flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        </span>
                                        <span class="text-[11px] font-semibold text-slate-800 dark:text-white">Cepat</span>
                                    </div>
                                    <div class="absolute right-4 sm:right-6 top-1/2 -translate-y-1/2 flex items-center gap-2 px-3 sm:px-3.5 py-2 rounded-full bg-white/95 dark:bg-[#13291e]/95 border border-emerald-200/80 dark:border-[#9acb03]/30 shadow-md backdrop-blur-sm">
                                        <span class="w-6 h-6 rounded-full bg-emerald-50 dark:bg-[#9acb03]/15 text-[#007a3b] dark:text-[#9acb03] flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        </span>
                                        <span class="text-[11px] font-semibold text-slate-800 dark:text-white">Aman</span>
                                    </div>
                                    <div class="absolute bottom-5 left-5 sm:left-8 flex items-center gap-2 px-3 sm:px-3.5 py-2 rounded-full bg-white/95 dark:bg-[#13291e]/95 border border-emerald-200/80 dark:border-[#9acb03]/30 shadow-md backdrop-blur-sm">
                                        <span class="w-6 h-6 rounded-full bg-emerald-50 dark:bg-[#9acb03]/15 text-[#007a3b] dark:text-[#9acb03] flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        </span>
                                        <span class="text-[11px] font-semibold text-slate-800 dark:text-white">Mudah Dikelola</span>
                                    </div>
                                </div>
                            @elseif($idx === 4)
                                {{-- Poin 4: Mobile WhatsApp Support UI (Harmonious Frame) --}}
                                <div class="w-full h-full rounded-2xl bg-gradient-to-br from-slate-50 to-gray-100 dark:from-[#0e1e16] dark:to-[#08120d] border border-gray-200/90 dark:border-white/10 shadow-[0_12px_34px_rgba(15,23,42,0.06)] dark:shadow-[0_16px_42px_rgba(0,0,0,0.45)] p-4 sm:p-6 flex items-center justify-center gap-5 sm:gap-7">
                                    {{-- Phone Mockup --}}
                                    <div class="w-[56%] sm:w-[50%] h-full rounded-2xl bg-white dark:bg-[#0b1811] border-2 border-slate-800 dark:border-white/25 shadow-lg overflow-hidden flex flex-col">
                                        <div class="px-3 py-2 bg-slate-100 dark:bg-white/5 border-b border-gray-200 dark:border-white/10 flex items-center justify-between text-[10px]">
                                            <span class="font-semibold text-slate-800 dark:text-white">Tim Support HVM</span>
                                            <span class="text-[#007a3b] dark:text-[#9acb03] font-medium">Online</span>
                                        </div>
                                        <div class="flex-1 p-2.5 sm:p-3 space-y-2 text-[9px] sm:text-[10px] bg-[#f6f5f0] dark:bg-[#08120d]">
                                            <div class="bg-white dark:bg-white/10 rounded-xl rounded-tl-xs p-2 text-slate-700 dark:text-white/90 shadow-2xs max-w-[90%]">
                                                Selamat sore, Tim HVM. Kami mau update halaman produk &amp; banner promo baru, bisa dibantu?
                                            </div>
                                            <div class="ml-auto bg-[#dcf8c6] dark:bg-[#134e38] rounded-xl rounded-tr-xs p-2 text-slate-800 dark:text-white shadow-2xs max-w-[90%]">
                                                Siap Pak! Update produk &amp; banner promo sudah dipublish beserta gambar WebP terbaru ya.
                                            </div>
                                            <div class="bg-white dark:bg-white/10 rounded-xl rounded-tl-xs px-2.5 py-1.5 text-slate-700 dark:text-white/90 shadow-2xs w-fit">
                                                Mantap, langsung rapi &amp; cepat!
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Support SLA Card Beside Phone --}}
                                    <div class="hidden sm:flex flex-col justify-center space-y-2.5 w-[38%]">
                                        <div class="p-3.5 rounded-xl bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 shadow-xs">
                                            <p class="text-[10px] font-medium text-slate-500 dark:text-white/50">Respon Tim Teknis</p>
                                            <p class="text-lg font-bold text-slate-900 dark:text-white mt-0.5">&lt; 15 Menit</p>
                                        </div>
                                        <div class="p-3.5 rounded-xl bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 shadow-xs">
                                            <p class="text-[10px] font-medium text-slate-500 dark:text-white/50">Monitoring &amp; Backup</p>
                                            <p class="text-sm font-semibold text-[#007a3b] dark:text-[#9acb03] mt-0.5">Uptime 99.9% Aktif</p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                {{-- Poin 5: Business Productivity, System Efficiency & Revenue Growth --}}
                                <div class="w-full h-full rounded-2xl bg-white dark:bg-[#0e1e16] border border-gray-200/90 dark:border-white/10 shadow-[0_12px_34px_rgba(15,23,42,0.06)] dark:shadow-[0_16px_42px_rgba(0,0,0,0.45)] p-4 sm:p-6 flex flex-col justify-between">
                                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-white/10 pb-2.5">
                                        <span class="text-xs font-semibold text-slate-900 dark:text-white">Dampak Produktivitas &amp; Omzet Bisnis</span>
                                        <span class="text-[10px] font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 text-[#007a3b] dark:bg-[#9acb03]/15 dark:text-[#9acb03]">+148% Pertumbuhan Leads</span>
                                    </div>
                                    <div class="grid grid-cols-12 gap-3 my-auto items-end">
                                        <div class="col-span-7 bg-slate-50 dark:bg-white/5 rounded-xl border border-gray-200/70 dark:border-white/10 p-3">
                                            <div class="flex items-end justify-between gap-2 h-20 sm:h-24 pt-2">
                                                <div class="w-full rounded-t bg-slate-200 dark:bg-white/15 h-[32%]"></div>
                                                <div class="w-full rounded-t bg-slate-300 dark:bg-white/25 h-[48%]"></div>
                                                <div class="w-full rounded-t bg-emerald-300 dark:bg-[#9acb03]/45 h-[64%]"></div>
                                                <div class="w-full rounded-t bg-emerald-500 dark:bg-[#9acb03]/75 h-[80%]"></div>
                                                <div class="w-full rounded-t bg-[#075749] dark:bg-[#9acb03] h-full"></div>
                                            </div>
                                            <p class="text-[10px] text-slate-500 dark:text-white/55 mt-2">Tren Pertumbuhan Prospek &amp; Closing</p>
                                        </div>
                                        <div class="col-span-5 space-y-2">
                                            <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-white/5 border border-gray-200/70 dark:border-white/10">
                                                <p class="text-[10px] text-slate-500 dark:text-white/50">Efisiensi Kerja</p>
                                                <p class="text-sm font-bold text-slate-900 dark:text-white">3x Lebih Cepat</p>
                                            </div>
                                            <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-white/5 border border-gray-200/70 dark:border-white/10">
                                                <p class="text-[10px] text-slate-500 dark:text-white/50">CRM &amp; WhatsApp</p>
                                                <p class="text-sm font-bold text-[#007a3b] dark:text-[#9acb03]">Tercatat Otomatis</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between text-[10px] text-slate-500 dark:text-white/50 pt-2 border-t border-gray-100 dark:border-white/10">
                                        <span>Integrasi GA4, Pixel, CRM Leads &amp; Katalog RFQ</span>
                                        <span class="font-semibold text-slate-800 dark:text-white">Terukur 24/7</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    {{-- Smooth Crossfade Caption Directly Below Visual --}}
                    <div class="relative mt-4 sm:mt-5 min-h-[3.25rem]">
                        @foreach($processItems as $idx => $item)
                        <p :class="active === {{ $idx }} ? 'opacity-100 translate-y-0 z-10' : 'opacity-0 translate-y-1 z-0 pointer-events-none'"
                           class="absolute inset-x-0 top-0 transition-all duration-300 ease-out text-sm sm:text-[15px] text-black/70 dark:text-white/65 font-light leading-relaxed max-w-2xl">
                            {{ $item['caption'] }}
                        </p>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
