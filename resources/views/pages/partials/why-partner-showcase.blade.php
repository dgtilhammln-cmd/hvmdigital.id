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
         class="relative bg-[#f4f6f7] dark:bg-[#060606] border-y border-gray-200/70 dark:border-white/5 overflow-x-clip lg:h-[290vh]"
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
                                ? 'text-black dark:text-white font-semibold bg-white lg:bg-transparent dark:bg-[#141414] lg:dark:bg-transparent border-gray-300 dark:border-[#9acb03]/35 shadow-xs lg:shadow-none'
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

                {{-- Right Column: Single Uniform Deep Forest Showcase Stage + Smooth SVG Crossfade --}}
                <div class="lg:col-span-7">
                    <div class="relative w-full aspect-[16/10] rounded-2xl overflow-hidden bg-gradient-to-br from-[#053d33] via-[#042b23] to-[#021b16] dark:from-[#101010] dark:via-[#090909] dark:to-[#040404] border border-emerald-900/20 dark:border-[#9acb03]/20 shadow-xl dark:shadow-[0_20px_55px_rgba(7,87,73,0.24)] flex items-center justify-center p-4 sm:p-6">
                        {{-- Soft Ambient Glow (identical to city-services showcase cards) --}}
                        <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full bg-[#7de71e]/25 blur-2xl pointer-events-none"></div>
                        <div class="absolute -bottom-10 -left-10 w-36 h-36 rounded-full bg-[#009b4b]/30 blur-2xl pointer-events-none"></div>

                        @foreach($processItems as $idx => $item)
                        <div :class="active === {{ $idx }}
                                ? 'opacity-100 scale-100 z-10 pointer-events-auto'
                                : 'opacity-0 scale-[0.985] z-0 pointer-events-none'"
                             class="absolute inset-0 p-4 sm:p-6 transition-all duration-500 ease-out flex items-center justify-center">
                            @if($item['image'])
                                <img src="{{ $item['image'] }}"
                                     alt="{{ $item['title'] }}"
                                     loading="{{ $idx === 1 ? 'eager' : 'lazy' }}"
                                     decoding="async"
                                     class="relative z-10 w-full h-full object-contain rounded-xl drop-shadow-xl">
                            @elseif($idx === 1)
                                {{-- Poin 1: Wireframe & Perencanaan Strategi --}}
                                <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto max-h-full drop-shadow-xl">
                                    <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
                                    <rect x="6" y="6" width="224" height="18" rx="9" fill="#f8fafc"/>
                                    <rect x="6" y="16" width="224" height="8" fill="#f8fafc"/>
                                    <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
                                    <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Perencanaan &amp; Wireframe</text>
                                    <rect x="148" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/><rect x="173" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/><rect x="198" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/>
                                    {{-- Left Strategy Flow --}}
                                    <rect x="15" y="32" width="60" height="30" rx="5" fill="#f1f5f9" stroke="#cbd5e1" stroke-dasharray="3 2"/>
                                    <rect x="21" y="39" width="32" height="4" rx="2" fill="#053d33"/>
                                    <rect x="21" y="47" width="44" height="3.5" rx="1.75" fill="#94a3b8" fill-opacity=".6"/>
                                    <path d="M45 62V69" stroke="#009b4b" stroke-width="1.4" stroke-linecap="round"/>
                                    <rect x="15" y="70" width="60" height="30" rx="5" fill="#e6f4ee"/>
                                    <rect x="21" y="77" width="38" height="4" rx="2" fill="#053d33"/>
                                    <rect x="21" y="85" width="42" height="3.5" rx="1.75" fill="#009b4b" fill-opacity=".4"/>
                                    <path d="M45 100V107" stroke="#009b4b" stroke-width="1.4" stroke-linecap="round"/>
                                    <rect x="15" y="108" width="60" height="34" rx="5" fill="#f1f5f9"/>
                                    <rect x="21" y="116" width="30" height="4" rx="2" fill="#0f172a"/>
                                    <rect x="21" y="125" width="36" height="6" rx="3" fill="#009b4b"/>
                                    {{-- Main Wireframe Canvas --}}
                                    <rect x="84" y="32" width="136" height="110" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
                                    <rect x="92" y="40" width="120" height="36" rx="4" fill="#e6f4ee"/>
                                    <rect x="100" y="48" width="48" height="5" rx="2.5" fill="#053d33"/>
                                    <rect x="100" y="57" width="64" height="4" rx="2" fill="#009b4b" fill-opacity=".35"/>
                                    <rect x="92" y="83" width="36" height="28" rx="3" fill="#ffffff" stroke="#e2e8f0"/>
                                    <rect x="134" y="83" width="36" height="28" rx="3" fill="#dcfce7"/>
                                    <rect x="176" y="83" width="36" height="28" rx="3" fill="#ffffff" stroke="#e2e8f0"/>
                                    <rect x="92" y="118" width="120" height="16" rx="4" fill="#cbd5e1" fill-opacity=".45"/>
                                    {{-- Right Floating Badge --}}
                                    <rect x="184" y="48" width="68" height="40" rx="8" fill="#ffffff" stroke="#e2e8f0"/>
                                    <circle cx="218" cy="61" r="6.5" fill="#ecfdf5" stroke="#009b4b" stroke-width="1.3"/>
                                    <text x="218" y="77" font-size="5.8" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Sitemap Siap</text>
                                </svg>
                            @elseif($idx === 2)
                                {{-- Poin 2: Desain Custom Menarik & Standout --}}
                                <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto max-h-full drop-shadow-xl">
                                    <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
                                    <rect x="6" y="6" width="224" height="18" rx="9" fill="#f8fafc"/>
                                    <rect x="6" y="16" width="224" height="8" fill="#f8fafc"/>
                                    <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
                                    <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Custom Brand Design</text>
                                    <rect x="148" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/><rect x="173" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/><rect x="198" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/>
                                    {{-- Hero Banner Artwork --}}
                                    <rect x="14" y="30" width="208" height="66" rx="6" fill="#e6f4ee"/>
                                    <rect x="24" y="39" width="84" height="48" rx="5" fill="#053d33"/>
                                    <rect x="32" y="49" width="46" height="5" rx="2.5" fill="#ffffff"/>
                                    <rect x="32" y="58" width="38" height="4" rx="2" fill="#7de71e"/>
                                    <rect x="32" y="69" width="30" height="8" rx="4" fill="#009b4b"/>
                                    <rect x="116" y="39" width="96" height="48" rx="5" fill="#009b4b" fill-opacity=".2"/>
                                    <rect x="124" y="47" width="22" height="20" rx="3" fill="#ffffff" fill-opacity=".8"/>
                                    <rect x="152" y="47" width="22" height="20" rx="3" fill="#ffffff" fill-opacity=".8"/>
                                    <rect x="180" y="47" width="22" height="20" rx="3" fill="#ffffff" fill-opacity=".8"/>
                                    {{-- Bottom 3 Feature Blocks --}}
                                    <rect x="14" y="104" width="64" height="42" rx="5" fill="#f1f5f9"/>
                                    <rect x="86" y="104" width="64" height="42" rx="5" fill="#f1f5f9"/>
                                    <rect x="158" y="104" width="64" height="42" rx="5" fill="#f1f5f9"/>
                                    <rect x="21" y="111" width="28" height="3.5" rx="1.75" fill="#053d33"/>
                                    <rect x="93" y="111" width="28" height="3.5" rx="1.75" fill="#053d33"/>
                                    <rect x="165" y="111" width="28" height="3.5" rx="1.75" fill="#053d33"/>
                                    <rect x="21" y="120" width="50" height="18" rx="3" fill="#cbd5e1" fill-opacity=".5"/>
                                    <rect x="93" y="120" width="50" height="18" rx="3" fill="#009b4b" fill-opacity=".2"/>
                                    <rect x="165" y="120" width="50" height="18" rx="3" fill="#075749" fill-opacity=".2"/>
                                    {{-- Floating Badge Card --}}
                                    <rect x="184" y="46" width="68" height="40" rx="8" fill="#ffffff" stroke="#e2e8f0"/>
                                    <circle cx="218" cy="59" r="6.5" fill="#ecfdf5" stroke="#009b4b" stroke-width="1.3"/>
                                    <text x="218" y="75" font-size="5.8" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Custom UI/UX</text>
                                </svg>
                            @elseif($idx === 3)
                                {{-- Poin 3: Cepat, Aman & Mudah Dikelola --}}
                                <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto max-h-full drop-shadow-xl">
                                    <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
                                    <rect x="6" y="6" width="224" height="18" rx="9" fill="#f8fafc"/>
                                    <rect x="6" y="16" width="224" height="8" fill="#f8fafc"/>
                                    <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
                                    <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Performa &amp; CMS Admin</text>
                                    <rect x="148" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/><rect x="173" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/><rect x="198" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/>
                                    {{-- Speed & Security Overview --}}
                                    <rect x="14" y="30" width="208" height="66" rx="6" fill="#e6f4ee"/>
                                    <circle cx="54" cy="63" r="20" fill="#ffffff" stroke="#009b4b" stroke-width="2.2"/>
                                    <text x="54" y="66" font-size="10" font-weight="800" fill="#053d33" text-anchor="middle" font-family="Montserrat, sans-serif">96+</text>
                                    <rect x="86" y="47" width="76" height="5.5" rx="2.75" fill="#053d33"/>
                                    <rect x="86" y="57" width="92" height="4" rx="2" fill="#009b4b" fill-opacity=".35"/>
                                    <rect x="86" y="67" width="54" height="11" rx="5.5" fill="#009b4b"/>
                                    {{-- Bottom 3 Pillar Blocks --}}
                                    <rect x="14" y="104" width="64" height="42" rx="5" fill="#f1f5f9"/>
                                    <rect x="86" y="104" width="64" height="42" rx="5" fill="#f1f5f9"/>
                                    <rect x="158" y="104" width="64" height="42" rx="5" fill="#f1f5f9"/>
                                    <text x="22" y="118" font-size="5.8" font-weight="700" fill="#053d33" font-family="Montserrat, sans-serif">Cepat</text>
                                    <text x="94" y="118" font-size="5.8" font-weight="700" fill="#053d33" font-family="Montserrat, sans-serif">Aman</text>
                                    <text x="166" y="118" font-size="5.8" font-weight="700" fill="#053d33" font-family="Montserrat, sans-serif">Mudah Edit</text>
                                    <rect x="22" y="125" width="48" height="12" rx="3" fill="#009b4b" fill-opacity=".2"/>
                                    <rect x="94" y="125" width="48" height="12" rx="3" fill="#075749" fill-opacity=".2"/>
                                    <rect x="166" y="125" width="48" height="12" rx="3" fill="#009b4b" fill-opacity=".2"/>
                                    {{-- Floating Badge Card --}}
                                    <rect x="184" y="46" width="68" height="40" rx="8" fill="#ffffff" stroke="#e2e8f0"/>
                                    <circle cx="218" cy="59" r="6.5" fill="#ecfdf5" stroke="#009b4b" stroke-width="1.3"/>
                                    <rect x="214.5" y="57.5" width="7" height="5" rx="1" fill="#053d33"/>
                                    <text x="218" y="75" font-size="5.8" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">SSL &amp; CMS</text>
                                </svg>
                            @elseif($idx === 4)
                                {{-- Poin 4: Support Cepat & Helpful --}}
                                <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto max-h-full drop-shadow-xl">
                                    <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
                                    <rect x="6" y="6" width="224" height="18" rx="9" fill="#f8fafc"/>
                                    <rect x="6" y="16" width="224" height="8" fill="#f8fafc"/>
                                    <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
                                    <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Priority Support &amp; Care</text>
                                    <rect x="148" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/><rect x="173" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/><rect x="198" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/>
                                    {{-- Chat Thread Window --}}
                                    <rect x="16" y="30" width="204" height="114" rx="7" fill="#f8fafc" stroke="#e2e8f0"/>
                                    <rect x="26" y="39" width="110" height="23" rx="6" fill="#ffffff" stroke="#e2e8f0"/>
                                    <rect x="33" y="46" width="76" height="4" rx="2" fill="#0f172a"/>
                                    <rect x="33" y="53" width="54" height="3.5" rx="1.75" fill="#94a3b8" fill-opacity=".6"/>
                                    <rect x="58" y="69" width="124" height="27" rx="6" fill="#e6f4ee" stroke="#009b4b" stroke-opacity=".3"/>
                                    <rect x="66" y="77" width="88" height="4" rx="2" fill="#053d33"/>
                                    <rect x="66" y="85" width="64" height="3.5" rx="1.75" fill="#009b4b" fill-opacity=".45"/>
                                    <rect x="26" y="103" width="86" height="22" rx="6" fill="#ffffff" stroke="#e2e8f0"/>
                                    <rect x="33" y="112" width="52" height="4" rx="2" fill="#009b4b"/>
                                    {{-- Floating SLA Pop-Out Card --}}
                                    <rect x="180" y="46" width="72" height="66" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
                                    <circle cx="216" cy="64" r="8" fill="#ecfdf5" stroke="#009b4b" stroke-width="1.3"/>
                                    <path d="M213 64L215 66L219.5 61.5" stroke="#009b4b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <text x="216" y="83" font-size="6" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Respon &lt; 15m</text>
                                    <rect x="192" y="90" width="48" height="14" rx="4" fill="#009b4b"/>
                                    <text x="216" y="99" font-size="5.5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Support Aktif</text>
                                </svg>
                            @else
                                {{-- Poin 5: Produktivitas, Efisiensi & Omzet --}}
                                <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto max-h-full drop-shadow-xl">
                                    <rect x="6" y="6" width="224" height="148" rx="9" fill="#ffffff"/>
                                    <circle cx="16" cy="14" r="2" fill="#cbd5e1"/><circle cx="22" cy="14" r="2" fill="#cbd5e1"/><circle cx="28" cy="14" r="2" fill="#009b4b"/>
                                    <text x="38" y="16.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Produktivitas &amp; Omzet</text>
                                    {{-- Dark Forest Sidebar --}}
                                    <rect x="14" y="24" width="36" height="122" rx="5" fill="#053d33"/>
                                    <rect x="19" y="34" width="26" height="5" rx="2.5" fill="#009b4b"/>
                                    <rect x="19" y="45" width="22" height="3.5" rx="1.75" fill="#ffffff" fill-opacity=".4"/>
                                    <rect x="19" y="54" width="24" height="3.5" rx="1.75" fill="#ffffff" fill-opacity=".4"/>
                                    <rect x="19" y="63" width="18" height="3.5" rx="1.75" fill="#ffffff" fill-opacity=".4"/>
                                    {{-- Growth Line Chart --}}
                                    <rect x="58" y="24" width="162" height="60" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
                                    <path d="M70 72L102 58L130 62L162 40L202 32" stroke="#009b4b" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="202" cy="32" r="3" fill="#009b4b"/>
                                    {{-- Bottom Metric Blocks --}}
                                    <rect x="58" y="92" width="77" height="52" rx="5" fill="#e6f4ee"/>
                                    <rect x="143" y="92" width="77" height="52" rx="5" fill="#f1f5f9"/>
                                    <rect x="66" y="101" width="40" height="4" rx="2" fill="#053d33"/>
                                    <rect x="66" y="112" width="52" height="12" rx="3" fill="#009b4b" fill-opacity=".3"/>
                                    <rect x="151" y="101" width="40" height="4" rx="2" fill="#0f172a"/>
                                    <rect x="151" y="112" width="52" height="12" rx="3" fill="#94a3b8" fill-opacity=".3"/>
                                    {{-- Floating CRM Pop-Out Card --}}
                                    <rect x="172" y="62" width="80" height="80" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
                                    <text x="212" y="77" font-size="6.2" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Efisiensi &amp; CRM</text>
                                    @foreach([86, 102, 118] as $ry)
                                    <rect x="181" y="{{ $ry }}" width="10" height="10" rx="2.5" fill="#009b4b"/>
                                    <rect x="196" y="{{ $ry + 3 }}" width="46" height="4" rx="2" fill="#cbd5e1"/>
                                    @endforeach
                                </svg>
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
