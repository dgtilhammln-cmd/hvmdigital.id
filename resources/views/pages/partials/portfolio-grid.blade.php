{{-- ===== PORTOFOLIO SHOWCASE - Laptop Mockup Cards (Light & Dark Theme) ===== --}}
@php
    if (!isset($portfolios)) {
        $portfolios = \App\Models\Portfolio::active()
            ->with(['services', 'service'])
            ->forWebsiteLanding()
            ->latest('id')
            ->get();
    }

    $cityName    = $cityName ?? null;
    $serviceName = $serviceName ?? null;
    $serviceSlug = $serviceSlug ?? null;

    if ($cityName) {
        $sectionTitle = "Portofolio Website di $cityName";
        $sectionDesc  = "Hasil nyata website yang telah kami bangun untuk bisnis di $cityName dan seluruh Indonesia.";
    } elseif ($serviceName) {
        $sectionTitle = "Portofolio $serviceName";
        $sectionDesc  = "Hasil nyata proyek $serviceName yang telah kami kerjakan untuk klien di seluruh Indonesia.";
    } else {
        $sectionTitle = 'Portofolio Terbaru HVM Digital';
        $sectionDesc  = 'Hasil nyata proyek digital profesional yang telah kami bangun untuk klien di seluruh Indonesia.';
    }
@endphp

@if($portfolios->count())
<section class="py-16 md:py-20 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#000000]" id="portofolio"
         itemscope itemtype="https://schema.org/ItemList">
    <meta itemprop="name" content="{{ $sectionTitle }}">

    <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
        {{-- Header --}}
        <div class="text-center mb-12">
            <span class="inline-block text-black dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-3">Hasil Nyata</span>
            <h2 class="text-xl sm:text-2xl md:text-[26px] font-bold text-black dark:text-white mb-2.5 leading-snug">
                {{ $sectionTitle }}
            </h2>
            <p class="text-black/80 dark:text-gray-400 text-sm font-light max-w-xl mx-auto">
                {{ $sectionDesc }}
            </p>
        </div>

        {{-- Mobile Swipe Carousel, Desktop 4-Column Grid --}}
        <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar sm:mx-0 sm:px-0 sm:scroll-px-0 sm:py-0 sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:gap-6 sm:overflow-visible"
             itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            @foreach($portfolios as $i => $p)
                @php
                    $rawImg = $p->featured_image_thumb ?: $p->featured_image;
                    $imgUrl = $rawImg ? get_image_url($rawImg) : asset('images/portfolio/portoweb1.webp');
                    $linkedService = $p->services->first() ?? $p->service;
                    $badgeLabel = $p->city ?: ($linkedService?->name ?: ($p->category ?: 'Indonesia'));
                    $cardName = $p->client ?: $p->title;
                    $detailHref = route('portfolio.show', $p);
                    $liveHref = $p->url
                        ? (str_starts_with($p->url, 'http') ? $p->url : 'https://' . $p->url)
                        : $detailHref;
                @endphp
                <article class="group w-[78vw] max-w-[310px] shrink-0 snap-start sm:w-auto sm:max-w-none bg-white dark:bg-[#0f0f0f] rounded-2xl overflow-hidden border border-gray-200/90 dark:border-white/10 shadow-[0_12px_35px_rgba(0,0,0,0.07)] hover:shadow-[0_20px_45px_rgba(0,155,75,0.18)] dark:shadow-none hover:-translate-y-1 transition-all duration-300 flex flex-col"
                         itemprop="item" itemscope itemtype="https://schema.org/CreativeWork">
                    <meta itemprop="position" content="{{ $i + 1 }}">
                    <meta itemprop="name" content="{{ $p->title }}">

                    {{-- Top White Stage with Laptop Mockup --}}
                    <a href="{{ $detailHref }}" class="block bg-white dark:bg-[#141414] px-5 pt-6 pb-8 flex items-center justify-center">
                        <div class="w-full max-w-[230px] mx-auto">
                            {{-- Laptop Screen Lid --}}
                            <div class="bg-zinc-900 rounded-t-xl p-[6px] sm:p-[7px] border border-zinc-700/80 shadow-md relative">
                                <div class="w-1 h-1 rounded-full bg-zinc-600 mx-auto mb-[3px]"></div>
                                <div class="aspect-[16/10] w-full rounded-[4px] overflow-hidden bg-gray-100">
                                    <img src="{{ $imgUrl }}"
                                         alt="{{ $p->title }} - Portofolio HVM Digital{{ $p->city ? ' ' . $p->city : '' }}"
                                         title="{{ $p->title }}"
                                         width="400" height="250"
                                         loading="lazy" decoding="async"
                                         class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                                         onerror="this.src='{{ asset('images/portfolio/portoweb1.webp') }}'">
                                </div>
                            </div>
                            {{-- Laptop Silver Base --}}
                            <div class="relative mx-auto w-[108%] -ml-[4%] h-2.5 bg-gradient-to-b from-gray-200 via-gray-300 to-gray-400 dark:from-zinc-500 dark:via-zinc-600 dark:to-zinc-700 rounded-b-lg shadow-sm">
                                <div class="w-10 h-1 bg-gray-400/80 dark:bg-zinc-400/60 rounded-b mx-auto"></div>
                            </div>
                        </div>
                    </a>

                    {{-- Bottom Info Card --}}
                    <div class="bg-gradient-to-b from-gray-100 to-gray-200/80 dark:bg-none dark:bg-[#0a0a0a] px-5 pb-6 pt-0 flex-1 flex flex-col items-center justify-between text-center relative">
                        {{-- Overlapping Location Badge --}}
                        <div class="-mt-3.5 mb-3 relative z-10 inline-flex items-center gap-1.5 px-4 py-1 rounded-md text-[11px] font-semibold text-white bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] shadow-sm">
                            <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                            <span>{{ $badgeLabel }}</span>
                        </div>

                        <h3 class="font-semibold text-black dark:text-white text-sm sm:text-base mb-4 line-clamp-1" title="{{ $p->title }}" itemprop="description">
                            <a href="{{ $detailHref }}" class="hover:underline">{{ $cardName }}</a>
                        </h3>

                        <a href="{{ $detailHref }}"
                           class="group/btn w-full inline-flex items-center justify-center gap-1.5 py-2 px-4 rounded-full border border-[#009b4b] dark:border-[#9acb03] text-black dark:text-white text-xs sm:text-sm font-medium hover:bg-gradient-to-r hover:from-[#009b4b] hover:to-[#7de71e] hover:text-white hover:border-transparent dark:hover:from-[#075749] dark:hover:to-[#9acb03] dark:hover:text-[#053d33] transition-all duration-300">
                            <span class="text-[#009b4b] dark:text-[#9acb03] group-hover/btn:text-white dark:group-hover/btn:text-[#053d33] font-bold transition-colors">&raquo;</span>
                            <span>Lihat Detail</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Bottom Centered Outline Button --}}
        <div class="text-center mt-10">
            <a href="{{ route('portfolio', $serviceSlug ? ['layanan' => $serviceSlug] : []) }}"
               class="inline-flex items-center gap-2 px-7 py-2.5 rounded-full border border-[#009b4b] dark:border-[#9acb03] text-black dark:text-white text-xs sm:text-sm font-semibold hover:bg-gradient-to-r hover:from-[#009b4b] hover:to-[#7de71e] hover:text-white hover:border-transparent dark:hover:from-[#075749] dark:hover:to-[#9acb03] dark:hover:text-[#053d33] transition-all duration-300 shadow-xs">
                <span>Portofolio Selengkapnya</span>
                <span class="font-bold">&raquo;</span>
            </a>
        </div>
    </div>
</section>
@endif
