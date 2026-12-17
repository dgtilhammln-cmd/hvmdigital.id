@php
    $processHeading = setting('home_process_heading', 'HVM Digital membantu Anda');
    $processDefaults = \App\Http\Controllers\Admin\PageManagementController::defaultHomeProcessItems();
    $processItems = [];
    foreach ($processDefaults as $idx => $def) {
        $imgPath = setting("home_process_{$idx}_image");
        $processItems[$idx] = [
            'title'   => setting("home_process_{$idx}_title", $def['title']),
            'caption' => setting("home_process_{$idx}_caption", $def['caption']),
            'image'   => $imgPath ? get_image_url($imgPath) : null,
        ];
    }
@endphp

<section class="py-16 sm:py-20 lg:py-24 bg-[#f4f6f7] dark:bg-[#0a1510] border-y border-gray-200/70 dark:border-white/5">
    <div class="container mx-auto px-4 lg:px-8 max-w-6xl" x-data="{ active: 1 }">

        {{-- Centered Section Heading --}}
        <h2 class="text-2xl sm:text-4xl lg:text-[42px] font-bold tracking-tight text-[#075749] dark:text-[#9acb03] text-center mb-10 sm:mb-14 leading-tight">
            {{ $processHeading }}
        </h2>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-12 xl:gap-14 items-center">

            {{-- Left Column: 4 Interactive Switcher Items (Clean Editorial Typography + Touch-Friendly Mobile Cards) --}}
            <div class="lg:col-span-5 flex flex-col space-y-2.5 sm:space-y-3 lg:space-y-5 xl:space-y-6">
                @foreach($processItems as $idx => $item)
                <button type="button"
                        @click="active = {{ $idx }}"
                        @mouseenter="active = {{ $idx }}"
                        :aria-pressed="(active === {{ $idx }}).toString()"
                        :class="active === {{ $idx }}
                            ? 'text-black dark:text-white font-semibold bg-white lg:bg-transparent dark:bg-[#11241a] lg:dark:bg-transparent border-[#009b4b]/30 dark:border-[#9acb03]/30 shadow-xs lg:shadow-none'
                            : 'text-black/40 dark:text-white/40 hover:text-black/75 dark:hover:text-white/75 font-normal bg-white/50 lg:bg-transparent dark:bg-white/[0.02] lg:dark:bg-transparent border-gray-200/70 lg:border-transparent dark:border-white/5 lg:dark:border-transparent'"
                        class="{{ $idx === 1 ? 'text-black dark:text-white font-semibold bg-white lg:bg-transparent dark:bg-[#11241a] lg:dark:bg-transparent border-[#009b4b]/30 dark:border-[#9acb03]/30 shadow-xs lg:shadow-none' : 'text-black/40 dark:text-white/40 font-normal bg-white/50 lg:bg-transparent dark:bg-white/[0.02] lg:dark:bg-transparent border-gray-200/70 lg:border-transparent dark:border-white/5 lg:dark:border-transparent' }} group w-full text-left flex items-start gap-3 px-4 py-3 lg:px-0 lg:py-0 rounded-xl lg:rounded-none border lg:border-0 transition-all duration-200 cursor-pointer">
                    <span class="mt-2 w-1.5 h-5 rounded-full shrink-0 transition-all duration-200 hidden lg:block"
                          :class="active === {{ $idx }} ? 'bg-gradient-to-b from-[#009b4b] to-[#7de71e] dark:from-[#9acb03] dark:to-[#b8e832] opacity-100 scale-y-100' : 'opacity-0 scale-y-50'"></span>
                    <span class="lg:hidden mt-0.5 w-6 h-6 rounded-full text-[11px] font-bold flex items-center justify-center shrink-0 transition-colors"
                          :class="active === {{ $idx }} ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:from-[#075749] dark:to-[#9acb03]' : 'bg-gray-200/80 dark:bg-white/10 text-black/60 dark:text-white/50'">
                        {{ $idx }}
                    </span>
                    <span class="text-sm sm:text-base lg:text-[21px] leading-snug">
                        {{ $item['title'] }}
                    </span>
                </button>
                @endforeach
            </div>

            {{-- Right Column: Interactive Photo Showcase & Caption --}}
            <div class="lg:col-span-7">
                <div class="relative w-full aspect-[16/10] flex items-center justify-center">
                    @foreach($processItems as $idx => $item)
                    <div x-cloak
                         x-show="active === {{ $idx }}"
                         @if($idx !== 1) style="display: none;" @endif
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 scale-[0.98]"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="w-full h-full flex items-center justify-center">
                        @if($item['image'])
                            <img src="{{ $item['image'] }}"
                                 alt="{{ $item['title'] }}"
                                 loading="{{ $idx === 1 ? 'eager' : 'lazy' }}"
                                 decoding="async"
                                 class="w-full h-full object-contain rounded-2xl">
                        @else
                            {{-- Clean built-in HVM Digital thematic fallback UI per step when photo not yet uploaded --}}
                            <div class="w-full h-full rounded-2xl bg-gradient-to-br from-white to-[#edf2f0] dark:from-[#08160f] dark:to-[#0f2419] border border-gray-200/80 dark:border-[#9acb03]/15 shadow-[0_14px_40px_rgba(0,0,0,0.06)] dark:shadow-[0_18px_50px_rgba(0,0,0,0.45)] p-5 sm:p-8 flex flex-col justify-between">
                                <div class="flex items-center justify-between">
                                    <span class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-[#009b4b] dark:text-[#9acb03]">
                                        <span class="w-2 h-2 rounded-full bg-[#009b4b] dark:bg-[#9acb03]"></span>
                                        Tahap 0{{ $idx }}
                                    </span>
                                    <span class="text-[11px] font-medium text-black/45 dark:text-white/40">HVM Digital Standard</span>
                                </div>
                                <div class="my-auto py-4 grid grid-cols-3 gap-3 items-center">
                                    <div class="col-span-2 space-y-2.5">
                                        <div class="h-3 w-3/4 rounded-full bg-[#075749]/15 dark:bg-[#9acb03]/25"></div>
                                        <div class="h-2.5 w-full rounded-full bg-black/10 dark:bg-white/10"></div>
                                        <div class="h-2.5 w-5/6 rounded-full bg-black/10 dark:bg-white/10"></div>
                                        <div class="pt-2 flex gap-2">
                                            <span class="px-3 py-1 rounded-full text-[11px] font-semibold text-white bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">Custom Built</span>
                                            <span class="px-3 py-1 rounded-full text-[11px] font-medium bg-white dark:bg-white/5 text-black/70 dark:text-white/70 border border-gray-200 dark:border-white/10">WebP Ready</span>
                                        </div>
                                    </div>
                                    <div class="col-span-1 aspect-square rounded-2xl bg-gradient-to-br from-[#009b4b]/10 to-[#7de71e]/20 dark:from-[#075749]/40 dark:to-[#9acb03]/20 border border-[#009b4b]/20 dark:border-[#9acb03]/25 flex items-center justify-center">
                                        <svg class="w-10 h-10 text-[#009b4b] dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            @if($idx === 1)
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                            @elseif($idx === 2)
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                                            @elseif($idx === 3)
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                            @else
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                                            @endif
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-xs font-medium text-black/60 dark:text-white/55">
                                    Upload gambar asli Poin #{{ $idx }} melalui Admin &rsaquo; Page Management &rsaquo; Home (otomatis WebP).
                                </p>
                            </div>
                        @endif
                    </div>
                    @endforeach
                </div>

                {{-- Caption Directly Below Image --}}
                <div class="mt-4 sm:mt-5 min-h-[3rem]">
                    @foreach($processItems as $idx => $item)
                    <p x-cloak
                       x-show="active === {{ $idx }}"
                       @if($idx !== 1) style="display: none;" @endif
                       class="text-sm sm:text-[15px] text-black/70 dark:text-white/65 font-light leading-relaxed max-w-2xl">
                        {{ $item['caption'] }}
                    </p>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>
