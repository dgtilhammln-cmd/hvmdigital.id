{{-- Indonesia Map Section: Structured Agency Coverage Directory --}}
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

        $cityItems[] = array_merge($c, [
            'region'      => $region,
            'search_text' => strtolower(($c['name'] ?? '') . ' ' . $prov),
        ]);
    }
@endphp

<section class="py-20 md:py-24 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#0a1f12] relative overflow-hidden"
         x-data="{ tab: 'all', search: '', showAllMobile: false }">
    {{-- Glow Effects (dark only) --}}
    <div class="hidden dark:block absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[500px] bg-[#9acb03] rounded-full blur-[150px] opacity-10 pointer-events-none"></div>
    <div class="hidden dark:block absolute bottom-0 right-0 w-[500px] h-[500px] bg-[#075749] rounded-full blur-[150px] opacity-30 pointer-events-none"></div>

    <div class="container mx-auto px-4 lg:px-8 relative z-10">
        {{-- Section Header --}}
        <div class="text-center mb-10 md:mb-14">
            <span class="inline-block text-xs font-semibold tracking-widest uppercase text-black dark:text-[#9acb03] mb-3">{{ $subTitle ?? 'Jangkauan Layanan' }}</span>
            <h2 class="text-3xl md:text-5xl font-bold text-black dark:text-transparent dark:bg-clip-text dark:bg-gradient-to-r dark:from-white dark:to-gray-300 mb-4">{{ $mainTitle ?? 'Melayani Seluruh Indonesia' }}</h2>
            <p class="text-black/80 dark:text-white/60 font-light text-sm md:text-base max-w-2xl mx-auto">
                @if(isset($waLinks) && $waLinks)
                    Dari Surabaya, jangkauan layanan SEO kami mencakup {{ count($cityItems) }}+ kota dan kabupaten di seluruh penjuru Nusantara. Pilih wilayah Anda untuk terhubung langsung dengan konsultan kami via WhatsApp.
                @elseif(isset($noLinks) && $noLinks)
                    Dari Surabaya, jangkauan layanan SEO kami mencakup {{ count($cityItems) }}+ kota dan kabupaten di seluruh penjuru Nusantara. Pilih wilayah Anda dan konsultasikan strategi dominasi organik bersama ahlinya.
                @else
                    Dari Surabaya, kami melayani {{ count($cityItems) }} kota strategis di seluruh penjuru Nusantara. Pilih wilayah Anda dan konsultasikan kebutuhan bisnis bersama ahlinya.
                @endif
            </p>
        </div>

        {{-- Map Visual --}}
        <div class="relative mb-12 md:mb-16 max-w-5xl mx-auto group">
            <div class="hidden dark:block absolute inset-0 bg-gradient-to-r from-[#075749] to-[#9acb03] opacity-0 group-hover:opacity-20 blur-3xl transition-opacity duration-1000 rounded-full"></div>
            {{-- Light mode gradient map matching header --}}
            <div class="dark:hidden w-full aspect-[1028/369] bg-gradient-to-r from-[#009b4b] to-[#7de71e] drop-shadow-md hover:scale-[1.02] transition-transform duration-700"
                 role="img" aria-label="Peta Layanan HVM Digital"
                 style="-webkit-mask-image: url('{{ asset('images/maps/mapindonesia.png') }}'); mask-image: url('{{ asset('images/maps/mapindonesia.png') }}'); -webkit-mask-size: contain; mask-size: contain; -webkit-mask-repeat: no-repeat; mask-repeat: no-repeat; -webkit-mask-position: center; mask-position: center;">
            </div>
            {{-- Dark mode map --}}
            <img src="{{ asset('images/maps/mapindonesia.png') }}"
                 alt="Peta Layanan HVM Digital"
                 class="hidden dark:block w-full h-auto object-contain drop-shadow-[0_0_30px_rgba(154,203,3,0.3)] hover:scale-[1.02] transition-transform duration-700"
                 loading="lazy">
        </div>

        {{-- Structured Regional Directory Card --}}
        <div class="max-w-6xl mx-auto rounded-3xl bg-white dark:bg-[#0d1f15] border border-gray-200/90 dark:border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.06)] dark:shadow-[0_20px_50px_rgba(0,0,0,0.45)] p-5 sm:p-7 md:p-8">

            {{-- Toolbar: Region Filter Tabs + Search Input --}}
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3.5 pb-6 mb-6 border-b border-gray-200/80 dark:border-white/10">
                {{-- Wrapped responsive tabs (zero horizontal scrollbar at any zoom) --}}
                <div class="flex flex-wrap items-center gap-2">
                    @php
                        $regionTabs = [
                            ['id' => 'all',    'label' => 'Semua Wilayah',    'count' => $counts['all']],
                            ['id' => 'barat',  'label' => 'Indonesia Barat',  'count' => $counts['barat']],
                            ['id' => 'tengah', 'label' => 'Indonesia Tengah', 'count' => $counts['tengah']],
                            ['id' => 'timur',  'label' => 'Indonesia Timur',  'count' => $counts['timur']],
                        ];
                    @endphp
                    @foreach($regionTabs as $rTab)
                    <button type="button"
                            @click="tab = '{{ $rTab['id'] }}'; showAllMobile = true"
                            :class="tab === '{{ $rTab['id'] }}'
                                ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white font-semibold shadow-md border-transparent'
                                : 'bg-gray-100 text-black hover:bg-gray-200 border-gray-200 dark:bg-white/5 dark:text-white/75 dark:hover:bg-white/10 dark:border-white/10'"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs border transition-all duration-200 cursor-pointer">
                        <span>{{ $rTab['label'] }}</span>
                        <span :class="tab === '{{ $rTab['id'] }}' ? 'bg-white/25 text-white' : 'bg-white text-black/70 dark:bg-white/10 dark:text-white/60'"
                              class="px-2 py-0.5 rounded-full text-[10px] font-bold leading-none">
                            {{ $rTab['count'] }}
                        </span>
                    </button>
                    @endforeach
                </div>

                {{-- City Search --}}
                <div class="relative w-full lg:w-56 shrink-0">
                    <svg class="w-4 h-4 text-gray-400 dark:text-white/40 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text"
                           x-model="search"
                           placeholder="Cari kota atau provinsi..."
                           class="w-full rounded-full bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10 pl-9 pr-8 py-2 text-xs sm:text-sm text-black dark:text-white placeholder-gray-500 dark:placeholder-white/40 focus:outline-none focus:bg-white dark:focus:bg-[#122a1c] focus:border-[#009b4b] dark:focus:border-[#9acb03] transition-all">
                    <button type="button"
                            x-show="search !== ''"
                            @click="search = ''"
                            aria-label="Hapus pencarian"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-black dark:hover:text-white cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            {{-- Uniform Multi-Column City Directory Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2.5 sm:gap-3">
                @foreach($cityItems as $idx => $c)
                    @php
                        $matchesExpr = "(tab === 'all' || tab === '{$c['region']}') && (search.trim() === '' || '" . addslashes($c['search_text']) . "'.includes(search.toLowerCase().trim()))";
                        $mobileCollapseClass = $idx >= 10
                            ? "(!showAllMobile && tab === 'all' && search.trim() === '') ? 'hidden sm:flex' : 'flex'"
                            : "'flex'";
                        $cardClasses = "group items-center justify-between gap-2 bg-gradient-to-br from-gray-50 to-white dark:from-white/[0.06] dark:to-white/[0.02] hover:from-[#009b4b] hover:to-[#7de71e] dark:hover:from-[#075749] dark:hover:to-[#9acb03] border border-gray-200/90 dark:border-white/10 hover:border-transparent dark:hover:border-[#9acb03]/50 rounded-xl px-3.5 py-2.5 sm:py-3 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5";
                    @endphp

                    @if(isset($waLinks) && $waLinks)
                    <a href="{{ wa_link('Halo HVM Digital, saya tertarik dengan layanan ' . ($itemTitlePrefix ?? 'Jasa Website') . ' untuk wilayah ' . $c['name'] . '. Mohon informasi dan konsultasi lebih lanjut.') }}"
                       target="_blank" rel="noopener"
                       x-show="{{ $matchesExpr }}"
                       :class="{{ $mobileCollapseClass }}"
                       title="{{ $itemTitlePrefix ?? 'Jasa Website' }} {{ $c['name'] }} - HVM Digital"
                       class="{{ $cardClasses }}">
                        <div class="min-w-0 flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-[#009b4b] group-hover:bg-white dark:bg-[#9acb03] dark:group-hover:bg-white shrink-0"></span>
                            <div class="min-w-0">
                                <p class="text-xs sm:text-sm font-semibold text-black group-hover:text-white dark:text-white truncate">{{ $c['name'] }}</p>
                                <p class="text-[10px] font-normal text-black/55 group-hover:text-white/85 dark:text-white/45 dark:group-hover:text-white/90 truncate">{{ $c['province'] }}</p>
                            </div>
                        </div>
                        <svg class="w-3.5 h-3.5 text-black/40 dark:text-white/40 group-hover:text-white shrink-0 opacity-0 group-hover:opacity-100 -translate-x-1 group-hover:translate-x-0 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    @elseif(isset($noLinks) && $noLinks)
                    <div x-show="{{ $matchesExpr }}"
                         :class="{{ $mobileCollapseClass }}"
                         title="{{ $itemTitlePrefix ?? 'Jasa Website' }} {{ $c['name'] }} - HVM Digital"
                         class="{{ $cardClasses }} cursor-default">
                        <div class="min-w-0 flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-[#009b4b] group-hover:bg-white dark:bg-[#9acb03] dark:group-hover:bg-white shrink-0"></span>
                            <div class="min-w-0">
                                <p class="text-xs sm:text-sm font-semibold text-black group-hover:text-white dark:text-white truncate">{{ $c['name'] }}</p>
                                <p class="text-[10px] font-normal text-black/55 group-hover:text-white/85 dark:text-white/45 dark:group-hover:text-white/90 truncate">{{ $c['province'] }}</p>
                            </div>
                        </div>
                    </div>
                    @else
                    @php
                        $cityLinkUrl = ($cityRouteType ?? 'website') === 'seo' && !empty($c['seo_slug'])
                            ? url($c['seo_slug'])
                            : url($c['slug']);
                    @endphp
                    <a href="{{ $cityLinkUrl }}"
                       x-show="{{ $matchesExpr }}"
                       :class="{{ $mobileCollapseClass }}"
                       title="{{ $itemTitlePrefix ?? 'Jasa Website' }} {{ $c['name'] }} - HVM Digital"
                       class="{{ $cardClasses }}">
                        <div class="min-w-0 flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-[#009b4b] group-hover:bg-white dark:bg-[#9acb03] dark:group-hover:bg-white shrink-0"></span>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <p class="text-xs sm:text-sm font-semibold text-black group-hover:text-white dark:text-white truncate">{{ $c['name'] }}</p>
                                    @if(!empty($c['is_hq']))
                                    <span class="text-[9px] font-bold uppercase px-1.5 py-0.5 rounded bg-[#009b4b]/10 text-[#009b4b] group-hover:bg-white/25 group-hover:text-white dark:bg-[#9acb03]/20 dark:text-[#9acb03]">HQ</span>
                                    @endif
                                </div>
                                <p class="text-[10px] font-normal text-black/55 group-hover:text-white/85 dark:text-white/45 dark:group-hover:text-white/90 truncate">{{ $c['province'] }}</p>
                            </div>
                        </div>
                        <svg class="w-3.5 h-3.5 text-black/40 dark:text-white/40 group-hover:text-white shrink-0 opacity-0 group-hover:opacity-100 -translate-x-1 group-hover:translate-x-0 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    @endif
                @endforeach
            </div>

            {{-- Mobile Expand / Collapse Button --}}
            @if(count($cityItems) > 10)
            <div class="sm:hidden mt-5 text-center" x-show="tab === 'all' && search.trim() === ''">
                <button type="button"
                        @click="showAllMobile = !showAllMobile"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gray-100 dark:bg-white/10 text-black dark:text-white text-xs font-semibold border border-gray-200 dark:border-white/10 cursor-pointer">
                    <span x-text="showAllMobile ? 'Tampilkan Lebih Sedikit' : 'Lihat Semua {{ count($cityItems) }} Kota'"></span>
                    <svg class="w-3.5 h-3.5 transition-transform" :class="showAllMobile ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
            </div>
            @endif

            {{-- Bottom Footer Strip --}}
            <div class="mt-6 pt-5 border-t border-gray-100 dark:border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
                <p class="text-xs text-black/65 dark:text-white/50 font-light">
                    Tidak menemukan kota Anda? Kami melayani konsultasi &amp; pengerjaan secara online untuk seluruh Indonesia.
                </p>
                <a href="{{ wa_link('Halo HVM Digital, saya ingin konsultasi layanan untuk wilayah saya') }}"
                   target="_blank"
                   rel="noopener"
                   onclick="trackWaClick('map-directory')"
                   class="shrink-0 inline-flex items-center gap-1.5 text-xs font-semibold text-black dark:text-[#9acb03] hover:underline underline-offset-4">
                    <span>Konsultasi Wilayah Lain</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>
