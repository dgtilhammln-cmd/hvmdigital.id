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
        'meta-ads' => [
            'eyebrow'  => 'Investasi Meta Ads Terukur',
            'heading'  => 'Paket Harga Jasa Facebook & Instagram Ads',
            'subtitle' => 'Kelola kampanye FB & IG Ads fokus leads WhatsApp, Instant Form, & penjualan website dengan setup Pixel + CAPI.',
            'note'     => 'Saldo iklan dibayar langsung ke akun Meta Business Manager milik klien (100% transparan). Bisa menyesuaikan target budget bulanan bisnis Anda.',
            'sectionId'=> 'harga-meta-ads',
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
    $desktopGridCols = $packages->count() === 3 ? 'lg:grid-cols-3 max-w-6xl mx-auto' : 'lg:grid-cols-4';
@endphp
<section class="py-16 md:py-20 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#061009] border-t border-gray-200 dark:border-white/5" id="{{ $pricingMeta['sectionId'] }}">
<div class="container mx-auto px-4 lg:px-8">
    <div class="text-center mb-10 md:mb-12">
        <span class="inline-block text-black dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-3">{{ $pricingMeta['eyebrow'] }}</span>
        <h2 class="text-2xl md:text-3xl font-bold text-black dark:text-white mb-3">{{ $pricingTitle ?? $pricingMeta['heading'] }}</h2>
        <p class="text-black/80 dark:text-gray-400 text-sm font-light max-w-xl mx-auto">{{ $pricingSubtitle ?? $pricingMeta['subtitle'] }}</p>
        <p class="text-[11px] text-black/55 dark:text-white/45 mt-3 md:hidden">Geser paket harga ke samping&nbsp;&rarr;</p>
    </div>
    <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:grid md:grid-cols-2 {{ $desktopGridCols }} md:gap-5 xl:gap-6 pt-6 md:pt-8 pb-6 items-stretch md:overflow-visible">

    @forelse($packages as $pkg)
        @php
            $isCustom = $pkg->theme_style === 'custom';
            $isPro = $pkg->theme_style === 'professional';
            
            // Base classes
            $containerClass = "w-[84vw] max-w-[335px] shrink-0 snap-start md:w-auto md:max-w-none md:flex-1 flex flex-col rounded-2xl p-6 transition-all duration-300 hover:shadow-xl hover:-translate-y-1 relative ";
            
            if ($isCustom) {
                $containerClass .= "border border-transparent dark:border-[#9acb03]/10 bg-gradient-to-b from-[#009b4b] to-[#7de71e] dark:from-[#053d33] dark:to-[#075749]";
                $titleClass = "text-white dark:text-[#9acb03]";
                $priceSubClass = "text-white/80 dark:text-white/55";
                $strikeClass = "text-white/75 dark:text-white/45";
                $discountBadgeClass = "bg-white/25 text-white border border-white/30 dark:bg-[#9acb03]/20 dark:text-[#9acb03] dark:border-[#9acb03]/30";
                $priceClass = "text-white";
                $unitClass = "text-white/85 dark:text-white/70";
                $noteClass = "text-white/90 bg-white/15 border border-white/20 dark:bg-white/10 dark:border-white/15";
                $descClass = "text-white/90 dark:text-white/70";
                $dividerClass = "border-white/20 dark:border-white/10";
                $iconBgClass = "bg-white/20 dark:bg-white/10";
                $liTextClass = "text-white/95 dark:text-white/85";
                $btnClass = "bg-white text-black hover:bg-gray-100 dark:bg-[#9acb03] dark:text-[#053d33] dark:hover:bg-[#b8e832] shadow-lg border-transparent";
            } else if ($isPro) {
                $containerClass .= "border-2 border-[#009b4b] dark:border-[#9acb03] bg-white dark:bg-[#0d1f15] shadow-2xl";
                $titleClass = "text-[#009b4b] dark:text-[#9acb03] mt-2";
                $priceSubClass = "text-black/60 dark:text-gray-400";
                $strikeClass = "text-black/45 dark:text-gray-500";
                $discountBadgeClass = "bg-[#009b4b]/10 text-[#00823e] border border-[#009b4b]/25 dark:bg-[#9acb03]/15 dark:text-[#9acb03] dark:border-[#9acb03]/30";
                $priceClass = "text-black dark:text-white";
                $unitClass = "text-black/65 dark:text-gray-400";
                $noteClass = "text-[#00823e] bg-[#009b4b]/10 border border-[#009b4b]/20 dark:text-[#9acb03] dark:bg-[#9acb03]/10 dark:border-[#9acb03]/25";
                $descClass = "text-black/75 dark:text-gray-300";
                $dividerClass = "border-gray-200 dark:border-[#9acb03]/20";
                $iconBgClass = "bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:bg-none dark:bg-[#9acb03]/15";
                $liTextClass = "text-black/85 dark:text-gray-300";
                $btnClass = "bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03] dark:text-[#053d33] dark:hover:bg-[#b8e832] shadow-lg border-transparent";
            } else {
                // Starter / Enterprise
                $containerClass .= "border border-gray-200 dark:border-[#9acb03]/15 bg-white dark:bg-[#0d1f15]";
                $titleClass = "text-[#009b4b] dark:text-[#9acb03]";
                $priceSubClass = "text-black/60 dark:text-gray-400";
                $strikeClass = "text-black/45 dark:text-gray-500";
                $discountBadgeClass = "bg-[#009b4b]/10 text-[#00823e] border border-[#009b4b]/25 dark:bg-[#9acb03]/15 dark:text-[#9acb03] dark:border-[#9acb03]/30";
                $priceClass = "text-black dark:text-white";
                $unitClass = "text-black/65 dark:text-gray-400";
                $noteClass = "text-black/75 bg-gray-100 border border-gray-200 dark:text-[#9acb03] dark:bg-[#9acb03]/10 dark:border-[#9acb03]/20";
                $descClass = "text-black/75 dark:text-gray-300";
                $dividerClass = "border-gray-200 dark:border-[#9acb03]/10";
                $iconBgClass = "bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:bg-none dark:bg-[#9acb03]/10";
                $liTextClass = "text-black/85 dark:text-gray-300";
                $btnClass = "border border-gray-300 dark:border-[#9acb03]/25 text-black dark:text-[#9acb03] hover:bg-gray-100 dark:hover:bg-[#075749]/40";
            }

            $isCompactPrice = mb_strlen((string) $pkg->price) > 10;
        @endphp

        <div class="{{ $containerClass }}">
            @if($isPro)
            <div class="absolute -top-px left-0 right-0 h-1 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#9acb03] dark:to-[#b8e832] rounded-t-2xl"></div>
            @endif
            
            @if($pkg->is_popular)
            <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03] dark:text-[#053d33] text-[10px] font-bold px-3.5 py-1 rounded-full whitespace-nowrap tracking-wide uppercase shadow-md z-10">Paling Populer</div>
            @endif

            <p class="{{ $titleClass }} text-[11px] font-bold uppercase tracking-widest mb-2.5">{{ $pkg->name }}</p>

            @if($pkg->original_price || $pkg->discount_badge)
            <div class="flex flex-wrap items-center gap-2 mb-1">
                @if($pkg->original_price)
                <span class="text-xs font-medium line-through {{ $strikeClass }}">{{ $pkg->original_price }}</span>
                @endif
                @if($pkg->discount_badge)
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide {{ $discountBadgeClass }}">{{ $pkg->discount_badge }}</span>
                @endif
            </div>
            @else
            <span class="text-[11px] {{ $priceSubClass }} font-light block mb-0.5">{{ $isCustom ? 'Estimasi Investasi' : 'Mulai dari' }}</span>
            @endif

            <div class="flex flex-wrap items-baseline gap-x-1.5 gap-y-0.5">
                <span class="{{ $isCompactPrice ? 'text-2xl xl:text-[26px]' : 'text-3xl' }} font-black {{ $priceClass }} leading-tight tracking-tight whitespace-nowrap">{{ $pkg->price }}</span>
                @if($pkg->price_unit)
                <span class="text-xs font-medium {{ $unitClass }}">{{ $pkg->price_unit }}</span>
                @endif
            </div>

            @if($pkg->price_note)
            <div class="mt-2">
                <span class="inline-block text-[11px] font-medium px-2.5 py-0.5 rounded-md {{ $noteClass }}">{{ $pkg->price_note }}</span>
            </div>
            @endif

            <p class="{{ $descClass }} text-xs font-light mt-3 mb-5 leading-relaxed">{{ $pkg->description }}</p>
            <div class="border-t {{ $dividerClass }} mb-5"></div>
            
            <ul class="space-y-3 flex-1 mb-6">
                @if(is_array($pkg->features))
                    @foreach($pkg->features as $feat)
                    @php $isLeadIn = str_ends_with(trim((string) $feat), 'plus:'); @endphp
                    <li class="flex items-start gap-2.5 text-xs leading-relaxed {{ $liTextClass }} {{ $isLeadIn ? 'font-semibold' : '' }}">
                        <div class="w-5 h-5 mt-0.5 rounded-md {{ $iconBgClass }} flex items-center justify-center shrink-0">
                            {{-- Universal check icon --}}
                            <svg class="w-3 h-3 text-white dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span>{{ $feat }}</span>
                    </li>
                    @endforeach
                @endif
            </ul>
            
            @php
                $waText = $pkg->wa_message ?: "Halo HVM Digital, saya tertarik paket {$pkg->name} ({$pricingMeta['heading']})";
            @endphp
            <button type="button" data-wa-url="{{ wa_link($waText) }}" onclick="trackWaClick('pricing-{{ $pricingCategory }}-{{ Str::slug($pkg->name) }}')" class="wa-btn block w-full text-center font-semibold py-3 rounded-xl text-sm transition-all cursor-pointer {{ $btnClass }}">
                {{ $pkg->button_text }}
            </button>
        </div>
    @empty
        <div class="p-8 text-center w-full text-black/75 dark:text-gray-500 text-sm">Paket harga belum tersedia.</div>
    @endforelse

    </div>{{-- /grid --}}
    <p class="text-center text-black/70 dark:text-gray-400 text-xs mt-6 font-light">{{ $pricingMeta['note'] }}</p>
</div>
</section>
