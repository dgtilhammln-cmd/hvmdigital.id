@extends('layouts.admin')
@section('title', 'Dashboard')
@section('hide_header', '1')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@section('content')
@php
    $adminName = session('admin_name', 'Admin');
    $hour = (int) now('Asia/Jakarta')->format('G');
    $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
@endphp

<div class="space-y-5">
    {{-- Greeting Row --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#111813] leading-tight">
                {{ $greeting }}, {{ $adminName }}
            </h1>
            <p class="text-xs sm:text-sm text-[#64748b] mt-1">
                Pantau performa website, artikel, dan klik WhatsApp HVM Digital dalam satu layar.
            </p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('admin.articles.bulk-thumbnails') }}" class="btn-secondary text-xs sm:text-sm">
                Upload Thumbnail
            </a>
            <a href="{{ route('admin.articles.create') }}" class="btn-primary text-xs sm:text-sm">
                + Artikel Baru
            </a>
        </div>
    </div>

    {{-- Main Reference Grid (2/3 Left + 1/3 Right) --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">

        {{-- LEFT COLUMN (8 cols) --}}
        <div class="xl:col-span-8 space-y-5">

            {{-- Bento KPI Row --}}
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                {{-- Hero Metric Card (Smart Overview) --}}
                <div class="md:col-span-5 bg-white border border-[#e9ede9] rounded-3xl p-5 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)] flex flex-col justify-between gap-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-sm font-bold text-[#111813]">Ringkasan Traffic</p>
                            <p class="text-xs text-[#64748b] mt-0.5">Kunjungan bulan ini</p>
                        </div>
                        <a href="{{ route('admin.analytics.index') }}" class="px-3 py-1 rounded-full bg-[#a3f728] text-[#111813] text-[11px] font-bold hover:bg-[#93ea14] transition">
                            Detail +
                        </a>
                    </div>

                    <div>
                        <div class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#111813] tabular-nums">
                            {{ number_format($visitorsMonth) }}
                        </div>
                        <p class="text-xs text-[#64748b] mt-1">Total Visitor Bulan Ini</p>
                    </div>

                    <div class="grid grid-cols-3 gap-2 pt-1">
                        <a href="{{ route('admin.articles.index') }}" class="rounded-2xl bg-[#f5f7f5] hover:bg-[#ecf1ec] p-3 text-center transition">
                            <div class="text-base font-extrabold text-[#111813] tabular-nums">{{ $articlesCount }}</div>
                            <div class="text-[10px] font-medium text-[#64748b] mt-0.5">Artikel</div>
                        </a>
                        <a href="{{ route('admin.services.index') }}" class="rounded-2xl bg-[#f5f7f5] hover:bg-[#ecf1ec] p-3 text-center transition">
                            <div class="text-base font-extrabold text-[#111813] tabular-nums">{{ $servicesCount }}</div>
                            <div class="text-[10px] font-medium text-[#64748b] mt-0.5">Layanan</div>
                        </a>
                        <a href="{{ route('admin.portfolios.index') }}" class="rounded-2xl bg-[#f5f7f5] hover:bg-[#ecf1ec] p-3 text-center transition">
                            <div class="text-base font-extrabold text-[#111813] tabular-nums">{{ $portfolioCount }}</div>
                            <div class="text-[10px] font-medium text-[#64748b] mt-0.5">Portfolio</div>
                        </a>
                    </div>
                </div>

                {{-- 2x2 Mini KPI Cards --}}
                <div class="md:col-span-7 grid grid-cols-2 gap-4">
                    <div class="bg-white border border-[#e9ede9] rounded-3xl p-4 sm:p-5 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)] flex flex-col justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </span>
                            <span class="text-xs font-semibold text-[#334155]">Visitor Hari Ini</span>
                        </div>
                        <div class="flex items-baseline justify-between gap-2">
                            <span class="text-2xl font-extrabold text-[#111813] tabular-nums">{{ number_format($visitorsToday) }}</span>
                            <span class="text-[11px] font-semibold text-emerald-600">Minggu: {{ number_format($visitorsWeek) }}</span>
                        </div>
                    </div>

                    <div class="bg-white border border-[#e9ede9] rounded-3xl p-4 sm:p-5 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)] flex flex-col justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            </span>
                            <span class="text-xs font-semibold text-[#334155]">Total Visitor</span>
                        </div>
                        <div class="flex items-baseline justify-between gap-2">
                            <span class="text-2xl font-extrabold text-[#111813] tabular-nums">{{ number_format($visitorsTotal) }}</span>
                            <span class="text-[11px] font-medium text-[#64748b]">All time</span>
                        </div>
                    </div>

                    <div class="bg-white border border-[#e9ede9] rounded-3xl p-4 sm:p-5 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)] flex flex-col justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-lime-100 text-lime-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            </span>
                            <span class="text-xs font-semibold text-[#334155]">WA Hari Ini</span>
                        </div>
                        <div class="flex items-baseline justify-between gap-2">
                            <span class="text-2xl font-extrabold text-[#111813] tabular-nums">{{ number_format($waToday) }}</span>
                            <span class="text-[11px] font-semibold text-emerald-600">Bulan: {{ number_format($waMonth) }}</span>
                        </div>
                    </div>

                    <div class="bg-white border border-[#e9ede9] rounded-3xl p-4 sm:p-5 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)] flex flex-col justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </span>
                            <span class="text-xs font-semibold text-[#334155]">Total Klik WA</span>
                        </div>
                        <div class="flex items-baseline justify-between gap-2">
                            <span class="text-2xl font-extrabold text-[#111813] tabular-nums">{{ number_format($waTotal) }}</span>
                            <span class="text-[11px] font-medium text-[#64748b]">Minggu: {{ number_format($waWeek) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Monetra-Style Bar Chart Card --}}
            <div class="bg-white border border-[#e9ede9] rounded-3xl p-5 sm:p-6 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)]">
                <div class="flex flex-wrap items-start justify-between gap-3 mb-5">
                    <div>
                        <p class="text-xs font-semibold text-[#64748b]">Statistik Pengunjung 14 Hari</p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#111813] tracking-tight tabular-nums mt-0.5">
                            {{ number_format(array_sum($chartData)) }} <span class="text-xs font-medium text-[#64748b]">kunjungan</span>
                        </h2>
                    </div>
                    <a href="{{ route('admin.analytics.index') }}" class="px-3.5 py-1.5 rounded-full bg-[#f5f7f5] hover:bg-[#ebefeb] text-[#111813] text-xs font-semibold transition">
                        Lihat Analytics &rarr;
                    </a>
                </div>
                <div class="relative h-64 sm:h-72 w-full">
                    <canvas id="visitorChart"></canvas>
                </div>
            </div>

            {{-- WA Clicks per Source --}}
            <div class="bg-white border border-[#e9ede9] rounded-3xl p-5 sm:p-6 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)]">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div>
                        <h2 class="text-sm font-bold text-[#111813]">Klik WhatsApp per Sumber</h2>
                        <p class="text-xs text-[#64748b]">30 hari terakhir</p>
                    </div>
                </div>
                @if($waBySource->count())
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach($waBySource as $src)
                            <div class="rounded-2xl bg-[#f5f7f5] border border-[#ebf0eb] p-4 text-center">
                                <div class="text-2xl font-extrabold text-[#111813] tabular-nums">{{ $src->count }}</div>
                                <div class="text-[11px] font-medium text-[#64748b] mt-1 capitalize truncate">{{ str_replace('-', ' ', $src->source ?? 'unknown') }}</div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-center py-6 text-xs text-[#94a3b8]">Belum ada data klik WhatsApp.</p>
                @endif
            </div>
        </div>

        {{-- RIGHT COLUMN (4 cols) --}}
        <div class="xl:col-span-4 space-y-5">

            {{-- Signature Dark Emerald Card (matching reference dark Visa card) --}}
            <div class="bg-white border border-[#e9ede9] rounded-3xl p-5 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)] space-y-4">
                <div class="hvm-keep-white rounded-2xl p-5 text-white relative overflow-hidden"
                     style="background: radial-gradient(240px 160px at 15% 15%, rgba(163, 247, 40, 0.42), transparent 65%), linear-gradient(145deg, #0b1910 0%, #060907 100%);">
                    <div class="flex items-center justify-between mb-6">
                        <span class="text-[11px] font-semibold uppercase tracking-widest text-white/60">Live Platform</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-white/10 text-[#a3f728] text-[10px] font-bold">ACTIVE</span>
                    </div>
                    <div class="text-lg font-extrabold tracking-tight">hvm-digital.id</div>
                    <div class="text-xs text-white/55 mt-1">Laravel 13 &middot; MCP Blog v1.5.0</div>
                    <div class="flex items-center justify-between mt-6 pt-3 border-t border-white/10 text-[11px] text-white/65">
                        <span>Artikel: <strong class="text-white">{{ $articlesCount }}</strong></span>
                        <span>Layanan: <strong class="text-white">{{ $servicesCount }}</strong></span>
                        <span>Porto: <strong class="text-white">{{ $portfolioCount }}</strong></span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <a href="{{ route('admin.articles.bulk-thumbnails') }}" class="btn-primary justify-center text-xs py-2.5">
                        Bulk Thumbnail
                    </a>
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="btn-secondary justify-center text-xs py-2.5">
                        Lihat Web
                    </a>
                </div>

                {{-- Quick Action Grid --}}
                <div class="pt-1">
                    <p class="text-xs font-bold text-[#111813] mb-2.5">Aksi Cepat</p>
                    <div class="grid grid-cols-3 gap-2">
                        <a href="{{ route('admin.articles.index') }}" class="rounded-2xl bg-[#f5f7f5] hover:bg-[#ebefeb] p-3 text-center transition">
                            <div class="text-xs font-bold text-[#111813]">Artikel</div>
                            <div class="text-[10px] text-[#64748b] mt-0.5">Kelola</div>
                        </a>
                        <a href="{{ route('admin.analytics.index') }}" class="rounded-2xl bg-[#f5f7f5] hover:bg-[#ebefeb] p-3 text-center transition">
                            <div class="text-xs font-bold text-[#111813]">Analytics</div>
                            <div class="text-[10px] text-[#64748b] mt-0.5">WIB</div>
                        </a>
                        <a href="{{ route('admin.leads.index') }}" class="rounded-2xl bg-[#f5f7f5] hover:bg-[#ebefeb] p-3 text-center transition">
                            <div class="text-xs font-bold text-[#111813]">Leads</div>
                            <div class="text-[10px] text-[#64748b] mt-0.5">CRM</div>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Popular Pages Card --}}
            <div class="bg-white border border-[#e9ede9] rounded-3xl p-5 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)]">
                <div class="flex items-center justify-between mb-3.5">
                    <h2 class="text-sm font-bold text-[#111813]">Halaman Terpopuler</h2>
                    <a href="{{ route('admin.analytics.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Semua &rarr;</a>
                </div>
                <div class="space-y-2">
                    @forelse($popularPages->take(7) as $i => $page)
                        <div class="flex items-center gap-2.5 p-2.5 rounded-2xl bg-[#f6f8f6]">
                            <span class="w-6 h-6 rounded-lg flex items-center justify-center text-[10px] font-extrabold shrink-0 {{ $i === 0 ? 'bg-[#a3f728] text-[#111813]' : ($i === 1 ? 'bg-[#111813] text-white' : 'bg-white text-[#64748b] border border-[#e5eae5]') }}">
                                {{ $i + 1 }}
                            </span>
                            <span class="text-xs font-medium text-[#1e293b] truncate flex-1" title="{{ $page->page_url }}">
                                {{ parse_url($page->page_url, PHP_URL_PATH) ?: '/' }}
                            </span>
                            <span class="text-xs font-extrabold text-[#111813] tabular-nums shrink-0">{{ number_format($page->visits) }}</span>
                        </div>
                    @empty
                        <p class="text-center py-6 text-xs text-[#94a3b8]">Belum ada data halaman.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('visitorChart');
if (ctx) {
    const dataValues = @json($chartData);
    const maxVal = Math.max(...dataValues, 1);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Visitor',
                data: dataValues,
                backgroundColor: function(context) {
                    const value = context.raw || 0;
                    if (value === maxVal && maxVal > 0) {
                        const { ctx: c, chartArea } = context.chart;
                        if (!chartArea) return '#a3f728';
                        const g = c.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                        g.addColorStop(0, '#a3f728');
                        g.addColorStop(1, '#79d70a');
                        return g;
                    }
                    return '#ecefec';
                },
                hoverBackgroundColor: '#111813',
                borderRadius: 10,
                borderSkipped: false,
                barPercentage: 0.72,
                categoryPercentage: 0.82,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#111813',
                    titleColor: '#a3f728',
                    bodyColor: '#ffffff',
                    padding: 12,
                    cornerRadius: 12,
                    displayColors: false,
                    titleFont: { family: 'Plus Jakarta Sans', weight: '600', size: 11 },
                    bodyFont: { family: 'Plus Jakarta Sans', weight: '700', size: 13 },
                    callbacks: {
                        label: (item) => item.raw + ' kunjungan'
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#64748b', font: { size: 11, family: 'Plus Jakarta Sans', weight: '500' } },
                    border: { display: false }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#f0f3f0' },
                    ticks: { color: '#94a3b8', font: { size: 11, family: 'Plus Jakarta Sans' } },
                    border: { display: false }
                }
            }
        }
    });
}
</script>
@endpush
