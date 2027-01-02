@php
    $gReviews = $googleReviewsSummary['reviews'] ?? $testimonials ?? \App\Models\Testimonial::active()->get();
    $gRating = number_format((float) ($googleReviewsSummary['rating'] ?? config('hvm.rating_value', 5.0)), 1);
    $gMapsUrl = $googleReviewsSummary['maps_url'] ?? setting('google_maps_url', 'https://maps.app.goo.gl/Go9K4eZvAqbxz3iS6');
    $gIsLive = (bool) ($googleReviewsSummary['is_live'] ?? false);
@endphp
@if($gReviews->count())
    <section class="{{ $sectionClass ?? 'py-24 bg-white dark:bg-[#060606]' }} relative">
        <div class="container mx-auto px-4 lg:px-8 relative"
            x-data="{ slide(dir) { $refs.track.scrollBy({ left: dir * 380, behavior: 'smooth' }); } }">
            <div class="flex flex-col lg:flex-row items-center justify-between mb-12 gap-6">
                <div class="text-center lg:text-left">
                    @if(!empty($showSubtitle))
                        <span
                            class="inline-flex items-center gap-2 text-xs font-semibold tracking-widest uppercase text-black dark:text-[#9acb03] mb-3">
                            <span
                                class="px-2.5 py-0.5 rounded-full bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03]/20 dark:text-[#9acb03] text-[10px] font-bold">50+
                                Perusahaan</span>
                            <span>Dipercaya Korporat &amp; UMKM</span>
                        </span>
                    @endif
                    <h2 class="text-xl sm:text-2xl md:text-[28px] font-bold text-black dark:text-white leading-snug">
                        {{ $heading ?? 'Testimoni 50+ Perusahaan & Klien Kami' }}</h2>
                    <p class="text-black/75 dark:text-gray-400 text-sm font-light mt-2">Telah dipercaya oleh 50+ perusahaan,
                        brand, dan pelaku usaha di Indonesia dengan rating {{ $gRating }} di Google Maps</p>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-4">
                    {{-- Google Rating Agency Card --}}
                    <a href="{{ $gMapsUrl }}" target="_blank" rel="noopener"
                        class="group flex flex-wrap sm:flex-nowrap items-center gap-4 bg-gradient-to-r from-gray-100 via-gray-50 to-white dark:bg-none dark:bg-[#0f0f0f] border border-gray-200 dark:border-[#9acb03]/20 hover:border-gray-300 dark:hover:border-[#9acb03]/50 rounded-2xl px-5 py-4 shadow-md hover:shadow-xl transition-all duration-300">
                    {{-- Official Google "G" Logo --}}
                    <div
                        class="w-11 h-11 rounded-xl bg-white dark:bg-white/10 border border-gray-200 dark:border-white/10 flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-6 h-6" aria-hidden="true"><use href="#icon-google-g"/></svg>
                    </div>

                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-bold uppercase tracking-wider text-black dark:text-white">Google
                                    Reviews</span>
                                @if($gIsLive)
                                    <span
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white text-[10px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span> Live
                                    </span>
                                @endif
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="text-xl font-extrabold text-black dark:text-white leading-none">{{ $gRating }}</span>
                                <div class="flex items-center gap-0.5">
                                    @for($star = 1; $star <= 5; $star++)
                                        <svg class="w-4 h-4 text-[#FBBC05]" fill="currentColor"><use href="#icon-star"/></svg>
                                    @endfor
                                </div>
                            </div>
                        </div>

                        <span
                            class="hidden sm:inline-flex items-center gap-1.5 ml-2 px-3.5 py-2 rounded-xl bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white text-xs font-semibold group-hover:scale-105 transition-transform">

                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </span>
                    </a>

                    {{-- Slider Controls --}}
                    <div class="hidden md:flex items-center gap-2">
                        <button type="button" @click="slide(-1)" aria-label="Testimoni sebelumnya"
                            class="w-10 h-10 rounded-full bg-gray-100 dark:bg-[#0f0f0f] border border-gray-200 dark:border-[#9acb03]/20 text-black dark:text-white hover:bg-gradient-to-r hover:from-[#009b4b] hover:to-[#7de71e] hover:text-white flex items-center justify-center transition-all cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button type="button" @click="slide(1)" aria-label="Testimoni berikutnya"
                            class="w-10 h-10 rounded-full bg-gray-100 dark:bg-[#0f0f0f] border border-gray-200 dark:border-[#9acb03]/20 text-black dark:text-white hover:bg-gradient-to-r hover:from-[#009b4b] hover:to-[#7de71e] hover:text-white flex items-center justify-center transition-all cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Unified Swipeable Slider (All Reviews) --}}
            <div class="relative w-full overflow-hidden">
                <div x-ref="track"
                    class="flex gap-6 overflow-x-auto snap-x snap-mandatory pb-6 scroll-smooth cursor-grab active:cursor-grabbing"
                    style="scrollbar-width: none;">
                    @foreach($gReviews as $t)
                        <div class="hvm-review-card {{ $cardClass ?? 'bg-gradient-to-br from-gray-50 to-gray-100 dark:bg-none dark:bg-[#0f0f0f]' }}">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-4">
                                    <div class="flex gap-1">
                                        @for($star = 1; $star <= 5; $star++)
                                            <svg class="w-4 h-4 {{ $star <= ($t->rating ?? 5) ? 'text-[#FBBC05]' : 'text-gray-200 dark:text-gray-600' }}" fill="currentColor"><use href="#icon-star"/></svg>
                                        @endfor
                                    </div>
                                    <span class="hvm-review-badge">
                                        <svg class="w-3 h-3" aria-hidden="true"><use href="#icon-google-g"/></svg>
                                        Google
                                    </span>
                                </div>
                                <p class="text-black/85 dark:text-gray-300 font-light text-sm leading-relaxed mb-4">
                                    "{{ str_replace([' — ', '—', '&mdash;'], [' - ', '-', '-'], (string) $t->content) }}"</p>

                                @if(!empty($t->owner_reply))
                                    <div
                                        class="mb-5 pl-3 border-l-2 border-[#009b4b] dark:border-[#9acb03] text-xs text-black/75 dark:text-gray-400 font-light">
                                        <span class="font-semibold text-black dark:text-[#9acb03] block mb-0.5">Tanggapan
                                            Pemilik:</span>
                                        <span class="line-clamp-2">{{ $t->owner_reply }}</span>
                                    </div>
                                @endif
                            </div>

                            @php
                                $rawPhoto = trim((string) ($t->photo ?? ''));
                                $photoUrl = null;
                                if ($rawPhoto !== '') {
                                    if (str_starts_with($rawPhoto, 'http://') || str_starts_with($rawPhoto, 'https://')) {
                                        $photoUrl = $rawPhoto;
                                    } else {
                                        $cleanPhoto = ltrim($rawPhoto, '/');
                                        $photoExists = str_starts_with($cleanPhoto, 'images/')
                                            ? file_exists(public_path($cleanPhoto))
                                            : \Illuminate\Support\Facades\Storage::disk('public')->exists($cleanPhoto);
                                        if ($photoExists) {
                                            $photoUrl = get_image_url($cleanPhoto);
                                        }
                                    }
                                }
                                $profileTag = !empty($t->author_url) ? 'a' : 'div';
                            @endphp
                            <{{ $profileTag }} @if(!empty($t->author_url)) href="{{ $t->author_url }}" target="_blank"
                            rel="noopener" @endif
                                class="flex items-center gap-3 border-t border-gray-200 dark:border-[#9acb03]/10 pt-5 {{ !empty($t->author_url) ? 'group/author hover:opacity-85 transition-opacity' : '' }}">
                                @if($photoUrl)
                                    <img src="{{ $photoUrl }}" alt="{{ $t->name }}"
                                        class="w-10 h-10 rounded-full object-cover shrink-0 border-2 border-gray-300 dark:border-[#9acb03]/30"
                                        loading="lazy" referrerpolicy="no-referrer">
                                @else
                                    <div
                                        class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-sm shrink-0 bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
                                        {{ strtoupper(substr($t->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div
                                        class="font-semibold text-black dark:text-white text-sm truncate {{ !empty($t->author_url) ? 'group-hover/author:underline' : '' }}">
                                        {{ $t->name }}</div>
                                    <div class="text-black/70 dark:text-gray-400 text-xs font-light truncate">
                                        @if(!empty($t->author_meta))
                                            {{ $t->author_meta }}@if(!empty($t->relative_time)) &middot;
                                            {{ $t->relative_time }}@endif
                                        @else
                                            {{ $t->relative_time ?? $t->company }} @if(!empty($t->city)) &middot; {{ $t->city }}
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </{{ $profileTag }}>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif