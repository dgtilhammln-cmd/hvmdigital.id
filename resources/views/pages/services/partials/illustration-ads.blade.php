{{-- Digital Ads Performance Widget - High-craft Animated Card matching Brand Dark Emerald + Lime --}}
@php
    $isGoogleAds = isset($service) && $service->slug === 'jasa-google-ads';
    $widgetTitle = $isGoogleAds ? 'Google Ads Performance' : 'Ads Performance';
    $widgetRoas  = $isGoogleAds ? 'ROAS 4.8x' : 'ROAS 4.2x';
    $channelTags = $isGoogleAds
        ? ['Search Ads', 'Display & Shopping', 'YouTube & PMax']
        : ['Google Ads', 'Meta Ads', 'YouTube Ads'];
@endphp

<style>
@keyframes hvmAdsFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-8px); }
}
@keyframes hvmAdsBadgeFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-4px); }
}
@keyframes hvmAdsBarRise {
    0% { transform: scaleY(0.08); opacity: 0.35; }
    100% { transform: scaleY(1); opacity: 1; }
}
@keyframes hvmAdsBarBreathe {
    0%, 100% { filter: brightness(1); }
    50% { filter: brightness(1.18); }
}
@keyframes hvmAdsLineDraw {
    0% { stroke-dashoffset: 320; }
    100% { stroke-dashoffset: 0; }
}
@keyframes hvmAdsPeakGlow {
    0%, 100% { r: 4.5; opacity: 1; }
    50% { r: 6.5; opacity: 0.75; }
}
.hvm-ads-stage { animation: hvmAdsFloat 5.5s ease-in-out infinite; }
.hvm-ads-badge { animation: hvmAdsBadgeFloat 4.2s 0.4s ease-in-out infinite; }
.hvm-bar { transform-origin: bottom; animation: hvmAdsBarRise 1.1s cubic-bezier(.22,1,.36,1) both, hvmAdsBarBreathe 3.6s ease-in-out infinite; }
.hvm-bar-1 { animation-delay: .05s, .6s; }
.hvm-bar-2 { animation-delay: .15s, 1.1s; }
.hvm-bar-3 { animation-delay: .25s, 1.6s; }
.hvm-bar-4 { animation-delay: .35s, 2.1s; }
.hvm-bar-5 { animation-delay: .45s, 2.6s; }
.hvm-trend-line { stroke-dasharray: 320; stroke-dashoffset: 320; animation: hvmAdsLineDraw 1.8s 0.4s cubic-bezier(.22,1,.36,1) forwards; }
.hvm-peak-dot { animation: hvmAdsPeakGlow 2.2s ease-in-out infinite; }
</style>

<div class="hvm-ads-stage relative w-full select-none">
    {{-- Soft emerald ambient glow behind card --}}
    <div class="absolute -inset-4 rounded-3xl bg-gradient-to-br from-[#009b4b]/20 via-[#7de71e]/15 to-transparent dark:from-[#9acb03]/20 dark:via-[#075749]/25 blur-2xl pointer-events-none"></div>

    {{-- Main Dashboard Card --}}
    <div class="relative rounded-2xl bg-[#0b1e14] border border-[#009b4b]/40 dark:border-[#9acb03]/35 shadow-[0_24px_55px_-12px_rgba(0,105,50,0.38)] dark:shadow-[0_24px_55px_-12px_rgba(0,0,0,0.75)] overflow-hidden">
        {{-- Card Header Bar --}}
        <div class="bg-[#053d33] px-4 py-3 flex items-center justify-between border-b border-[#9acb03]/15">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-[#9acb03] shadow-[0_0_8px_#9acb03]"></span>
                <span class="text-xs font-bold tracking-wide text-[#9acb03]">{{ $widgetTitle }}</span>
            </div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#9acb03]/15 border border-[#9acb03]/35">
                <span class="w-1.5 h-1.5 rounded-full bg-[#7de71e] animate-ping"></span>
                <span class="text-[10px] font-extrabold text-[#b8e832] tracking-wide">{{ $widgetRoas }}</span>
            </div>
        </div>

        {{-- Body --}}
        <div class="p-4 space-y-3.5">
            @if($isGoogleAds)
            {{-- Live Google Search Ad Position Mini Preview --}}
            <div class="rounded-xl bg-[#07160f] border border-[#9acb03]/20 px-3 py-2.5 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5 mb-1">
                        <span class="px-1.5 py-0.5 rounded bg-[#fbbf24] text-[#053d33] text-[9px] font-extrabold uppercase tracking-wider leading-none">Iklan</span>
                        <span class="text-[10px] font-semibold text-white/90 truncate">Posisi #1 Google Search</span>
                    </div>
                    <p class="text-[10px] text-white/55 truncate">Calon pembeli siap transaksi menemukan bisnis Anda</p>
                </div>
                <span class="shrink-0 px-2 py-1 rounded-lg bg-[#053d33] border border-[#9acb03]/30 text-[10px] font-bold text-[#9acb03]">CTR 6.8%</span>
            </div>
            @endif

            {{-- 3 KPI Cards --}}
            <div class="grid grid-cols-3 gap-2.5">
                <div class="rounded-xl bg-[#053d33]/90 border border-white/5 px-2.5 py-2.5 text-center">
                    <div class="text-[10px] font-medium text-[#9acb03]/90 mb-0.5">Impresi</div>
                    <div class="text-base lg:text-lg font-extrabold text-white tracking-tight">128K+</div>
                </div>
                <div class="rounded-xl bg-[#053d33]/90 border border-white/5 px-2.5 py-2.5 text-center">
                    <div class="text-[10px] font-medium text-[#9acb03]/90 mb-0.5">Klik Target</div>
                    <div class="text-base lg:text-lg font-extrabold text-white tracking-tight">4.7K</div>
                </div>
                <div class="rounded-xl bg-[#053d33]/90 border border-[#9acb03]/25 px-2.5 py-2.5 text-center">
                    <div class="text-[10px] font-medium text-[#9acb03]/90 mb-0.5">Konversi</div>
                    <div class="text-base lg:text-lg font-extrabold text-[#b8e832] tracking-tight">312</div>
                </div>
            </div>

            {{-- Bar Chart & Trend Line Stage --}}
            <div class="rounded-xl bg-[#07160f] border border-white/5 px-3 pt-3 pb-2">
                <svg viewBox="0 0 280 112" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto overflow-visible">
                    {{-- Horizontal Grid Lines --}}
                    <line x1="6" y1="22" x2="274" y2="22" stroke="#9acb03" stroke-opacity=".08" stroke-dasharray="3 3"/>
                    <line x1="6" y1="54" x2="274" y2="54" stroke="#9acb03" stroke-opacity=".08" stroke-dasharray="3 3"/>
                    <line x1="6" y1="88" x2="274" y2="88" stroke="#9acb03" stroke-opacity=".18"/>

                    {{-- Gradient for rising bars --}}
                    <defs>
                        <linearGradient id="hvmAdsBarGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#b8e832"/>
                            <stop offset="100%" stop-color="#009b4b"/>
                        </linearGradient>
                    </defs>

                    {{-- 5 Animated Bars --}}
                    <rect x="20"  y="52" width="30" height="36" rx="5" fill="#075749" opacity=".7" class="hvm-bar hvm-bar-1"/>
                    <rect x="72"  y="41" width="30" height="47" rx="5" fill="#0b7a52" opacity=".85" class="hvm-bar hvm-bar-2"/>
                    <rect x="124" y="29" width="30" height="59" rx="5" fill="#7de71e" opacity=".85" class="hvm-bar hvm-bar-3"/>
                    <rect x="176" y="34" width="30" height="54" rx="5" fill="#9acb03" opacity=".92" class="hvm-bar hvm-bar-4"/>
                    <rect x="228" y="12" width="30" height="76" rx="5" fill="url(#hvmAdsBarGrad)" class="hvm-bar hvm-bar-5"/>

                    {{-- Smooth Conversion Trend Polyline --}}
                    <polyline points="35,64 87,50 139,35 191,42 243,16"
                              stroke="#d9ff66" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                              fill="none" class="hvm-trend-line"/>
                    <circle cx="35"  cy="64" r="2.8" fill="#d9ff66"/>
                    <circle cx="87"  cy="50" r="2.8" fill="#d9ff66"/>
                    <circle cx="139" cy="35" r="2.8" fill="#d9ff66"/>
                    <circle cx="191" cy="42" r="2.8" fill="#d9ff66"/>
                    <circle cx="243" cy="16" r="8" fill="#9acb03" opacity=".25"/>
                    <circle cx="243" cy="16" r="4.5" fill="#d9ff66" class="hvm-peak-dot"/>

                    {{-- Month Labels --}}
                    <text x="35"  y="104" font-size="9" fill="#ffffff" fill-opacity=".45" text-anchor="middle" font-family="Montserrat, sans-serif">Jan</text>
                    <text x="87"  y="104" font-size="9" fill="#ffffff" fill-opacity=".45" text-anchor="middle" font-family="Montserrat, sans-serif">Feb</text>
                    <text x="139" y="104" font-size="9" fill="#ffffff" fill-opacity=".45" text-anchor="middle" font-family="Montserrat, sans-serif">Mar</text>
                    <text x="191" y="104" font-size="9" fill="#ffffff" fill-opacity=".45" text-anchor="middle" font-family="Montserrat, sans-serif">Apr</text>
                    <text x="243" y="104" font-size="9" fill="#9acb03" font-weight="700" text-anchor="middle" font-family="Montserrat, sans-serif">Mei</text>
                </svg>
            </div>
        </div>
    </div>

    {{-- Floating Return On Ad Spend Card (Cleanly separated below dashboard, no overlap) --}}
    <div class="hvm-ads-badge mt-3.5 mx-auto max-w-[92%] rounded-xl bg-[#053d33] border border-[#9acb03]/70 px-4 py-2.5 shadow-lg flex items-center justify-between gap-3">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-wider text-[#9acb03]">Dampak Profit Nyata</p>
            <p class="text-sm lg:text-base font-black text-white leading-tight">
                {{ $isGoogleAds ? '4.8x ROAS & Leads Naik 240%' : '4.2x Return on Ad Spend' }}
            </p>
        </div>
        <span class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#9acb03] text-[#053d33] text-[11px] font-extrabold">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            Terukur
        </span>
    </div>

    {{-- Clean Channel Strip (Readable on both Light & Dark hero backgrounds) --}}
    <div class="mt-3 flex flex-wrap items-center justify-center gap-2">
        @foreach($channelTags as $tag)
        <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-white/85 dark:bg-[#0d1f15] text-black/75 dark:text-[#9acb03] border border-gray-200 dark:border-[#9acb03]/25 shadow-2xs">
            {{ $tag }}
        </span>
        @endforeach
    </div>
</div>
