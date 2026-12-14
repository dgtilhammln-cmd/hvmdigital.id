<section class="py-16 bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:bg-gradient-to-br dark:from-[#053d33] dark:to-[#075749]">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-12">
            <span class="inline-block text-white/90 dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-3">Alur Kerja</span>
            <h2 class="text-2xl md:text-3xl font-bold text-white mb-3">Proses Kerja Kami</h2>
            <p class="text-white/90 dark:text-white/50 font-light text-sm">Transparan, terstruktur, dan berorientasi hasil</p>
        </div>
        @php
        $isSeoProcess = ($serviceType ?? 'website') === 'seo';
        $steps = $isSeoProcess ? [
            ['num'=>'01','icon'=>'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z','title'=>'Audit & Riset Keyword','desc'=>'Audit teknis website, pemetaan kompetitor lokal, dan riset kata kunci buyer intent bernilai tinggi.'],
            ['num'=>'02','icon'=>'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4','title'=>'Technical & On-Page SEO','desc'=>'Perbaikan kecepatan, struktur URL, internal linking, meta tags, dan pemasangan schema markup AEO/GEO.'],
            ['num'=>'03','icon'=>'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z','title'=>'Konten & Authority','desc'=>'Produksi artikel pilar otoritatif, optimasi Google Business Profile, dan penguatan backlink berkualitas.'],
            ['num'=>'04','icon'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z','title'=>'Monitoring & Scale Up','desc'=>'Laporan rutin perkembangan ranking, trafik organik, impresi Search Console, dan konversi prospek.'],
        ] : [
            ['num'=>'01','icon'=>'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z','title'=>'Desain & Wireframe','desc'=>'Merancang tampilan dan struktur halaman sesuai brand dan target audiens bisnis Anda.'],
            ['num'=>'02','icon'=>'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4','title'=>'Development','desc'=>'Membangun website dengan kode bersih, cepat, mobile-friendly, dan siap SEO sejak hari pertama.'],
            ['num'=>'03','icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z','title'=>'Revisi & Testing','desc'=>'Revisi hingga 3x dan testing menyeluruh di semua perangkat - desktop, tablet, dan mobile.'],
            ['num'=>'04','icon'=>'M15 11a3 3 0 11-6 0 3 3 0 016 0zm6 0c0 7-7 13-9 13S3 18 3 11a9 9 0 0118 0z','title'=>'Launch & Support','desc'=>'Website live! Support teknis 30 hari pasca peluncuran dan panduan pengelolaan konten.'],
        ];
        @endphp
        <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-2 pb-6 -mx-4 px-4 scroll-px-4 scroll-smooth no-scrollbar sm:mx-0 sm:px-0 sm:scroll-px-0 sm:py-0 sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:gap-5 sm:overflow-visible">
            @foreach($steps as $i => $step)
            <div class="relative w-[78vw] max-w-[300px] shrink-0 snap-start sm:w-auto sm:max-w-none bg-gradient-to-br from-white via-gray-50 to-gray-100 dark:bg-none dark:bg-white/5 border border-white/60 dark:border-white/10 rounded-2xl p-6 sm:p-7 shadow-lg hover:shadow-2xl dark:hover:bg-white/10 dark:hover:border-[#9acb03]/30 transition-all group">
                {{-- Connector line --}}
                @if($i < count($steps)-1)
                <div class="hidden lg:block absolute top-10 -right-2.5 w-5 h-0.5 bg-white/50 dark:bg-[#9acb03]/20 z-10"></div>
                @endif
                <div class="text-5xl font-bold mb-4 text-black/15 dark:text-[#9acb03]/20">{{ $step['num'] }}</div>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-4 bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:bg-none dark:bg-[#9acb03]/15">
                    <svg class="w-5 h-5 text-white dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $step['icon'] }}"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-black dark:text-white mb-2 text-sm">{{ $step['title'] }}</h3>
                <p class="text-black/80 dark:text-white/50 text-xs font-light leading-relaxed">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
