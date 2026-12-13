@extends('layouts.admin')
@section('title', 'Analytics')
@section('page-title', 'Dashboard Analytics')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@section('content')

{{-- Top Bar: Filter --}}
<div class="flex justify-between items-center mb-6 bg-[#0d1f15] border border-white/5 rounded-2xl p-4">
    <div>
        <h2 class="text-white font-medium">Performa Situs</h2>
        <p class="text-white/40 text-xs font-light">Ringkasan lalu lintas dan interaksi</p>
    </div>
    <div>
        <form method="GET" action="{{ route('admin.analytics.index') }}" class="flex items-center gap-2">
            <label class="text-white/50 text-xs font-light">Periode:</label>
            <select name="period" onchange="this.form.submit()" class="bg-[#0a1f12] border border-white/10 text-white font-light text-sm px-4 py-2 rounded-xl focus:outline-none focus:border-[#9acb03]/50 transition-all">
                <option value="today" {{ $period == 'today' ? 'selected' : '' }}>Hari Ini</option>
                <option value="7_days" {{ $period == '7_days' ? 'selected' : '' }}>7 Hari Terakhir</option>
                <option value="30_days" {{ $period == '30_days' ? 'selected' : '' }}>30 Hari Terakhir</option>
                <option value="this_year" {{ $period == 'this_year' ? 'selected' : '' }}>Tahun Ini</option>
                <option value="all_time" {{ $period == 'all_time' ? 'selected' : '' }}>Semua Waktu</option>
            </select>
        </form>
    </div>
</div>

{{-- KPI Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-5 mb-6">
    {{-- Total Visitors --}}
    <div class="bg-[#0d1f15] border border-white/5 rounded-2xl p-5 hover:border-[#9acb03]/30 transition-all relative overflow-hidden">
        <div class="absolute -top-6 -right-6 w-24 h-24 bg-blue-500/10 rounded-full blur-xl pointer-events-none"></div>
        <div class="flex items-start justify-between mb-4 relative z-10">
            <span class="p-2 bg-blue-500/10 rounded-xl text-blue-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </span>
        </div>
        <div class="text-3xl font-bold text-white mb-1 relative z-10">{{ number_format($totalVisitors) }}</div>
        <div class="text-white/40 text-xs font-light relative z-10">Total Kunjungan</div>
    </div>

    {{-- Unique Visitors --}}
    <div class="bg-[#0d1f15] border border-white/5 rounded-2xl p-5 hover:border-[#9acb03]/30 transition-all relative overflow-hidden">
        <div class="absolute -top-6 -right-6 w-24 h-24 bg-purple-500/10 rounded-full blur-xl pointer-events-none"></div>
        <div class="flex items-start justify-between mb-4 relative z-10">
            <span class="p-2 bg-purple-500/10 rounded-xl text-purple-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </span>
        </div>
        <div class="text-3xl font-bold text-white mb-1 relative z-10">{{ number_format($uniqueVisitors) }}</div>
        <div class="text-white/40 text-xs font-light relative z-10">Pengunjung Unik (IP)</div>
    </div>

    {{-- AI Search Visitors --}}
    <div class="bg-[#0d1f15] border border-cyan-400/20 rounded-2xl p-5 hover:border-cyan-400/45 transition-all relative overflow-hidden col-span-2 lg:col-span-1">
        <div class="absolute -top-6 -right-6 w-24 h-24 bg-cyan-400/15 rounded-full blur-xl pointer-events-none"></div>
        <div class="flex items-start justify-between mb-4 relative z-10">
            <span class="p-2 bg-cyan-400/15 rounded-xl text-cyan-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
            </span>
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-cyan-400/15 text-cyan-300">{{ $aiSharePercent }}%</span>
        </div>
        <div class="text-3xl font-bold text-cyan-300 mb-1 relative z-10">{{ number_format($aiTotalVisits) }}</div>
        <div class="text-white/50 text-xs font-light relative z-10">Kunjungan AI Search ({{ number_format($aiUniqueVisitors) }} unik)</div>
    </div>

    {{-- WA Clicks --}}
    <div class="bg-[#0d1f15] border border-white/5 rounded-2xl p-5 hover:border-[#9acb03]/30 transition-all relative overflow-hidden">
        <div class="absolute -top-6 -right-6 w-24 h-24 bg-[#9acb03]/10 rounded-full blur-xl pointer-events-none"></div>
        <div class="flex items-start justify-between mb-4 relative z-10">
            <span class="p-2 bg-[#9acb03]/10 rounded-xl text-[#9acb03]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            </span>
        </div>
        <div class="text-3xl font-bold text-[#9acb03] mb-1 relative z-10">{{ number_format($totalWaClicks) }}</div>
        <div class="text-white/40 text-xs font-light relative z-10">Total Klik WA</div>
    </div>

    {{-- Conversion Rate --}}
    <div class="bg-[#0d1f15] border border-white/5 rounded-2xl p-5 hover:border-[#9acb03]/30 transition-all relative overflow-hidden">
        <div class="absolute -top-6 -right-6 w-24 h-24 bg-orange-500/10 rounded-full blur-xl pointer-events-none"></div>
        <div class="flex items-start justify-between mb-4 relative z-10">
            <span class="p-2 bg-orange-500/10 rounded-xl text-orange-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </span>
        </div>
        <div class="text-3xl font-bold text-orange-400 mb-1 relative z-10">{{ $conversionRate }}%</div>
        <div class="text-white/40 text-xs font-light relative z-10">Conversion Rate (Klik WA)</div>
    </div>
</div>

{{-- Chart Section --}}
<div class="bg-[#0d1f15] border border-white/5 rounded-2xl p-6 mb-6">
    <div class="mb-4">
        <h3 class="text-white font-medium">Tren Interaksi</h3>
        <p class="text-white/40 text-xs font-light">Perbandingan Kunjungan vs Klik WA berdasarkan periode waktu.</p>
    </div>
    <div class="relative h-80 w-full">
        <canvas id="analyticsChart"></canvas>
    </div>
</div>

{{-- AI Search & Channel Attribution Section --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    {{-- AI Platform Breakdown (ChatGPT, Perplexity, Claude, Gemini, dll) --}}
    <div class="bg-[#0d1f15] border border-cyan-400/15 rounded-2xl p-6">
        <div class="flex items-center justify-between gap-3 mb-4">
            <div>
                <h3 class="text-white font-medium flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
                    Nominal Kunjungan AI Search
                </h3>
                <p class="text-white/40 text-xs font-light mt-0.5">Deteksi via UTM (`utm_source`, `ref`) &amp; HTTP Referer platform AI.</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-cyan-400/15 text-cyan-300">
                {{ number_format($aiTotalVisits) }} kunjungan
            </span>
        </div>

        @if($aiPlatformStats->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-white/5 text-white/40 text-[10px] uppercase tracking-wider">
                        <th class="py-3 font-medium">Platform AI</th>
                        <th class="py-3 font-medium text-center">Nominal</th>
                        <th class="py-3 font-medium text-center">Unik</th>
                        <th class="py-3 font-medium text-right">Kunjungan Terakhir</th>
                    </tr>
                </thead>
                <tbody class="text-sm font-light">
                    @foreach($aiPlatformStats as $row)
                    <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                        <td class="py-3 pr-3">
                            <span class="inline-flex items-center gap-2 font-medium text-cyan-300">
                                {{ $row['platform'] }}
                            </span>
                            <span class="text-[11px] text-white/35 ml-1">({{ $row['share'] }}%)</span>
                        </td>
                        <td class="py-3 text-center font-semibold text-white">{{ number_format($row['visits']) }}</td>
                        <td class="py-3 text-center text-white/70">{{ number_format($row['unique_visitors']) }}</td>
                        <td class="py-3 text-right text-xs text-white/50 whitespace-nowrap">
                            {{ $row['last_visit_at'] ? \Carbon\Carbon::parse($row['last_visit_at'])->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB' : '-' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-white/35 text-sm font-light text-center py-8 border border-dashed border-white/10 rounded-xl">
            Belum ada kunjungan tercatat dari ChatGPT / AI Search di periode ini.
        </div>
        @endif
    </div>

    {{-- Channel Breakdown --}}
    <div class="bg-[#0d1f15] border border-white/5 rounded-2xl p-6">
        <div class="mb-4">
            <h3 class="text-white font-medium">Distribusi Sumber Trafik</h3>
            <p class="text-white/40 text-xs font-light mt-0.5">Perbandingan AI Search vs Organic Search, Sosial Media, Referral &amp; Direct.</p>
        </div>
        <div class="space-y-3.5">
            @foreach($channelBreakdown as $ch)
            <div>
                <div class="flex items-center justify-between text-xs mb-1.5">
                    <span class="text-white/80 font-medium">{{ $ch['label'] }}</span>
                    <span class="text-white font-semibold tabular-nums">{{ number_format($ch['visits']) }} <span class="text-white/40 font-normal">({{ $ch['percent'] }}%)</span></span>
                </div>
                <div class="w-full h-2 rounded-full bg-white/5 overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-500" style="width: {{ min(100, $ch['percent']) }}%; background-color: {{ $ch['color'] }};"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Log Riwayat Kunjungan AI (Timestamp Akurat) --}}
<div class="bg-[#0d1f15] border border-white/5 rounded-2xl p-6 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div>
            <h3 class="text-white font-medium">Riwayat Kunjungan dari AI Search (Timestamp Real-Time)</h3>
            <p class="text-white/40 text-xs font-light mt-0.5">Menampilkan 30 kunjungan AI terbaru beserta waktu tepat, platform asal, metode deteksi UTM/Referer, dan halaman tujuan.</p>
        </div>
    </div>

    @if($aiRecentLogs->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-white/5 text-white/40 text-[10px] uppercase tracking-wider">
                    <th class="py-3 font-medium">Timestamp</th>
                    <th class="py-3 font-medium">Platform AI</th>
                    <th class="py-3 font-medium">Sinyal Deteksi</th>
                    <th class="py-3 font-medium">Halaman Tujuan</th>
                    <th class="py-3 font-medium text-right">Perangkat</th>
                </tr>
            </thead>
            <tbody class="text-xs font-light">
                @foreach($aiRecentLogs as $log)
                <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                    <td class="py-3 pr-4 whitespace-nowrap">
                        <div class="text-white font-medium tabular-nums">{{ $log['timestamp'] }}</div>
                        <div class="text-white/35 text-[11px]">{{ $log['relative'] }}</div>
                    </td>
                    <td class="py-3 pr-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-cyan-400/15 text-cyan-300 font-semibold text-[11px]">
                            {{ $log['platform'] }}
                        </span>
                    </td>
                    <td class="py-3 pr-4 text-white/60 max-w-[200px] truncate" title="{{ $log['method'] }}">
                        {{ $log['method'] }}
                    </td>
                    <td class="py-3 pr-4 max-w-[280px]">
                        <div class="text-white/85 truncate font-normal" title="{{ $log['page_title'] }}">{{ $log['page_title'] }}</div>
                        <div class="text-white/35 truncate" title="{{ $log['page_url'] }}">{{ $log['page_url'] }}</div>
                    </td>
                    <td class="py-3 text-right text-white/55 whitespace-nowrap capitalize">
                        {{ $log['device_type'] }} &middot; {{ $log['browser'] }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="text-white/30 text-xs font-light py-6 text-center">Belum ada log kunjungan AI Search pada periode terpilih.</div>
    @endif
</div>

{{-- Data Cookie Consent & Atribusi User --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="bg-[#0d1f15] border border-white/5 rounded-2xl p-6">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div>
                <h3 class="text-white font-medium">Status Cookie Consent User</h3>
                <p class="text-white/40 text-xs font-light mt-0.5">Rekap persetujuan cookie dari {{ number_format($totalPeriodLeads ?? 0) }} lead pada periode terpilih.</p>
            </div>
        </div>
        <div class="space-y-3">
            @foreach(($cookieConsentStats ?? []) as $stat)
            <div>
                <div class="flex items-center justify-between text-xs mb-1">
                    <span class="text-white/80 font-medium">{{ $stat['label'] }}</span>
                    <span class="text-white font-semibold tabular-nums">{{ number_format($stat['count']) }} <span class="text-white/40 font-normal">({{ $stat['percent'] }}%)</span></span>
                </div>
                <div class="w-full h-2 rounded-full bg-white/5 overflow-hidden">
                    <div class="h-full rounded-full" style="width: {{ min(100, $stat['percent']) }}%; background-color: {{ $stat['color'] }};"></div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-5 pt-4 border-t border-white/5">
            <a href="{{ route('admin.leads.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#9acb03] hover:underline">
                Buka Menu Leads &amp; Detail Cookie &rarr;
            </a>
        </div>
    </div>

    <div class="lg:col-span-2 bg-[#0d1f15] border border-white/5 rounded-2xl p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h3 class="text-white font-medium">Log Atribusi &amp; Data Cookie Lead Terbaru</h3>
                <p class="text-white/40 text-xs font-light mt-0.5">Sumber platform pertama user (cookie 30 hari), perangkat, landing page, dan status consent.</p>
            </div>
            <a href="{{ route('admin.leads.export') }}" class="text-xs px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 text-white/80 transition-colors">
                Export CSV
            </a>
        </div>
        @if(($recentAttributedLeads ?? collect())->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-white/5 text-white/40 text-[10px] uppercase tracking-wider">
                        <th class="py-2.5 pr-3 font-medium">Waktu (WIB)</th>
                        <th class="py-2.5 pr-3 font-medium">Prospek</th>
                        <th class="py-2.5 pr-3 font-medium">Asal / Platform</th>
                        <th class="py-2.5 pr-3 font-medium">Cookie Consent</th>
                        <th class="py-2.5 font-medium">Landing Pertama</th>
                    </tr>
                </thead>
                <tbody class="text-xs font-light">
                    @foreach($recentAttributedLeads as $al)
                    <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                        <td class="py-2.5 pr-3 text-white/75 whitespace-nowrap tabular-nums">{{ $al['created_wib'] }}</td>
                        <td class="py-2.5 pr-3">
                            <div class="text-white font-medium">{{ $al['name'] }}</div>
                            <div class="text-white/40 text-[11px]">{{ $al['company'] }} &middot; {{ ucfirst($al['device_type']) }}</div>
                        </td>
                        <td class="py-2.5 pr-3 whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-[#9acb03]/15 text-[#9acb03] font-semibold text-[11px]">{{ $al['platform'] }}</span>
                            @if($al['utm_source'])
                                <div class="text-[10px] text-white/40 mt-0.5">utm: {{ $al['utm_source'] }}</div>
                            @endif
                        </td>
                        <td class="py-2.5 pr-3 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-medium" style="color: {{ $al['consent_color'] }};">
                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $al['consent_color'] }};"></span>
                                {{ $al['consent_key'] }}
                            </span>
                        </td>
                        <td class="py-2.5 max-w-[220px] truncate text-white/60" title="{{ $al['landing_url'] }}">{{ $al['landing_url'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-white/30 text-xs font-light py-8 text-center">Belum ada lead masuk pada periode terpilih.</div>
        @endif
    </div>
</div>

{{-- Tables Section --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    
    {{-- Popular Pages --}}
    <div class="bg-[#0d1f15] border border-white/5 rounded-2xl p-6">
        <h3 class="text-white font-medium mb-4">Halaman Terpopuler</h3>
        @if($popularPages->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-white/5 text-white/40 text-[10px] uppercase tracking-wider">
                        <th class="py-3 font-medium">Halaman / URL</th>
                        <th class="py-3 font-medium text-center">Views</th>
                        <th class="py-3 font-medium text-center">Unik</th>
                    </tr>
                </thead>
                <tbody class="text-sm font-light">
                    @foreach($popularPages as $page)
                    <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                        <td class="py-3 pr-4">
                            <div class="text-white truncate max-w-[200px] xl:max-w-[300px]" title="{{ $page['title'] ?: $page['url'] }}">{{ $page['title'] ?: $page['url'] }}</div>
                            <div class="text-white/30 text-xs truncate max-w-[200px] xl:max-w-[300px]">{{ $page['url'] }}</div>
                        </td>
                        <td class="py-3 text-center text-white/70">{{ number_format($page['views']) }}</td>
                        <td class="py-3 text-center text-white/70">{{ number_format($page['unique_views']) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-white/30 text-sm font-light text-center py-10">Belum ada data kunjungan di periode ini.</div>
        @endif
    </div>

    {{-- WA Sources --}}
    <div class="bg-[#0d1f15] border border-white/5 rounded-2xl p-6">
        <h3 class="text-white font-medium mb-4">Sumber Klik WA Terbanyak</h3>
        @if($waSources->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-white/5 text-white/40 text-[10px] uppercase tracking-wider">
                        <th class="py-3 font-medium">Tombol / Sumber Klik</th>
                        <th class="py-3 font-medium text-center">Total Klik</th>
                    </tr>
                </thead>
                <tbody class="text-sm font-light">
                    @foreach($waSources as $source)
                    <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                        <td class="py-3 pr-4">
                            <div class="text-[#9acb03] font-medium capitalize">{{ str_replace('-', ' ', $source['source']) }}</div>
                            <div class="text-white/40 text-xs truncate max-w-[200px] xl:max-w-[300px]" title="{{ $source['title'] ?: $source['url'] }}">{{ $source['title'] ?: $source['url'] }}</div>
                        </td>
                        <td class="py-3 text-center text-white font-medium">{{ number_format($source['clicks']) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-white/30 text-sm font-light text-center py-10">Belum ada data klik WA di periode ini.</div>
        @endif
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('analyticsChart').getContext('2d');
    
    // Gradient for Visitors
    const visitorGradient = ctx.createLinearGradient(0, 0, 0, 400);
    visitorGradient.addColorStop(0, 'rgba(59, 130, 246, 0.5)'); // Blue
    visitorGradient.addColorStop(1, 'rgba(59, 130, 246, 0.0)');

    // Gradient for WA
    const waGradient = ctx.createLinearGradient(0, 0, 0, 400);
    waGradient.addColorStop(0, 'rgba(154, 203, 3, 0.5)'); // Lime
    waGradient.addColorStop(1, 'rgba(154, 203, 3, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartDates) !!},
            datasets: [
                {
                    label: 'Total Kunjungan',
                    data: {!! json_encode($visitorChartData) !!},
                    borderColor: '#3b82f6',
                    backgroundColor: visitorGradient,
                    borderWidth: 2,
                    pointBackgroundColor: '#0d1f15',
                    pointBorderColor: '#3b82f6',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Kunjungan AI Search',
                    data: {!! json_encode($aiChartData) !!},
                    borderColor: '#22d3ee',
                    backgroundColor: 'rgba(34, 211, 238, 0.12)',
                    borderWidth: 2,
                    pointBackgroundColor: '#0d1f15',
                    pointBorderColor: '#22d3ee',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Klik WhatsApp',
                    data: {!! json_encode($waChartData) !!},
                    borderColor: '#9acb03',
                    backgroundColor: waGradient,
                    borderWidth: 2,
                    pointBackgroundColor: '#0d1f15',
                    pointBorderColor: '#9acb03',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: {
                        color: 'rgba(255, 255, 255, 0.6)',
                        font: { family: "'Montserrat', sans-serif", size: 12 },
                        usePointStyle: true,
                        boxWidth: 8
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(13, 31, 21, 0.9)',
                    titleColor: '#fff',
                    bodyColor: 'rgba(255, 255, 255, 0.7)',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1,
                    padding: 12,
                    displayColors: true,
                    boxPadding: 4,
                    usePointStyle: true,
                }
            },
            scales: {
                x: {
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)',
                        drawBorder: false,
                    },
                    ticks: {
                        color: 'rgba(255, 255, 255, 0.4)',
                        font: { family: "'Montserrat', sans-serif", size: 11 }
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)',
                        drawBorder: false,
                    },
                    ticks: {
                        color: 'rgba(255, 255, 255, 0.4)',
                        font: { family: "'Montserrat', sans-serif", size: 11 },
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>
@endpush
@endsection
