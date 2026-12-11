{{-- Client Logos (Left) + Diliput Media (Right) - Pill Cards inside Unified Green Showcase --}}
@php
    // Load semua logo klien secara dinamis tanpa batas (urut nomor slot)
    $clientLogos = [];
    $clientRows = \App\Models\Setting::where('key', 'like', 'client_%_logo')->get();
    foreach ($clientRows as $row) {
        if (!empty($row->value) && preg_match('/^client_(\d+)_logo$/', $row->key, $m)) {
            $slotNum = (int) $m[1];
            $clientLogos[$slotNum] = [
                'logo' => $row->value,
                'alt' => setting("client_{$slotNum}_alt", "Klien HVM Digital"),
            ];
        }
    }
    ksort($clientLogos);
    $clientLogos = array_values($clientLogos);

    // Load semua logo media liputan secara dinamis (urut nomor slot)
    $mentions = [];
    $mentionRows = \App\Models\Setting::where('key', 'like', 'mention_%_logo')->get();
    foreach ($mentionRows as $row) {
        if (!empty($row->value) && preg_match('/^mention_(\d+)_logo$/', $row->key, $m)) {
            $slotNum = (int) $m[1];
            $mentions[$slotNum] = [
                'logo' => $row->value,
                'alt' => setting("mention_{$slotNum}_alt", "HVM Digital Diliput Media"),
                'link' => setting("mention_{$slotNum}_link", '#') ?: '#',
            ];
        }
    }
    ksort($mentions);
    $mentions = array_values($mentions);

    $hasClients = count($clientLogos) > 0;
    $hasMentions = count($mentions) > 0;
@endphp

@if($hasClients || $hasMentions)
    <section class="relative z-10" aria-label="Klien Terpercaya dan Liputan Media HVM Digital">
        <div class="max-w-7xl mx-auto px-3 sm:px-6">
            <div
                class="{{ ($hasClients && $hasMentions) ? 'grid grid-cols-1 lg:grid-cols-2 gap-5 md:gap-6 items-stretch' : 'max-w-4xl mx-auto' }}">

                {{-- KIRI: KLIEN TERPERCAYA --}}
                @if($hasClients)
                    <div
                        class="h-full flex flex-col justify-between rounded-[2rem] md:rounded-[3rem] px-6 py-5 md:px-10 md:py-7 bg-gradient-to-br from-white via-gray-50 to-gray-100 dark:bg-none dark:bg-[#0c2416] border border-white/80 dark:border-white/10 shadow-[0_14px_35px_rgba(0,0,0,0.12)] dark:shadow-[0_14px_35px_rgba(0,0,0,0.45)]">
                        <div class="text-center pb-3.5 mb-4 border-b border-gray-200/80 dark:border-white/10">
                            <span
                                class="inline-block text-[11px] font-bold tracking-widest uppercase text-black dark:text-[#9acb03]">
                                Dipercayai Oleh
                            </span>
                        </div>

                        <div class="flex-1 flex items-center justify-center">
                            <div class="flex flex-wrap items-center justify-center gap-x-7 gap-y-4 w-full">
                                @foreach($clientLogos as $c)
                                    <div
                                        class="flex items-center justify-center h-10 px-2 opacity-80 hover:opacity-100 transition-all duration-300">
                                        <img src="{{ get_image_url($c['logo']) }}" alt="{{ $c['alt'] }}"
                                            class="h-8 sm:h-9 w-auto max-w-[125px] object-contain filter grayscale hover:grayscale-0 transition-all duration-300"
                                            loading="lazy" width="125" height="36">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- KANAN: DILIPUT & DIAKUI OLEH --}}
                @if($hasMentions)
                    <div
                        class="h-full flex flex-col justify-between rounded-[2rem] md:rounded-[3rem] px-6 py-5 md:px-10 md:py-7 bg-gradient-to-br from-white via-gray-50 to-gray-100 dark:bg-none dark:bg-[#0c2416] border border-white/80 dark:border-white/10 shadow-[0_14px_35px_rgba(0,0,0,0.12)] dark:shadow-[0_14px_35px_rgba(0,0,0,0.45)]">
                        <div class="text-center pb-3.5 mb-4 border-b border-gray-200/80 dark:border-white/10">
                            <span
                                class="inline-block text-[11px] font-bold tracking-widest uppercase text-black dark:text-[#9acb03]">
                                Diliput &amp; Oleh
                            </span>
                        </div>

                        <div class="flex-1 flex items-center justify-center">
                            <div class="flex flex-wrap items-center justify-center gap-x-7 gap-y-4 w-full">
                                @foreach($mentions as $mention)
                                    <a href="{{ $mention['link'] }}" target="{{ $mention['link'] !== '#' ? '_blank' : '_self' }}"
                                        rel="{{ $mention['link'] !== '#' ? 'noopener noreferrer' : '' }}"
                                        class="flex items-center justify-center h-10 px-2 opacity-85 hover:opacity-100 hover:scale-105 transition-all duration-300"
                                        title="{{ $mention['alt'] }}">
                                        <img src="{{ get_image_url($mention['logo']) }}" alt="{{ $mention['alt'] }}"
                                            class="h-8 sm:h-9 w-auto max-w-[125px] object-contain" loading="lazy" width="125"
                                            height="36">
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </section>
@endif