@extends('layouts.app')
@section('content')

{{-- HERO --}}
<section class="relative pt-40 pb-16 overflow-hidden bg-gradient-to-br from-gray-300 via-gray-100 to-gray-200 dark:bg-gradient-to-br dark:from-[#053d33] dark:via-[#075749] dark:to-[#0a6d58]">
    <div class="hidden dark:block absolute inset-0 opacity-[0.07]" style="background-image:linear-gradient(rgba(154,203,3,0.4) 1px,transparent 1px),linear-gradient(90deg,rgba(154,203,3,0.4) 1px,transparent 1px);background-size:48px 48px;"></div>
    <div class="hidden dark:block absolute top-0 right-0 w-96 h-96 rounded-full opacity-20 blur-3xl pointer-events-none" style="background:radial-gradient(circle,#9acb03,transparent);"></div>

    <div class="relative container mx-auto px-4 lg:px-8 max-w-6xl text-center">
        {{-- Breadcrumb (Identik dengan BreadcrumbList JSON-LD) --}}
        <nav class="flex items-center justify-center gap-2 text-black/65 dark:text-white/40 text-xs font-light mb-8 flex-wrap" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-black dark:hover:text-white transition-colors">Beranda</a>
            <svg class="w-3 h-3 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('articles') }}" class="hover:text-black dark:hover:text-white transition-colors">Artikel</a>
            @if($article->articleCategory)
                <svg class="w-3 h-3 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                @if($article->articleCategory->parent)
                    <a href="{{ route('articles.category', $article->articleCategory->parent->slug) }}" class="hover:text-black dark:hover:text-white transition-colors">{{ $article->articleCategory->parent->name }}</a>
                    <svg class="w-3 h-3 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                @endif
                <a href="{{ route('articles.category', $article->articleCategory->slug) }}" class="hover:text-black dark:hover:text-white transition-colors">{{ $article->articleCategory->name }}</a>
            @elseif($article->category)
                <svg class="w-3 h-3 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="hover:text-black dark:hover:text-white transition-colors">{{ $article->category }}</span>
            @endif
            <svg class="w-3 h-3 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-black dark:text-[#9acb03] font-medium truncate max-w-[200px] sm:max-w-xs">{{ str_replace([' — ', '—', '&mdash;'], [' - ', '-', '-'], $article->title) }}</span>
        </nav>

        {{-- Category tag --}}
        @php $catName = $article->articleCategory?->name ?? $article->category; @endphp
        @if($catName)
        <a href="{{ $article->articleCategory ? route('articles.category', $article->articleCategory->slug) : route('articles') }}"
           class="inline-flex items-center justify-center gap-1.5 text-xs font-semibold px-4 py-1.5 rounded-full mb-6 transition-opacity hover:opacity-80 mx-auto bg-white text-black border border-gray-300 dark:bg-[#9acb03]/15 dark:text-[#9acb03] dark:border-[#9acb03]/25">
            <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            {{ $catName }}
        </a>
        @endif

        <h1 class="text-3xl md:text-5xl font-bold text-black dark:text-white leading-tight mb-6 max-w-4xl mx-auto">{{ str_replace([' — ', '—', '&mdash;'], [' - ', '-', '-'], $article->title) }}</h1>

        @if($article->excerpt)
        <p class="text-black/80 dark:text-white/60 text-base md:text-lg font-light leading-relaxed max-w-2xl mb-8 mx-auto">{{ str_replace([' — ', '—', '&mdash;'], [' - ', '-', '-'], $article->excerpt) }}</p>
        @endif

        {{-- Meta + Share (Single-Line Capsule on Desktop, Clean Wrap on Mobile) --}}
        @php
            $isEdited = $article->updated_at && $article->published_at && $article->updated_at->gt($article->published_at->copy()->addMinutes(5));
        @endphp
        <div class="inline-flex flex-col lg:flex-row items-center justify-center gap-2.5 lg:gap-4 px-4 sm:px-5 lg:px-6 py-2.5 bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 rounded-2xl lg:rounded-full mt-8 backdrop-blur-md mx-auto shadow-md dark:shadow-xl max-w-full">
            <div class="flex flex-col lg:flex-row items-center justify-center gap-y-1.5 lg:gap-y-0 lg:gap-x-3.5 text-black/80 dark:text-white/65 text-[11px] sm:text-xs font-medium">
                <div class="flex items-center justify-center flex-wrap sm:flex-nowrap gap-x-2.5 sm:gap-x-3.5 gap-y-1">
                    <a href="{{ route('author.hvm') }}" class="inline-flex items-center gap-1 whitespace-nowrap hover:text-[#009b4b] dark:hover:text-[#9acb03] transition-colors" title="Penulis">
                        <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 shrink-0 text-black dark:text-[#9acb03]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>{{ $article->author_name ?: 'Tim HVM Digital' }}</span>
                    </a>
                    <span class="inline-flex items-center gap-1 whitespace-nowrap" title="Tanggal Publikasi">
                        <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 shrink-0 text-black dark:text-[#9acb03]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <time datetime="{{ $article->published_at?->toIso8601String() }}">{{ $article->published_at?->translatedFormat('d M Y') }}</time>
                    </span>
                    <span class="inline-flex items-center gap-1 whitespace-nowrap" title="Estimasi Waktu Baca">
                        <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 shrink-0 text-black dark:text-[#9acb03]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ $article->reading_time ?? 3 }} min read</span>
                    </span>
                </div>
                <div class="flex items-center justify-center flex-nowrap gap-x-3 sm:gap-x-3.5">
                    @if($isEdited)
                    <span class="inline-flex items-center gap-1 whitespace-nowrap text-black/75 dark:text-[#9acb03]" title="Tanggal Pembaruan Konten">
                        <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span>Diperbarui: <time datetime="{{ $article->updated_at->toIso8601String() }}">{{ $article->updated_at->translatedFormat('d M Y') }}</time></span>
                    </span>
                    @endif
                    <span class="inline-flex items-center gap-1 whitespace-nowrap" title="Jumlah Tayangan">
                        <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 shrink-0 text-black dark:text-[#9acb03]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span><span id="article-views-count" aria-label="Jumlah tayangan">-</span> views</span>
                    </span>
                </div>
            </div>
            
            <div class="w-full h-px lg:w-px lg:h-5 bg-gray-200 dark:bg-white/10 shrink-0"></div>

            @php $eu = urlencode(url()->current()); $et = urlencode($article->title); @endphp
            <div class="flex items-center gap-2 shrink-0 whitespace-nowrap">
                <span class="text-black/70 dark:text-white/40 text-[11px] font-semibold uppercase tracking-wider mr-0.5">Bagikan:</span>
                <button type="button" data-direct-wa="1" data-wa-url="https://wa.me/?text={{ $et }}%20{{ $eu }}"
                   class="w-8 h-8 rounded-full bg-gray-100 dark:bg-white/5 hover:bg-gradient-to-br hover:from-[#009b4b] hover:to-[#7de71e] dark:hover:bg-none dark:hover:bg-[#9acb03] flex items-center justify-center text-black hover:text-white dark:text-white dark:hover:text-[#053d33] transition-all border border-gray-200 dark:border-white/10 dark:hover:border-[#9acb03] hover:scale-110 cursor-pointer"
                   title="Share ke WhatsApp" aria-label="Share ke WhatsApp">
                    <svg class="w-4 h-4" aria-hidden="true" fill="currentColor"><use href="#icon-whatsapp"/></svg>
                </button>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $eu }}" target="_blank" rel="noopener noreferrer"
                   class="w-8 h-8 rounded-full bg-gray-100 dark:bg-white/5 hover:bg-gradient-to-br hover:from-[#009b4b] hover:to-[#7de71e] dark:hover:bg-none dark:hover:bg-[#9acb03] flex items-center justify-center text-black hover:text-white dark:text-white dark:hover:text-[#053d33] transition-all border border-gray-200 dark:border-white/10 dark:hover:border-[#9acb03] hover:scale-110" title="Share ke Facebook" aria-label="Share ke Facebook">
                    <svg class="w-4 h-4" aria-hidden="true" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <button type="button" onclick="copyArticleLink(this)"
                        class="w-8 h-8 rounded-full bg-gray-100 dark:bg-white/5 hover:bg-gradient-to-br hover:from-[#009b4b] hover:to-[#7de71e] dark:hover:bg-none dark:hover:bg-[#9acb03] flex items-center justify-center text-black hover:text-white dark:text-white dark:hover:text-[#053d33] transition-all border border-gray-200 dark:border-white/10 dark:hover:border-[#9acb03] hover:scale-110" title="Salin tautan artikel" aria-label="Salin tautan artikel">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                </button>
            </div>
        </div>

        {{-- Google Favorites / Preferred Source Pill (1 Style dengan Meta Capsule di atas) --}}
        <div class="mt-4 flex justify-center">
            <a href="https://www.google.com/preferences/favorites?q=hvm-digital.id"
               target="_blank"
               rel="noopener noreferrer"
               class="group relative overflow-hidden inline-flex items-center justify-center gap-2.5 px-5 py-2.5 rounded-full bg-white dark:bg-white/5 border border-gray-200 dark:border-white/15 backdrop-blur-md shadow-md dark:shadow-xl text-xs font-medium text-black dark:text-white hover:border-[#009b4b] dark:hover:border-[#9acb03] hover:-translate-y-0.5 transition-all">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.31 24 12 24z"/>
                    <path fill="#FBBC05" d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.98-3.09z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
                </svg>
                <span>Jadikan HVM Digital Sumber Pilihan di Google</span>
                <svg class="w-3.5 h-3.5 text-black/45 dark:text-white/50 group-hover:translate-x-0.5 group-hover:text-[#009b4b] dark:group-hover:text-[#9acb03] transition-all shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>



{{-- CONTENT --}}
<section class="py-16 bg-white dark:bg-[#0a1510]">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-[1fr_340px] gap-10 xl:gap-12">

                {{-- Article body --}}
                <div>
                    {{-- FEATURED IMAGE (Moved inside content column, 16:9 ratio + semantic figure/figcaption + srcset) --}}
                    @if($article->featured_image)
                    @php
                        $heroSrc = get_image_url($article->featured_image);
                        $heroSrcset = image_srcset($article->featured_image, [640, 960, 1200]);
                        $cleanHeroTitle = str_replace([' — ', '—', '&mdash;'], [' - ', '-', '-'], $article->title);
                        $cleanHeroAlt = trim(str_replace([' — ', '—', '&mdash;'], [' - ', '-', '-'], (string) ($article->featured_image_alt ?: $cleanHeroTitle)));
                    @endphp
                    <figure class="mb-8">
                        <div class="rounded-2xl overflow-hidden shadow-md aspect-video bg-card dark:bg-card-dark border border-theme">
                            <img src="{{ $heroSrc }}"
                                 @if($heroSrcset) srcset="{{ $heroSrcset }}" sizes="(max-width: 1024px) 100vw, 768px" @endif
                                 alt="{{ $cleanHeroAlt }}"
                                 width="1200" height="675"
                                 class="w-full h-full object-cover"
                                 loading="eager" fetchpriority="high" decoding="async">
                        </div>
                        <figcaption class="mt-2.5 text-center text-xs text-black/60 dark:text-white/50 font-light">
                            {{ $cleanHeroAlt }}
                        </figcaption>
                    </figure>
                    @endif

                    {{-- TOC Box (Server-Side Rendered, Collapsible Tutup/Buka) --}}
                    @if(isset($article->toc) && count($article->toc) > 0)
                    <div id="toc-container" x-data="{ openToc: true }" class="rounded-2xl p-5 sm:p-6 mb-8 border border-gray-200 dark:border-white/10 bg-gray-50 dark:bg-[#0d1f15]">
                        <button type="button"
                                @click="openToc = !openToc"
                                :aria-expanded="openToc.toString()"
                                class="w-full flex items-center justify-between gap-3 text-left cursor-pointer select-none">
                            <span class="text-black dark:text-white text-sm font-semibold tracking-widest uppercase flex items-center gap-2">
                                <svg class="w-5 h-5 text-black dark:text-[#9acb03]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                                Daftar Isi
                            </span>
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-black/65 dark:text-[#9acb03]">
                                <span x-text="openToc ? 'Tutup' : 'Buka'">Tutup</span>
                                <svg class="w-4 h-4 transition-transform duration-300" :class="openToc ? 'rotate-180' : ''" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </span>
                        </button>
                        <div x-show="openToc" x-collapse>
                            @php
                                $tocMainNum = 0;
                                $tocSubNum = 0;
                            @endphp
                            <ol class="list-none space-y-2 text-[15px] font-medium pt-4 mt-4 border-t border-gray-200/80 dark:border-white/10">
                                @foreach($article->toc as $item)
                                    @php
                                        $isSub = ($item['level'] ?? 2) > 2;
                                        if ($isSub) {
                                            $tocSubNum++;
                                            $letterIdx = (($tocSubNum - 1) % 26);
                                            $tocPrefix = chr(97 + $letterIdx) . '.';
                                        } else {
                                            $tocMainNum++;
                                            $tocSubNum = 0;
                                            $tocPrefix = $tocMainNum . '.';
                                        }
                                    @endphp
                                    <li style="margin-left: {{ $isSub ? '1.5rem' : '0' }};">
                                        <a href="#{{ $item['id'] }}" class="flex items-baseline gap-2.5 text-black/85 dark:text-gray-300 hover:text-black dark:hover:text-[#9acb03] transition-colors py-0.5 leading-snug">
                                            <span class="shrink-0 min-w-[1.4rem] font-semibold text-[#009b4b] dark:text-[#9acb03] tabular-nums">{{ $tocPrefix }}</span>
                                            <span>{{ $item['title'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                    @endif

                    <div class="prose-hvm" id="article-content">
                        {!! $article->parsed_content ?? Str::markdown($article->content ?? '') !!}
                    </div>

                    {{-- Tags --}}
                    @if($article->meta_keywords)
                    <div class="mt-10 pt-8 border-t border-gray-200 dark:border-white/5 flex flex-wrap gap-2">
                        @foreach(explode(',', $article->meta_keywords) as $kw)
                        <span class="text-xs bg-gray-100 dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/15 text-black dark:text-[#9acb03] px-3 py-1 rounded-full font-light">
                            #{{ trim($kw) }}
                        </span>
                        @endforeach
                    </div>
                    @endif

                    {{-- FAQS --}}
                    @if($article->faqs && is_array($article->faqs) && count($article->faqs) > 0)
                    <div class="mt-12">
                        <h2 class="text-2xl font-bold text-black dark:text-white mb-6">Pertanyaan Sering Diajukan (FAQ)</h2>
                        <div class="space-y-4">
                            @foreach($article->faqs as $index => $faq)
                            <details class="group bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-white/10 rounded-2xl overflow-hidden [&_summary::-webkit-details-marker]:hidden">
                                <summary class="flex items-center justify-between gap-4 p-5 cursor-pointer select-none">
                                    <h3 class="font-medium text-black dark:text-[#9acb03]">{{ str_replace([' — ', '—', '&mdash;'], [' - ', '-', '-'], $faq['question'] ?? '') }}</h3>
                                    <span class="shrink-0 w-6 h-6 rounded-full bg-gray-100 dark:bg-white/5 flex items-center justify-center text-black dark:text-[#9acb03] group-open:-rotate-180 transition-transform duration-300">
                                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </span>
                                </summary>
                                <div class="px-5 pb-5 text-black/80 dark:text-gray-300 font-light leading-relaxed text-sm">
                                    {{ str_replace([' — ', '—', '&mdash;'], [' - ', '-', '-'], $faq['answer'] ?? '') }}
                                </div>
                            </details>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Author box --}}
                    @php
                        $faviconUrl = setting('favicon') ? get_image_url(setting('favicon')) : asset('favicon.ico');
                    @endphp
                    <a href="{{ route('author.hvm') }}"
                       class="mt-12 p-6 rounded-2xl bg-gray-50 dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/10 hover:border-gray-300 dark:hover:border-[#9acb03]/30 flex gap-4 items-start transition-colors">
                        <img src="{{ $faviconUrl }}" alt="Logo HVM Digital" width="48" height="48" loading="lazy" decoding="async"
                             class="w-12 h-12 rounded-xl object-cover shrink-0 border border-gray-200 dark:border-[#9acb03]/10">
                        <div>
                            <p class="font-semibold text-black dark:text-white text-sm mb-1">{{ $article->author_name ?: 'Tim HVM Digital' }}</p>
                            <p class="text-black/80 dark:text-gray-400 text-xs font-light leading-relaxed">
                                Ditulis oleh tim editorial &amp; praktisi HVM Digital - agensi One-Stop Digital Marketing &amp; IT Solution di Surabaya &amp; Bekasi. Lihat profil lengkap &amp; artikel lainnya &rarr;
                            </p>
                        </div>
                    </a>

                    {{-- Share + Google Favorites Dual Card (Kiri-Kanan Proporsional & Mobile Friendly) --}}
                    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Card Kiri: Bagikan Artikel --}}
                        <div class="h-full p-5 rounded-2xl bg-gray-50 dark:bg-[#0d1f15] border border-gray-200 dark:border-white/10 flex flex-col justify-between gap-4">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#009b4b] dark:text-[#9acb03] mb-1">Bagikan Artikel</p>
                                <p class="text-sm font-normal text-black/80 dark:text-gray-300 leading-relaxed">
                                    Artikel ini bermanfaat? Bagikan ke rekan bisnis atau tim Anda sekarang!
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                <button type="button" data-direct-wa="1" data-wa-url="https://wa.me/?text={{ $et }}%20{{ $eu }}"
                                   class="inline-flex items-center justify-center gap-2 text-xs font-semibold px-4 py-2.5 rounded-full border border-gray-300 text-black hover:bg-gradient-to-r hover:from-[#009b4b] hover:to-[#7de71e] hover:text-white hover:border-transparent dark:border-[#9acb03]/30 dark:text-[#9acb03] dark:hover:bg-none dark:hover:bg-[#9acb03] dark:hover:text-[#053d33] transition-all cursor-pointer">
                                    <svg class="w-3.5 h-3.5 shrink-0" aria-hidden="true" fill="currentColor"><use href="#icon-whatsapp"/></svg>
                                    <span>Bagikan WhatsApp</span>
                                </button>
                                <button type="button" onclick="copyArticleLink(this)"
                                        class="inline-flex items-center justify-center gap-1.5 text-xs font-medium px-3.5 py-2.5 rounded-full border border-gray-300 dark:border-white/15 text-black/80 dark:text-gray-300 hover:border-black dark:hover:border-[#9acb03] transition-colors cursor-pointer"
                                        title="Salin tautan artikel">
                                    <svg class="w-3.5 h-3.5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    <span>Salin Link</span>
                                </button>
                            </div>
                        </div>

                        {{-- Card Kanan: Jadikan Sumber Pilihan di Google --}}
                        <div class="h-full p-5 rounded-2xl bg-gray-50 dark:bg-[#0d1f15] border border-gray-200 dark:border-white/10 flex flex-col justify-between gap-4">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#009b4b] dark:text-[#9acb03] mb-1">Google Favorites</p>
                                <p class="text-sm font-normal text-black/80 dark:text-gray-300 leading-relaxed">
                                    Dapatkan update artikel &amp; insight strategi digital terbaru HVM Digital di Google Anda.
                                </p>
                            </div>
                            <div class="flex items-center pt-1">
                                <a href="https://www.google.com/preferences/favorites?q=hvm-digital.id"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center justify-center gap-2 text-xs font-semibold px-4 py-2.5 rounded-full bg-white dark:bg-white/5 border border-gray-300 dark:border-white/15 text-black dark:text-white hover:border-[#009b4b] dark:hover:border-[#9acb03] shadow-xs transition-all">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                        <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/>
                                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.31 24 12 24z"/>
                                        <path fill="#FBBC05" d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.98-3.09z"/>
                                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
                                    </svg>
                                    <span>Sumber Pilihan di Google</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Sidebar --}}
                <aside class="space-y-6">
                    {{-- CTA Box 4:3 Landscape (Digital Marketing Pengusaha Indonesia) --}}
                    <div class="relative overflow-hidden rounded-2xl aspect-[4/3] w-full max-w-md mx-auto lg:max-w-none p-5 sm:p-6 flex flex-col justify-between bg-gradient-to-br from-[#009b4b] via-[#1aa843] to-[#7de71e] dark:from-[#053d33] dark:via-[#075749] dark:to-[#0d6f56] shadow-[0_16px_40px_rgba(0,155,75,0.25)] dark:shadow-[0_16px_40px_rgba(0,0,0,0.45)] border border-white/25 dark:border-[#9acb03]/20 text-left">
                        <div class="hidden dark:block absolute -top-10 -right-10 w-36 h-36 rounded-full bg-[#9acb03]/15 blur-2xl pointer-events-none"></div>
                        <div class="relative z-10 flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/20 backdrop-blur-sm text-white dark:text-[#9acb03] text-[10px] font-bold tracking-widest uppercase">
                                <span class="w-1.5 h-1.5 rounded-full bg-white dark:bg-[#9acb03] animate-pulse"></span>
                                Scale Up Bisnis Anda
                            </span>
                            <div class="w-8 h-8 rounded-xl bg-white/20 dark:bg-[#9acb03]/20 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-white dark:text-[#9acb03]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            </div>
                        </div>
                        <div class="relative z-10 my-auto py-1">
                            <p class="text-white font-bold text-base sm:text-lg leading-snug mb-1.5">
                                Saatnya Bisnis Anda Banjir Order &amp; Naik Kelas!
                            </p>
                            <p class="text-white/90 dark:text-white/80 text-xs font-light leading-relaxed line-clamp-2">
                                Eksekusi Website, SEO &amp; Iklan Digital bareng partner agensi tepercaya pengusaha Indonesia.
                            </p>
                        </div>
                        <div class="relative z-10">
                            <button type="button"
                               data-wa-url="{{ wa_link('Halo HVM Digital, saya pengusaha yang baru membaca artikel "'.$article->title.'" dan ingin konsultasi scale up bisnis') }}"
                               onclick="trackWaClick('article-sidebar-cta')"
                               class="group flex items-center justify-between w-full bg-white text-black dark:text-[#053d33] dark:bg-gradient-to-r dark:from-[#9acb03] dark:to-[#b8e832] font-bold text-xs sm:text-sm px-4 py-2.5 sm:py-3 rounded-xl hover:scale-[1.02] transition-all shadow-md cursor-pointer">
                                <span>Konsultasi Gratis Sekarang</span>
                                <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </div>
                    </div>

                    {{-- Related --}}
                    @if($related->count())
                    <div class="bg-card dark:bg-card-dark rounded-2xl p-6 border border-theme shadow-sm">
                        <p class="text-fg text-xs font-bold tracking-widest uppercase mb-5 flex items-center gap-2">
                            <svg class="w-4 h-4 text-black dark:text-lime" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            Artikel Terkait
                        </p>
                        <div class="space-y-4">
                            @foreach($related as $rel)
                            <a href="{{ route('articles.show', $rel->slug) }}"
                               class="group flex gap-4 items-start pb-4 border-b border-theme last:border-0 last:pb-0">
                                <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0 shadow-sm">
                                    @if($rel->featured_image)
                                    <img src="{{ get_image_url($rel->featured_image_thumb ?? $rel->featured_image) }}"
                                         alt="{{ $rel->featured_image_alt ?: $rel->title }}"
                                         width="64" height="64"
                                         loading="lazy" decoding="async"
                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    @else
                                    <div class="w-full h-full bg-brand-gradient"></div>
                                    @endif
                                </div>
                                <div class="min-w-0 pt-0.5">
                                    <p class="text-fg font-semibold text-sm leading-snug line-clamp-2 dark:group-hover:text-lime transition-colors duration-300">{{ $rel->title }}</p>
                                    <p class="text-muted text-[11px] mt-1.5">{{ $rel->published_at?->translatedFormat('d F Y') }}</p>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </aside>
            </div>
        </div>
    </div>
</section>

{{-- SECTION PORTOFOLIO WEBSITE (Khusus Artikel Kategori Website) --}}
@if(isset($websitePortfolios) && $websitePortfolios->count() > 0)
@include('pages.partials.portfolio-grid', [
    'portfolios'  => $websitePortfolios,
    'serviceName' => 'Website HVM Digital',
    'serviceSlug' => 'jasa-website',
])
@endif

{{-- SECTION LAYANAN HVM DIGITAL (Identik dengan Home sebelum Footer) --}}
@include('pages.partials.about-services')

@section('floating_bottom')
<div id="hvm-article-scroll-top"
     style="display:none; opacity:0; transform:translateY(10px); transition:opacity 0.25s ease, transform 0.25s ease;"
     class="flex items-center gap-2.5">
    <span id="hvm-scroll-pct-label"
          class="hidden sm:inline-flex items-center px-3.5 py-2 rounded-full text-xs font-semibold bg-white text-black border border-gray-200 dark:bg-[#0d1f15] dark:text-[#9acb03] dark:border-[#9acb03]/25 shadow-lg whitespace-nowrap pointer-events-none">
        Ke Atas &middot; <span id="hvm-scroll-pct-text" class="ml-1 tabular-nums">0%</span>
    </span>
    <button type="button"
            onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
            aria-label="Gulir kembali ke atas"
            title="Kembali ke atas"
            class="group relative w-[54px] h-[54px] rounded-full bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-white/15 shadow-[0_8px_24px_rgba(0,0,0,0.16)] flex items-center justify-center hover:scale-105 active:scale-95 transition-transform cursor-pointer">
        <svg class="w-[54px] h-[54px] -rotate-90" viewBox="0 0 54 54" aria-hidden="true">
            <circle cx="27" cy="27" r="23" fill="none" stroke="currentColor" stroke-width="3"
                    class="text-gray-200 dark:text-white/10"/>
            <circle id="hvm-scroll-ring" cx="27" cy="27" r="23" fill="none" stroke="url(#hvmScrollGrad)" stroke-width="3.2"
                    stroke-linecap="round"
                    stroke-dasharray="144.51"
                    stroke-dashoffset="144.51"/>
            <defs>
                <linearGradient id="hvmScrollGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#009b4b"/>
                    <stop offset="100%" stop-color="#7de71e"/>
                </linearGradient>
            </defs>
        </svg>
        <span class="absolute inset-0 flex flex-col items-center justify-center text-black dark:text-[#9acb03]">
            <svg class="w-4 h-4 group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/>
            </svg>
            <span id="hvm-scroll-pct-mini" class="text-[9px] font-bold leading-none tabular-nums sm:hidden">0%</span>
        </span>
    </button>
</div>
@endsection

@push('scripts')
<script>
function copyArticleLink(btnEl) {
    const btn = btnEl || document.querySelector('[aria-label="Salin tautan artikel"]');
    navigator.clipboard.writeText(window.location.href).then(() => {
        if (!btn) return;
        const orig = btn.innerHTML;
        btn.innerHTML = '<svg class="w-4 h-4 text-[#009b4b] dark:text-[#9acb03]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
        setTimeout(() => btn.innerHTML = orig, 2000);
    });
}

document.addEventListener('DOMContentLoaded', function () {
    // Progressive WebMCP tool registration (zero external dependency, active only on supporting browsers)
    try {
        const modelCtx = document.modelContext || navigator.modelContext;
        if (modelCtx && typeof modelCtx.registerTool === 'function') {
            modelCtx.registerTool({
                name: 'shareArticle',
                description: 'Salin tautan atau buat URL bagikan WhatsApp untuk artikel ini.',
                inputSchema: {
                    type: 'object',
                    properties: {
                        channel: { type: 'string', enum: ['clipboard', 'whatsapp'] }
                    }
                },
                execute: async function (args) {
                    const ch = (args && args.channel) || 'clipboard';
                    if (ch === 'whatsapp') {
                        return { shareUrl: 'https://wa.me/?text=' + encodeURIComponent(document.title + ' ' + window.location.href) };
                    }
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        await navigator.clipboard.writeText(window.location.href);
                    }
                    return { copied: true, url: window.location.href };
                }
            });
        }
    } catch (e) {}

    const viewsEl = document.getElementById('article-views-count');
    if (!viewsEl) return;
    setTimeout(async function () {
        try {
            const csrfToken = window.getHvmCsrfToken
                ? await window.getHvmCsrfToken()
                : (document.querySelector('meta[name="csrf-token"]')?.content || '');
            if (!csrfToken) return;
            const res = await fetch('{{ route('articles.view', $article->slug) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });
            if (!res.ok) return;
            const data = await res.json();
            if (data && typeof data.views === 'number') {
                viewsEl.textContent = new Intl.NumberFormat().format(data.views);
            }
        } catch (e) {}
    }, 1200);

    // 1. Watermark Copy-Paste Isi Konten Artikel (seperti Detik)
    const articleBodyEl = document.getElementById('article-content');
    if (articleBodyEl) {
        articleBodyEl.addEventListener('copy', function (e) {
            const sel = window.getSelection();
            if (!sel || sel.isCollapsed) return;
            const rawSelected = sel.toString().trim();
            if (rawSelected.length < 40) return;

            const artTitle = {!! json_encode(str_replace([' — ', '—', '&mdash;'], [' - ', '-', '-'], $article->title), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!};
            const artUrl   = window.location.href.split('#')[0];
            const plainAttribution = `\n\nBaca artikel HVM Digital, "${artTitle}" selengkapnya ${artUrl}.`;

            let htmlFragment = '';
            try {
                const container = document.createElement('div');
                for (let i = 0; i < sel.rangeCount; i++) {
                    container.appendChild(sel.getRangeAt(i).cloneContents());
                }
                htmlFragment = container.innerHTML;
            } catch (err) {
                htmlFragment = '';
            }

            if (e.clipboardData) {
                e.preventDefault();
                e.clipboardData.setData('text/plain', sel.toString() + plainAttribution);
                if (htmlFragment !== '') {
                    const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
                    const htmlAttribution = `<p style="margin-top:12px;">Baca artikel HVM Digital, &ldquo;<a href="${esc(artUrl)}">${esc(artTitle)}</a>&rdquo; selengkapnya <a href="${esc(artUrl)}">${esc(artUrl)}</a>.</p>`;
                    e.clipboardData.setData('text/html', htmlFragment + htmlAttribution);
                }
            }
        });
    }

    // 2. Floating Interactive Scroll-to-Top + Progress Ring (Stacked di bawah tombol Konsultasi Gratis)
    const scrollWrap = document.getElementById('hvm-article-scroll-top');
    const scrollRing = document.getElementById('hvm-scroll-ring');
    const pctText    = document.getElementById('hvm-scroll-pct-text');
    const pctMini    = document.getElementById('hvm-scroll-pct-mini');
    if (scrollWrap && scrollRing) {
        const circumference = 2 * Math.PI * 23;
        scrollRing.style.strokeDasharray = circumference.toFixed(2);
        let hideTimer = null;

        const updateScrollWidget = () => {
            const scrollTop = window.scrollY || document.documentElement.scrollTop || 0;
            const docHeight = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
            const pct = Math.min(100, Math.max(0, Math.round((scrollTop / docHeight) * 100)));

            scrollRing.style.strokeDashoffset = (circumference * (1 - pct / 100)).toFixed(2);
            if (pctText) pctText.textContent = pct + '%';
            if (pctMini) pctMini.textContent = pct + '%';

            if (scrollTop >= 260) {
                if (hideTimer) { clearTimeout(hideTimer); hideTimer = null; }
                if (scrollWrap.style.display === 'none') {
                    scrollWrap.style.display = 'flex';
                    requestAnimationFrame(() => {
                        scrollWrap.style.opacity = '1';
                        scrollWrap.style.transform = 'translateY(0)';
                    });
                } else {
                    scrollWrap.style.opacity = '1';
                    scrollWrap.style.transform = 'translateY(0)';
                }
            } else {
                scrollWrap.style.opacity = '0';
                scrollWrap.style.transform = 'translateY(10px)';
                if (!hideTimer && scrollWrap.style.display !== 'none') {
                    hideTimer = setTimeout(() => {
                        if ((window.scrollY || 0) < 260) {
                            scrollWrap.style.display = 'none';
                        }
                        hideTimer = null;
                    }, 240);
                }
            }
        };

        window.addEventListener('scroll', updateScrollWidget, { passive: true });
        updateScrollWidget();
    }
});
</script>
@endpush

@endsection
