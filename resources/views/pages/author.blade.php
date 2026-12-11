@extends('layouts.app')
@section('content')

<section class="relative pt-40 pb-16 overflow-hidden bg-gradient-to-br from-gray-300 via-gray-100 to-gray-200 dark:bg-gradient-to-br dark:from-[#053d33] dark:via-[#075749] dark:to-[#0a6d58]">
    <div class="hidden dark:block absolute inset-0 opacity-[0.07]" style="background-image:linear-gradient(rgba(154,203,3,0.4) 1px,transparent 1px),linear-gradient(90deg,rgba(154,203,3,0.4) 1px,transparent 1px);background-size:48px 48px;"></div>

    <div class="relative container mx-auto px-4 lg:px-8 max-w-4xl text-center">
        <nav class="flex items-center justify-center gap-2 text-black/65 dark:text-white/40 text-xs font-light mb-8 flex-wrap" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-black dark:hover:text-white transition-colors">Beranda</a>
            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('articles') }}" class="hover:text-black dark:hover:text-white transition-colors">Artikel</a>
            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-black dark:text-[#9acb03] font-medium">Tim HVM Digital</span>
        </nav>

        @php
            $faviconUrl = setting('favicon') ? get_image_url(setting('favicon')) : asset('images/logohvm.png');
        @endphp
        <img src="{{ $faviconUrl }}" alt="Tim Editorial HVM Digital" width="72" height="72"
             class="w-18 h-18 rounded-2xl object-cover mx-auto mb-5 border-2 border-white shadow-md">

        <span class="inline-block text-xs font-semibold tracking-widest uppercase text-black dark:text-[#9acb03] mb-3">Profil Penulis &amp; Tim Editorial</span>
        <h1 class="text-3xl md:text-5xl font-bold text-black dark:text-white leading-tight mb-4">Tim HVM Digital</h1>
        <p class="text-black/80 dark:text-white/75 text-base md:text-lg font-light leading-relaxed max-w-2xl mx-auto mb-6">
            Tim praktisi SEO, Web Development, UI/UX, dan Digital Marketing di Harbour Visionary Minds (HVM Digital), berbasis di Surabaya &amp; Bekasi. Setiap panduan disusun berdasarkan riset lapangan serta pengalaman menangani ratusan proyek bisnis Indonesia.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-3 text-xs font-medium">
            <a href="https://www.instagram.com/hvmdigital.id" target="_blank" rel="noopener noreferrer"
               class="px-4 py-2 rounded-full bg-white dark:bg-white/10 text-black dark:text-white border border-gray-200 dark:border-white/15 hover:scale-105 transition-transform">Instagram</a>
            <a href="https://www.tiktok.com/@hvmdigital.id" target="_blank" rel="noopener noreferrer"
               class="px-4 py-2 rounded-full bg-white dark:bg-white/10 text-black dark:text-white border border-gray-200 dark:border-white/15 hover:scale-105 transition-transform">TikTok</a>
            <a href="https://www.linkedin.com/company/hvm-digital-id" target="_blank" rel="noopener noreferrer"
               class="px-4 py-2 rounded-full bg-white dark:bg-white/10 text-black dark:text-white border border-gray-200 dark:border-white/15 hover:scale-105 transition-transform">LinkedIn</a>
            <a href="https://www.threads.net/@hvmdigital" target="_blank" rel="noopener noreferrer"
               class="px-4 py-2 rounded-full bg-white dark:bg-white/10 text-black dark:text-white border border-gray-200 dark:border-white/15 hover:scale-105 transition-transform">Threads</a>
        </div>
    </div>
</section>

<section class="py-16 bg-white dark:bg-[#0a1510]">
    <div class="container mx-auto px-4 lg:px-8 max-w-6xl">
        <h2 class="text-2xl md:text-3xl font-bold text-black dark:text-white mb-8">Artikel Terbaru oleh Tim HVM Digital</h2>
        @if($articles->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($articles as $article)
                @include('articles._card', ['article' => $article])
            @endforeach
        </div>
        @endif
    </div>
</section>

@endsection
