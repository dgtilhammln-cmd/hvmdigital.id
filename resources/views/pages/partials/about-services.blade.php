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
        <p class="text-[11px] text-black/55 dark:text-white/45 mb-3 md:hidden">Geser layanan untuk lihat bentuk UI &amp; tap untuk detail&nbsp;&rarr;</p>
        <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-6 lg:gap-7 md:overflow-visible">
            @foreach($services as $service)
            <a href="{{ route('services.show', $service->slug) }}"
               class="group w-[82vw] max-w-[330px] shrink-0 snap-start md:w-auto md:max-w-none flex flex-col focus:outline-none">

                @include('pages.partials.service-ui-card', ['service' => $service])

                {{-- Clean Editorial Text Below Card Stage --}}
                <div class="pt-4 flex-1 flex flex-col">
                    <h3 class="font-bold text-black dark:text-white text-base sm:text-lg leading-snug mb-1.5 group-hover:text-[#009b4b] dark:group-hover:text-[#9acb03] transition-colors">
                        {{ str_replace([' — ', '—'], [' - ', '-'], $service->name) }}
                    </h3>
                    <p class="text-black/75 dark:text-gray-400 text-xs sm:text-[13px] font-light leading-relaxed mb-3.5 line-clamp-2">
                        {{ str_replace([' — ', '—'], [' - ', '-'], $service->short_description) }}
                    </p>
                    <div class="mt-auto inline-flex items-center gap-1.5 text-[#007a3b] dark:text-[#9acb03] text-xs font-semibold">
                        <span>Pelajari lebih lanjut</span>
                        <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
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
