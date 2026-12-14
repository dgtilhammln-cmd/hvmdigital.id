{{-- PREMIUM PRICING - Horizontal 4-column, SVG icons (Supports website / seo / ads via CRUD PricingPackage) --}}
@php
    $kota = isset($cityConfig) ? $cityConfig['name'] : 'Seluruh Indonesia';
    $pricingCategory = $pricingCategory ?? 'website';

    $pricingMeta = match ($pricingCategory) {
        'seo' => [
            'eyebrow'  => 'Investasi SEO Transparan',
            'heading'  => 'Paket Harga Jasa SEO',
            'subtitle' => 'Strategi White-Hat SEO terukur untuk mendominasi Halaman 1 Google dan mendatangkan leads organik berkelanjutan.',
            'note'     => 'Paket dapat menyesuaikan tingkat kompetisi industri dan target kata kunci bisnis Anda. Konsultasi gratis untuk audit SEO awal.',
            'sectionId'=> 'harga-seo',
        ],
        'ads' => [
            'eyebrow'  => 'Investasi Iklan Terukur',
            'heading'  => 'Paket Harga Jasa Google Ads',
            'subtitle' => 'Jasa pengelolaan kampanye Google Ads fokus leads & closing. Saldo iklan dibayarkan langsung ke akun Google Ads Anda.',
            'note'     => 'Saldo iklan 100% dibayarkan langsung ke akun Google Ads milik klien. Konsultasi gratis untuk estimasi anggaran CPC industri Anda.',
            'sectionId'=> 'harga-ads',
        ],
        default => [
            'eyebrow'  => 'Harga Transparan',
            'heading'  => "Paket Harga Website {$kota}",
            'subtitle' => 'Harga sudah termasuk domain, hosting, SSL, dan support. Tidak ada biaya tersembunyi.',
            'note'     => "Harga dapat menyesuaikan kebutuhan spesifik bisnis Anda di {$kota}. Konsultasi gratis untuk estimasi akurat.",
            'sectionId'=> 'harga-website',
        ],
    };

    $packages = \App\Models\PricingPackage::where('category', $pricingCategory)->orderBy('order')->get();
@endphp
<section class="py-16 md:py-20 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#061009] border-t border-gray-200 dark:border-white/5" id="{{ $pricingMeta['sectionId'] }}">
<div class="container mx-auto px-4 lg:px-8">
    <div class="text-center mb-10 md:mb-12">
        <span class="inline-block text-black dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-3">{{ $pricingMeta['eyebrow'] }}</span>
        <h2 class="text-2xl md:text-3xl font-bold text-black dark:text-white mb-3">{{ $pricingTitle ?? $pricingMeta['heading'] }}</h2>
        <p class="text-black/80 dark:text-gray-400 text-sm font-light max-w-xl mx-auto">{{ $pricingSubtitle ?? $pricingMeta['subtitle'] }}</p>
        <p class="text-[11px] text-black/55 dark:text-white/45 mt-3 md:hidden">Geser paket harga ke samping&nbsp;&rarr;</p>
    </div>
    <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:grid md:grid-cols-2 lg:grid-cols-4 md:gap-6 lg:gap-8 pt-6 md:pt-8 pb-6 items-stretch md:overflow-visible">

    @forelse($packages as $pkg)
        @php
            $isCustom = $pkg->theme_style === 'custom';
            $isPro = $pkg->theme_style === 'professional';
            
            // Base classes
            $containerClass = "w-[82vw] max-w-[325px] shrink-0 snap-start md:w-auto md:max-w-none md:flex-1 md:min-w-[220px] flex flex-col rounded-2xl p-6 transition-all duration-300 hover:shadow-xl hover:-translate-y-1 relative ";
            
            if ($isCustom) {
                $containerClass .= "border border-transparent dark:border-[#9acb03]/10 bg-gradient-to-b from-[#009b4b] to-[#7de71e] dark:from-[#053d33] dark:to-[#075749]";
                $titleClass = "text-white dark:text-[#9acb03]";
                $priceSubClass = "text-white/80 dark:text-white/50";
                $priceClass = "text-white";
                $descClass = "text-white/85 dark:text-white/50";
                $dividerClass = "border-white/20 dark:border-white/10";
                $iconBgClass = "bg-white/20 dark:bg-white/10";
                $liTextClass = "text-white/95 dark:text-white/80";
                $btnClass = "bg-white text-black hover:bg-gray-100 dark:bg-[#9acb03] dark:text-[#053d33] dark:hover:bg-[#b8e832] shadow-lg border-transparent";
            } else if ($isPro) {
                $containerClass .= "border-2 border-[#009b4b] dark:border-[#9acb03] bg-white dark:bg-[#0d1f15] shadow-2xl";
                $titleClass = "text-black dark:text-[#9acb03] mt-3";
                $priceSubClass = "text-black/65 dark:text-gray-400";
                $priceClass = "text-black dark:text-white";
                $descClass = "text-black/75 dark:text-gray-400";
                $dividerClass = "border-gray-200 dark:border-[#9acb03]/20";
                $iconBgClass = "bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:bg-none dark:bg-[#9acb03]/15";
                $liTextClass = "text-black/85 dark:text-gray-300";
                $btnClass = "bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03] dark:text-[#053d33] dark:hover:bg-[#b8e832] shadow-lg border-transparent";
            } else {
                // Starter / Enterprise
                $containerClass .= "border border-gray-200 dark:border-[#9acb03]/10 bg-white dark:bg-[#0d1f15]";
                $titleClass = "text-black dark:text-[#9acb03]";
                $priceSubClass = "text-black/65 dark:text-gray-400";
                $priceClass = "text-black dark:text-white";
                $descClass = "text-black/75 dark:text-gray-400";
                $dividerClass = "border-gray-200 dark:border-[#9acb03]/10";
                $iconBgClass = "bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:bg-none dark:bg-[#9acb03]/10";
                $liTextClass = "text-black/85 dark:text-gray-300";
                $btnClass = "border border-gray-300 dark:border-[#9acb03]/20 text-black dark:text-[#9acb03] hover:bg-gray-100 dark:hover:bg-[#075749]/5";
            }
        @endphp

        <div class="{{ $containerClass }}">
            @if($isPro)
            <div class="absolute -top-px left-0 right-0 h-1 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#9acb03] dark:to-[#b8e832] rounded-t-2xl"></div>
            @endif
            
            @if($pkg->is_popular)
            <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03] dark:text-[#053d33] text-[10px] font-bold px-3 py-1 rounded-full whitespace-nowrap tracking-wide uppercase shadow-md z-10">Paling Populer</div>
            @endif

            <p class="{{ $titleClass }} text-[10px] font-bold uppercase tracking-widest mb-2">{{ $pkg->name }}</p>
            <div class="mb-1"><span class="text-[11px] {{ $priceSubClass }} font-light block">{{ $isCustom ? 'Harga' : 'Mulai dari' }}</span><span class="text-3xl font-black {{ $priceClass }} leading-tight">{{ $pkg->price }}</span></div>
            <p class="{{ $descClass }} text-xs font-light mt-2 mb-5 leading-relaxed">{{ $pkg->description }}</p>
            <div class="border-t {{ $dividerClass }} mb-5"></div>
            
            <ul class="space-y-3 flex-1 mb-6">
                @if(is_array($pkg->features))
                    @foreach($pkg->features as $feat)
                    <li class="flex items-center gap-2.5 text-xs {{ $liTextClass }}">
                        <div class="w-6 h-6 rounded-lg {{ $iconBgClass }} flex items-center justify-center shrink-0">
                            {{-- Universal check icon --}}
                            <svg class="w-3.5 h-3.5 text-white dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        {{ $feat }}
                    </li>
                    @endforeach
                @endif
            </ul>
            
            @php
                $waText = $pkg->wa_message ?: "Halo HVM Digital, saya tertarik paket {$pkg->name} ({$pricingMeta['heading']})";
            @endphp
            <a href="{{ wa_link($waText) }}" target="_blank" rel="noopener" onclick="trackWaClick('pricing-{{ $pricingCategory }}-{{ Str::slug($pkg->name) }}')" class="wa-btn block w-full text-center font-semibold py-3 rounded-xl text-sm transition-all {{ $btnClass }}">
                {{ $pkg->button_text }}
            </a>
        </div>
    @empty
        <div class="p-8 text-center w-full text-black/75 dark:text-gray-500 text-sm">Paket harga belum tersedia.</div>
    @endforelse

    </div>{{-- /grid --}}
    <p class="text-center text-black/70 dark:text-gray-400 text-xs mt-6 font-light">{{ $pricingMeta['note'] }}</p>
</div>
</section>
