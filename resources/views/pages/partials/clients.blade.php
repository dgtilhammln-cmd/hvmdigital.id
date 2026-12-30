{{-- Client Logos + Media Mentions - Minimalist Monochrome Auto-Scrolling Marquee --}}
@php
    $marqueeItems = [];

    $clientRows = \App\Models\Setting::where('key', 'like', 'client_%_logo')->get();
    $clientsSorted = [];
    foreach ($clientRows as $row) {
        if (!empty($row->value) && preg_match('/^client_(\d+)_logo$/', $row->key, $m)) {
            $slotNum = (int) $m[1];
            $clientsSorted[$slotNum] = [
                'logo' => $row->value,
                'alt'  => setting("client_{$slotNum}_alt", "Klien HVM Digital"),
                'link' => null,
            ];
        }
    }
    ksort($clientsSorted);
    foreach ($clientsSorted as $item) {
        $marqueeItems[] = $item;
    }

    $mentionRows = \App\Models\Setting::where('key', 'like', 'mention_%_logo')->get();
    $mentionsSorted = [];
    foreach ($mentionRows as $row) {
        if (!empty($row->value) && preg_match('/^mention_(\d+)_logo$/', $row->key, $m)) {
            $slotNum = (int) $m[1];
            $mentionsSorted[$slotNum] = [
                'logo' => $row->value,
                'alt'  => setting("mention_{$slotNum}_alt", "HVM Digital Diliput Media"),
                'link' => setting("mention_{$slotNum}_link", '') ?: null,
            ];
        }
    }
    ksort($mentionsSorted);
    foreach ($mentionsSorted as $item) {
        $marqueeItems[] = $item;
    }

    // Pastikan track cukup panjang agar loop selalu mulus di layar lebar
    $repeatSets = count($marqueeItems) > 0 && count($marqueeItems) < 6 ? 3 : 2;
@endphp

@if(count($marqueeItems) > 0)
    <section class="relative z-10 pt-5 sm:pt-7 pb-1" aria-label="Klien Terpercaya dan Liputan Media HVM Digital">
        <style>
            @keyframes hvm-logo-marquee {
                0%   { transform: translate3d(0, 0, 0); }
                100% { transform: translate3d(-50%, 0, 0); }
            }
            .hvm-marquee-mask {
                -webkit-mask-image: linear-gradient(to right, transparent 0%, black 10%, black 90%, transparent 100%);
                mask-image: linear-gradient(to right, transparent 0%, black 10%, black 90%, transparent 100%);
            }
            .hvm-marquee-track {
                display: flex;
                width: max-content;
                align-items: center;
                animation: hvm-logo-marquee 32s linear infinite;
                will-change: transform;
            }
            .hvm-marquee-wrap:hover .hvm-marquee-track {
                animation-play-state: paused;
            }
            @media (prefers-reduced-motion: reduce) {
                .hvm-marquee-track {
                    animation: none;
                    flex-wrap: wrap;
                    justify-content: center;
                    width: 100%;
                }
            }
        </style>

        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <p class="text-center text-[10px] sm:text-[11px] font-medium tracking-[0.22em] uppercase text-white/75 dark:text-white/45 mb-4 sm:mb-5">
                Dipercaya Klien &amp; Telah Diliput Media
            </p>

            <div class="hvm-marquee-wrap hvm-marquee-mask overflow-hidden w-full">
                <div class="hvm-marquee-track">
                    @for($half = 0; $half < 2; $half++)
                        <div class="flex items-center shrink-0 gap-10 sm:gap-14 md:gap-16 pr-10 sm:pr-14 md:pr-16" @if($half === 1) aria-hidden="true" @endif>
                            @for($r = 0; $r < $repeatSets - 1; $r++)
                                @foreach($marqueeItems as $item)
                                    @if($item['link'])
                                        <a href="{{ $item['link'] }}" target="_blank" rel="noopener noreferrer"
                                           class="flex items-center justify-center shrink-0 h-8 sm:h-10 opacity-80 hover:opacity-100 transition-opacity duration-300"
                                           title="{{ $item['alt'] }}" @if($half === 1) tabindex="-1" @endif>
                                            <img src="{{ get_image_url($item['logo']) }}" alt="{{ $half === 0 ? $item['alt'] : '' }}"
                                                 class="h-7 sm:h-9 w-auto max-w-[130px] sm:max-w-[155px] object-contain brightness-0 invert"
                                                 loading="lazy" width="140" height="36">
                                        </a>
                                    @else
                                        <div class="flex items-center justify-center shrink-0 h-8 sm:h-10 opacity-80 hover:opacity-100 transition-opacity duration-300">
                                            <img src="{{ get_image_url($item['logo']) }}" alt="{{ $half === 0 ? $item['alt'] : '' }}"
                                                 class="h-7 sm:h-9 w-auto max-w-[130px] sm:max-w-[155px] object-contain brightness-0 invert"
                                                 loading="lazy" width="140" height="36">
                                        </div>
                                    @endif
                                @endforeach
                            @endfor
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </section>
@endif
