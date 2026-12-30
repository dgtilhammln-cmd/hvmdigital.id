{{-- Hero Section - Dynamic Slider (Left/Right Layout) --}}
@php
    // Fallback if no slides exist
    if(!isset($hero_slides) || $hero_slides->isEmpty()) {
        $hero_slides = collect([(object)[
            'headline' => 'Growth With HVM Digital',
            'subheadline' => 'HVM Digital secara terus menerus menghadirkan inovasi, menciptakan website yang dipersonalisasi & strategi pemasaran yang menghasilkan konversi tinggi untuk bisnis Anda.',
            'button_text' => 'Konsultasi Gratis Sekarang',
            'button_link' => '',
            'image' => setting('hero_image') ?? '',
            'feature_1' => null,
            'feature_2' => null,
            'feature_3' => null,
            'avatar_1' => null,
            'avatar_2' => null,
            'avatar_3' => null,
            'rating_text' => null,
            'stars' => 5
        ]]);
    }
@endphp

<div class="max-w-7xl mx-auto px-3 sm:px-6 mb-5 md:mb-6">
<section id="hero" class="relative px-6 sm:px-10 lg:px-14 py-7 md:py-9 overflow-hidden rounded-[2rem] md:rounded-[2.75rem] bg-gradient-to-br from-white via-gray-50 to-gray-200 dark:from-[#0c0c0c] dark:via-[#070707] dark:to-[#040404] border border-white/80 dark:border-white/10 shadow-[0_24px_60px_rgba(0,0,0,0.14)] dark:shadow-[0_24px_65px_rgba(7,87,73,0.22)]"
         x-data="{ 
            currentSlide: 0, 
            totalSlides: {{ $hero_slides->count() }},
            init() {
                if (this.totalSlides > 1) {
                    setInterval(() => {
                        this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
                    }, 5500);
                }
            }
         }">
    
    {{-- Subtle Studio Lighting & Grid Effects (light mode) --}}
    <div class="dark:hidden absolute -top-24 -left-24 w-[420px] h-[420px] bg-white/80 rounded-full blur-[110px] pointer-events-none"></div>
    <div class="dark:hidden absolute top-1/2 right-0 -translate-y-1/2 translate-x-1/4 w-[420px] h-[420px] md:w-[500px] md:h-[500px] bg-gradient-to-tr from-[#009b4b]/10 via-white/80 to-[#7de71e]/15 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="dark:hidden absolute inset-0 opacity-60 pointer-events-none" style="background-image: linear-gradient(rgba(15,23,42,0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(15,23,42,0.04) 1px, transparent 1px); background-size: 56px 56px; background-position: center;"></div>

    {{-- Grid Background & Glow Effects (dark only) --}}
    <div class="hidden dark:block absolute top-0 right-0 w-[400px] h-[400px] md:w-[520px] md:h-[520px] bg-[#9acb03]/5 rounded-full blur-[100px] md:blur-[140px] pointer-events-none translate-x-1/3 -translate-y-1/4"></div>
    <div class="hidden dark:block absolute bottom-0 left-0 w-[400px] h-[400px] md:w-[520px] md:h-[520px] bg-[#075749]/20 rounded-full blur-[100px] md:blur-[140px] pointer-events-none -translate-x-1/3 translate-y-1/4"></div>
    <div class="hidden dark:block absolute inset-0 opacity-20 pointer-events-none" style="background-image: linear-gradient(rgba(154,203,3,0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(154,203,3,0.1) 1px, transparent 1px); background-size: 56px 56px; background-position: center;"></div>
    
    <div class="relative z-10 w-full">
        
        <div class="relative w-full min-h-[475px] sm:min-h-[420px] md:min-h-[410px] lg:h-[425px] xl:h-[460px] flex items-center overflow-hidden">
            @foreach($hero_slides as $index => $slide)
                <div class="absolute inset-0 w-full h-full flex flex-col md:flex-row items-center justify-between gap-8 py-4 md:py-6"
                     x-show="currentSlide === {{ $index }}"
                     x-transition:enter="transition-transform duration-[1200ms] ease-[cubic-bezier(0.25,1,0.5,1)] absolute"
                     x-transition:enter-start="translate-x-full"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="transition-transform duration-[1200ms] ease-[cubic-bezier(0.25,1,0.5,1)] absolute"
                     x-transition:leave-start="translate-x-0"
                     x-transition:leave-end="-translate-x-full">
                    
                    {{-- Text Content (Left Side) --}}
                    <div class="w-full md:w-1/2 text-left flex flex-col justify-start md:justify-center h-full pt-1 md:pt-0 pb-8 md:pb-0">
                        
                        {{-- Headline --}}
                        @if($index === 0)
                        <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-[2.75rem] xl:text-[3.25rem] font-montserrat font-light tracking-tight text-black dark:text-white leading-[1.15] mb-4">
                            @php
                                $headline = nl2br(e($slide->headline));
                                if (!str_contains($headline, '**') && str_contains($headline, 'HVM Digital')) {
                                    $headline = str_replace('HVM Digital', '**HVM Digital**', $headline);
                                }
                                $headline = preg_replace('/\*\*(.*?)\*\*/', '<span class="text-black dark:text-transparent dark:bg-clip-text dark:bg-gradient-to-r dark:from-[#075749] dark:to-[#9acb03] font-semibold">$1</span>', $headline);
                            @endphp
                            {!! $headline !!}
                        </h1>
                        @else
                        <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-[2.75rem] xl:text-[3.25rem] font-montserrat font-light tracking-tight text-black dark:text-white leading-[1.15] mb-4">
                            @php
                                $headline = nl2br(e($slide->headline));
                                if (!str_contains($headline, '**') && str_contains($headline, 'HVM Digital')) {
                                    $headline = str_replace('HVM Digital', '**HVM Digital**', $headline);
                                }
                                $headline = preg_replace('/\*\*(.*?)\*\*/', '<span class="text-black dark:text-transparent dark:bg-clip-text dark:bg-gradient-to-r dark:from-[#075749] dark:to-[#9acb03] font-semibold">$1</span>', $headline);
                            @endphp
                            {!! $headline !!}
                        </h2>
                        @endif
                        
                        @if($slide->subheadline)
                        <p class="text-sm sm:text-base md:text-lg text-black/80 dark:text-gray-400 mb-5 font-light leading-relaxed max-w-lg">
                            {{ $slide->subheadline }}
                        </p>
                        @endif
                        
                        {{-- Features (Checkmarks) --}}
                        @if(($slide->feature_1 ?? null) || ($slide->feature_2 ?? null) || ($slide->feature_3 ?? null))
                        <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-6 mb-5 text-sm text-black dark:text-gray-400 font-medium">
                            @foreach(['feature_1', 'feature_2', 'feature_3'] as $feature)
                                @if($slide->$feature ?? null)
                                <div class="flex items-center gap-2">
                                    <div class="w-5 h-5 rounded-full bg-gradient-to-br from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03]/20 dark:text-[#9acb03] flex items-center justify-center shrink-0">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <span>{{ $slide->$feature }}</span>
                                </div>
                                @endif
                            @endforeach
                        </div>
                        @endif

                        {{-- Button & Rating Avatars Container --}}
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mt-1">
                            @php
                                $btnLink = $slide->button_link ?: wa_link(setting('wa_message_default','Halo HVM Digital, saya ingin konsultasi gratis'));
                                $isWaBtnLink = str_contains((string) $btnLink, 'wa.me');
                            @endphp
                            @if($isWaBtnLink)
                            <button type="button" data-wa-url="{{ $btnLink }}"
                               onclick="trackWaClick('hero')"
                               class="w-full sm:w-auto text-center inline-block bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white font-bold text-base px-6 py-3.5 rounded-full shadow-[0_10px_30px_rgba(0,155,75,0.3)] hover:shadow-[0_15px_40px_rgba(125,231,30,0.45)] dark:shadow-[0_10px_30px_rgba(154,203,3,0.3)] dark:hover:shadow-[0_15px_40px_rgba(154,203,3,0.5)] hover:scale-105 transition-all duration-300 whitespace-nowrap cursor-pointer">
                               {{ $slide->button_text ?: 'Konsultasi Gratis Sekarang' }}
                            </button>
                            @else
                            <a href="{{ $btnLink }}"
                               onclick="trackWaClick('hero')"
                               class="w-full sm:w-auto text-center inline-block bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white font-bold text-base px-6 py-3.5 rounded-full shadow-[0_10px_30px_rgba(0,155,75,0.3)] hover:shadow-[0_15px_40px_rgba(125,231,30,0.45)] dark:shadow-[0_10px_30px_rgba(154,203,3,0.3)] dark:hover:shadow-[0_15px_40px_rgba(154,203,3,0.5)] hover:scale-105 transition-all duration-300 whitespace-nowrap">
                               {{ $slide->button_text ?: 'Konsultasi Gratis Sekarang' }}
                            </a>
                            @endif

                            {{-- Avatars & Stars --}}
                            @if(($slide->rating_text ?? null) || ($slide->avatar_1 ?? null) || ($slide->avatar_2 ?? null) || ($slide->avatar_3 ?? null))
                            <div class="flex flex-col gap-1.5 ml-0 sm:ml-4 border-l-0 sm:border-l-2 sm:border-gray-200 sm:dark:border-white/10 sm:pl-6">
                                <div class="flex -space-x-3">
                                    <img class="w-10 h-10 rounded-full border-2 border-white dark:border-[#0a0a0a] object-cover bg-gray-200" src="{{ $slide->avatar_1 ? get_image_url($slide->avatar_1) : 'https://i.pravatar.cc/100?img=1' }}" alt="Client" width="40" height="40" loading="lazy">
                                    <img class="w-10 h-10 rounded-full border-2 border-white dark:border-[#0a0a0a] object-cover bg-gray-200" src="{{ $slide->avatar_2 ? get_image_url($slide->avatar_2) : 'https://i.pravatar.cc/100?img=2' }}" alt="Client" width="40" height="40" loading="lazy">
                                    <img class="w-10 h-10 rounded-full border-2 border-white dark:border-[#0a0a0a] object-cover bg-gray-200" src="{{ $slide->avatar_3 ? get_image_url($slide->avatar_3) : 'https://i.pravatar.cc/100?img=3' }}" alt="Client" width="40" height="40" loading="lazy">
                                </div>
                                <div class="text-xs font-medium text-black dark:text-gray-400">
                                    <div class="flex items-center gap-1 text-yellow-400 mb-0.5">
                                        @for($i=1; $i<=5; $i++)
                                            @if($i <= ($slide->stars ?? 5))
                                                <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            @else
                                                <svg class="w-3 h-3 text-gray-300 dark:text-gray-600" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            @endif
                                        @endfor
                                    </div>
                                    <span>{!! str_replace(['900+', '100+'], ['<span class="text-black dark:text-[#9acb03] font-bold">100+</span>', '<span class="text-black dark:text-[#9acb03] font-bold">100+</span>'], e($slide->rating_text ?: '100+ bisnis bergabung')) !!}</span>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- Image Content (Right Side - Hidden on Mobile so hero ends cleanly at 100+ bisnis bergabung) --}}
                    <div class="hidden md:flex md:w-1/2 relative items-center justify-end mt-4 md:mt-0">
                            @php
                            $imgSrc = $slide->image ? get_image_url($slide->image) : 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80';
                            $imgSrcset = $slide->image ? image_srcset($slide->image, [400, 640, 960]) : '';
                            $heroRating = number_format((float) ($googleReviewsSummary['rating'] ?? config('hvm.rating_value', 5.0)), 1);
                            $heroMapsUrl = $googleReviewsSummary['maps_url'] ?? setting('google_maps_url', 'https://maps.app.goo.gl/Go9K4eZvAqbxz3iS6');
                        @endphp
                        @if($index === 0 && !empty($slide->image))
                            @push('head')
                            <link rel="preload" as="image" href="{{ $imgSrc }}" @if($imgSrcset) imagesrcset="{{ $imgSrcset }}" imagesizes="(max-width: 768px) 100vw, 480px" @endif fetchpriority="high">
                            @endpush
                        @endif
                        {{-- No shadow mask here as requested ("biar ga kepotong shadow") --}}
                        <img src="{{ $imgSrc }}"
                             @if($imgSrcset) srcset="{{ $imgSrcset }}" sizes="(max-width: 1024px) 45vw, 480px" @endif
                             alt="Tim HVM Digital - Agensi Digital Marketing Surabaya siap membantu bisnis Anda meroket" width="600" height="500" 
                             class="max-w-full max-h-[290px] sm:max-h-[340px] md:max-h-[370px] lg:max-h-[400px] xl:max-h-[440px] object-contain object-center pointer-events-none"
                             loading="{{ $index === 0 ? 'eager' : 'lazy' }}" 
                             fetchpriority="{{ $index === 0 ? 'high' : 'low' }}" 
                             decoding="async">

                        {{-- Google Reviews Floating Badge --}}
                        <div class="hidden sm:flex items-center gap-3 bg-white/95 dark:bg-[#0a0a0a]/95 backdrop-blur-md rounded-2xl px-3.5 py-2.5 shadow-[0_14px_35px_rgba(0,0,0,0.16)] border border-gray-200/80 dark:border-white/15 absolute bottom-1 right-0 md:right-2 z-20">
                            <div class="w-9 h-9 rounded-xl bg-gray-50 dark:bg-white border border-gray-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                                    <path fill="#34A853" d="M12 24c3.3 0 6.08-1.09 8.1-2.96l-3.88-3.05c-1.1.74-2.51 1.18-4.22 1.18-3.25 0-6-2.19-6.98-5.14H1.01v3.14C3.05 21.22 7.21 24 12 24Z"/>
                                    <path fill="#FBBC05" d="M5.02 14.03c-.25-.74-.39-1.54-.39-2.36 0-.82.14-1.62.39-2.36V6.17H1.01A11.98 11.98 0 0 0 0 11.67c0 1.94.46 3.77 1.01 5.5l4.01-3.14Z"/>
                                    <path fill="#EA4335" d="M12 4.86c1.8 0 3.41.62 4.68 1.83l3.51-3.51C18.07 1.19 15.3 0 12 0 7.21 0 3.05 2.78 1.01 6.83l4.01 3.14C6 7.05 8.75 4.86 12 4.86Z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-[9px] font-bold tracking-wider uppercase text-gray-500 dark:text-white/60 leading-none mb-1">GOOGLE REVIEWS</p>
                                <div class="flex items-center gap-1.5">
                                    <span class="text-base font-extrabold text-black dark:text-white leading-none">{{ $heroRating }}</span>
                                    <div class="flex items-center gap-0.5 text-amber-400">
                                        @for($s = 1; $s <= 5; $s++)
                                            <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <a href="{{ $heroMapsUrl }}" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-1 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white text-[11px] font-semibold px-3 py-2 rounded-xl shadow-sm hover:scale-105 transition-transform whitespace-nowrap">
                                <span>Lihat Maps</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
        {{-- Slider Navigation Dots --}}
        @if($hero_slides->count() > 1)
        <div class="absolute bottom-2 left-1/2 transform -translate-x-1/2 md:left-0 md:translate-x-0 flex space-x-3 z-20">
            @foreach($hero_slides as $index => $slide)
                <button @click="currentSlide = {{ $index }}" aria-label="Tampilkan Slide {{ $index + 1 }}"
                        class="h-2.5 rounded-full transition-all duration-300"
                        :class="currentSlide === {{ $index }} ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:bg-none dark:bg-[#9acb03] w-8' : 'bg-gray-400/75 dark:bg-gray-700 w-2.5 hover:bg-black/50 dark:hover:bg-[#075749]'">
                </button>
            @endforeach
        </div>
        @endif

    </div>
</section>
</div>
