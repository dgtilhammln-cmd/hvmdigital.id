{{-- About Us + Services --}}

{{-- About Us section removed as requested --}}

{{-- === OUR SERVICES === --}}
<section class="pt-16 md:pt-20 pb-24 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#061009]">
    <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-12 items-stretch mb-12 pb-10 border-b border-gray-200/80 dark:border-white/10">
            {{-- Kiri: Eyebrow & Stacked Headline --}}
            <div class="lg:col-span-6 flex flex-col justify-center">
                <span class="inline-block text-xs sm:text-sm font-semibold text-black dark:text-[#9acb03] mb-2.5 tracking-wide uppercase">
                    Apa yang Kami Tawarkan
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-[2.2rem] xl:text-[2.5rem] font-bold text-black dark:text-white leading-[1.16] tracking-tight">
                    Strategi Tepat<br>
                    Hasil Nyata<br>
                    Pertumbuhan Terukur
                </h2>
            </div>

            {{-- Kanan: Value Statement + Sub-caption & Pill CTA --}}
            <div class="lg:col-span-6 flex flex-col justify-between gap-6">
                <p class="text-base sm:text-lg lg:text-[1.15rem] font-normal text-black/80 dark:text-white/90 leading-relaxed">
                    Kami memadukan desain website berkonversi tinggi, SEO, dan pemasaran berbasis data agar brand Anda tumbuh berkelanjutan.
                </p>
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <p class="text-xs font-light text-black/65 dark:text-white/50 leading-snug">
                        Bangun Brand Anda<br>
                        Bersama HVM Digital
                    </p>
                    <button type="button"
                       data-wa-url="{{ wa_link(setting('wa_message_default', 'Halo HVM Digital, saya ingin konsultasi layanan digital')) }}"
                       onclick="trackWaClick('services-header')"
                       class="group inline-flex items-center gap-3 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white font-semibold text-xs sm:text-sm pl-5 pr-2 py-2 rounded-full shadow-[0_10px_25px_rgba(0,155,75,0.3)] dark:shadow-[0_10px_25px_rgba(154,203,3,0.25)] hover:scale-105 transition-all duration-300 cursor-pointer">
                        <span>Konsultasi Gratis</span>
                        <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white text-[#009b4b] dark:text-[#075749] flex items-center justify-center shadow-sm group-hover:translate-x-0.5 transition-transform">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </span>
                    </button>
                </div>
            </div>
        </div>
        <p class="text-[11px] text-black/55 dark:text-white/45 mb-3 md:hidden">Geser layanan ke samping&nbsp;&rarr;</p>
        <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-6 md:overflow-visible">
            @foreach($services as $service)
            <a href="{{ route('services.show', $service->slug) }}"
               class="group w-[82vw] max-w-[325px] shrink-0 snap-start md:w-auto md:max-w-none bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:bg-none dark:bg-[#0d1f15] rounded-2xl p-7 sm:p-8 border border-white/25 dark:border-[#9acb03]/15 hover:border-white/50 dark:hover:border-[#9acb03]/40 shadow-[0_14px_35px_rgba(0,155,75,0.22)] dark:shadow-none hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-5 group-hover:scale-110 transition-all duration-300 shadow-md bg-gradient-to-br from-white to-gray-200 dark:from-[#075749] dark:to-[#9acb03] border border-white/80 dark:border-transparent text-black dark:text-white">
                    @switch($service->icon)
                        @case('globe')
                        <svg class="w-6 h-6 text-black dark:text-white group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        @break
                        @case('search')
                        <svg class="w-6 h-6 text-black dark:text-white group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        @break
                        @case('share')
                        <svg class="w-6 h-6 text-black dark:text-white group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                        @break
                        @case('palette')
                        <svg class="w-6 h-6 text-black dark:text-white group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                        @break
                        @case('megaphone')
                        <svg class="w-6 h-6 text-black dark:text-white group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                        @break
                        @default
                        <svg class="w-6 h-6 text-black dark:text-white group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                    @endswitch
                </div>
                <h3 class="font-semibold text-white text-lg mb-3 dark:group-hover:text-[#9acb03] transition-colors">{{ $service->name }}</h3>
                <p class="text-white/90 dark:text-gray-400 text-sm font-light leading-relaxed mb-4">{{ $service->short_description }}</p>
                <div class="flex items-center gap-1 text-white dark:text-[#9acb03] text-sm font-medium">
                    <span>Pelajari lebih lanjut</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </div>
            </a>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('services') }}" class="inline-flex items-center gap-2 font-medium border-b-2 border-black dark:border-[#9acb03] pb-1 text-black dark:text-[#9acb03] hover:opacity-80 transition-opacity">
                Lihat Semua Layanan
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>
