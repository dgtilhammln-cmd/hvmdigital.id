@php
    $isSeoLinks = ($serviceType ?? 'website') === 'seo';
    $allCitiesUrl = $isSeoLinks
        ? route('services.show', 'search-engine-optimization-seo')
        : route('services.show', 'jasa-website');
@endphp
<section class="py-10 bg-gray-50 dark:bg-[#061009]">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="flex items-center justify-between gap-3 mb-4">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-black dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <h3 class="text-black dark:text-[#9acb03] font-semibold text-xs tracking-widest uppercase">Layanan {{ $isSeoLinks ? 'SEO' : 'Website' }} di Kota Lain</h3>
            </div>
            <a href="{{ $allCitiesUrl }}" class="text-xs text-black dark:text-[#9acb03] hover:underline font-medium">
                Lihat Semua Kota &rarr;
            </a>
        </div>
        <div class="flex flex-wrap gap-2">
            @php
                $priorityKeys = ['surabaya', 'lamongan', 'gresik', 'denpasar', 'sidoarjo', 'solo'];
                $allCitiesCfg = config('cities', []);
                $orderedKeys = array_unique(array_merge($priorityKeys, array_keys($allCitiesCfg)));
                $count = 0;
            @endphp
            @foreach($orderedKeys as $cityKey)
                @php $cityItem = $allCitiesCfg[$cityKey] ?? null; @endphp
                @if($cityItem && $cityKey !== $city && $count < 12)
                <a href="{{ url($isSeoLinks ? $cityItem['seo_slug'] : $cityItem['slug']) }}"
                   class="bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/15 text-black/80 dark:text-gray-400 text-xs font-light px-4 py-2 rounded-full hover:border-black dark:hover:border-[#9acb03] hover:text-black dark:hover:text-[#9acb03] transition-all">
                    {{ $isSeoLinks ? 'SEO' : 'Website' }} {{ $cityItem['name'] }}
                </a>
                @php $count++; @endphp
                @endif
            @endforeach
            @if(!empty($cityConfig))
            <a href="{{ url($isSeoLinks ? $cityConfig['slug'] : $cityConfig['seo_slug']) }}"
               class="bg-[#009b4b]/10 dark:bg-[#9acb03]/15 border border-[#009b4b]/30 dark:border-[#9acb03]/30 text-[#007a3b] dark:text-[#9acb03] text-xs font-semibold px-4 py-2 rounded-full hover:opacity-85 transition-opacity">
                {{ $isSeoLinks ? 'Jasa Website ' . $cityConfig['name'] : 'Jasa SEO ' . $cityConfig['name'] }} &rarr;
            </a>
            @endif
        </div>
    </div>
</section>
