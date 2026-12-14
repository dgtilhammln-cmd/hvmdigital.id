{{-- ===== MERGED FAQ - Longtext deep Q&A with old city-faq design ===== --}}
{{-- Menggabungkan city-faq dan city-longtext jadi 1 section dengan desain AlpineJS --}}
@php
$isSeoFaq = ($serviceType ?? 'website') === 'seo';
$kota     = $cityConfig['name'];
$province = $cityConfig['province'];
$harga    = $profile['harga_mulai'] ?? 'Rp 9,25 juta/tahun';
$area1    = $cityConfig['nearby'][0] ?? $kota;
$area2    = $cityConfig['nearby'][1] ?? $cityConfig['province'];

// Priority: profile-specific FAQs first (untuk landing Website)
$profileFaqs = $isSeoFaq ? [] : config("city-profiles.{$city}.faqs", []);
$profileObjs = collect($profileFaqs)->map(fn($f) => (object)['question'=>$f['q'],'answer'=>$f['a']]);

// Deep longtext FAQs - unique per city & service type
$longtextFaqs = $isSeoFaq ? collect([
    (object)[
        'question' => "Berapa biaya jasa SEO di {$kota}?",
        'answer'   => "Investasi jasa SEO HVM Digital untuk bisnis di {$kota} dimulai dari Rp 2,5 juta/bulan (Starter SEO), Rp 4,5 juta/bulan (Growth SEO), hingga Rp 8,5 juta/bulan (Authority SEO) serta opsi Custom sesuai tingkat kompetisi kata kunci. Anda akan mendapat riset keyword buyer intent, optimasi on-page, technical SEO, konten otoritatif, dan laporan progres transparan.",
    ],
    (object)[
        'question' => "Berapa lama hasil optimasi SEO di {$kota} mulai terlihat di Google?",
        'answer'   => "Untuk kata kunci lokal {$kota}, {$area1}, dan sekitarnya, pergerakan impresi dan peringkat di Google Search Console umumnya mulai terlihat dalam 4–8 minggu, dengan pertumbuhan trafik organik yang lebih signifikan di bulan ke-3 hingga ke-6 menggunakan teknik White-Hat SEO yang aman jangka panjang.",
    ],
    (object)[
        'question' => "Apakah layanan SEO ini sudah termasuk GEO (ChatGPT, Gemini, & AI Search)?",
        'answer'   => "Ya, kami menyematkan struktur Schema Markup (JSON-LD), FAQ kontekstual, serta penulisan entitas otoritatif agar bisnis Anda di {$kota} tidak hanya bersaing di halaman 1 Google, tetapi juga berpeluang tinggi dikutip oleh mesin pencari AI seperti ChatGPT, Google Gemini, dan Perplexity.",
    ],
    (object)[
        'question' => "Bagaimana jika website perusahaan kami di {$kota} saat ini lambat atau belum SEO-friendly?",
        'answer'   => "Pada bulan pertama, tim developer dan spesialis SEO kami akan melakukan audit teknis menyeluruh (Core Web Vitals, kecepatan muat, metadata, sitemap, dan indeksasi Google). Perbaikan on-page dan teknis akan dikerjakan langsung sebelum kampanye konten berjalan penuh.",
    ],
    (object)[
        'question' => "Apakah HVM Digital melayani konsultasi SEO untuk klien {$kota} secara online maupun tatap muka?",
        'answer'   => "Ya! Seluruh proses koordinasi, pemaparan audit SEO, dan review laporan bulanan dapat dilakukan secara online via WhatsApp, Zoom, atau Google Meet. Untuk wilayah Surabaya dan sekitarnya maupun proyek korporat tertentu di {$kota}, konsultasi langsung juga dapat dijadwalkan sesuai kesepakatan.",
    ],
]) : collect([
    (object)[
        'question' => "Berapa harga jasa pembuatan website di {$kota}?",
        'answer'   => "Paket pembuatan website profesional HVM Digital di {$kota} tersedia mulai Paket Starter Rp 9.250.000/tahun (hemat 30% dari Rp 13.200.000), Professional Rp 12.500.000/tahun, hingga Enterprise Rp 16.000.000/tahun serta paket Custom. Seluruh paket sudah termasuk domain, hosting, SSL, admin panel, serta dukungan teknis tanpa biaya tersembunyi.",
    ],
    (object)[
        'question' => "Apa keuntungan membuat website untuk bisnis di {$kota}?",
        'answer'   => "Bisnis di {$kota} menghadapi persaingan yang makin ketat dari pemain lokal maupun brand nasional. Website profesional memberikan beberapa keunggulan krusial: bisnis terlihat kredibel di mata calon pelanggan {$kota} yang mencari lewat Google, bekerja 24 jam sebagai salesman otomatis, dan menghasilkan traffic organik dari pencarian lokal {$kota} tanpa biaya iklan tambahan. HVM Digital sudah membuktikan ini dengan ratusan klien dari berbagai industri di {$kota} dan {$area1}.",
    ],
    (object)[
        'question' => "Apakah website HVM Digital sudah SEO-friendly untuk pencarian di {$kota}?",
        'answer'   => "Ya - SEO adalah fondasi wajib di setiap project HVM Digital. Setiap website untuk klien {$kota} sudah dilengkapi: meta title dan description spesifik {$kota}, schema markup LocalBusiness dengan GPS akurat, struktur heading H1–H3 yang benar, kecepatan loading di bawah 2 detik, dan sitemap XML otomatis. Ini memastikan Google memahami bahwa bisnis Anda relevan untuk pencarian di {$kota}, {$area1}, {$area2}, dan sekitarnya. Rata-rata klien mulai muncul halaman 1 Google dalam 1–3 bulan.",
    ],
    (object)[
        'question' => "Berapa lama pembuatan website untuk bisnis di {$kota}?",
        'answer'   => "Timeline HVM Digital untuk klien {$kota}: landing page 5–7 hari kerja, company profile (5 halaman) 7–14 hari, toko online 14–21 hari, sistem custom 30–60 hari. Sebelum project mulai, Anda menerima jadwal milestone yang jelas: mockup, development, revisi, dan launch. Kami memberikan laporan progress berkala untuk project jangka panjang.",
    ],
    (object)[
        'question' => "Bagaimana langkah-langkah pembuatan website di HVM Digital?",
        'answer'   => "Proses kerja kami untuk klien {$kota}: (1) Konsultasi Gratis via WhatsApp, Zoom, atau tatap muka. (2) Proposal detail dengan harga, timeline, dan scope kerja jelas. (3) Desain mockup sesuai brand Anda - bisa direvisi sebelum development. (4) Development dengan kode bersih, cepat, mobile-friendly. (5) Revisi gratis hingga 3x. (6) Launch dan training kelola konten mandiri. (7) Support teknis 30 hari pasca-launch.",
    ],
    (object)[
        'question' => "Apakah saya bisa kelola sendiri website yang dibuat HVM Digital?",
        'answer'   => "Tentu. Website kami dilengkapi CMS yang mudah digunakan tanpa pengetahuan teknis - ubah teks, ganti gambar, tambah produk, dan posting artikel secara mandiri. Kami sediakan video tutorial dan dokumentasi tertulis khusus untuk bisnis {$kota} Anda. Urusan teknis seperti update sistem, backup, dan keamanan server kami tangani otomatis sebagai bagian maintenance.",
    ],
    (object)[
        'question' => "Apakah HVM Digital melayani klien {$kota} secara online?",
        'answer'   => "Ya! Seluruh proses - konsultasi, desain, revisi, serah terima - dilakukan via WhatsApp, Zoom, dan Google Meet. Klien {$kota} tidak perlu datang ke Surabaya. Kami juga bisa meeting offline di {$kota} untuk project enterprise dengan perjanjian.",
    ],
]);

// Smart Semantic Deduplicator to avoid duplicate/overlapping intents
$allFaqs = collect();
foreach ($profileObjs as $p) {
    $allFaqs->push($p);
}

foreach ($longtextFaqs as $l) {
    $isDup = false;
    $lLower = strtolower($l->question);
    
    foreach ($allFaqs as $a) {
        $aLower = strtolower($a->question);
        
        // 1. Match Biaya / Harga
        if ((str_contains($lLower, 'harga') || str_contains($lLower, 'biaya')) && (str_contains($aLower, 'harga') || str_contains($aLower, 'biaya'))) {
            $isDup = true;
            break;
        }
        
        // 2. Match Layanan Online / Lokasi / Kantor
        if ((str_contains($lLower, 'online') || str_contains($lLower, 'melayani') || str_contains($lLower, 'kantor')) && 
            (str_contains($aLower, 'online') || str_contains($aLower, 'melayani') || str_contains($aLower, 'kantor'))) {
            $isDup = true;
            break;
        }
        
        // 3. Match Durasi / Waktu / Lama
        if ((str_contains($lLower, 'lama') || str_contains($lLower, 'durasi') || str_contains($lLower, 'waktu')) && 
            (str_contains($aLower, 'lama') || str_contains($aLower, 'durasi') || str_contains($aLower, 'waktu'))) {
            $isDup = true;
            break;
        }
        
        // 4. Match SEO / Google Search
        if ((str_contains($lLower, 'seo') || str_contains($lLower, 'google')) && 
            (str_contains($aLower, 'seo') || str_contains($aLower, 'google'))) {
            $isDup = true;
            break;
        }
    }
    
    if (!$isDup) {
        $allFaqs->push($l);
    }
}
@endphp

@if($allFaqs->count() > 0)
<section class="py-16 md:py-20 bg-gradient-to-b from-gray-50 to-white dark:bg-none dark:bg-[#061009]" x-data="{ open: null }" id="faq">
    <div class="container mx-auto px-4 lg:px-8 max-w-3xl">
        <div class="text-center mb-10">
            <span class="inline-block text-black dark:text-[#9acb03] text-xs font-semibold tracking-widest uppercase mb-3">Pertanyaan Umum</span>
            <h2 class="text-2xl md:text-3xl font-bold text-black dark:text-white mb-3">
                FAQ - {{ $isSeoFaq ? 'Jasa SEO' : 'Jasa Website' }} {{ $kota }}
            </h2>
            <p class="text-black/80 dark:text-gray-400 text-sm font-light">
                Pertanyaan yang paling sering ditanyakan calon klien di {{ $kota }} dan {{ $province }}
            </p>
        </div>

        <div class="space-y-3">
            @foreach($allFaqs as $idx => $faq)
            <div class="bg-white dark:bg-[#0d1f15] rounded-2xl border border-gray-200 dark:border-[#9acb03]/10 overflow-hidden hover:border-gray-300 dark:hover:border-[#9acb03]/30 transition-colors">
                <button @click="open==={{ $idx }}?open=null:open={{ $idx }}"
                        class="w-full flex items-center justify-between gap-4 px-6 py-5 text-left hover:bg-gray-50 dark:hover:bg-[#111d16] transition-colors">
                    <span class="font-medium text-black dark:text-white text-sm leading-snug">
                        {{ $faq->question }}
                    </span>
                    <svg class="w-5 h-5 text-black dark:text-[#9acb03] shrink-0 transition-transform duration-200"
                         :class="open==={{ $idx }}?'rotate-45':''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </button>
                <div x-show="open==={{ $idx }}" x-transition class="px-6 pb-5">
                    <p class="text-black/80 dark:text-gray-400 font-light text-sm leading-relaxed">
                        {{ $faq->answer }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-8 text-center">
            <p class="text-black/70 dark:text-gray-400 text-sm mb-4 font-light">Masih punya pertanyaan lain?</p>
            @php
                $faqWaMsg = $isSeoFaq
                    ? 'Halo HVM Digital, saya ingin tanya tentang jasa SEO di ' . $kota
                    : 'Halo HVM Digital, saya ingin tanya tentang jasa website di ' . $kota;
            @endphp
            <a href="{{ wa_link($faqWaMsg) }}"
               target="_blank" rel="noopener"
               class="wa-btn inline-flex items-center gap-2 text-white font-semibold px-6 py-3 rounded-full hover:scale-105 transition-all text-sm"
               style="background:linear-gradient(135deg,#009b4b,#7de71e);">
                <svg class="w-4 h-4" fill="currentColor"><use href="#icon-whatsapp"/></svg>
                Tanya via WhatsApp
            </a>
        </div>
    </div>
</section>
@endif
