{{-- Indonesia Dotted Map Coverage Section (Minimalist Corporate Style) --}}
@php
    $allCities = config('cities', []);
    $cityItems = [];
    $counts = ['all' => 0, 'barat' => 0, 'tengah' => 0, 'timur' => 0];

    foreach ($allCities as $key => $c) {
        $prov = $c['province'] ?? '';
        if (in_array($prov, ['Jawa Timur', 'DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'DI Yogyakarta', 'Sumatera Selatan', 'Sumatera Utara', 'Riau', 'Kepulauan Riau', 'Sumatera Barat', 'Banten', 'Kalimantan Barat'])) {
            $region = 'barat';
        } elseif (in_array($prov, ['Papua', 'Maluku', 'Papua Barat'])) {
            $region = 'timur';
        } else {
            $region = 'tengah';
        }

        $counts['all']++;
        $counts[$region]++;

        $cityItems[$key] = array_merge($c, [
            'region'      => $region,
            'search_text' => strtolower(($c['name'] ?? '') . ' ' . $prov),
        ]);
    }

    $routeMode = $cityRouteType ?? 'website';
    $resolveCityLink = function (array $city) use ($routeMode): string {
        return $routeMode === 'seo' && !empty($city['seo_slug'])
            ? url($city['seo_slug'])
            : url($city['slug']);
    };

    $mapPins = [
        ['key' => 'medan',      'label' => 'Medan',         'x' => '9%',  'y' => '23%', 'mobile' => true,  'hq' => false],
        ['key' => 'jakarta',    'label' => 'Jakarta',       'x' => '21%', 'y' => '73%', 'mobile' => true,  'hq' => false],
        ['key' => 'surabaya',   'label' => 'Surabaya',      'x' => '35%', 'y' => '83%', 'mobile' => true,  'hq' => true],
        ['key' => 'balikpapan', 'label' => 'Balikpapan',    'x' => '44%', 'y' => '44%', 'mobile' => false, 'hq' => false],
        ['key' => 'makassar',   'label' => 'Makassar',      'x' => '55%', 'y' => '54%', 'mobile' => true,  'hq' => false],
        ['key' => 'jayapura',   'label' => 'Papua',         'x' => '88%', 'y' => '60%', 'mobile' => true,  'hq' => false],
    ];
@endphp

<section class="py-16 md:py-24 bg-gray-100 dark:bg-[#061009] border-t border-gray-200/80 dark:border-white/5 relative overflow-hidden"
         x-data="{ tab: 'all', search: '', showAllMobile: false, showDirectory: false }">
    <div class="container mx-auto px-4 lg:px-8 relative z-10">

        {{-- Main Elevated Minimalist Card --}}
        <div class="max-w-6xl mx-auto rounded-3xl bg-white dark:bg-[#0d1f15] border border-gray-200/85 dark:border-white/10 shadow-[0_24px_65px_rgba(0,0,0,0.06)] dark:shadow-[0_24px_65px_rgba(0,0,0,0.55)] p-6 sm:p-10 md:p-12 lg:p-14 overflow-hidden">

            {{-- Top Row: Tight Display Headline (Left) + 3 Minimalist KPI Metrics (Right) --}}
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-7 lg:gap-10 mb-8 md:mb-12">
                <div class="max-w-lg">
                    <span class="inline-block text-[11px] font-semibold tracking-widest uppercase text-[#009b4b] dark:text-[#9acb03] mb-2.5">
                        {{ $subTitle ?? 'Jangkauan Layanan' }}
                    </span>
                    <h2 class="text-2xl sm:text-3xl md:text-[2.25rem] font-bold tracking-tight text-black dark:text-white leading-[1.15]">
                        {{ $mainTitle ?? 'Melayani Seluruh Indonesia.' }}<br>
                        <span class="font-normal text-black/75 dark:text-white/75">Eksekusi Tanpa Batas Wilayah.</span>
                    </h2>
                </div>

                {{-- 3 Clean Metrics matching reference style --}}
                <div class="grid grid-cols-3 gap-4 sm:gap-8 lg:gap-10 shrink-0 lg:pt-2">
                    <div>
                        <div class="text-2xl sm:text-3xl md:text-4xl font-bold tracking-tight text-black dark:text-white leading-none">
                            {{ count($cityItems) }}+
                        </div>
                        <p class="text-[11px] sm:text-xs text-black/55 dark:text-white/50 font-normal mt-1.5 leading-snug">
                            Kota &amp; Kabupaten
                        </p>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl md:text-4xl font-bold tracking-tight text-black dark:text-white leading-none">
                            300+
                        </div>
                        <p class="text-[11px] sm:text-xs text-black/55 dark:text-white/50 font-normal mt-1.5 leading-snug">
                            Brand &amp; Perusahaan
                        </p>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl md:text-4xl font-bold tracking-tight text-black dark:text-white leading-none">
                            100%
                        </div>
                        <p class="text-[11px] sm:text-xs text-black/55 dark:text-white/50 font-normal mt-1.5 leading-snug">
                            Online &amp; Tatap Muka
                        </p>
                    </div>
                </div>
            </div>

            {{-- Middle Row: Dotted Map + Floating Interactive City Pills --}}
            <div class="relative w-full my-2 sm:my-4">
                @include('pages.partials.map-dots-svg')

                @foreach($mapPins as $pin)
                    @php
                        $cityData = $cityItems[$pin['key']] ?? null;
                        $pinLabel = $pin['label'];
                        $pinTitle = ($itemTitlePrefix ?? 'Jasa Website') . ' ' . ($cityData['name'] ?? $pinLabel) . ' - HVM Digital';
                        $pinPillClass = ($pin['mobile'] ? 'inline-flex' : 'hidden sm:inline-flex')
                            . ' absolute -translate-x-1/2 -translate-y-1/2 items-center gap-1.5 sm:gap-2 rounded-full bg-white dark:bg-[#071f17] border border-gray-200/90 dark:border-[#9acb03]/35 shadow-[0_6px_18px_rgba(0,0,0,0.09)] dark:shadow-[0_6px_20px_rgba(0,0,0,0.55)] px-2 sm:px-3 py-1 sm:py-1.5 text-[10px] sm:text-xs font-semibold text-black dark:text-white whitespace-nowrap hover:border-[#009b4b] dark:hover:border-[#9acb03] hover:scale-105 transition-all z-10';
                    @endphp

                    @if($cityData && isset($waLinks) && $waLinks)
                    <button type="button"
                            data-wa-url="{{ wa_link('Halo HVM Digital, saya tertarik layanan ' . ($itemTitlePrefix ?? 'Jasa Website') . ' untuk wilayah ' . $cityData['name']) }}"
                            style="left: {{ $pin['x'] }}; top: {{ $pin['y'] }};"
                            title="{{ $pinTitle }}"
                            class="{{ $pinPillClass }} cursor-pointer">
                        <span class="relative flex h-3 w-3 sm:h-3.5 sm:w-3.5 items-center justify-center rounded-full bg-gradient-to-br from-[#009b4b] to-[#7de71e] shrink-0">
                            <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                        </span>
                        <span>{{ $pinLabel }}@if($pin['hq']) <span class="hidden sm:inline text-[9px] font-bold text-[#009b4b] dark:text-[#9acb03]">HQ</span>@endif</span>
                    </button>
                    @elseif($cityData && isset($noLinks) && $noLinks)
                    <span style="left: {{ $pin['x'] }}; top: {{ $pin['y'] }};"
                          title="{{ $pinTitle }}"
                          class="{{ $pinPillClass }}">
                        <span class="relative flex h-3 w-3 sm:h-3.5 sm:w-3.5 items-center justify-center rounded-full bg-gradient-to-br from-[#009b4b] to-[#7de71e] shrink-0">
                            <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                        </span>
                        <span>{{ $pinLabel }}@if($pin['hq']) <span class="hidden sm:inline text-[9px] font-bold text-[#009b4b] dark:text-[#9acb03]">HQ</span>@endif</span>
                    </span>
                    @elseif($cityData)
                    <a href="{{ $resolveCityLink($cityData) }}"
                       style="left: {{ $pin['x'] }}; top: {{ $pin['y'] }};"
                       title="{{ $pinTitle }}"
                       class="{{ $pinPillClass }}">
                        <span class="relative flex h-3 w-3 sm:h-3.5 sm:w-3.5 items-center justify-center rounded-full bg-gradient-to-br from-[#009b4b] to-[#7de71e] shrink-0">
                            <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                        </span>
                        <span>{{ $pinLabel }}@if($pin['hq']) <span class="hidden sm:inline text-[9px] font-bold text-[#009b4b] dark:text-[#9acb03]">HQ</span>@endif</span>
                    </a>
                    @endif
                @endforeach
            </div>

            {{-- Bottom Clean Searchable City Directory (Preserves all SEO internal links cleanly) --}}
            <div class="mt-8 sm:mt-10 pt-6 sm:pt-7 border-t border-gray-100 dark:border-white/10">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3.5 mb-5">
                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                        @foreach([
                            ['id' => 'all',    'label' => 'Semua Kota',       'count' => $counts['all']],
                            ['id' => 'barat',  'label' => 'Indonesia Barat',  'count' => $counts['barat']],
                            ['id' => 'tengah', 'label' => 'Indonesia Tengah', 'count' => $counts['tengah']],
                            ['id' => 'timur',  'label' => 'Indonesia Timur',  'count' => $counts['timur']],
                        ] as $rTab)
                        <button type="button"
                                @click="tab = '{{ $rTab['id'] }}'; showAllMobile = true"
                                :class="tab === '{{ $rTab['id'] }}'
                                    ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white font-semibold shadow-sm border-transparent'
                                    : 'bg-gray-100 text-black/80 hover:bg-gray-200 border-gray-200/80 dark:bg-white/5 dark:text-white/75 dark:hover:bg-white/10 dark:border-white/10'"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] sm:text-xs border transition-all duration-200 cursor-pointer">
                            <span>{{ $rTab['label'] }}</span>
                            <span :class="tab === '{{ $rTab['id'] }}' ? 'bg-white/25 text-white' : 'bg-white text-black/65 dark:bg-white/10 dark:text-white/60'"
                                  class="px-1.5 py-0.5 rounded-full text-[10px] font-bold leading-none">
                                {{ $rTab['count'] }}
                            </span>
                        </button>
                        @endforeach
                    </div>

                    <div class="relative w-full lg:w-56 shrink-0">
                        <svg class="w-4 h-4 text-gray-400 dark:text-white/40 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text"
                               x-model="search"
                               placeholder="Cari kota atau provinsi..."
                               class="w-full rounded-full bg-gray-100 dark:bg-white/5 border border-gray-200/80 dark:border-white/10 pl-9 pr-8 py-1.5 text-xs text-black dark:text-white placeholder-gray-500 dark:placeholder-white/40 focus:outline-none focus:bg-white dark:focus:bg-[#122a1c] focus:border-[#009b4b] dark:focus:border-[#9acb03] transition-all">
                        <button type="button"
                                x-show="search !== ''"
                                @click="search = ''"
                                aria-label="Hapus pencarian"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-black dark:hover:text-white cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Compact Minimalist City Grid --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2">
                    @foreach(array_values($cityItems) as $idx => $c)
                        @php
                            $matchesExpr = "(tab==='all'||tab==='{$c['region']}')&&(search.trim()===''||'" . addslashes($c['search_text']) . "'.includes(search.toLowerCase().trim()))";
                            $mobileCollapseClass = $idx >= 10
                                ? "(!showAllMobile&&tab==='all'&&search.trim()==='')?'hidden sm:flex':'flex'"
                                : "'flex'";
                        @endphp

                        @if(isset($waLinks) && $waLinks)
                        <button type="button"
                           data-wa-url="{{ wa_link('Halo HVM Digital, saya tertarik dengan layanan ' . ($itemTitlePrefix ?? 'Jasa Website') . ' untuk wilayah ' . $c['name'] . '. Mohon informasi dan konsultasi lebih lanjut.') }}"
                           x-show="{{ $matchesExpr }}"
                           :class="{{ $mobileCollapseClass }}"
                           title="{{ $itemTitlePrefix ?? 'Jasa Website' }} {{ $c['name'] }} - HVM Digital"
                           class="hvm-map-card cursor-pointer text-left">
                            <div class="min-w-0 flex items-center gap-2">
                                <span class="hvm-map-dot"></span>
                                <div class="min-w-0">
                                    <p class="hvm-map-city">{{ $c['name'] }}</p>
                                    <p class="hvm-map-prov">{{ $c['province'] }}</p>
                                </div>
                            </div>
                            <svg class="hvm-map-arrow"><use href="#icon-chevron-right"/></svg>
                        </button>
                        @elseif(isset($noLinks) && $noLinks)
                        <div x-show="{{ $matchesExpr }}"
                             :class="{{ $mobileCollapseClass }}"
                             title="{{ $itemTitlePrefix ?? 'Jasa Website' }} {{ $c['name'] }} - HVM Digital"
                             class="hvm-map-card cursor-default">
                            <div class="min-w-0 flex items-center gap-2">
                                <span class="hvm-map-dot"></span>
                                <div class="min-w-0">
                                    <p class="hvm-map-city">{{ $c['name'] }}</p>
                                    <p class="hvm-map-prov">{{ $c['province'] }}</p>
                                </div>
                            </div>
                        </div>
                        @else
                        <a href="{{ $resolveCityLink($c) }}"
                           x-show="{{ $matchesExpr }}"
                           :class="{{ $mobileCollapseClass }}"
                           title="{{ $itemTitlePrefix ?? 'Jasa Website' }} {{ $c['name'] }} - HVM Digital"
                           class="hvm-map-card">
                            <div class="min-w-0 flex items-center gap-2">
                                <span class="hvm-map-dot"></span>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <p class="hvm-map-city">{{ $c['name'] }}</p>
                                        @if(!empty($c['is_hq']))
                                        <span class="hvm-map-hq">HQ</span>
                                        @endif
                                    </div>
                                    <p class="hvm-map-prov">{{ $c['province'] }}</p>
                                </div>
                            </div>
                            <svg class="hvm-map-arrow"><use href="#icon-chevron-right"/></svg>
                        </a>
                        @endif
                    @endforeach
                </div>

                {{-- Mobile Expand / Collapse Button --}}
                @if(count($cityItems) > 10)
                <div class="sm:hidden mt-4 text-center" x-show="tab === 'all' && search.trim() === ''">
                    <button type="button"
                            @click="showAllMobile = !showAllMobile"
                            class="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-gray-100 dark:bg-white/10 text-black dark:text-white text-xs font-semibold border border-gray-200 dark:border-white/10 cursor-pointer">
                        <span x-text="showAllMobile ? 'Tampilkan Lebih Sedikit' : 'Lihat Semua {{ count($cityItems) }} Kota'"></span>
                        <svg class="w-3.5 h-3.5 transition-transform" :class="showAllMobile ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                </div>
                @endif

                <div class="mt-5 pt-4 border-t border-gray-100 dark:border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
                    <p class="text-xs text-black/60 dark:text-white/50 font-light">
                        Melayani konsultasi online (Zoom/WhatsApp) dan meeting langsung untuk perusahaan di seluruh Indonesia.
                    </p>
                    <button type="button" data-wa-url="{{ wa_link('Halo HVM Digital, saya ingin konsultasi layanan untuk wilayah saya') }}"
                       onclick="trackWaClick('map-directory')"
                       class="shrink-0 inline-flex items-center gap-1.5 text-xs font-semibold text-[#009b4b] dark:text-[#9acb03] hover:underline underline-offset-4 cursor-pointer">
                        <span>Konsultasi Wilayah Lain</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
