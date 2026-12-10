@if($testimonials->count())
@php
    $gRating  = number_format((float) config('hvm.rating_value', 4.9), 1);
    $gCount   = (int) config('hvm.review_count', 127);
    $gMapsUrl = setting('google_maps_url', 'https://maps.app.goo.gl/Go9K4eZvAqbxz3iS6');
@endphp
<section class="py-20 bg-gradient-to-b from-gray-50 to-white dark:bg-none dark:bg-[#061009]">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="flex flex-col md:flex-row items-center justify-between mb-12 gap-6">
            <div class="text-center md:text-left">
                <h2 class="text-3xl font-bold text-black dark:text-white mb-2">Testimoni Klien</h2>
                <p class="text-black/75 dark:text-gray-400 text-sm font-light">Dipercaya oleh ratusan bisnis di seluruh Indonesia</p>
            </div>
            <a href="{{ $gMapsUrl }}" target="_blank" rel="noopener"
               class="group flex items-center gap-3.5 bg-gradient-to-r from-gray-100 via-gray-50 to-white dark:bg-none dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/20 rounded-2xl px-4 py-3 shadow-sm hover:shadow-lg transition-all">
                <div class="w-9 h-9 rounded-lg bg-white dark:bg-white/10 border border-gray-200 dark:border-white/10 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                        <path fill="#34A853" d="M12 24c3.3 0 6.08-1.09 8.1-2.96l-3.88-3.05c-1.1.74-2.51 1.18-4.22 1.18-3.25 0-6-2.19-6.98-5.14H1.01v3.14C3.05 21.22 7.21 24 12 24Z"/>
                        <path fill="#FBBC05" d="M5.02 14.03c-.25-.74-.39-1.54-.39-2.36 0-.82.14-1.62.39-2.36V6.17H1.01A11.98 11.98 0 0 0 0 11.67c0 1.94.46 3.77 1.01 5.5l4.01-3.14Z"/>
                        <path fill="#EA4335" d="M12 4.86c1.8 0 3.41.62 4.68 1.83l3.51-3.51C18.07 1.19 15.3 0 12 0 7.21 0 3.05 2.78 1.01 6.83l4.01 3.14C6 7.05 8.75 4.86 12 4.86Z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-black dark:text-white">Google Reviews</div>
                    <div class="flex items-center gap-1.5">
                        <span class="font-bold text-black dark:text-white text-sm">{{ $gRating }}</span>
                        <div class="flex gap-0.5">
                            @for($s = 1; $s <= 5; $s++)
                            <svg class="w-3.5 h-3.5 text-[#FBBC05]" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <span class="text-xs text-black/70 dark:text-gray-400">({{ number_format($gCount) }})</span>
                    </div>
                </div>
            </a>
        </div>
        
        {{-- Unified Swipeable Slider (1 Row for Desktop & Mobile) --}}
        <div class="relative w-full overflow-hidden">
            <div class="flex gap-6 overflow-x-auto snap-x snap-mandatory pb-6 scroll-smooth cursor-grab active:cursor-grabbing" style="scrollbar-width: none;">
                @foreach($testimonials as $t)
                <div class="shrink-0 w-[85vw] md:w-[calc(33.333%-1rem)] lg:w-[calc(33.333%-1rem)] snap-center bg-white dark:bg-[#0d1f15] rounded-2xl p-7 border border-gray-200 dark:border-[#9acb03]/10 hover:border-gray-300 dark:hover:border-[#9acb03]/30 hover:shadow-xl transition-all duration-300">
                    <div class="flex gap-1 mb-4">
                        @for($star = 1; $star <= 5; $star++)
                        <svg class="w-4 h-4 {{ $star <= $t->rating ? 'text-yellow-400' : 'text-gray-200 dark:text-gray-700' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-black/80 dark:text-gray-300 font-light text-sm leading-relaxed mb-6">"{{ $t->content }}"</p>
                    <div class="flex items-center gap-3 border-t border-gray-200 dark:border-[#9acb03]/10 pt-5">
                        @if($t->photo)
                            <img src="{{ get_image_url($t->photo) }}" alt="{{ $t->name }}" class="w-10 h-10 rounded-full object-cover shrink-0 border-2 border-gray-200 dark:border-[#9acb03]/30">
                        @else
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-sm shrink-0" style="background: linear-gradient(135deg, #009b4b, #7de71e);">
                                {{ strtoupper(substr($t->name, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <div class="font-semibold text-black dark:text-white text-sm">{{ $t->name }}</div>
                            <div class="text-black/60 dark:text-gray-400 text-xs font-light">{{ $t->company }} @if($t->city) &middot; {{ $t->city }} @endif</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
