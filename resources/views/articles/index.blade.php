@extends('layouts.app')

@if(!empty($paginationPrevUrl) || !empty($paginationNextUrl))
@push('head')
    @if(!empty($paginationPrevUrl))<link rel="prev" href="{{ $paginationPrevUrl }}">@endif
    @if(!empty($paginationNextUrl))<link rel="next" href="{{ $paginationNextUrl }}">@endif
@endpush
@endif

@section('content')

{{-- HERO - matches services page style exactly --}}
<section class="relative pt-32 pb-14 lg:pt-36 lg:pb-16 overflow-hidden bg-gradient-to-br from-gray-300 via-gray-100 to-gray-200 dark:bg-gradient-to-br dark:from-[#053d33] dark:via-[#075749] dark:to-[#0a6d58]">
    <div class="hidden dark:block absolute inset-0 opacity-[0.07]" style="background-image:linear-gradient(rgba(154,203,3,0.4) 1px,transparent 1px),linear-gradient(90deg,rgba(154,203,3,0.4) 1px,transparent 1px);background-size:48px 48px;"></div>
    <div class="hidden dark:block absolute top-0 right-0 w-96 h-96 rounded-full opacity-20 blur-3xl pointer-events-none" style="background:radial-gradient(circle,#9acb03,transparent);"></div>

    <div class="relative container mx-auto px-4 lg:px-8 text-center max-w-3xl">

        {{-- Breadcrumb --}}
        <nav class="flex items-center justify-center gap-2 text-black/65 dark:text-white/40 text-xs font-light mb-6 flex-wrap" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-black dark:hover:text-white transition-colors">Beranda</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            @if($activeCategory)
                <a href="{{ route('articles') }}" class="hover:text-black dark:hover:text-white transition-colors">Artikel</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                @if($activeCategory->parent)
                    <a href="{{ route('articles.category', $activeCategory->parent->slug) }}" class="hover:text-black dark:hover:text-white transition-colors">{{ $activeCategory->parent->name }}</a>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                @endif
                <span class="text-black dark:text-[#9acb03] font-medium dark:font-normal">{{ $activeCategory->name }}</span>
            @else
                <span class="text-black dark:text-[#9acb03] font-medium dark:font-normal">Artikel & Blog</span>
            @endif
        </nav>

        <span class="inline-block text-black dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-4">Blog & Insight</span>

        <h1 class="text-3xl md:text-5xl font-bold text-black dark:text-white leading-tight mb-5">
            @if($activeCategory)
                {{ $activeCategory->name }}<br>
                <span class="text-black dark:text-transparent dark:bg-clip-text dark:bg-gradient-to-br dark:from-[#9acb03] dark:to-[#b8e832]">Artikel Terpilih</span>
            @else
                Tips & Insight<br>
                <span class="text-black dark:text-transparent dark:bg-clip-text dark:bg-gradient-to-br dark:from-[#9acb03] dark:to-[#b8e832]">Digital Marketing</span>
            @endif
        </h1>

        <p class="text-black/80 dark:text-white/60 text-base md:text-lg font-light leading-relaxed mb-8">
            @if($activeCategory)
                {{ $activeCategory->description ?: "Panduan praktis, strategi pemasaran digital, dan solusi pertumbuhan bisnis khusus sektor {$activeCategory->name} dari tim praktisi HVM Digital." }}
            @else
                Strategi, panduan, dan insight dari tim HVM Digital untuk membantu bisnis Anda tumbuh di era digital.
            @endif
        </p>

        {{-- Search --}}
        <form action="{{ route('articles') }}" method="GET" class="relative max-w-lg mx-auto">
            @if($activeCategory)
            <input type="hidden" name="kategori" value="{{ $activeCategory->slug }}">
            @endif
            <input type="text" name="q" value="{{ $search ?? '' }}"
                   placeholder="Cari artikel, tips, tutorial..."
                   class="w-full bg-white dark:bg-white/10 backdrop-blur-sm border border-gray-300 dark:border-white/20 text-black dark:text-white placeholder-black/50 dark:placeholder-white/40 font-light text-sm pl-5 pr-16 py-4 rounded-full focus:outline-none focus:border-[#009b4b] dark:focus:border-[#9acb03]/60 transition-all shadow-sm">
            <button type="submit"
                    class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 border-none cursor-pointer bg-gradient-to-br from-[#009b4b] to-[#7de71e] text-white"
                    style="position:absolute;right:6px;top:50%;transform:translateY(-50%);">
                <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </button>
        </form>

        {{-- Stats --}}
        <div class="flex items-center justify-center gap-6 mt-8 text-black/75 dark:text-white/40 text-xs font-light">
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-black dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                {{ $articles->total() }} artikel
            </span>
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-black/60 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                {{ $parentCategories->count() }} kategori
            </span>
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-black/60 dark:text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Update rutin
            </span>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
     MAIN - Sidebar Filter + Article Grid
════════════════════════════════════════════════════════════════════ --}}
<section class="py-10 lg:py-12 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#061009]">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6 xl:gap-7">

            {{-- ───── SIDEBAR ───── --}}
            <aside class="lg:w-60 xl:w-64 shrink-0" x-data="{ openFilter: false }">
                
                {{-- Mobile toggle button --}}
                <button @click="openFilter = !openFilter" class="lg:hidden w-full flex items-center justify-between px-5 py-4 bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/10 rounded-2xl shadow-sm mb-4">
                    <span class="font-semibold text-black dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-black dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        Filter & Kategori
                    </span>
                    <svg class="w-5 h-5 text-black/60 dark:text-gray-400 transition-transform duration-300" :class="openFilter ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <div class="sticky top-24 space-y-3" :class="openFilter ? 'block' : 'hidden lg:block'">

                    {{-- Sort --}}
                    <div class="bg-white dark:bg-[#0d1f15] rounded-2xl p-4 border border-gray-200 dark:border-[#9acb03]/10 shadow-sm">
                        <p class="text-black dark:text-white text-[11px] font-semibold tracking-widest uppercase mb-3 flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-black dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"/></svg>
                            Urutkan
                        </p>
                        <div class="space-y-1">
                            @foreach(['newest'=>'Terbaru','popular'=>'Terpopuler','oldest'=>'Terlama'] as $val=>$label)
                            <a href="{{ request()->fullUrlWithQuery(['sort'=>$val]) }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-all {{ $sort===$val ? 'font-semibold text-white bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] shadow-sm' : 'font-light text-black/75 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-[#9acb03]/10' }}">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $sort===$val ? 'bg-white' : 'bg-gray-300 dark:bg-gray-700' }}"></span>
                                {{ $label }}
                            </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- All articles --}}
                    <a href="{{ route('articles', array_filter(['q'=>$search,'sort'=>$sort!='newest'?$sort:null])) }}"
                       class="flex items-center justify-between px-4 py-3 rounded-2xl border transition-all {{ !$activeCategory ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] border-transparent text-white shadow-md' : 'bg-white dark:bg-[#0d1f15] border-gray-200 dark:border-[#9acb03]/10 hover:border-[#009b4b]/50 dark:hover:border-[#9acb03]/30' }}">
                        <span class="flex items-center gap-2.5 text-[13px] {{ !$activeCategory ? 'font-semibold text-white' : 'font-light text-black/80 dark:text-gray-400' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            Semua Artikel
                        </span>
                        <span class="text-xs {{ !$activeCategory ? 'text-white font-semibold' : 'text-black/60 dark:text-gray-400' }}">{{ $articles->total() }}</span>
                    </a>

                    {{-- Category tree - brand header gradient on active --}}
                    @foreach($parentCategories as $parent)
                    @php
                        $isExactParent = $activeCategory && $activeCategory->id === $parent->id;
                        $isParentActive = $activeCategory && ($activeCategory->id === $parent->id || $activeCategory->parent_id === $parent->id);
                    @endphp
                    <div class="bg-white dark:bg-[#0d1f15] rounded-2xl border {{ $isParentActive ? 'border-[#009b4b]/60 dark:border-[#9acb03]/40' : 'border-gray-200 dark:border-[#9acb03]/10' }} overflow-hidden shadow-sm transition-all">
                        <div class="w-full flex items-center justify-between px-4 py-2.5 transition-all {{ $isExactParent ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white' : 'hover:bg-gray-50 dark:hover:bg-[#9acb03]/5' }}">
                            <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                <span class="w-1 h-4 rounded-full shrink-0 {{ $isExactParent ? 'bg-white' : ($isParentActive ? 'bg-[#009b4b] dark:bg-[#9acb03]' : 'bg-gray-300 dark:bg-[#9acb03]/20') }}"></span>
                                <a href="{{ route('articles.category', array_merge(['category' => $parent->slug], array_filter(['q'=>$search,'sort'=>$sort!='newest'?$sort:null]))) }}"
                                   class="text-[13px] truncate {{ $isExactParent ? 'font-semibold text-white' : ($isParentActive ? 'font-semibold text-[#009b4b] dark:text-[#9acb03]' : 'font-medium text-black dark:text-white dark:hover:text-[#9acb03]') }} transition-colors">
                                    {{ $parent->name }}
                                </a>
                            </div>
                            <button type="button"
                                    onclick="toggleCat('cat-{{ $parent->id }}')"
                                    aria-label="Buka subkategori {{ $parent->name }}"
                                    class="flex items-center gap-1.5 shrink-0 ml-2 p-1 cursor-pointer">
                                @if($parent->articles_count > 0)
                                <span class="text-[10px] font-medium {{ $isExactParent ? 'text-white/95' : ($isParentActive ? 'text-[#009b4b] dark:text-[#9acb03]' : 'text-black/60 dark:text-gray-400') }} tabular-nums">{{ $parent->articles_count }}</span>
                                @endif
                                <svg id="arrow-cat-{{ $parent->id }}"
                                     class="w-3.5 h-3.5 {{ $isExactParent ? 'text-white' : 'text-black/60 dark:text-gray-400' }} transition-transform duration-200 {{ $isParentActive ? 'rotate-90' : '' }}"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>

                        @if($parent->children->count())
                        <div id="cat-{{ $parent->id }}"
                             class="{{ $isParentActive ? '' : 'hidden' }} border-t border-gray-100 dark:border-white/5">
                            @foreach($parent->children->sortBy('sort_order') as $child)
                            @php $isChildActive = $activeCategory && $activeCategory->id === $child->id; @endphp
                            <a href="{{ route('articles.category', array_merge(['category' => $child->slug], array_filter(['q'=>$search,'sort'=>$sort!='newest'?$sort:null]))) }}"
                               class="flex items-center justify-between pl-8 pr-4 py-2 text-xs transition-all {{ $isChildActive ? 'text-white font-semibold bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]' : 'text-black/75 dark:text-gray-400 font-light hover:bg-gray-50 dark:hover:bg-[#9acb03]/10 hover:text-black dark:hover:text-[#9acb03]' }}">
                                <span class="flex items-center gap-2 truncate">
                                    <svg class="w-3 h-3 shrink-0 {{ $isChildActive ? 'text-white' : 'text-gray-400 dark:text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    <span class="truncate">{{ $child->name }}</span>
                                </span>
                            </a>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </aside>

            {{-- ───── ARTICLE GRID ───── --}}
            <div class="flex-1 min-w-0">

                {{-- Category Editorial Context (prevents category duplicate-content overlap) --}}
                @if($activeCategory && !$search)
                <div class="mb-6 p-5 sm:p-6 rounded-2xl bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/15 shadow-xs">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <span class="text-[11px] font-bold uppercase tracking-widest text-[#009b4b] dark:text-[#9acb03]">
                            Fokus Topik: {{ $activeCategory->name }}
                        </span>
                        @if($activeCategory->parent)
                        <a href="{{ route('articles.category', $activeCategory->parent->slug) }}"
                           class="text-xs font-medium text-black/70 dark:text-gray-300 hover:underline">
                            Induk Kategori: {{ $activeCategory->parent->name }} &rarr;
                        </a>
                        @endif
                    </div>
                    <p class="text-xs sm:text-sm text-black/80 dark:text-gray-300 font-light leading-relaxed">
                        @if($activeCategory->parent)
                            Sub-topik <strong class="font-semibold text-black dark:text-white">{{ $activeCategory->name }}</strong> berada dalam klaster <strong class="font-semibold text-black dark:text-white">{{ $activeCategory->parent->name }}</strong>. Materi di sini membahas studi kasus, kendala prospek, serta langkah taktis untuk mengoptimalkan website, iklan digital, dan konversi penjualan bagi pelaku usaha di segmen {{ strtolower($activeCategory->name) }}.
                        @else
                            Klaster <strong class="font-semibold text-black dark:text-white">{{ $activeCategory->name }}</strong> merangkum {{ $articles->total() }} panduan strategis dari HVM Digital untuk membantu bisnis di industri ini membangun otoritas digital, memperbaiki funnel akuisisi prospek, dan meningkatkan closing rate secara berkelanjutan.
                        @endif
                    </p>
                    @if($activeCategory->isParent() && $activeCategory->children && $activeCategory->children->count() > 0)
                    <div class="flex flex-wrap gap-1.5 mt-3 pt-3 border-t border-gray-100 dark:border-white/10">
                        @foreach($activeCategory->children as $childCat)
                        <a href="{{ route('articles.category', $childCat->slug) }}"
                           class="text-[11px] px-2.5 py-1 rounded-full bg-gray-100 dark:bg-white/5 text-black/75 dark:text-gray-300 hover:bg-[#009b4b]/10 hover:text-[#009b4b] dark:hover:text-[#9acb03] transition-colors">
                            {{ $childCat->name }}
                        </a>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endif

                {{-- Active filters bar --}}
                @if($activeCategory || $search)
                <div class="flex items-center gap-3 mb-6 flex-wrap">
                    @if($activeCategory)
                    <span class="inline-flex items-center gap-2 text-xs font-medium px-3.5 py-1.5 rounded-full border border-gray-300 dark:border-[#9acb03]/30 bg-white dark:bg-[#0d1f15] text-black dark:text-[#9acb03]">
                        <span class="w-1.5 h-1.5 rounded-full inline-block bg-black dark:bg-[#9acb03]"></span>
                        {{ $activeCategory->name }}
                        <a href="{{ route('articles', array_filter(['q'=>$search,'sort'=>$sort!='newest'?$sort:null])) }}"
                           class="hover:opacity-70 ml-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    </span>
                    @endif
                    @if($search)
                    <span class="inline-flex items-center gap-2 text-xs font-medium px-3.5 py-1.5 rounded-full bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-white/10 text-black dark:text-gray-400">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        "{{ $search }}"
                        <a href="{{ request()->fullUrlWithQuery(['q'=>null]) }}" class="hover:opacity-70">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    </span>
                    @endif
                    <span class="text-black/70 dark:text-gray-400 text-xs font-light ml-auto">{{ $articles->total() }} ditemukan</span>
                </div>
                @else
                <div class="flex items-center justify-end mb-4">
                    <span class="text-black/70 dark:text-gray-400 text-xs font-light">{{ $articles->total() }} artikel tersedia</span>
                </div>
                @endif

                @if($articles->count())

                {{-- Featured first article (if page 1 and no filter) --}}
                @if($articles->currentPage() === 1 && !$activeCategory && !$search)
                @php $featured = $articles->first(); @endphp
                <a href="{{ route('articles.show', $featured->slug) }}"
                   class="group block bg-white dark:bg-[#0d1f15] rounded-2xl overflow-hidden border border-gray-200 dark:border-[#9acb03]/10 hover:border-gray-400 dark:hover:border-[#9acb03]/40 hover:shadow-xl transition-all duration-300 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-12 items-stretch">
                        <div class="md:col-span-7 aspect-video overflow-hidden relative bg-[#072617]">
                            @if($featured->featured_image)
                            <img src="{{ get_image_url($featured->featured_image) }}"
                                 alt="{{ $featured->featured_image_alt ?: $featured->title }}"
                                 width="640" height="360"
                                 class="w-full h-full object-cover object-center group-hover:scale-[1.03] transition-transform duration-700"
                                 loading="eager" fetchpriority="high" decoding="async">
                            @else
                            <div class="w-full h-full min-h-[200px] flex items-center justify-center bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
                                <svg class="w-16 h-16 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            </div>
                            @endif
                            @if($featured->articleCategory)
                            <div class="absolute top-3 left-3 z-10">
                                <span class="text-[11px] font-semibold px-3 py-1 rounded-full bg-white/95 text-black border border-gray-200 dark:border-transparent dark:bg-[#053d33]/90 dark:text-[#9acb03] backdrop-blur-sm shadow-xs">
                                    {{ $featured->articleCategory->name }}
                                </span>
                            </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent to-black/5 md:block hidden pointer-events-none"></div>
                        </div>
                        <div class="md:col-span-5 p-5 lg:p-6 xl:p-7 flex flex-col justify-center">
                            <span class="text-black/80 dark:text-[#9acb03] text-[11px] font-semibold tracking-widest uppercase mb-2">Artikel Pilihan</span>
                            <h2 class="font-bold text-black dark:text-white text-lg lg:text-xl leading-snug mb-2.5 line-clamp-3 dark:group-hover:text-[#9acb03] transition-colors">
                                {{ $featured->title }}
                            </h2>
                            @if($featured->excerpt)
                            <p class="text-black/75 dark:text-gray-400 text-xs lg:text-[13px] font-light leading-relaxed mb-4 line-clamp-3">
                                {{ $featured->excerpt }}
                            </p>
                            @endif
                            <div class="flex items-center gap-4 text-[11px] text-black/65 dark:text-gray-400 font-light mb-4">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $featured->published_at?->format('d M Y') }}
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    {{ number_format($featured->views) }} views
                                </span>
                            </div>
                            <span class="inline-flex items-center gap-2 text-xs lg:text-sm font-semibold text-black dark:text-[#9acb03] group-hover:gap-3 transition-all">
                                Baca Selengkapnya
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </span>
                        </div>
                    </div>
                </a>

                {{-- Rest of articles --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($articles->slice(1) as $article)
                    @include('articles._card', ['article' => $article])
                    @endforeach
                </div>

                @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($articles as $article)
                    @include('articles._card', ['article' => $article])
                    @endforeach
                </div>
                @endif

                {{-- Pagination --}}
                @if($articles->hasPages())
                <div class="mt-12 flex justify-center">{{ $articles->withQueryString()->links('vendor.pagination.hvm') }}</div>
                @endif

                @else
                <div class="bg-white dark:bg-[#0d1f15] rounded-3xl p-20 text-center border border-gray-200 dark:border-[#9acb03]/10">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5 bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:bg-none dark:bg-[#9acb03]/10 border border-transparent dark:border-[#9acb03]/15">
                        <svg class="w-7 h-7 text-white dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                    <p class="text-black dark:text-white font-semibold mb-2">Belum ada artikel tersedia</p>
                    <p class="text-black/75 dark:text-gray-400 font-light text-sm mb-6">Konten untuk kategori ini akan segera hadir.</p>
                    <a href="{{ route('articles') }}"
                       class="inline-flex items-center gap-2 text-sm font-medium px-5 py-2.5 rounded-full border border-gray-300 dark:border-[#9acb03]/30 text-black dark:text-[#9acb03] hover:bg-gradient-to-r hover:from-[#009b4b] hover:to-[#7de71e] hover:text-white hover:border-transparent dark:hover:bg-none dark:hover:bg-[#9acb03] dark:hover:text-[#053d33] transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Semua Artikel
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- SECTION PORTOFOLIO WEBSITE (Khusus Kategori Artikel Website) --}}
@if(isset($websitePortfolios) && $websitePortfolios->count() > 0)
@include('pages.partials.portfolio-grid', [
    'portfolios'  => $websitePortfolios,
    'serviceName' => 'Website HVM Digital',
    'serviceSlug' => 'jasa-website',
])
@endif

@push('scripts')
<script>
function toggleCat(id) {
    const el   = document.getElementById(id);
    const arr  = document.getElementById('arrow-' + id);
    const open = !el.classList.contains('hidden');
    el.classList.toggle('hidden', open);
    if (arr) arr.classList.toggle('rotate-90', !open);
}
</script>
@endpush

@endsection
