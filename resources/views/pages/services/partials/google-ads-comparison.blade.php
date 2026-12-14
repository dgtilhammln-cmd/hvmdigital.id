{{-- Comparison: Kelola Iklan Sendiri vs Dikelola Tim HVM Digital (Dual Device Preview UI) --}}
<section class="py-14 md:py-20 bg-white dark:bg-[#0a1510] border-t border-gray-200 dark:border-white/5">
    <div class="container mx-auto px-4 lg:px-8 max-w-6xl space-y-6 md:space-y-8">
        {{-- Section Header (Simple & Elegant) --}}
        <div class="text-center max-w-2xl mx-auto mb-2">
            <span class="inline-block text-xs font-semibold tracking-widest uppercase text-black dark:text-[#9acb03] mb-2">
                Perbedaan Hasil Nyata
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-black dark:text-white leading-tight">
                Kelola Sendiri vs <span class="text-[#009b4b] dark:text-[#9acb03]">Dikelola Tim HVM Digital</span>
            </h2>
        </div>

        {{-- CARD 1: Kelola Iklan Sendiri --}}
        <div class="rounded-3xl p-6 sm:p-8 lg:p-10 bg-gradient-to-br from-amber-50/80 via-gray-50 to-orange-50/70 dark:bg-none dark:bg-[#0d1a14] border border-amber-200/70 dark:border-white/10 shadow-sm">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-8 lg:gap-10">
                {{-- Left Checklist --}}
                <div class="w-full lg:w-[46%]">
                    <div class="flex items-center gap-3.5 mb-5">
                        <span class="w-10 h-10 rounded-xl bg-white dark:bg-white/10 border border-amber-200/80 dark:border-white/10 flex items-center justify-center shrink-0 shadow-2xs text-amber-600 dark:text-amber-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </span>
                        <h3 class="text-xl sm:text-2xl font-bold text-black dark:text-white tracking-tight">
                            Kelola Iklan Sendiri
                        </h3>
                    </div>

                    <ul class="space-y-3">
                        @foreach([
                            'Kata kunci dipilih tanpa riset kompetitor',
                            'Budget berjalan tanpa pemantauan rutin',
                            'Struktur campaign dan iklan tidak terarah',
                            'Tidak ada laporan performa yang terstruktur secara Realtime',
                        ] as $point)
                        <li class="flex items-start gap-2.5 text-sm sm:text-[15px] text-black/80 dark:text-white/75 font-normal leading-snug">
                            <svg class="w-4 h-4 mt-0.5 text-amber-600 dark:text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>{{ $point }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Right Dual Device Preview (Phone + Laptop - Unmanaged) --}}
                <div class="w-full lg:w-[54%] max-w-[490px] mx-auto lg:mx-0">
                    <svg viewBox="0 0 440 218" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto drop-shadow-md select-none" role="img" aria-label="Simulasi tampilan iklan Google jika dikelola sendiri tanpa optimasi">
                        {{-- === LAPTOP MOCKUP (RIGHT) === --}}
                        {{-- Laptop Screen Lid --}}
                        <rect x="134" y="10" width="284" height="184" rx="12" fill="#18181b" stroke="#3f3f46" stroke-width="1.5"/>
                        {{-- Camera notch --}}
                        <rect x="260" y="12" width="32" height="5" rx="2.5" fill="#09090b"/>
                        {{-- Laptop Display Screen --}}
                        <rect x="142" y="20" width="268" height="164" rx="6" fill="#f8fafc"/>
                        {{-- Soft UI background cards inside laptop --}}
                        <rect x="150" y="26" width="252" height="152" rx="5" fill="#ffffff" stroke="#e2e8f0" stroke-width=".8"/>

                        {{-- Floating Google & Keyword pills --}}
                        <rect x="172" y="29" width="66" height="22" rx="6" fill="#ffffff" stroke="#e2e8f0" stroke-width="1"/>
                        <text x="205" y="44" font-size="11.5" font-weight="800" text-anchor="middle" font-family="Montserrat, sans-serif">
                            <tspan fill="#4285F4">G</tspan><tspan fill="#EA4335">o</tspan><tspan fill="#FBBC05">o</tspan><tspan fill="#4285F4">g</tspan><tspan fill="#34A853">l</tspan><tspan fill="#EA4335">e</tspan>
                        </text>
                        <rect x="248" y="33" width="48" height="15" rx="7.5" fill="#ffffff" stroke="#cbd5e1" stroke-width=".9"/>
                        <text x="272" y="43" font-size="7.5" fill="#475569" font-weight="600" text-anchor="middle" font-family="Montserrat, sans-serif">keyword</text>

                        {{-- Search bar --}}
                        <rect x="174" y="57" width="192" height="20" rx="10" fill="#f1f5f9" stroke="#e2e8f0" stroke-width=".8"/>
                        <circle cx="187" cy="67" r="4" stroke="#94a3b8" stroke-width="1.2"/>
                        <line x1="190" y1="70" x2="193" y2="73" stroke="#94a3b8" stroke-width="1.2" stroke-linecap="round"/>
                        <rect x="199" y="64.5" width="76" height="5" rx="2.5" fill="#cbd5e1"/>

                        {{-- Buried Ad SERP Card --}}
                        <rect x="176" y="84" width="206" height="50" rx="8" fill="#ffffff" stroke="#e2e8f0" stroke-width="1"/>
                        <text x="202" y="98" font-size="6.5" fill="#64748b" font-family="Montserrat, sans-serif"><tspan font-weight="700" fill="#475569">Iklan</tspan>  namabisnisanda.com</text>
                        <text x="202" y="113" font-size="10.5" font-weight="700" fill="#64748b" font-family="Montserrat, sans-serif">Nama Bisnis Anda</text>
                        <rect x="202" y="119" width="102" height="3.5" rx="1.75" fill="#e2e8f0"/>
                        <rect x="202" y="125" width="78" height="3.5" rx="1.75" fill="#f1f5f9"/>

                        {{-- Right decorative blur block --}}
                        <rect x="338" y="92" width="34" height="30" rx="6" fill="#f1f5f9"/>
                        <rect x="344" y="99" width="22" height="3" rx="1.5" fill="#cbd5e1"/>
                        <rect x="344" y="105" width="22" height="3" rx="1.5" fill="#cbd5e1"/>
                        <rect x="344" y="111" width="16" height="3" rx="1.5" fill="#cbd5e1"/>

                        {{-- #5 Buried Badge + Red Tag --}}
                        <circle cx="169" cy="112" r="18" fill="#64748b" stroke="#ffffff" stroke-width="2"/>
                        <text x="169" y="116" font-size="11.5" font-weight="800" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">#5</text>
                        <rect x="144" y="131" width="66" height="14" rx="7" fill="#dc2626"/>
                        <text x="177" y="140.5" font-size="6.5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Iklan Tenggelam</text>

                        {{-- Leads Masuk Downward Chart Card --}}
                        <rect x="298" y="127" width="96" height="50" rx="8" fill="#ffffff" stroke="#e2e8f0" stroke-width="1"/>
                        <text x="307" y="139" font-size="7" font-weight="700" fill="#334155" font-family="Montserrat, sans-serif">Leads Masuk</text>
                        <polyline points="308,150 326,158 341,152 360,162 374,158 386,169" stroke="#dc2626" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                        <path d="M380 169L387 170L386 163" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>

                        {{-- Laptop Aluminum Base --}}
                        <path d="M114 194H436L428 202C426 204 422 205 418 205H132C128 205 124 204 122 202L114 194Z" fill="#cbd5e1"/>
                        <rect x="252" y="194" width="48" height="3.5" rx="1.5" fill="#94a3b8"/>

                        {{-- === SMARTPHONE MOCKUP (LEFT) === --}}
                        <rect x="10" y="24" width="104" height="181" rx="17" fill="#18181b" stroke="#3f3f46" stroke-width="1.4"/>
                        <rect x="15" y="29" width="94" height="171" rx="13" fill="#ffffff"/>
                        {{-- Dynamic Island & Status --}}
                        <rect x="49" y="33" width="26" height="5.5" rx="2.75" fill="#09090b"/>
                        <text x="24" y="38.5" font-size="5.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">9:41</text>

                        {{-- Google Wordmark Mobile --}}
                        <text x="62" y="57" font-size="11" font-weight="800" text-anchor="middle" font-family="Montserrat, sans-serif">
                            <tspan fill="#4285F4">G</tspan><tspan fill="#EA4335">o</tspan><tspan fill="#FBBC05">o</tspan><tspan fill="#4285F4">g</tspan><tspan fill="#34A853">l</tspan><tspan fill="#EA4335">e</tspan>
                        </text>
                        <rect x="21" y="64" width="82" height="13" rx="6.5" fill="#f1f5f9" stroke="#e2e8f0" stroke-width=".7"/>
                        <circle cx="29.5" cy="70.5" r="2.3" stroke="#94a3b8" stroke-width=".9"/>
                        <rect x="35" y="68.5" width="54" height="4" rx="2" fill="#cbd5e1"/>

                        {{-- Mobile Competitor #1 --}}
                        <rect x="21" y="84" width="82" height="38" rx="6" fill="#f8fafc" stroke="#e2e8f0" stroke-width=".7"/>
                        <text x="26" y="94" font-size="4.8" fill="#475569" font-family="Montserrat, sans-serif"><tspan font-weight="700">Iklan</tspan>  kompetitor.id</text>
                        <text x="26" y="104" font-size="6.0" font-weight="700" fill="#1d4ed8" font-family="Montserrat, sans-serif">Bisnis Kompetitor</text>
                        <rect x="26" y="109" width="60" height="2.8" rx="1.4" fill="#cbd5e1"/>
                        <rect x="26" y="114" width="44" height="2.8" rx="1.4" fill="#e2e8f0"/>

                        {{-- Mobile Competitor #2 --}}
                        <rect x="21" y="128" width="82" height="38" rx="6" fill="#f8fafc" stroke="#e2e8f0" stroke-width=".7"/>
                        <text x="26" y="138" font-size="4.8" fill="#475569" font-family="Montserrat, sans-serif"><tspan font-weight="700">Iklan</tspan>  pesaing.co.id</text>
                        <text x="26" y="148" font-size="6.0" font-weight="700" fill="#1d4ed8" font-family="Montserrat, sans-serif">Kompetitor Lain</text>
                        <rect x="26" y="153" width="60" height="2.8" rx="1.4" fill="#cbd5e1"/>
                        <rect x="26" y="158" width="44" height="2.8" rx="1.4" fill="#e2e8f0"/>

                        {{-- Red Alert Pill at Bottom of Phone --}}
                        <rect x="21" y="175" width="82" height="16" rx="5" fill="#fef2f2" stroke="#fca5a5" stroke-width=".9"/>
                        <text x="62" y="185" font-size="5.6" font-weight="700" fill="#dc2626" text-anchor="middle" font-family="Montserrat, sans-serif">Iklan belum tampil</text>
                    </svg>
                </div>
            </div>
        </div>

        {{-- CARD 2: Dikelola Tim HVM Digital (Signature Brand Gradient) --}}
        <div class="rounded-3xl p-6 sm:p-8 lg:p-10 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#053d33] dark:via-[#075749] dark:to-[#0a6d58] border border-white/25 dark:border-[#9acb03]/30 shadow-[0_20px_50px_-15px_rgba(0,155,75,0.38)] dark:shadow-[0_20px_50px_-15px_rgba(0,0,0,0.65)]">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-8 lg:gap-10">
                {{-- Left Checklist --}}
                <div class="w-full lg:w-[46%]">
                    <div class="flex items-center gap-3.5 mb-5">
                        <span class="w-10 h-10 rounded-xl bg-white/20 dark:bg-[#9acb03]/20 border border-white/30 dark:border-[#9acb03]/40 flex items-center justify-center shrink-0 text-white dark:text-[#9acb03]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </span>
                        <h3 class="text-xl sm:text-2xl font-bold text-white tracking-tight">
                            Dikelola Tim HVM Digital
                        </h3>
                    </div>

                    <ul class="space-y-3">
                        @foreach([
                            'Kata kunci disusun dari riset pasar dan kompetitor',
                            'Budget dipantau dan dioptimasi setiap saat',
                            'Struktur campaign dan iklan dirancang terarah',
                            'Laporan performa dipantau secara Realtime di mana saja',
                        ] as $point)
                        <li class="flex items-start gap-2.5 text-sm sm:text-[15px] text-white/95 font-normal leading-snug">
                            <svg class="w-4 h-4 mt-0.5 text-white dark:text-[#9acb03] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>{{ $point }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Right Dual Device Preview (Phone + Laptop - Managed #1 Top Rank) --}}
                <div class="w-full lg:w-[54%] max-w-[490px] mx-auto lg:mx-0">
                    <svg viewBox="0 0 440 218" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto drop-shadow-xl select-none" role="img" aria-label="Simulasi tampilan iklan Google posisi teratas saat dikelola tim HVM Digital">
                        {{-- === LAPTOP MOCKUP (RIGHT) === --}}
                        <rect x="134" y="10" width="284" height="184" rx="12" fill="#18181b" stroke="#3f3f46" stroke-width="1.5"/>
                        <rect x="260" y="12" width="32" height="5" rx="2.5" fill="#09090b"/>
                        <rect x="142" y="20" width="268" height="164" rx="6" fill="#f8fafc"/>
                        <rect x="150" y="26" width="252" height="152" rx="5" fill="#ffffff" stroke="#e2e8f0" stroke-width=".8"/>

                        {{-- Floating Google & Keyword pills --}}
                        <rect x="172" y="29" width="66" height="22" rx="6" fill="#ffffff" stroke="#e2e8f0" stroke-width="1"/>
                        <text x="205" y="44" font-size="11.5" font-weight="800" text-anchor="middle" font-family="Montserrat, sans-serif">
                            <tspan fill="#4285F4">G</tspan><tspan fill="#EA4335">o</tspan><tspan fill="#FBBC05">o</tspan><tspan fill="#4285F4">g</tspan><tspan fill="#34A853">l</tspan><tspan fill="#EA4335">e</tspan>
                        </text>
                        <rect x="248" y="33" width="48" height="15" rx="7.5" fill="#ecfdf5" stroke="#009b4b" stroke-width=".9" stroke-opacity=".4"/>
                        <text x="272" y="43" font-size="7.5" fill="#007a3b" font-weight="700" text-anchor="middle" font-family="Montserrat, sans-serif">keyword</text>

                        {{-- Search bar --}}
                        <rect x="174" y="57" width="192" height="20" rx="10" fill="#f1f5f9" stroke="#cbd5e1" stroke-width=".8"/>
                        <circle cx="187" cy="67" r="4" stroke="#009b4b" stroke-width="1.3"/>
                        <line x1="190" y1="70" x2="193" y2="73" stroke="#009b4b" stroke-width="1.3" stroke-linecap="round"/>
                        <rect x="199" y="64.5" width="90" height="5" rx="2.5" fill="#94a3b8" fill-opacity=".45"/>

                        {{-- Top #1 Highlighted SERP Card --}}
                        <rect x="176" y="84" width="206" height="52" rx="8" fill="#f0fdf4" stroke="#009b4b" stroke-width="1.2"/>
                        <text x="202" y="98" font-size="6.5" fill="#047857" font-family="Montserrat, sans-serif"><tspan font-weight="800" fill="#009b4b">Iklan</tspan>  namabisnisanda.com</text>
                        <text x="202" y="114" font-size="11" font-weight="800" fill="#007a3b" font-family="Montserrat, sans-serif">Nama Bisnis Anda</text>
                        <rect x="202" y="121" width="112" height="3.5" rx="1.75" fill="#86efac"/>
                        <rect x="202" y="127" width="84" height="3.5" rx="1.75" fill="#bbf7d0"/>

                        {{-- Right decorative blur block --}}
                        <rect x="338" y="92" width="34" height="30" rx="6" fill="#dcfce7"/>
                        <rect x="344" y="99" width="22" height="3" rx="1.5" fill="#4ade80"/>
                        <rect x="344" y="105" width="22" height="3" rx="1.5" fill="#4ade80"/>
                        <rect x="344" y="111" width="16" height="3" rx="1.5" fill="#86efac"/>

                        {{-- #1 Amber/Gold Seal Badge + Emerald Pill --}}
                        <circle cx="169" cy="111" r="18" fill="#f59e0b" stroke="#ffffff" stroke-width="2"/>
                        <circle cx="169" cy="111" r="13.5" fill="#fbbf24"/>
                        <text x="169" y="115.5" font-size="12" font-weight="900" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">#1</text>
                        <rect x="136" y="131" width="84" height="14" rx="7" fill="#009b4b"/>
                        <text x="178" y="140.5" font-size="6.2" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Iklan Posisi Teratas</text>

                        {{-- Leads Masuk Upward Chart Card --}}
                        <rect x="298" y="127" width="96" height="50" rx="8" fill="#ffffff" stroke="#bbf7d0" stroke-width="1.2"/>
                        <text x="307" y="139" font-size="7" font-weight="700" fill="#065f46" font-family="Montserrat, sans-serif">Leads Masuk</text>
                        <polyline points="308,167 325,158 342,161 359,151 372,154 386,142" stroke="#009b4b" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                        <path d="M380 142L387 141L386 148" stroke="#009b4b" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>

                        {{-- Laptop Aluminum Base --}}
                        <path d="M114 194H436L428 202C426 204 422 205 418 205H132C128 205 124 204 122 202L114 194Z" fill="#e2e8f0"/>
                        <rect x="252" y="194" width="48" height="3.5" rx="1.5" fill="#94a3b8"/>

                        {{-- === SMARTPHONE MOCKUP (LEFT) === --}}
                        <rect x="10" y="24" width="104" height="181" rx="17" fill="#18181b" stroke="#3f3f46" stroke-width="1.4"/>
                        <rect x="15" y="29" width="94" height="171" rx="13" fill="#ffffff"/>
                        <rect x="49" y="33" width="26" height="5.5" rx="2.75" fill="#09090b"/>
                        <text x="24" y="38.5" font-size="5.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">9:41</text>

                        {{-- Google Wordmark Mobile --}}
                        <text x="62" y="57" font-size="11" font-weight="800" text-anchor="middle" font-family="Montserrat, sans-serif">
                            <tspan fill="#4285F4">G</tspan><tspan fill="#EA4335">o</tspan><tspan fill="#FBBC05">o</tspan><tspan fill="#4285F4">g</tspan><tspan fill="#34A853">l</tspan><tspan fill="#EA4335">e</tspan>
                        </text>
                        <rect x="21" y="64" width="82" height="13" rx="6.5" fill="#f1f5f9" stroke="#e2e8f0" stroke-width=".7"/>
                        <circle cx="29.5" cy="70.5" r="2.3" stroke="#009b4b" stroke-width="1"/>
                        <rect x="35" y="68.5" width="54" height="4" rx="2" fill="#94a3b8" fill-opacity=".4"/>

                        {{-- Mobile #1 Featured Business Card --}}
                        <rect x="21" y="85" width="82" height="44" rx="7" fill="#f0fdf4" stroke="#009b4b" stroke-width="1.2"/>
                        <text x="26" y="96" font-size="4.8" fill="#047857" font-family="Montserrat, sans-serif"><tspan font-weight="800">Iklan</tspan>  bisnisanda.com</text>
                        <text x="26" y="107" font-size="6.1" font-weight="800" fill="#007a3b" font-family="Montserrat, sans-serif">Nama Bisnis Anda</text>
                        <rect x="26" y="112" width="60" height="2.8" rx="1.4" fill="#86efac"/>
                        <rect x="26" y="118" width="44" height="2.8" rx="1.4" fill="#bbf7d0"/>
                        {{-- #1 Top Right Corner Badge --}}
                        <circle cx="100" cy="87" r="7" fill="#009b4b" stroke="#ffffff" stroke-width="1.2"/>
                        <text x="100" y="89.5" font-size="6" font-weight="800" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">#1</text>

                        {{-- Mobile Organic / Competitor #2 --}}
                        <rect x="21" y="137" width="82" height="36" rx="6" fill="#f8fafc" stroke="#e2e8f0" stroke-width=".7"/>
                        <text x="26" y="147" font-size="4.8" fill="#64748b" font-family="Montserrat, sans-serif">kompetitor.id</text>
                        <text x="26" y="157" font-size="5.8" font-weight="600" fill="#64748b" font-family="Montserrat, sans-serif">Bisnis Kompetitor</text>
                        <rect x="26" y="162" width="56" height="2.6" rx="1.3" fill="#e2e8f0"/>
                        <rect x="26" y="167" width="40" height="2.6" rx="1.3" fill="#f1f5f9"/>

                        {{-- Bottom Green Status Bar --}}
                        <rect x="21" y="180" width="82" height="12" rx="4" fill="#009b4b"/>
                        <text x="62" y="188" font-size="5.5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Tampil di Halaman 1</text>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>
