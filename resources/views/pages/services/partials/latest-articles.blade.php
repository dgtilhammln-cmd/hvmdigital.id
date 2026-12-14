{{-- RELATED ARTICLES / WAWASAN DIGITAL (Paling bawah di semua halaman layanan, tepat di atas footer) --}}
@php
    $serviceArticles = \App\Models\Article::published()
        ->with('articleCategory')
        ->latest('published_at')
        ->take(3)
        ->get();
@endphp
@if($serviceArticles->count())
<section class="py-16 md:py-20 bg-gradient-to-b from-gray-100 via-white to-gray-50 dark:bg-none dark:bg-[#061009] border-t border-gray-200 dark:border-white/5">
    <div class="container mx-auto px-4 lg:px-8 max-w-6xl">
        <div class="flex items-end justify-between mb-10 gap-4">
            <div>
                <span class="inline-block text-black dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-2">Wawasan Digital</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-black dark:text-white leading-tight">
                    Artikel &amp; <span class="text-[#009b4b] dark:text-[#9acb03]">Tips Terbaru</span>
                </h2>
                <p class="text-[11px] text-black/55 dark:text-white/45 mt-1 md:hidden">Geser ke samping untuk artikel lainnya&nbsp;&rarr;</p>
            </div>
            <a href="{{ route('articles') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-black dark:text-[#9acb03] border-b-2 border-black dark:border-[#9acb03] pb-1 hover:opacity-80 transition-opacity shrink-0">
                Lihat Semua Artikel
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar md:mx-0 md:px-0 md:scroll-px-0 md:py-0 md:grid md:grid-cols-3 md:gap-6 md:overflow-visible">
            @foreach($serviceArticles as $art)
            <article class="w-[82vw] max-w-[335px] shrink-0 snap-start md:w-auto md:max-w-none bg-white dark:bg-[#0d1f15] rounded-3xl overflow-hidden border border-gray-200 dark:border-white/5 flex flex-col group hover:-translate-y-1 transition-all duration-300 shadow-sm hover:shadow-xl">
                <div class="relative aspect-[16/10] overflow-hidden bg-gray-100 dark:bg-[#0a1f12]">
                    @if($art->featured_image)
                    <img src="{{ get_image_url($art->featured_image_thumb ?? $art->featured_image) }}"
                         alt="{{ $art->featured_image_alt ?: $art->title }}"
                         width="480" height="300"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                         loading="lazy" decoding="async">
                    @else
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03]">
                        <svg class="w-10 h-10 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                    @endif
                    <div class="absolute top-4 left-4 bg-white/95 dark:bg-[#0a1f12]/90 backdrop-blur-md px-3 py-1 rounded-full text-[11px] font-semibold text-black dark:text-[#9acb03] shadow-xs">
                        {{ $art->articleCategory?->name ?? $art->category ?? 'Digital Marketing' }}
                    </div>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="text-[11px] text-black/70 dark:text-white/40 mb-2 font-light">
                            {{ $art->published_at?->format('d M Y') ?? $art->created_at->format('d M Y') }}
                        </div>
                        <h3 class="font-bold text-black dark:text-white text-lg mb-3 dark:group-hover:text-[#9acb03] transition-colors line-clamp-2 leading-snug">
                            <a href="{{ route('articles.show', $art->slug) }}">{{ $art->title }}</a>
                        </h3>
                        <p class="text-xs text-black/80 dark:text-white/60 line-clamp-3 font-light leading-relaxed mb-6">
                            {{ $art->excerpt }}
                        </p>
                    </div>
                    <a href="{{ route('articles.show', $art->slug) }}" class="inline-flex items-center gap-1 text-xs font-bold text-black dark:text-[#9acb03] group-hover:translate-x-1 transition-transform">
                        Baca Selengkapnya
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif
