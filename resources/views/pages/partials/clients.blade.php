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
                    @php
                        $clientCount = count($clientLogos);
                        $mobileClientGrid = match (true) {
                            $clientCount <= 2 => 'grid-cols-2',
                            $clientCount <= 4 => 'grid-cols-2 sm:grid-cols-4',
                            $clientCount <= 6 => 'grid-cols-3',
                            $clientCount <= 8 => 'grid-cols-4',
                            default           => 'grid-cols-5',
                        };
                    @endphp
                    <div
                        class="h-full flex flex-col justify-between rounded-[2rem] md:rounded-[3rem] px-4 py-4 sm:px-6 sm:py-5 md:px-10 md:py-7 bg-gradient-to-br from-white via-gray-50 to-gray-100 dark:bg-none dark:bg-[#0f0f0f] border border-white/80 dark:border-white/10 shadow-[0_14px_35px_rgba(0,0,0,0.12)] dark:shadow-[0_14px_38px_rgba(7,87,73,0.18)]">
                        <div class="text-center pb-2.5 mb-3 sm:pb-3.5 sm:mb-4 border-b border-gray-200/80 dark:border-white/10">
                            <span
                                class="inline-block text-[11px] font-bold tracking-widest uppercase text-black dark:text-[#9acb03]">
                                Dipercayai Oleh
                            </span>
                        </div>

                        <div class="flex-1 flex items-center justify-center">
                            <div class="grid {{ $mobileClientGrid }} gap-2 sm:flex sm:flex-wrap sm:items-center sm:justify-center sm:gap-x-7 sm:gap-y-4 w-full place-items-center">
                                @foreach($clientLogos as $c)
                                    <div
                                        class="flex items-center justify-center h-9 sm:h-11 w-full sm:w-auto px-0.5 sm:px-2 opacity-100 hover:scale-105 transition-transform duration-300">
                                        <img src="{{ get_image_url($c['logo']) }}" alt="{{ $c['alt'] }}"
                                             class="max-h-8 sm:max-h-10 sm:h-10 w-auto max-w-full sm:max-w-[130px] object-contain"
                                             loading="lazy" width="130" height="40">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- KANAN: DILIPUT & DIAKUI OLEH --}}
                @if($hasMentions)
                    <div
                        class="h-full flex flex-col justify-between rounded-[2rem] md:rounded-[3rem] px-6 py-5 md:px-10 md:py-7 bg-gradient-to-br from-white via-gray-50 to-gray-100 dark:bg-none dark:bg-[#0f0f0f] border border-white/80 dark:border-white/10 shadow-[0_14px_35px_rgba(0,0,0,0.12)] dark:shadow-[0_14px_38px_rgba(7,87,73,0.18)]">
                        <div class="text-center pb-3.5 mb-4 border-b border-gray-200/80 dark:border-white/10">
                            <span
                                class="inline-block text-[11px] font-bold tracking-widest uppercase text-black dark:text-[#9acb03]">
                                Telah Diliput
                            </span>
                        </div>

                        <div class="flex-1 flex items-center justify-center">
                            <div class="flex flex-wrap items-center justify-center gap-x-8 gap-y-5 w-full">
                                @foreach($mentions as $mention)
                                    <a href="{{ $mention['link'] }}" target="{{ $mention['link'] !== '#' ? '_blank' : '_self' }}"
                                        rel="{{ $mention['link'] !== '#' ? 'noopener noreferrer' : '' }}"
                                        class="flex items-center justify-center h-16 sm:h-20 px-3 opacity-95 hover:opacity-100 hover:scale-105 transition-all duration-300"
                                        title="{{ $mention['alt'] }}">
                                        <img src="{{ get_image_url($mention['logo']) }}" alt="{{ $mention['alt'] }}"
                                            class="h-14 sm:h-16 md:h-20 w-auto max-w-[190px] sm:max-w-[230px] object-contain" loading="lazy" width="220"
                                            height="80">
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