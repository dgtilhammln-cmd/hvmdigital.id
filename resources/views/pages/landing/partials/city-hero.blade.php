@php
    $isSeo = ($serviceType ?? 'website') === 'seo';
    $navBreadcrumbs = $breadcrumbs ?? [
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Layanan', 'url' => route('services')],
        [
            'name' => $isSeo ? 'Jasa SEO' : 'Jasa Website',
            'url'  => route('services.show', $isSeo ? 'search-engine-optimization-seo' : 'jasa-pembuatan-website-profesional'),
        ],
        [
            'name' => ($isSeo ? 'Jasa SEO ' : 'Jasa Pembuatan Website ') . $cityConfig['name'],
            'url'  => url()->current(),
        ],
    ];
@endphp
<section class="relative min-h-[90vh] flex items-center overflow-hidden pt-28 pb-12 md:pt-32 bg-gradient-to-br from-gray-300 via-gray-100 to-gray-200 dark:bg-gradient-to-br dark:from-[#053d33] dark:via-[#075749] dark:to-[#0a6d58]">
    {{-- Light studio grid & soft glow --}}
    <div class="dark:hidden absolute -top-24 -left-24 w-[420px] h-[420px] bg-white/75 rounded-full blur-[110px] pointer-events-none"></div>
    <div class="dark:hidden absolute top-1/2 right-0 -translate-y-1/2 w-[480px] h-[480px] bg-gradient-to-tr from-[#009b4b]/10 via-white/80 to-[#7de71e]/12 rounded-full blur-[110px] pointer-events-none"></div>
    <div class="dark:hidden absolute inset-0 opacity-60 pointer-events-none" style="background-image:linear-gradient(rgba(15,23,42,0.045) 1px,transparent 1px),linear-gradient(90deg,rgba(15,23,42,0.045) 1px,transparent 1px);background-size:52px 52px;"></div>

    {{-- Grid overlay (dark only) --}}
    <div class="hidden dark:block absolute inset-0 opacity-[0.07] pointer-events-none" style="background-image:linear-gradient(rgba(154,203,3,0.4) 1px,transparent 1px),linear-gradient(90deg,rgba(154,203,3,0.4) 1px,transparent 1px);background-size:48px 48px;"></div>

    {{-- Premium City Icon - Right Column (desktop only) --}}
    <div class="absolute inset-y-0 right-0 w-1/2 hidden md:flex items-center justify-center pointer-events-none overflow-hidden pr-0 lg:pr-12">
        {{-- Multi-layer glow (dark only) --}}
        <div class="hidden dark:block absolute w-[450px] h-[450px] rounded-full opacity-25 blur-3xl -right-10"
             style="background: radial-gradient(circle at center, #9acb03 0%, #4a8a00 40%, transparent 70%);"></div>
        <div class="hidden dark:block absolute w-[300px] h-[300px] rounded-full opacity-15 blur-xl right-10"
             style="background: radial-gradient(circle, #b8e832 0%, transparent 65%);"></div>
        {{-- City landmark icon / Hero Image --}}
        @php
            $heroImgUrl = null;
            if (!empty($landing?->featured_image)) {
                $heroImgUrl = get_image_url($landing->featured_image);
            } else {
                $defaultSlide = \App\Models\HeroSlide::where('is_active', true)->orderBy('order')->first();
                $heroImgUrl = $defaultSlide?->image ? get_image_url($defaultSlide->image) : (setting('hero_image') ? get_image_url(setting('hero_image')) : asset('images/logohvm.png'));
            }
        @endphp
        <img src="{{ $heroImgUrl }}"
             alt="Landmark {{ $cityConfig['name'] }} - HVM Digital {{ $isSeo ? 'Jasa SEO' : 'Jasa Website' }}"
             class="relative z-10 max-w-[80%] max-h-[320px] md:max-h-[360px] lg:max-h-[400px] xl:max-h-[450px] w-auto object-contain object-center select-none pointer-events-none drop-shadow-xl dark:drop-shadow-[0_0_80px_rgba(154,203,3,0.45)]"
             loading="eager">
    </div>

    {{-- Content - Left Side --}}
    <div class="relative z-10 container mx-auto px-4 lg:px-8 py-12 md:py-16">
        <div class="md:w-1/2 xl:w-[52%] lg:pl-6 xl:pl-10">
            {{-- Breadcrumb (Identik dengan JSON-LD BreadcrumbList) --}}
            <nav class="flex flex-wrap items-center gap-1.5 sm:gap-2 text-black/65 dark:text-white/40 text-xs font-light mb-6" aria-label="Breadcrumb">
                @foreach($navBreadcrumbs as $idx => $bc)
                    @if($idx > 0)
                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    @endif
                    @if($idx < count($navBreadcrumbs) - 1)
                    <a href="{{ $bc['url'] }}" class="hover:text-black dark:hover:text-white transition-colors">{{ $bc['name'] }}</a>
                    @else
                    <span class="text-black dark:text-[#9acb03] font-medium dark:font-normal">{{ $bc['name'] }}</span>
                    @endif
                @endforeach
            </nav>

            {{-- HQ Badge --}}
            @if(!empty($cityConfig['is_hq']))
            <div class="inline-flex items-center gap-2 border border-gray-300 bg-white dark:border-[#9acb03]/40 dark:bg-[#9acb03]/10 rounded-full px-4 py-1.5 mb-5">
                <span class="w-2 h-2 bg-[#009b4b] dark:bg-[#9acb03] rounded-full animate-pulse"></span>
                <span class="text-black dark:text-[#9acb03] text-xs font-medium">Kantor Pusat HVM Digital</span>
            </div>
            @endif

            {{-- H1 --}}
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-[2.5rem] font-bold text-black dark:text-white leading-[1.18] mb-4">
                {{ $isSeo ? $cityConfig['h1'] : ($landing?->hero_title ?? $cityConfig['h1']) }}
            </h1>

            {{-- Subtitle --}}
            <p class="text-black/80 dark:text-white/65 text-sm md:text-base font-light leading-relaxed mb-6 max-w-lg">
                @if($isSeo)
                    HVM Digital hadir di <strong class="text-black dark:text-white font-semibold">{{ $cityConfig['name'] }}</strong> - optimasi SEO Halaman 1 Google &amp; GEO (AI Search) terukur agar bisnis Anda ditemukan calon pembeli yang siap transaksi.
                @elseif($landing?->hero_subtitle)
                    {{ $landing->hero_subtitle }}
                @else
                    HVM Digital hadir di <strong class="text-black dark:text-white font-semibold">{{ $cityConfig['name'] }}</strong> - solusi website &amp; digital marketing profesional agar bisnis Anda ditemukan lebih banyak pelanggan.
                @endif
            </p>

            {{-- CTA Buttons & Rating Avatars Container --}}
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mt-4">
                @php
                    $waHeroMsg = $isSeo
                        ? 'Halo HVM Digital, saya butuh jasa optimasi SEO di ' . $cityConfig['name']
                        : 'Halo HVM Digital, saya butuh jasa website di ' . $cityConfig['name'];
                    $waHero = 'https://wa.me/' . setting('whatsapp', '6285179982373') . '?text=' . urlencode($waHeroMsg);
                @endphp
                <a href="{{ $waHero }}" target="_blank" rel="noopener" onclick="trackWaClick('landing-hero')"
                   class="wa-btn inline-flex items-center justify-center gap-2 font-semibold px-7 py-4 rounded-full text-white hover:scale-105 active:scale-95 transition-all shadow-xl text-sm md:text-base whitespace-nowrap bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
                    <svg class="w-5 h-5 shrink-0" fill="currentColor"><use href="#icon-whatsapp"/></svg>
                    Konsultasi Gratis - {{ $cityConfig['name'] }}
                </a>

                {{-- Avatars & Stars (Connected to Homepage Slide) --}}
                @php $slide = \App\Models\HeroSlide::where('is_active', true)->orderBy('order')->first(); @endphp
                @if($slide && ($slide->rating_text || $slide->avatar_1 || $slide->avatar_2 || $slide->avatar_3))
                <div class="flex flex-col gap-1.5 ml-0 sm:ml-2 border-l-0 sm:border-l-2 sm:border-gray-300 sm:dark:border-white/15 sm:pl-6">
                    <div class="flex -space-x-3">
                        <img class="w-10 h-10 rounded-full border-2 border-white dark:border-[#075749] object-cover bg-gray-200 dark:bg-white/10" src="{{ $slide->avatar_1 ? get_image_url($slide->avatar_1) : 'https://i.pravatar.cc/100?img=1' }}" alt="Client">
                        <img class="w-10 h-10 rounded-full border-2 border-white dark:border-[#075749] object-cover bg-gray-200 dark:bg-white/10" src="{{ $slide->avatar_2 ? get_image_url($slide->avatar_2) : 'https://i.pravatar.cc/100?img=2' }}" alt="Client">
                        <img class="w-10 h-10 rounded-full border-2 border-white dark:border-[#075749] object-cover bg-gray-200 dark:bg-white/10" src="{{ $slide->avatar_3 ? get_image_url($slide->avatar_3) : 'https://i.pravatar.cc/100?img=3' }}" alt="Client">
                    </div>
                    <div class="text-xs font-medium text-black dark:text-white/80">
                        <div class="flex items-center gap-1 text-yellow-400 mb-0.5">
                            @for($i=1; $i<=5; $i++)
                                @if($i <= ($slide->stars ?? 5))
                                    <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @else
                                    <svg class="w-3 h-3 text-white/20" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endif
                            @endfor
                        </div>
                        <span>{!! str_replace(['900+', '100+'], ['<span class="text-black dark:text-[#9acb03] font-bold">100+</span>', '<span class="text-black dark:text-[#9acb03] font-bold">100+</span>'], e($slide->rating_text ?: '100+ bisnis bergabung')) !!}</span>
                    </div>
                </div>
                @endif
            </div>

            {{-- Trust badges --}}
            @php
                $heroTrustBadges = $isSeo
                    ? ['Konsultasi Gratis', 'White-Hat SEO', 'Riset Keyword Intent', 'Laporan Transparan']
                    : ['Konsultasi Gratis', 'Support 1 Tahun', 'Mobile Friendly', 'SEO Optimized'];
            @endphp
            <div class="flex flex-wrap gap-x-4 gap-y-2 mt-8 pt-6 border-t border-gray-200 dark:border-white/10">
                @foreach($heroTrustBadges as $badge)
                <div class="flex items-center gap-1.5 text-black/80 dark:text-white/55 text-xs">
                    <svg class="w-3.5 h-3.5 text-[#009b4b] dark:text-[#9acb03] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ $badge }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@if($isSeo)
    @include('pages.services.partials.seo-education')
@else
    {{-- Menggantikan Section Jasa Pembuatan Website di [Kota] dengan Why Website Showcase --}}
    @include('pages.partials.why-website-showcase', ['cityName' => $cityConfig['name']])
@endif
