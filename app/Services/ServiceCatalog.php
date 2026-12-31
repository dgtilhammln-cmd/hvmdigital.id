<?php

namespace App\Services;

use App\Models\Service;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class ServiceCatalog
{
    public const CATEGORY_DIGITAL_MARKETING = 'digital-marketing';
    public const CATEGORY_AI_OTOMASI        = 'ai-otomasi';
    public const CATEGORY_CORE_WEB          = 'core-website-seo';

    /**
     * Metadata setiap kategori induk layanan.
     */
    public static function categories(): array
    {
        return [
            self::CATEGORY_CORE_WEB => [
                'key'         => self::CATEGORY_CORE_WEB,
                'title'       => 'Website, SEO & Kreatif',
                'eyebrow'     => 'Fondasi Digital & Brand Authority',
                'description' => 'Solusi inti pembangunan aset digital: website berkonversi tinggi, optimasi halaman 1 Google (SEO), visibilitas AI (GEO), branding, dan produksi konten.',
            ],
            self::CATEGORY_AI_OTOMASI => [
                'key'         => self::CATEGORY_AI_OTOMASI,
                'title'       => 'AI & Otomasi',
                'eyebrow'     => 'Efisiensi Operasional & Sistem Cerdas',
                'description' => 'Otomatisasi proses bisnis, integrasi kecerdasan buatan (AI), pengembangan aplikasi mobile, ERP/CRM, hingga POS terintegrasi untuk skala enterprise maupun UMKM.',
            ],
            self::CATEGORY_DIGITAL_MARKETING => [
                'key'         => self::CATEGORY_DIGITAL_MARKETING,
                'title'       => 'Digital Marketing',
                'eyebrow'     => 'Pertumbuhan & Akuisisi Pelanggan',
                'description' => 'Strategi pemasaran digital berbasis data untuk meningkatkan trafik tertarget, leads berkualitas, dan penjualan bisnis Anda di seluruh Indonesia.',
            ],
        ];
    }

    /**
     * Katalog lengkap layanan baru untuk Induk Digital Marketing (13 layanan) & AI & Otomasi (9 layanan).
     */
    public static function catalogEntries(): array
    {
        return [
            // =================================================================
            // INDUK 1: DIGITAL MARKETING (13 LAYANAN)
            // =================================================================
            [
                'slug'              => 'digital-marketing',
                'name'              => 'Digital Marketing',
                'category'          => self::CATEGORY_DIGITAL_MARKETING,
                'icon'              => 'trending',
                'anim'              => 'ads',
                'anim_label'        => 'Growth Strategy',
                'price_start'       => 2500000,
                'sort_order'        => 101,
                'short_description' => 'Strategi digital marketing menyeluruh untuk mempercepat akuisisi pelanggan, membangun brand awareness, dan meningkatkan ROI bisnis Indonesia.',
                'description'       => "Layanan Digital Marketing HVM Digital dirancang secara terpadu untuk membantu perusahaan B2B maupun B2C di seluruh Indonesia meraih pertumbuhan omset yang terukur.\n\nKami memadukan riset pasar mendalam, pemetaan customer journey, optimasi multi-channel (Google, Meta, TikTok, LinkedIn, Email), serta analitik konversi real-time agar setiap anggaran pemasaran menghasilkan prospek berkualitas.",
                'aeo_answer'        => 'Digital Marketing di HVM Digital adalah layanan pemasaran online terintegrasi meliputi riset audiens, iklan berbayar, konten, media sosial, dan optimasi konversi yang dikelola tim spesialis dari Surabaya dan Bekasi untuk bisnis di seluruh Indonesia.',
                'deliverables'      => [
                    'Riset audiens, kompetitor, dan pemetaan funnel akuisisi pelanggan',
                    'Eksekusi kampanye terpadu lintas saluran digital berbasis KPI ROAS & CPA',
                    'Pelacakan konversi akurat (GA4, GTM, Server-Side Tracking)',
                    'Laporan performa mingguan dan evaluasi strategi pertumbuhan bulanan',
                ],
                'meta_title'        => 'Jasa Digital Marketing Profesional Indonesia | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Digital Marketing multi-channel terukur mulai Rp 2,5 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa digital marketing, agensi digital marketing indonesia, konsultan pemasaran online, hvm digital',
                'faqs'              => [
                    ['question' => 'Apa saja cakupan layanan Digital Marketing di HVM Digital?', 'answer' => 'Cakupan layanan meliputi strategi akuisisi multi-channel, pengelolaan iklan berbayar (Google, Meta, TikTok, LinkedIn), manajemen media sosial, content marketing, email automation, hingga optimasi tingkat konversi (CRO).'],
                    ['question' => 'Berapa anggaran ideal untuk memulai kampanye Digital Marketing?', 'answer' => 'Kami menyesuaikan paket pengelolaan jasa mulai dari skala UMKM bertumbuh hingga korporasi, sementara anggaran media iklan dapat diatur fleksibel sesuai target leads dan tingkat kompetisi industri Anda.'],
                    ['question' => 'Bagaimana HVM Digital mengukur keberhasilan kampanye?', 'answer' => 'Setiap kampanye diukur berdasarkan metrik bisnis nyata seperti Cost Per Lead (CPL), Customer Acquisition Cost (CAC), Return on Ad Spend (ROAS), dan tingkat konversi penjualan, bukan sekadar jumlah tayangan.'],
                    ['question' => 'Apakah layanan Digital Marketing melayani bisnis di luar Surabaya dan Bekasi?', 'answer' => 'Ya, kami melayani perusahaan di seluruh Indonesia secara online dengan kolaborasi rutin via WhatsApp, Zoom, Google Meet, dan akses dasbor laporan real-time.'],
                ],
            ],
            [
                'slug'              => 'jasa-google-ads',
                'name'              => 'Jasa Google Ads',
                'category'          => self::CATEGORY_DIGITAL_MARKETING,
                'icon'              => 'zap',
                'anim'              => 'ads',
                'anim_label'        => 'Google Search & PMax',
                'price_start'       => 1500000,
                'sort_order'        => 102,
                'short_description' => 'Datangkan leads WhatsApp dan pembeli siap transaksi dari pencarian teratas Google Ads dengan filter negative keywords dan tracking ROAS yang transparan.',
                'description'       => "Jasa Google Ads HVM Digital berfokus pada dampak bisnis nyata: memperbanyak chat WhatsApp berkualitas, pengisian formulir penawaran, dan closing penjualan dengan biaya akuisisi terkendali.\n\nTim spesialis kami menempatkan iklan Anda di posisi paling menguntungkan pada Search Ads, Display Ads, Shopping Ads, YouTube Ads, Performance Max, hingga App Ads, lengkap dengan penyaringan negative keywords mingguan, integrasi Google Tag Manager & GA4, serta laporan ROAS transparan.",
                'aeo_answer'        => 'Jasa Google Ads HVM Digital membantu bisnis mendatangkan prospek siap beli lewat penempatan iklan Search, Display, Shopping, YouTube, Performance Max, dan App Ads dengan pelacakan konversi akurat serta efisiensi anggaran anti-boncos.',
                'deliverables'      => [
                    'Riset kata kunci berintensitas beli tinggi & penyaringan negative keywords ketat',
                    'Setup Google Tag Manager, GA4, dan tracking konversi klik WhatsApp / formulir',
                    'Pemosisian & optimasi format Search, Display, Shopping, YouTube, dan Performance Max',
                    'Pemantauan biaya per leads harian, optimasi Quality Score, dan laporan ROAS transparan',
                ],
                'meta_title'        => 'Jasa Google Ads untuk Leads & Profit Terukur | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Google Ads fokus leads & penjualan mulai Rp 1,5 jutaan/bln. Cek paketnya!',
                'meta_keywords'     => 'jasa google ads, iklan google search, jasa sem google, jasa pasang iklan google',
                'faqs'              => [
                    ['question' => 'Kapan iklan Google Ads mulai mendatangkan prospek setelah tayang?', 'answer' => 'Iklan Google Search dapat langsung tampil dalam 1x24 jam setelah setup selesai dan disetujui sistem. Umumnya data performa dan kualitas prospek semakin tajam pada minggu kedua hingga keempat fase pembelajaran algoritma.'],
                    ['question' => 'Apakah biaya klik iklan sudah termasuk atau terpisah dari jasa?', 'answer' => 'Biaya saldo iklan dibayarkan langsung ke akun Google Ads milik klien (kartu atau transfer resmi) sehingga 100% transparan, sedangkan biaya jasa manajemen meliputi riset, setup, optimasi harian, dan pelaporan.'],
                    ['question' => 'Bagaimana cara mencegah anggaran Google Ads terbuang pada klik tidak relevan?', 'answer' => 'Kami menerapkan penyaringan negative keywords secara ketat setiap minggu, pembatasan penargetan lokasi geografis (GEO-targeting), serta optimasi jam tayang dan perangkat.'],
                    ['question' => 'Apakah saya perlu memiliki website atau landing page terlebih dahulu?', 'answer' => 'Ya, landing page yang cepat dan persuasif sangat menentukan konversi iklan Google Ads. Jika belum tersedia, tim HVM Digital siap merancang landing page berkonversi tinggi untuk kampanye Anda.'],
                ],
            ],
            [
                'slug'              => 'facebook-instagram-ads',
                'name'              => 'Facebook & Instagram Ads',
                'category'          => self::CATEGORY_DIGITAL_MARKETING,
                'icon'              => 'megaphone',
                'anim'              => 'ads',
                'anim_label'        => 'Meta Ads Specialist',
                'price_start'       => 1500000,
                'sort_order'        => 103,
                'short_description' => 'Kampanye Meta Ads terarah (Click-to-WhatsApp, Leads Form, Conversion Web) dengan pengujian materi kreatif A/B untuk menekan biaya per prospek.',
                'description'       => "Layanan Facebook & Instagram Ads HVM Digital membantu brand Anda menjangkau segmen audiens paling potensial berdasarkan minat, perilaku belanja, demografi, hingga Lookalike Audience.\n\nKami menggabungkan instalasi Meta Pixel + Conversions API (CAPI), variasi materi kreatif statis dan Reels video, serta testing funnel iklan agar biaya akuisisi tetap efisien seiring skala budget ditingkatkan.",
                'aeo_answer'        => 'Layanan Facebook & Instagram Ads HVM Digital berfokus pada iklan Click-to-WhatsApp, Lead Ads, dan Conversion Web dengan setup Meta Pixel + Conversions API serta A/B testing materi iklan untuk hasil ROAS optimal.',
                'deliverables'      => [
                    'Instalasi Meta Pixel & Conversions API (CAPI) untuk akurasi data konversi',
                    'Riset struktur audiens Interest, Custom Audience, dan Lookalike',
                    'A/B testing angle copywriting dan variasi kreatif visual iklan',
                    'Optimasi objektif Click-to-WhatsApp, Leads, maupun Purchase E-Commerce',
                ],
                'meta_title'        => 'Jasa Facebook & Instagram Ads (Meta Ads) | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Meta Ads (FB & IG) berfokus konversi mulai Rp 1,5 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa facebook ads, jasa instagram ads, jasa meta ads, iklan instagram terpercaya',
                'faqs'              => [
                    ['question' => 'Objektif iklan Meta Ads apa yang paling efektif untuk bisnis jasa dan UMKM?', 'answer' => 'Untuk bisnis yang mengandalkan konsultasi tim sales, objektif Click-to-WhatsApp (CTWA) dan Instant Lead Form sangat efektif. Sementara untuk toko online dengan keranjang belanja, kami rekomendasikan objektif Web Conversions.'],
                    ['question' => 'Apakah layanan sudah termasuk desain gambar atau video iklannya?', 'answer' => 'Ya, kami menyiapkan arahan materi kreatif dan variasi ad creative sesuai paket agar tim Anda dapat melakukan pengujian visual tanpa kehabisan ide konten iklan.'],
                    ['question' => 'Mengapa instalasi Conversions API (CAPI) penting untuk Meta Ads?', 'answer' => 'Conversions API mengirim sinyal konversi langsung dari server ke Meta, mengatasi keterbatasan pelacakan cookie browser sehingga algoritma iklan jauh lebih pintar mencari pembeli serupa.'],
                    ['question' => 'Apakah iklan bisa ditargetkan hanya untuk kota atau provinsi tertentu?', 'answer' => 'Tentu, Meta Ads memungkinkan penargetan per kota, radius kilometer tertentu di sekitar lokasi usaha, maupun seluruh Indonesia secara bersamaan.'],
                ],
            ],
            [
                'slug'              => 'jasa-tiktok-ads',
                'name'              => 'Jasa TikTok Ads',
                'category'          => self::CATEGORY_DIGITAL_MARKETING,
                'icon'              => 'smartphone',
                'anim'              => 'ads',
                'anim_label'        => 'TikTok Performance Ads',
                'price_start'       => 1500000,
                'sort_order'        => 104,
                'short_description' => 'Optimasi TikTok In-Feed Ads, Spark Ads, dan GMV Max untuk mendorong viralitas produk sekaligus penjualan langsung di TikTok Shop maupun WhatsApp.',
                'description'       => "TikTok telah berkembang menjadi mesin pencari produk sekaligus kanal transaksi tercepat di Indonesia. Jasa TikTok Ads HVM Digital memaksimalkan potensi Spark Ads, Video Shopping Ads, dan Lead Generation untuk menjangkau jutaan pengguna aktif harian.\n\nKami menyusun struktur hook 3 detik pertama yang kuat, mengintegrasikan TikTok Pixel, serta menjaga agar CPM dan CPA tetap kompetitif.",
                'aeo_answer'        => 'Jasa TikTok Ads HVM Digital membantu bisnis memanfaatkan Spark Ads, In-Feed Ads, TikTok Shop Ads, dan Lead Generation melalui strategi hook video 3 detik pertama serta pelacakan TikTok Pixel yang akurat.',
                'deliverables'      => [
                    'Setup TikTok Ads Manager, TikTok Pixel, dan Event Tracking lengkap',
                    'Rekomendasi naskah & struktur hook video 3 detik pertama bergaya native',
                    'Pengelolaan kampanye Spark Ads, Lead Generation, dan TikTok Shop GMV',
                    'Analisis CTR, CVR, watch-time video, dan efisiensi biaya per konversi',
                ],
                'meta_title'        => 'Jasa TikTok Ads & TikTok Shop Performance | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa TikTok Ads, Spark Ads & TikTok Shop mulai Rp 1,5 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa tiktok ads, jasa iklan tiktok shop, agensi tiktok ads indonesia, spark ads',
                'faqs'              => [
                    ['question' => 'Apa perbedaan antara TikTok Spark Ads dan In-Feed Ads biasa?', 'answer' => 'Spark Ads mempromosikan video organik langsung dari akun TikTok brand atau kreator sehingga semua likes, komentar, dan followers baru tetap menumpuk pada akun tersebut dan terasa jauh lebih natural.'],
                    ['question' => 'Apakah TikTok Ads cocok untuk bisnis B2B atau jasa profesional?', 'answer' => 'Ya, dengan konten edukatif yang relevan dan format Lead Generation atau redirect ke WhatsApp, TikTok Ads kini efektif menjaring pengambil keputusan bisnis muda dan pemilik usaha di Indonesia.'],
                    ['question' => 'Bagaimana jika produk saya belum memiliki banyak video untuk TikTok Ads?', 'answer' => 'Tim kami membantu menyusun brief produksi video pendek berdurasi 15-30 detik dengan formula hook, masalah, solusi, dan CTA, serta dapat dipadukan dengan layanan Content Creator atau KOL kami.'],
                    ['question' => 'Berapa lama evaluasi materi iklan dilakukan di TikTok Ads?', 'answer' => 'Karena kejenuhan konten (creative fatigue) di TikTok berlangsung cepat, kami memantau metrik CTR dan CPA setiap 3-5 hari agar materi iklan baru selalu siap menggantikan iklan yang mulai menurun.'],
                ],
            ],
            [
                'slug'              => 'jasa-linkedin-ads-b2b',
                'name'              => 'Jasa LinkedIn Ads B2B',
                'category'          => self::CATEGORY_DIGITAL_MARKETING,
                'icon'              => 'briefcase',
                'anim'              => 'ads',
                'anim_label'        => 'B2B Lead Generation',
                'price_start'       => 2500000,
                'sort_order'        => 105,
                'short_description' => 'Kampanye LinkedIn Ads tertarget langsung ke Direktur, HRD, Procurement, dan C-Level perusahaan untuk akuisisi klien korporat B2B bernilai tinggi.',
                'description'       => "Jika target pelanggan Anda adalah perusahaan, pengambil keputusan korporat, atau klien enterprise bernilai kontrak besar, Jasa LinkedIn Ads B2B dari HVM Digital adalah saluran paling presisi.\n\nKami memfilter target iklan berdasarkan jabatan (Job Title), skala perusahaan, sektor industri, dan senioritas, menggunakan Sponsored Content, Lead Gen Forms, dan Account-Based Marketing (ABM).",
                'aeo_answer'        => 'Jasa LinkedIn Ads B2B HVM Digital menargetkan C-Level, Manager, dan divisi Procurement perusahaan di Indonesia berdasarkan jabatan, industri, dan ukuran perusahaan menggunakan Sponsored Content dan LinkedIn Lead Gen Forms.',
                'deliverables'      => [
                    'Pemetaan target Account-Based Marketing (ABM) berdasarkan industri & jabatan',
                    'Setup LinkedIn Insight Tag dan Lead Gen Forms terintegrasi CRM',
                    'Penyusunan pesan B2B persuasif (Whitepaper, Case Study, Demo Request)',
                    'Pelaporan metrik kualitas leads korporat dan Cost Per Qualified Lead',
                ],
                'meta_title'        => 'Jasa LinkedIn Ads B2B Korporat Indonesia | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa LinkedIn Ads B2B jangkau eksekutif mulai Rp 2,5 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa linkedin ads, iklan linkedin b2b, lead generation korporat, abm indonesia',
                'faqs'              => [
                    ['question' => 'Mengapa biaya klik LinkedIn Ads lebih tinggi dan tetap menguntungkan untuk B2B?', 'answer' => 'LinkedIn menyediakan targeting jabatan dan skala perusahaan yang tidak dimiliki platform lain. Satu kontrak proyek B2B bernilai puluhan hingga ratusan juta rupiah mampu menutupi investasi iklan dengan margin ROI tinggi.'],
                    ['question' => 'Apakah tim sales kami bisa langsung menerima data leads dari LinkedIn?', 'answer' => 'Ya, kami dapat mengintegrasikan LinkedIn Lead Gen Forms secara otomatis ke email, Google Sheets, CRM, atau notifikasi WhatsApp tim sales Anda agar follow-up berjalan cepat.'],
                    ['question' => 'Format iklan LinkedIn apa yang paling efektif untuk menjaring klien B2B?', 'answer' => 'Kombinasi Single Image Ads, Document Ads (berisi studi kasus atau company deck), serta Lead Gen Forms terbukti menghasilkan rasio pengisian data tertinggi di sektor B2B Indonesia.'],
                    ['question' => 'Apakah target perusahaan bisa dibatasi ke wilayah industri tertentu?', 'answer' => 'Bisa, kami dapat menargetkan profesional perusahaan di kawasan Jabodetabek, Surabaya, Jawa Timur, maupun klaster industri utama di seluruh Indonesia.'],
                ],
            ],
            [
                'slug'              => 'retargeting-campaign',
                'name'              => 'Retargeting Campaign',
                'category'          => self::CATEGORY_DIGITAL_MARKETING,
                'icon'              => 'repeat',
                'anim'              => 'ads',
                'anim_label'        => 'Full-Funnel Retargeting',
                'price_start'       => 1500000,
                'sort_order'        => 106,
                'short_description' => 'Kejar kembali pengunjung website, penonton video, dan calon pembeli yang belum closing agar mereka kembali bertransaksi melalui iklan pengingat cerdas.',
                'description'       => "Mayoritas pengunjung website atau akun media sosial tidak langsung membeli pada kunjungan pertama. Retargeting Campaign HVM Digital membangun sistem follow-up iklan lintas platform agar brand Anda tetap muncul di hadapan calon pelanggan yang sudah menunjukkan minat.\n\nKami memetakan segmentasi audiens hangat (7 hari, 14 hari, 30 hari) serta menyiapkan urutan iklan pembangun kepercayaan seperti testimoni, studi kasus, dan penawaran terbatas.",
                'aeo_answer'        => 'Retargeting Campaign adalah strategi menayangkan iklan lanjutan kepada orang yang pernah mengunjungi website, menonton video, atau berinteraksi dengan akun media sosial bisnis Anda guna mengangkat rasio closing.',
                'deliverables'      => [
                    'Segmentasi Custom Audience berdasarkan halaman yang dikunjungi & durasi interaksi',
                    'Setup Dynamic Remarketing & exclusions agar pembeli lama tidak melihat iklan akuisisi',
                    'Sekuens iklan berbasis social proof, testimoni, dan penawaran eksklusif',
                    'Sinkronisasi lintas Meta Ads, Google Display Network, YouTube, dan TikTok',
                ],
                'meta_title'        => 'Jasa Retargeting Campaign & Remarketing Iklan | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Retargeting Campaign lintas platform mulai Rp 1,5 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa retargeting campaign, remarketing google ads, remarketing meta ads, optimasi closing iklan',
                'faqs'              => [
                    ['question' => 'Apa manfaat utama menjalankan Retargeting Campaign dibanding hanya iklan cold audience?', 'answer' => 'Biaya akuisisi (CPA) dari audiens retargeting jauh lebih rendah karena mereka sudah mengenal brand Anda sebelumnya, sehingga rasio konversi dan ROAS meningkat signifikan.'],
                    ['question' => 'Bagaimana agar calon pelanggan tidak merasa terganggu melihat iklan berulang kali?', 'answer' => 'Kami mengatur frequency capping secara ketat dan melakukan rotasi 3 hingga 4 variasi materi iklan (testimoni, edukasi manfaat, promo terbatas) sesuai jendela waktu kunjungan.'],
                    ['question' => 'Berapa trafik minimum website sebelum bisa menjalankan retargeting?', 'answer' => 'Selain berbasis pengunjung website (minimal ratusan sesi per minggu), retargeting juga bisa langsung menargetkan penonton video Instagram/TikTok, pengirim pesan DM, atau database nomor WhatsApp/email.'],
                    ['question' => 'Apakah pembeli yang sudah transaksi otomatis berhenti melihat iklan penawaran awal?', 'answer' => 'Ya, kami memasang aturan audience exclusion sehingga pelanggan yang sudah menyelesaikan pembayaran diarahkan ke kampanye upsell atau loyalty, bukan iklan prospek baru.'],
                ],
            ],
            [
                'slug'              => 'social-media-management',
                'name'              => 'Social Media Management',
                'category'          => self::CATEGORY_DIGITAL_MARKETING,
                'icon'              => 'share',
                'anim'              => 'social',
                'anim_label'        => 'Social Media Growth',
                'price_start'       => 1000000,
                'sort_order'        => 7,
                'short_description' => 'Pengelolaan menyeluruh Instagram, TikTok, Facebook, dan LinkedIn dari kalender editorial, desain visual estetik, Reels, hingga laporan pertumbuhan.',
                'description'       => "Bangun citra brand yang kredibel, aktif, dan konsisten di mata audiens Indonesia dengan layanan Social Media Management HVM Digital.\n\nTim strategis, copywriter, dan desainer grafis kami merancang kalender konten bulanan berbasis pilar edukasi, hiburan, dan konversi, lengkap dengan desain feed harmonis, video Reels/TikTok ber-engagement tinggi, serta analitik performa bulanan.",
                'aeo_answer'        => 'Social Media Management HVM Digital mencakup penyusunan kalender konten, desain visual feed & Reels, copywriting persuasif, penjadwalan konsisten, dan laporan analitik bulanan untuk Instagram, TikTok, Facebook, dan LinkedIn.',
                'deliverables'      => [
                    'Audit profil, bio, highlight, dan pemetaan content pillar sesuai karakter brand',
                    'Produksi konten desain carousel, poster promo, dan video pendek (Reels/TikTok)',
                    'Copywriting caption SEO-friendly dan riset hashtag tertarget pasar Indonesia',
                    'Kalender persetujuan konten online sebelum tayang dan laporan insight bulanan',
                ],
                'meta_title'        => 'Jasa Social Media Management Profesional | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Social Media Management profesional mulai Rp 1 jutaan/bln. Cek paketnya!',
                'meta_keywords'     => 'jasa social media management, kelola instagram bisnis, jasa admin instagram, konten media sosial',
                'faqs'              => [
                    ['question' => 'Platform media sosial apa saja yang dikelola oleh HVM Digital?', 'answer' => 'Kami mengelola platform utama seperti Instagram, TikTok, Facebook, dan LinkedIn. Strategi konten disesuaikan berdasarkan karakteristik audiens masing-masing platform.'],
                    ['question' => 'Apakah layanan ini sudah termasuk pembuatan desain dan copywriting?', 'answer' => 'Ya, paket kami sudah mencakup perencanaan strategi, pembuatan desain grafis premium, video reels/TikTok pendek, copywriting yang memikat, hingga penjadwalan posting bulanan.'],
                    ['question' => 'Apakah saya perlu menyediakan bahan konten atau foto produk?', 'answer' => 'Anda dapat menyediakan foto/video mentah produk Anda untuk kami olah menjadi konten profesional. Jika belum memiliki bahan, tim kami dapat membantu dengan aset visual dan sesi produksi tambahan.'],
                    ['question' => 'Bagaimana cara HVM Digital meningkatkan interaksi (engagement) akun saya?', 'answer' => 'Kami memadukan riset tren terkini, hook visual yang kuat, konten edukatif yang layak disimpan dan dibagikan, serta tampilan feed grid yang rapi dan profesional.'],
                ],
            ],
            [
                'slug'              => 'content-writing-b2b',
                'name'              => 'Content Writing B2B',
                'category'          => self::CATEGORY_DIGITAL_MARKETING,
                'icon'              => 'file-text',
                'anim'              => 'content',
                'anim_label'        => 'SEO & AEO B2B Copy',
                'price_start'       => 1200000,
                'sort_order'        => 108,
                'short_description' => 'Penulisan artikel SEO/AEO/GEO otoritatif, whitepaper, studi kasus, dan copywriting website B2B yang meyakinkan pengambil keputusan korporat.',
                'description'       => "Pembeli B2B melakukan riset mendalam sebelum menghubungi vendor. Content Writing B2B HVM Digital menyusun artikel industri berbasis riset, landing page copywriting, company profile text, hingga case study teknis yang membangun kredibilitas perusahaan Anda.\n\nSetiap tulisan dioptimasi dengan struktur SEO, AEO (Answer Engine Optimization), dan GEO (Generative Engine Optimization) agar mudah dikutip Google AI Overviews maupun ChatGPT.",
                'aeo_answer'        => 'Content Writing B2B HVM Digital menyediakan penulisan artikel industri, whitepaper, landing page, dan studi kasus berbasis riset dengan struktur SEO, AEO, dan GEO untuk memenangkan kepercayaan klien korporat.',
                'deliverables'      => [
                    'Riset topik dan search intent pengambil keputusan B2B di industri Anda',
                    'Penulisan artikel mendalam 1.000-2.500 kata siap terindeks SEO, AEO, dan GEO',
                    'Optimasi struktur heading, internal link, tabel perbandingan, dan FAQ schema',
                    '100% bebas plagiarisme dan menyesuaikan tone bahasa resmi perusahaan',
                ],
                'meta_title'        => 'Jasa Content Writing B2B & Artikel SEO/GEO | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Content Writing B2B SEO & AEO mulai Rp 1,2 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa content writing b2b, jasa artikel seo b2b, copywriting perusahaan, penulisan whitepaper',
                'faqs'              => [
                    ['question' => 'Apa perbedaan Content Writing B2B dengan penulisan artikel blog biasa?', 'answer' => 'Content Writing B2B menyasar pembaca profesional seperti manajer, direktur, atau procurement dengan data industri akurat, terminologi teknis yang tepat, dan argumen ROI bisnis, bukan sekadar artikel permukaan.'],
                    ['question' => 'Apakah artikel yang ditulis sudah ramah AI (AEO & GEO)?', 'answer' => 'Ya, kami menata setiap artikel dengan paragraf jawaban langsung (direct answer), poin terstruktur, tabel data, dan FAQ yang mudah dipahami mesin pencari Google serta sistem AI seperti ChatGPT dan Gemini.'],
                    ['question' => 'Apakah tim HVM Digital dapat menulis untuk industri khusus seperti manufaktur, logistik, atau SaaS?', 'answer' => 'Bisa. Penulis kami melakukan wawancara singkat atau mempelajari company deck produk Anda terlebih dahulu agar setiap istilah teknis industri tertulis akurat.'],
                    ['question' => 'Apakah hak cipta penuh atas konten menjadi milik perusahaan kami?', 'answer' => 'Tentu, 100% hak cipta dan file dokumen akhir menjadi aset penuh perusahaan Anda setelah diserahkan.'],
                ],
            ],
            [
                'slug'              => 'influencer-kol-marketing',
                'name'              => 'Influencer & KOL Marketing',
                'category'          => self::CATEGORY_DIGITAL_MARKETING,
                'icon'              => 'star',
                'anim'              => 'social',
                'anim_label'        => 'KOL & Creator Network',
                'price_start'       => 2000000,
                'sort_order'        => 109,
                'short_description' => 'End-to-end manajemen kampanye Key Opinion Leader (KOL), nano hingga mega influencer di Instagram & TikTok untuk ledakan brand trust dan penjualan.',
                'description'       => "Kepercayaan konsumen Indonesia terhadap rekomendasi kreator nyata jauh lebih tinggi daripada iklan biasa. Layanan Influencer & KOL Marketing HVM Digital mengelola kurasi kreator asli (bebas followers bot), negosiasi rate card transparan, penyusunan brief kreatif, hingga pelacakan kode promo dan link konversi.\n\nKami membantu brand F&B, skincare, fashion, properti, hingga teknologi memilih KOL dengan demografi audiens yang selaras.",
                'aeo_answer'        => 'Layanan Influencer & KOL Marketing HVM Digital mencakup seleksi kreator terverifikasi berdasarkan engagement asli, negosiasi kontrak, creative brief, monitoring tayang, dan laporan ROI kampanye.',
                'deliverables'      => [
                    'Screening kualitas audiens & engagement rate nyata (anti-fake followers)',
                    'Negosiasi kontrak, timeline posting, serta hak penggunaan ulang video (whitelisting)',
                    'Penyusunan creative brief agar pesan jualan tetap terasa natural & persuasif',
                    'Laporan agregat reach, views, engagement, serta trafik/konversi per KOL',
                ],
                'meta_title'        => 'Jasa Influencer & KOL Marketing Indonesia | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Influencer & KOL Marketing terkurasi mulai Rp 2 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa influencer marketing, kol agency indonesia, jasa endorse tiktok instagram, manajemen kol',
                'faqs'              => [
                    ['question' => 'Apakah HVM Digital melayani kombinasi nano, micro, hingga macro influencer?', 'answer' => 'Ya, kami merancang bauran tier kreator sesuai tujuan kampanye: pasukan nano/micro influencer untuk ulasan massal dan social proof, atau macro influencer untuk lonjakan awareness cepat.'],
                    ['question' => 'Bagaimana memastikan engagement influencer tersebut organik dan bukan bot?', 'answer' => 'Kami melakukan audit mendalam terhadap rasio komentar relevan, konsistensi views 15 konten terakhir, serta demografi audiens sebelum merekomendasikan kreator kepada klien.'],
                    ['question' => 'Apakah konten dari KOL boleh kami jadikan materi iklan berbayar (Spark Ads / Whitelisting)?', 'answer' => 'Bisa, tim kami menegosiasikan hak penggunaan materi (usage rights) dan kode Spark Ads sejak awal kontrak agar video kreator berkinerja terbaik langsung bisa di-boost sebagai iklan.'],
                    ['question' => 'Bagaimana alur pengiriman sampel produk ke para KOL?', 'answer' => 'Tim koordinasi kami mendata alamat terverifikasi, mengatur jadwal pengiriman serentak dari gudang klien, dan memantau konfirmasi penerimaan hingga konten tayang tepat waktu.'],
                ],
            ],
            [
                'slug'              => 'conversion-rate-optimization-cro',
                'name'              => 'Conversion Rate Optimization (CRO)',
                'category'          => self::CATEGORY_DIGITAL_MARKETING,
                'icon'              => 'target',
                'anim'              => 'website',
                'anim_label'        => 'CRO & UX Funnel',
                'price_start'       => 2000000,
                'sort_order'        => 110,
                'short_description' => 'Maksimalkan persentase pengunjung website yang menjadi pembeli atau leads melalui audit UX, heatmap behavior, A/B testing halaman, dan perbaikan funnel.',
                'description'       => "Sudah menghabiskan anggaran besar mendatangkan trafik ke website, namun rasio chat WhatsApp atau checkout masih rendah? Conversion Rate Optimization (CRO) HVM Digital membedah perilaku pengunjung secara ilmiah.\n\nDengan analisis heatmap, rekaman sesi pengguna, audit kecepatan halaman, serta perancangan ulang copywriting headline dan formulir penawaran, kami membantu menggandakan hasil penjualan dari jumlah trafik yang sama.",
                'aeo_answer'        => 'Conversion Rate Optimization (CRO) HVM Digital adalah proses audit data UX, heatmap pengunjung, perbaikan penawaran landing page, dan A/B testing untuk meningkatkan persentase leads maupun pembelian dari trafik yang sudah ada.',
                'deliverables'      => [
                    'Audit funnel halaman utama, landing page iklan, dan alur checkout/formulir',
                    'Analisis heatmap klik, scroll depth, dan rekaman perilaku pengunjung',
                    'Redesain struktur copywriting penawaran, social proof, dan tata letak CTA',
                    'Uji coba A/B testing terukur guna meningkatkan rasio konversi secara bertahap',
                ],
                'meta_title'        => 'Jasa Conversion Rate Optimization (CRO) | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa CRO & optimasi konversi landing page mulai Rp 2 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa cro indonesia, conversion rate optimization, optimasi landing page, audit ux konversi',
                'faqs'              => [
                    ['question' => 'Kapan sebuah bisnis membutuhkan layanan Conversion Rate Optimization (CRO)?', 'answer' => 'CRO sangat tepat dilakukan saat website atau landing page Anda sudah menerima minimal 1.000 pengunjung per bulan atau sedang menjalankan iklan berbayar, namun tingkat konversi leads masih di bawah target.'],
                    ['question' => 'Apakah layanan CRO ini termasuk perubahan desain UI dan kode website?', 'answer' => 'Ya, tim UX designer dan web developer kami dapat langsung mengimplementasikan perbaikan tata letak, kecepatan muat, formulir, dan tombol CTA di website maupun landing page Anda.'],
                    ['question' => 'Alat apa yang digunakan HVM Digital dalam menganalisis perilaku pengunjung?', 'answer' => 'Kami menggunakan kombinasi Google Analytics 4 (GA4), Google Tag Manager, serta software heatmap dan session recording untuk melihat titik di mana pengunjung berhenti atau batal mengisi form.'],
                    ['question' => 'Berapa lama waktu melihat dampak peningkatan dari optimasi CRO?', 'answer' => 'Setelah implementasi varian halaman baru yang lolos uji data, dampak peningkatan rasio klik CTA dan penurunan bounce rate umumnya mulai terlihat dalam 2 hingga 4 minggu.'],
                ],
            ],
            [
                'slug'              => 'email-marketing-automation',
                'name'              => 'Email Marketing Automation',
                'category'          => self::CATEGORY_DIGITAL_MARKETING,
                'icon'              => 'mail',
                'anim'              => 'content',
                'anim_label'        => 'Automated Email Flow',
                'price_start'       => 1200000,
                'sort_order'        => 111,
                'short_description' => 'Sistem nurturing otomatis untuk prospek B2B dan pelanggan e-commerce agar terbuka, terbaca di inbox utama, dan mendorong repeat order berulang.',
                'description'       => "Database pelanggan adalah aset bisnis paling berharga. Layanan Email Marketing Automation HVM Digital mengubah daftar leads pasif menjadi mesin penjualan otomatis 24 jam.\n\nKami menyiapkan autentikasi domain lengkap (SPF, DKIM, DMARC) agar email tidak masuk folder spam, membangun alur otomatis (Welcome Series, Abandoned Cart, B2B Follow-Up, Win-Back), serta menyusun copywriting email yang personal dan memicu tindakan.",
                'aeo_answer'        => 'Email Marketing Automation HVM Digital merancang sistem pengiriman email terotomatisasi lengkap dengan setup SPF/DKIM/DMARC, segmentasi database, desain template responsif, dan alur nurturing peningkat repeat order.',
                'deliverables'      => [
                    'Konfigurasi DNS deliverability (SPF, DKIM, DMARC) agar masuk Primary Inbox',
                    'Pembangunan alur otomatis: Welcome Flow, Lead Nurturing, Abandoned Cart, & Retention',
                    'Segmentasi daftar kontak berdasarkan riwayat pembelian dan tingkat interaksi',
                    'Pelacakan Open Rate, Click-Through Rate, dan atribusi pendapatan per campaign',
                ],
                'meta_title'        => 'Jasa Email Marketing Automation & CRM Flow | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Email Marketing Automation bebas spam mulai Rp 1,2 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa email marketing, email automation indonesia, mailchimp klaviyo brevo setup, retensi pelanggan',
                'faqs'              => [
                    ['question' => 'Platform email automation apa saja yang dapat diintegrasikan oleh HVM Digital?', 'answer' => 'Kami berpengalaman mengatur dan menghubungkan Mailchimp, Klaviyo, Brevo, ActiveCampaign, HubSpot, maupun server SMTP kustom ke website WooCommerce, Shopify, atau Laravel milik klien.'],
                    ['question' => 'Bagaimana memastikan email promosi perusahaan kami tidak masuk ke tab Spam?', 'answer' => 'Kami melakukan setup teknis autentikasi SPF, DKIM, dan DMARC, membersihkan daftar email tidak valid (list hygiene), serta menulis copywriting yang terhindar dari pemicu filter spam.'],
                    ['question' => 'Apakah email marketing masih efektif untuk pasar B2B dan B2C di Indonesia?', 'answer' => 'Sangat efektif terutama untuk komunikasi B2B resmi (mengirim penawaran, proposal, dan case study) serta untuk toko online dalam mengingatkan keranjang belanja tertinggal dan promo member VIP.'],
                    ['question' => 'Apakah layanan ini bisa dihubungkan sekaligus dengan formulir di website kami?', 'answer' => 'Tentu, setiap leads yang mengisi formulir kontak, mengunduh katalog PDF, atau mendaftar akun di website Anda akan otomatis masuk ke alur follow-up email terstruktur.'],
                ],
            ],
            [
                'slug'              => 'konsultan-digital-marketing',
                'name'              => 'Konsultan Digital Marketing',
                'category'          => self::CATEGORY_DIGITAL_MARKETING,
                'icon'              => 'compass',
                'anim'              => 'seo',
                'anim_label'        => 'Strategic Advisory',
                'price_start'       => 2000000,
                'sort_order'        => 112,
                'short_description' => 'Pendampingan strategis mingguan/bulanan bagi direksi dan tim in-house agar roadmap pertumbuhan digital tepat sasaran tanpa trial-and-error.',
                'description'       => "Memiliki tim marketing internal tetapi merasa strategi belum terarah, budget iklan kurang efisien, atau bingung menentukan prioritas saluran pertumbuhan? Layanan Konsultan Digital Marketing HVM Digital bertindak sebagai fractional digital director bagi bisnis Anda.\n\nKami membantu merancang blueprint pemasaran kuartalan, menyusun OKR dan KPI tim, mereview hasil kerja vendor atau staf internal, serta memberikan pelatihan praktis berbasis data bisnis Anda.",
                'aeo_answer'        => 'Konsultan Digital Marketing HVM Digital memberikan pendampingan strategis berbasis data bagi manajemen dan tim marketing internal meliputi penyusunan roadmap, review KPI, efisiensi anggaran iklan, dan coaching berkala.',
                'deliverables'      => [
                    'Penyusunan Marketing Blueprint & proyeksi funnel pertumbuhan 3-12 bulan',
                    'Sesi review mingguan atau dua mingguan bersama CEO, manajer, dan tim internal',
                    'Penetapan standar SOP, KPI tim marketing, serta evaluasi performa iklan/konten',
                    'Pendampingan rekrutmen maupun upskilling kapabilitas tim digital internal',
                ],
                'meta_title'        => 'Jasa Konsultan Digital Marketing Bisnis Indonesia | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Konsultan Digital Marketing bisnis mulai Rp 2 jutaan. Cek paketnya!',
                'meta_keywords'     => 'konsultan digital marketing, jasa strategi pemasaran digital, mentor digital marketing bisnis, fractional cmo indonesia',
                'faqs'              => [
                    ['question' => 'Apa bedanya menyewa Konsultan Digital Marketing dibanding agensi eksekutor?', 'answer' => 'Jika Anda sudah memiliki tim in-house namun butuh arahan tingkat tinggi, audit rutin, dan sistem KPI yang tajam, layanan konsultan jauh lebih hemat dibanding menyerahkan seluruh operasional produksi kepada pihak luar.'],
                    ['question' => 'Siapa yang akan mendampingi selama sesi konsultasi berjalan?', 'answer' => 'Sesi akan dipimpin langsung oleh Senior Strategist HVM Digital yang berpengalaman menangani proyek B2B, UMKM nasional, dan kampanye multi-channel di berbagai industri Indonesia.'],
                    ['question' => 'Apakah saya mendapatkan dokumen strategi tertulis yang bisa langsung dijalankan tim?', 'answer' => 'Ya, setiap klien memperoleh dokumen blueprint strategi, alokasi anggaran tiap kanal, template pelaporan KPI, serta rekaman dan notulensi rencana aksi di setiap sesi pertemuan.'],
                    ['question' => 'Bisakah layanan konsultan ini dikombinasikan dengan eksekusi teknis sebagian?', 'answer' => 'Sangat bisa. Misalnya strategi keseluruhan kami bimbing untuk tim Anda, sementara setup teknis rumit seperti Tracking GA4/CAPI atau pengembangan landing page dikerjakan langsung oleh tim HVM Digital.'],
                ],
            ],
            [
                'slug'              => 'digital-marketing-audit',
                'name'              => 'Digital Marketing Audit',
                'category'          => self::CATEGORY_DIGITAL_MARKETING,
                'icon'              => 'clipboard',
                'anim'              => 'seo',
                'anim_label'        => 'Full-Stack Audit',
                'price_start'       => 1500000,
                'sort_order'        => 113,
                'short_description' => 'Bedah menyeluruh akun iklan, SEO/AEO website, tracking konversi, dan funnel media sosial untuk menemukan kebocoran anggaran serta peluang growth tersembunyi.',
                'description'       => "Sebelum menambah anggaran pemasaran lebih besar, pastikan fondasi Anda bebas dari kebocoran data dan pemborosan budget iklan. Digital Marketing Audit HVM Digital memeriksa kesehatan seluruh aset digital Anda secara objektif dan mendalam.\n\nAnda akan memperoleh laporan temuan detail beserta daftar rekomendasi prioritas (Quick Wins vs Long-Term Fix) untuk Google Ads, Meta Ads, website speed & SEO, pixel tracking, hingga pengalaman pengguna.",
                'aeo_answer'        => 'Digital Marketing Audit HVM Digital menginspeksi performa website, SEO/AEO, akun Google & Meta Ads, akurasi pelacakan konversi, dan funnel media sosial secara menyeluruh untuk menghentikan kebocoran budget dan menyusun rencana perbaikan terprioritas.',
                'deliverables'      => [
                    'Audit kesehatan akun Google Ads, Meta Ads, dan TikTok Ads (bidding, audiens, creative)',
                    'Audit Technical SEO, Core Web Vitals, schema AEO/GEO, dan struktur landing page',
                    'Verifikasi akurasi Pixel, Conversions API, Google Tag Manager, dan GA4',
                    'Dokumen Action Plan prioritas beserta sesi presentasi temuan bersama tim Anda',
                ],
                'meta_title'        => 'Jasa Digital Marketing Audit & Evaluasi Iklan | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Digital Marketing Audit & evaluasi iklan mulai Rp 1,5 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa audit digital marketing, audit google ads meta ads, audit seo website, evaluasi marketing digital',
                'faqs'              => [
                    ['question' => 'Kapan waktu terbaik perusahaan melakukan Digital Marketing Audit?', 'answer' => 'Lakukan audit saat biaya iklan (CPA) terus naik namun omset stagnan, sebelum pergantian agensi/tim marketing, atau saat merencanakan ekspansi anggaran pemasaran secara besar-besaran.'],
                    ['question' => 'Berapa lama proses pengerjaan Digital Marketing Audit hingga laporan selesai?', 'answer' => 'Proses investigasi menyeluruh memakan waktu 5 hingga 7 hari kerja sejak akses read-only ke akun analitik, iklan, dan website diberikan, diakhiri sesi pemaparan temuan selama 60 menit.'],
                    ['question' => 'Apakah akses data akun perusahaan kami dijamin aman saat proses audit?', 'answer' => 'Ya, kami hanya membutuhkan akses tingkat Viewer / Analyst tanpa hak penarikan dana atau pengubahan langsung, disertai kesiapan menandatangani NDA apabila dibutuhkan perusahaan.'],
                    ['question' => 'Apakah setelah audit kami wajib melanjutkan ke layanan bulanan HVM Digital?', 'answer' => 'Tidak wajib sama sekali. Laporan audit beserta daftar tindakan perbaikannya sepenuhnya milik Anda dan bebas dieksekusi oleh tim internal maupun oleh tim HVM Digital sesuai keputusan Anda.'],
                ],
            ],

            // =================================================================
            // INDUK 2: AI & OTOMASI (9 LAYANAN)
            // =================================================================
            [
                'slug'              => 'sistem-ai-pengembangan-aplikasi',
                'name'              => 'Sistem AI & Pengembangan Aplikasi',
                'category'          => self::CATEGORY_AI_OTOMASI,
                'icon'              => 'cpu',
                'anim'              => 'ai',
                'anim_label'        => 'AI & App Engineering',
                'price_start'       => 5000000,
                'sort_order'        => 201,
                'short_description' => 'Rancang bangun aplikasi bisnis modern yang terintegrasi langsung dengan kecerdasan buatan (AI) untuk memotong pekerjaan manual hingga 70%.',
                'description'       => "Layanan Sistem AI & Pengembangan Aplikasi HVM Digital memadukan keahlian rekayasa perangkat lunak (web & cloud architecture) dengan teknologi Generative AI terkini.\n\nKami merancang aplikasi kustom mulai dari portal internal perusahaan, platform SaaS, sistem otomatisasi dokumen cerdas (OCR & AI parsing), hingga asisten pengetahuan internal perusahaan (RAG) yang aman dan sesuai alur kerja unik bisnis Anda.",
                'aeo_answer'        => 'Sistem AI & Pengembangan Aplikasi di HVM Digital adalah layanan pembangunan perangkat lunak kustom berbasis web dan cloud yang mengintegrasikan kecerdasan buatan (LLM, RAG, OCR) untuk mengotomatisasi operasional perusahaan.',
                'deliverables'      => [
                    'Arsitektur sistem perangkat lunak kustom & integrasi model AI sesuai kebutuhan bisnis',
                    'Pembangunan Knowledge Base / RAG internal berbasis SOP dan dokumen perusahaan',
                    'Keamanan data berstandar industri, kontrol hak akses berbasis peran, dan audit log',
                    'Dokumentasi teknis lengkap, source code penuh, dan pelatihan penggunaan untuk tim',
                ],
                'meta_title'        => 'Jasa Sistem AI & Pengembangan Aplikasi Bisnis | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Sistem AI & Pengembangan Aplikasi mulai Rp 5 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa sistem ai indonesia, pengembangan aplikasi ai, software house surabaya jakarta, aplikasi bisnis cerdas',
                'faqs'              => [
                    ['question' => 'Contoh penerapan Sistem AI nyata apa yang bisa dibuat untuk perusahaan?', 'answer' => 'Di antaranya asisten AI internal pencari dokumen SOP perusahaan (RAG), pembaca otomatis faktur/KTP/PO berbasis AI OCR ke database, pembuat ringkasan rapat & laporan harian otomatis, hingga sistem rekomendasi produk cerdas.'],
                    ['question' => 'Bagaimana jaminan keamanan data rahasia perusahaan saat memakai teknologi AI?', 'answer' => 'Kami merancang arsitektur API enterprise atau private vector database sehingga data internal Anda tidak digunakan untuk melatih model AI publik pihak ketiga.'],
                    ['question' => 'Apakah aplikasi dapat terhubung dengan software atau database lama milik perusahaan?', 'answer' => 'Ya, kami membangun lapisan REST API maupun webhook middleware sehingga sistem AI baru tetap terhubung mulus dengan ERP, database MySQL/PostgreSQL, atau sistem legacy Anda.'],
                    ['question' => 'Apakah perusahaan mendapatkan hak kepemilikan penuh atas kode sumber aplikasi?', 'answer' => 'Ya, untuk pengembangan proyek custom, kode sumber dan dokumentasi diserahkan penuh kepada pihak klien sesuai ketentuan kontrak kerja sama.'],
                ],
            ],
            [
                'slug'              => 'ai-chatbot-customer-service-otomatis',
                'name'              => 'AI Chatbot & Customer Service Otomatis',
                'category'          => self::CATEGORY_AI_OTOMASI,
                'icon'              => 'message',
                'anim'              => 'ai',
                'anim_label'        => '24/7 AI Customer Agent',
                'price_start'       => 2500000,
                'sort_order'        => 202,
                'short_description' => 'Asisten CS berbasis AI di WhatsApp dan Website yang memahami bahasa natural Indonesia, menjawab keluhan 24/7, dan mengarahkan closing ke tim sales.',
                'description'       => "Jangan biarkan prospek malam hari atau akhir pekan kabur ke kompetitor karena admin lambat membalas pesan. AI Chatbot & Customer Service Otomatis HVM Digital hadir dengan pemahaman bahasa manusia yang natural, bukan sekadar menu angka kaku 1-2-3.\n\nBot AI terlatih memahami katalog produk, daftar harga, syarat garansi, mengecek status pesanan secara real-time, hingga melakukan eskalasi halus ke CS manusia saat dibutuhkan.",
                'aeo_answer'        => 'AI Chatbot & Customer Service Otomatis HVM Digital adalah agen layanan pelanggan berbasis kecerdasan buatan yang menjawab pertanyaan di WhatsApp dan Website 24 jam secara natural sesuai katalog dan SOP bisnis Anda.',
                'deliverables'      => [
                    'Pelatihan AI Agent berbasis katalog produk, FAQ, PDF SOP, dan gaya bahasa brand Anda',
                    'Integrasi ke WhatsApp Business API resmi maupun live chat widget website',
                    'Fitur handoff cerdas ke CS manusia dan pencatatan leads otomatis ke CRM/Sheets',
                    'Guardrail anti-halusinasi agar jawaban AI selalu akurat sesuai fakta perusahaan',
                ],
                'meta_title'        => 'Jasa AI Chatbot WhatsApp & CS Otomatis 24 Jam | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa AI Chatbot WhatsApp & CS otomatis 24/7 mulai Rp 2,5 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa ai chatbot whatsapp, chatbot customer service ai, bot wa pintar indonesia, cs otomatis 24 jam',
                'faqs'              => [
                    ['question' => 'Apa beda AI Chatbot ini dengan bot auto-reply WhatsApp biasa?', 'answer' => 'Bot biasa hanya merespons kata kunci atau angka menu kaku. AI Chatbot kami mengerti pertanyaan bervariasi, bahasa santai maupun typo, serta mampu merangkai jawaban kontekstual dari seluruh katalog dan SOP Anda.'],
                    ['question' => 'Apakah AI Chatbot bisa langsung memicu transaksi atau jadwal konsultasi?', 'answer' => 'Ya, AI Agent dapat mengumpulkan data nama, domisili, dan kebutuhan calon klien, lalu mengirim tautan pembayaran, booking jadwal, atau meneruskan ringkasan siap closing ke staf sales Anda.'],
                    ['question' => 'Bagaimana mencegah AI menjawab ngawur di luar informasi produk perusahaan?', 'answer' => 'Kami menerapkan sistem Retrieval-Augmented Generation (RAG) dengan instruksi pembatas ketat (strict guardrails) sehingga bot hanya merujuk pada dokumen resmi perusahaan dan mengalihkan pertanyaan sensitif ke admin manusia.'],
                    ['question' => 'Berapa lama implementasi AI Chatbot hingga siap digunakan di bisnis kami?', 'answer' => 'Untuk paket integrasi katalog & FAQ standar via WhatsApp atau widget website, implementasi hingga tahap uji coba umumnya selesai dalam 7 hingga 14 hari kerja.'],
                ],
            ],
            [
                'slug'              => 'pembuatan-aplikasi-mobile-android-ios',
                'name'              => 'Pembuatan Aplikasi Mobile Android & iOS',
                'category'          => self::CATEGORY_AI_OTOMASI,
                'icon'              => 'smartphone',
                'anim'              => 'app',
                'anim_label'        => 'Android & iOS Apps',
                'price_start'       => 8000000,
                'sort_order'        => 203,
                'short_description' => 'Pengembangan aplikasi mobile Android & iOS berkinerja native untuk aplikasi pelanggan, marketplace, membership, hingga aplikasi operasional lapangan.',
                'description'       => "Hadirkan bisnis Anda langsung di genggaman smartphone pelanggan dan tim lapangan melalui layanan Pembuatan Aplikasi Mobile Android & iOS dari HVM Digital.\n\nMenggunakan teknologi lintas platform modern berkinerja tinggi (Flutter / React Native) dan backend API scalable, kami merancang aplikasi yang intuitif, aman, dilengkapi push notification, payment gateway Indonesia, pelacakan GPS, hingga proses publikasi ke Google Play Store & Apple App Store.",
                'aeo_answer'        => 'Jasa Pembuatan Aplikasi Mobile Android & iOS HVM Digital membangun aplikasi bisnis custom lintas platform dengan UI/UX modern, integrasi payment gateway, GPS, push notification, hingga publikasi ke Play Store dan App Store.',
                'deliverables'      => [
                    'Desain UI/UX interaktif di Figma dan alur pengguna berstandar mobile-first',
                    'Pengembangan aplikasi Android & iOS dengan satu basis kode efisien & cepat',
                    'Integrasi backend API, payment gateway (QRIS, VA, e-Wallet), GPS, & notifikasi',
                    'Pendampingan penuh hingga proses rilis di Google Play Store dan Apple App Store',
                ],
                'meta_title'        => 'Jasa Pembuatan Aplikasi Mobile Android & iOS | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa aplikasi mobile Android & iOS custom mulai Rp 8 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa pembuatan aplikasi android ios, developer aplikasi mobile indonesia, jasa bikin aplikasi flutter, app developer surabaya',
                'faqs'              => [
                    ['question' => 'Mengapa menggunakan pendekatan cross-platform seperti Flutter untuk Android & iOS?', 'answer' => 'Teknologi modern seperti Flutter memungkinkan satu basis kode berjalan mulus mendekati performa native di Android dan iOS sekaligus, sehingga biaya pengembangan dan waktu rilis jauh lebih hemat.'],
                    ['question' => 'Apakah aplikasi bisa terhubung sekaligus dengan website atau sistem admin web?', 'answer' => 'Ya, seluruh data aplikasi mobile terhubung melalui REST API terpusat sehingga stok, pengguna, dan transaksi dapat dikelola langsung melalui satu dasbor admin berbasis web.'],
                    ['question' => 'Apakah HVM Digital membantu proses upload ke Google Play Store dan App Store?', 'answer' => 'Ya, tim kami mendampingi penyiapan aset listing, kebijakan privasi, hingga lolos proses review publikasi di akun Google Play Console dan Apple Developer milik perusahaan Anda.'],
                    ['question' => 'Bagaimana dukungan pemeliharaan setelah aplikasi rilis ke publik?', 'answer' => 'Kami memberikan garansi perbaikan bug pasca-rilis serta menyediakan opsi kontrak maintenance berkala untuk pembaruan versi OS Android/iOS dan optimasi server.'],
                ],
            ],
            [
                'slug'              => 'pembuatan-sistem-erp-crm',
                'name'              => 'Pembuatan Sistem ERP & CRM',
                'category'          => self::CATEGORY_AI_OTOMASI,
                'icon'              => 'database',
                'anim'              => 'app',
                'anim_label'        => 'Enterprise ERP & CRM',
                'price_start'       => 10000000,
                'sort_order'        => 204,
                'short_description' => 'Sistem ERP & CRM kustom yang disesuaikan 100% dengan SOP perusahaan Anda untuk menyatukan pipeline sales, keuangan, gudang, pembelian, dan HRD.',
                'description'       => "Software siap pakai sering kali memaksa perusahaan mengubah SOP atau membayar biaya lisensi mahal per karyawan setiap bulan. Jasa Pembuatan Sistem ERP & CRM HVM Digital membangun sistem terpadu milik Anda sendiri tanpa biaya lisensi per-user selamanya.\n\nDari pelacakan pipeline prospek tim sales (CRM), persetujuan PO bertingkat, kontrol stok multi-gudang, laporan laba rugi real-time, hingga modul HRIS & penggajian dapat disesuaikan secara presisi.",
                'aeo_answer'        => 'Jasa Pembuatan Sistem ERP & CRM HVM Digital merancang perangkat lunak operasional perusahaan bebas biaya lisensi per pengguna, mencakup modul CRM sales pipeline, inventaris multi-gudang, pengadaan, keuangan, dan HRD.',
                'deliverables'      => [
                    'Pemetaan alur kerja (Business Process Mapping) antar divisi secara menyeluruh',
                    'Modul kustom CRM Sales Pipeline, Manajemen Gudang, Purchasing, Finance, & HRIS',
                    'Kontrol hak akses bertingkat (RBAC), persetujuan (approval), dan audit trail transaksi',
                    'Migrasi data awal dari Excel/sistem lama serta pelatihan langsung untuk seluruh divisi',
                ],
                'meta_title'        => 'Jasa Pembuatan Sistem ERP & CRM Custom Perusahaan | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Sistem ERP & CRM custom perusahaan mulai Rp 10 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa pembuatan sistem erp, jasa pembuatan crm custom, software erp perusahaan indonesia, sistem manajemen bisnis',
                'faqs'              => [
                    ['question' => 'Apa keuntungan membangun ERP/CRM kustom dibanding berlangganan SaaS?', 'answer' => 'Anda tidak perlu membayar biaya langganan per karyawan yang membengkak tiap tahun, alur sistem mengikuti 100% SOP unik perusahaan Anda, dan seluruh data sensitif berada sepenuhnya di server milik Anda sendiri.'],
                    ['question' => 'Apakah modul ERP bisa dibangun secara bertahap sesuai prioritas perusahaan?', 'answer' => 'Sangat bisa. Kami menerapkan metode pengembangan modular (fase demi fase), misalnya dimulai dari CRM & Purchasing lebih dahulu, lalu dilanjutkan modul Akuntansi dan HRIS agar adaptasi karyawan lancar.'],
                    ['question' => 'Dapatkah data pelanggan dan stok lama dari Excel langsung dimasukkan ke sistem baru?', 'answer' => 'Ya, kami menyediakan fitur impor massal sekaligus membantu proses pembersihan dan migrasi data historis dari spreadsheet maupun sistem lama ke ERP baru Anda.'],
                    ['question' => 'Apakah sistem ERP/CRM bisa diakses dari banyak cabang di seluruh Indonesia?', 'answer' => 'Tentu, sistem berbasis cloud web aman diakses secara real-time dari kantor pusat, pabrik, maupun cabang di berbagai kota dengan sinkronisasi data instan dan izin akses per cabang.'],
                ],
            ],
            [
                'slug'              => 'aplikasi-kasir-inventory-pos',
                'name'              => 'Aplikasi Kasir & Inventory (POS)',
                'category'          => self::CATEGORY_AI_OTOMASI,
                'icon'              => 'receipt',
                'anim'              => 'app',
                'anim_label'        => 'Smart POS & Inventory',
                'price_start'       => 4500000,
                'sort_order'        => 205,
                'short_description' => 'Sistem kasir modern multi-cabang dengan kontrol stok real-time, barcode scanner, integrasi pembayaran QRIS, dan laporan omset otomatis untuk retail & F&B.',
                'description'       => "Kelola penjualan retail, restoran, apotek, maupun distributor multi-outlet tanpa pusing selisih stok atau laporan kasir yang terlambat. Aplikasi Kasir & Inventory (POS) HVM Digital dirancang cepat, mudah dioperasikan kasir baru dalam hitungan menit, serta sinkron otomatis ke dasbor pemilik bisnis.\n\nFitur mencakup dukungan printer thermal struk, pemindai barcode, peringatan stok menipis, perhitungan HPP, manajemen bahan baku (resep/BOM), hingga laporan pajak dan shift kasir.",
                'aeo_answer'        => 'Aplikasi Kasir & Inventory (POS) HVM Digital adalah sistem kasir multi-outlet kustom dengan manajemen stok real-time, pemindai barcode, cetak struk thermal, dukungan QRIS, dan laporan penjualan harian otomatis.',
                'deliverables'      => [
                    'Antarmuka kasir responsif untuk tablet, laptop, maupun mesin kasir layar sentuh',
                    'Kontrol stok multi-gudang & mutasi barang antar cabang disertai peringatan restok',
                    'Dukungan barcode scanner, laci uang, printer struk thermal, serta QRIS dinamis',
                    'Laporan penjualan per kasir, margin HPP, barang terlaris, dan rekap shift instan',
                ],
                'meta_title'        => 'Jasa Pembuatan Aplikasi Kasir & Inventory (POS) Custom | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Aplikasi Kasir & Inventory (POS) multi-outlet mulai Rp 4,5 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa aplikasi kasir pos, sistem inventory multi cabang, software pos custom indonesia, aplikasi kasir retail fnb',
                'faqs'              => [
                    ['question' => 'Apakah aplikasi POS ini mendukung pengelolaan bahan baku atau resep menu F&B?', 'answer' => 'Ya, kami dapat menyertakan fitur Bill of Materials (BOM) sehingga setiap transaksi menu makanan atau paket bundle otomatis memotong takaran stok bahan baku di dapur maupun gudang.'],
                    ['question' => 'Bagaimana jika terjadi kendala koneksi internet di outlet saat jam ramai?', 'answer' => 'Aplikasi dirancang ringan dan responsif serta dapat dikonfigurasi agar kasir tetap memproses transaksi dengan lancar sebelum disinkronkan saat koneksi kembali stabil.'],
                    ['question' => 'Apakah pemilik usaha bisa memantau omset semua cabang sekaligus dari HP?', 'answer' => 'Ya, pemilik usaha memperoleh akses dasbor cloud real-time yang menampilkan grafik omset per cabang, per jam, serta stok menipis langsung dari smartphone atau laptop di mana saja.'],
                    ['question' => 'Bisakah sistem POS dihubungkan dengan kartu member atau poin loyalitas pelanggan?', 'answer' => 'Tentu, modul loyalty poin, diskon bertingkat, voucher promo, dan riwayat belanja pelanggan dapat dibangun menyatu di dalam sistem kasir Anda.'],
                ],
            ],
            [
                'slug'              => 'workflow-automation-rpa',
                'name'              => 'Workflow Automation & RPA',
                'category'          => self::CATEGORY_AI_OTOMASI,
                'icon'              => 'workflow',
                'anim'              => 'ai',
                'anim_label'        => 'Workflow Automation',
                'price_start'       => 2000000,
                'sort_order'        => 206,
                'short_description' => 'Otomatiskan pemindahan data antar aplikasi, pengiriman invoice, notifikasi WhatsApp tim, hingga pembuatan laporan rutin menggunakan n8n, Make, & RPA.',
                'description'       => "Berapa banyak jam kerja tim Anda yang habis setiap minggu hanya untuk menyalin data dari formulir web ke Excel, membuat invoice PDF manual, atau memindah data dari marketplace ke sistem pembukuan? Workflow Automation & RPA HVM Digital mengganti tugas repetitif tersebut dengan sistem robot alur kerja yang bekerja 24/7 tanpa salah ketik.\n\nKami merancang otomatisasi menggunakan platform handal seperti n8n (self-hosted hemat biaya), Make, Zapier, maupun skrip RPA khusus.",
                'aeo_answer'        => 'Workflow Automation & RPA HVM Digital menghubungkan berbagai aplikasi bisnis seperti formulir web, WhatsApp, Google Sheets, CRM, dan akuntansi menggunakan n8n, Make, atau skrip kustom agar alur kerja berulang berjalan otomatis tanpa input manual.',
                'deliverables'      => [
                    'Audit proses kerja manual berulang & pemetaan alur otomatisasi hemat jam kerja',
                    'Implementasi workflow automation menggunakan n8n self-hosted, Make, atau webhook API',
                    'Otomatisasi sinkronisasi leads, pembuatan invoice PDF, reminder tagihan, & laporan',
                    'Sistem error-handling, retry alert, serta panduan pemantauan untuk tim internal',
                ],
                'meta_title'        => 'Jasa Workflow Automation & RPA (n8n, Make, API) | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Workflow Automation & RPA (n8n/Make) mulai Rp 2 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa workflow automation, jasa n8n indonesia, otomatisasi bisnis rpa, integrasi aplikasi make zapier',
                'faqs'              => [
                    ['question' => 'Aplikasi apa saja yang bisa dihubungkan dalam Workflow Automation?', 'answer' => 'Hampir semua layanan berbasis cloud dan API seperti WhatsApp, Gmail, Google Sheets, Notion, Slack, Telegram, Meta Lead Ads, WooCommerce, Accurate/Jurnal, hingga database SQL perusahaan.'],
                    ['question' => 'Mengapa n8n self-hosted sering direkomendasikan untuk bisnis Indonesia?', 'answer' => 'Dengan n8n di server milik klien sendiri, Anda bebas dari batas eksekusi per tugas yang mahal di platform berbayar dan privasi seluruh alur data tetap berada di kendali perusahaan.'],
                    ['question' => 'Contoh alur otomatisasi apa yang paling cepat memberikan dampak ROI?', 'answer' => 'Di antaranya otomatis menyimpan leads iklan ke Google Sheets/CRM lalu mengirim pesan sapaan WhatsApp ke prospek dalam 5 detik, atau otomatis menerbitkan dan mengirim invoice PDF setelah pembayaran lunas.'],
                    ['question' => 'Apa yang terjadi jika salah satu API aplikasi mengalami gangguan sesaat?', 'answer' => 'Setiap workflow kami lengkapi mekanisme retry otomatis, logging error, dan notifikasi instan ke tim teknis agar tidak ada satu pun data transaksi atau prospek yang terlewat.'],
                ],
            ],
            [
                'slug'              => 'integrasi-ai-openai-api',
                'name'              => 'Integrasi AI & OpenAI API',
                'category'          => self::CATEGORY_AI_OTOMASI,
                'icon'              => 'plug',
                'anim'              => 'ai',
                'anim_label'        => 'OpenAI & LLM API',
                'price_start'       => 2500000,
                'sort_order'        => 207,
                'short_description' => 'Sematkan kekuatan OpenAI, Google Gemini, dan Claude API ke dalam website, sistem ERP, maupun aplikasi eksisting Anda untuk fitur cerdas instan.',
                'description'       => "Anda sudah memiliki website, sistem CRM, atau platform SaaS yang berjalan baik dan ingin menambahkan kapabilitas AI modern di dalamnya tanpa membangun ulang sistem dari nol? Layanan Integrasi AI & OpenAI API HVM Digital siap menghubungkan mesin kecerdasan buatan terbaik ke aplikasi Anda.\n\nKami menangani rekayasa prompt terstruktur (JSON output), optimasi biaya token AI, mekanisme caching respons, hingga integrasi function calling agar AI dapat mengakses data atau memicu aksi di database Anda.",
                'aeo_answer'        => 'Jasa Integrasi AI & OpenAI API HVM Digital menyematkan model LLM seperti OpenAI GPT, Google Gemini, dan Anthropic Claude ke website atau aplikasi eksisting Anda lengkap dengan optimasi biaya token, structured output, dan function calling.',
                'deliverables'      => [
                    'Integrasi API model LLM terdepan (OpenAI GPT, Google Gemini, Claude, Whisper)',
                    'Prompt engineering terstruktur & function calling terhubung ke database internal',
                    'Optimasi penggunaan token dan rate-limiting agar biaya API bulanan tetap terkontrol',
                    'Pengujian akurasi respons, penanganan fallback API, dan dokumentasi endpoint',
                ],
                'meta_title'        => 'Jasa Integrasi AI, OpenAI & Gemini API ke Sistem Bisnis | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Integrasi AI, OpenAI & Gemini API mulai Rp 2,5 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa integrasi openai api, integrasi ai gemini website, developer llm api indonesia, api kecerdasan buatan',
                'faqs'              => [
                    ['question' => 'Apakah integrasi AI bisa dipasang pada website Laravel, WordPress, atau aplikasi mobile kami saat ini?', 'answer' => 'Ya, kami membangun konektor API modular sehingga website Laravel, WordPress/WooCommerce, Node.js, maupun aplikasi mobile Anda dapat memanggil fitur AI dengan cepat dan aman.'],
                    ['question' => 'Bagaimana cara mengontrol biaya penggunaan token API OpenAI atau Gemini?', 'answer' => 'Kami memilihkan tier model paling efisien untuk tiap tugas (misalnya model ringan untuk klasifikasi cepat dan model flagship untuk penalaran rumit), dilengkapi caching dan pembatasan kuota per pengguna.'],
                    ['question' => 'Fitur AI apa saja yang paling sering diintegrasikan lewat API?', 'answer' => 'Pencarian semantik pintar di toko online, peringkas otomatis tiket keluhan pelanggan, generator deskripsi produk SEO otomatis, penerjemah multibahasa real-time, hingga transkrip rekaman suara ke ringkasan teks.'],
                    ['question' => 'Apakah kunci API dan tagihan pemakaian AI berada di bawah akun perusahaan kami?', 'answer' => 'Ya, akun developer API didaftarkan memakai akun resmi milik perusahaan Anda agar kendali biaya, limit bulanan, dan kepemilikan akses tetap transparan sepenuhnya.'],
                ],
            ],
            [
                'slug'              => 'ai-prediksi-analisis-data-bisnis',
                'name'              => 'AI Prediksi & Analisis Data Bisnis',
                'category'          => self::CATEGORY_AI_OTOMASI,
                'icon'              => 'chart',
                'anim'              => 'ai',
                'anim_label'        => 'Predictive AI Analytics',
                'price_start'       => 4000000,
                'sort_order'        => 208,
                'short_description' => 'Ubah data historis penjualan dan operasional menjadi prediksi permintaan stok, deteksi risiko pelanggan churn, dan dasbor keputusan eksekutif berbasis AI.',
                'description'       => "Keputusan bisnis strategis tidak seharusnya hanya berdasarkan intuisi di tengah persaingan ketat. Layanan AI Prediksi & Analisis Data Bisnis HVM Digital mengolah data historis transaksi dari Excel, POS, maupun database ERP Anda menjadi model prediksi dan business intelligence yang mudah dipahami direksi.\n\nDengan machine learning dan analitik berbasis AI, Anda dapat memperkirakan tren penjualan musiman, mengantisipasi kelebihan atau kekosongan stok barang, serta mengelompokkan pelanggan paling bernilai secara otomatis.",
                'aeo_answer'        => 'AI Prediksi & Analisis Data Bisnis HVM Digital mengubah data transaksi dan operasional perusahaan menjadi proyeksi permintaan stok (demand forecasting), segmentasi pelanggan, serta dasbor Business Intelligence interaktif berbasis machine learning.',
                'deliverables'      => [
                    'Pembersihan data historis (ETL pipeline) dari POS, ERP, marketplace, atau Excel',
                    'Model prediksi permintaan stok (Demand Forecasting) & proyeksi arus kas/penjualan',
                    'Segmentasi RFM pelanggan bernilai tinggi & deteksi dini risiko churn pelanggan',
                    'Dasbor eksekutif interaktif dengan fitur tanya-jawab data menggunakan bahasa natural',
                ],
                'meta_title'        => 'Jasa AI Prediksi & Analisis Data Bisnis (BI & Forecasting) | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa AI Prediksi & Analisis Data Bisnis mulai Rp 4 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa analisis data bisnis ai, prediksi penjualan machine learning, business intelligence indonesia, demand forecasting ai',
                'faqs'              => [
                    ['question' => 'Data apa saja yang dibutuhkan sebelum membuat model prediksi AI bisnis?', 'answer' => 'Minimal riwayat transaksi penjualan, pergerakan stok barang, atau catatan pelanggan 6 hingga 24 bulan terakhir dalam format database SQL, CSV, maupun file spreadsheet Excel terstruktur.'],
                    ['question' => 'Apakah manajer non-teknis tetap mudah membaca hasil analisisnya?', 'answer' => 'Tentu, kami menyajikan hasil analisis dalam dasbor visual grafik yang bersih serta fitur ringkasan eksekutif otomatis sehingga direksi langsung memahami kesimpulan dan rekomendasi tindakannya.'],
                    ['question' => 'Bagaimana akurasi prediksi AI diperiksa agar dapat dipercaya?', 'answer' => 'Sebelum dipakai untuk pengambilan keputusan, model diuji memakai teknik backtesting terhadap data historis aktual untuk mengukur tingkat persentase error (MAPE/RMSE) secara transparan.'],
                    ['question' => 'Apakah dasbor analitik dapat diperbarui otomatis setiap hari atau minggu?', 'answer' => 'Ya, kami membangun jalur penarikan data terjadwal (scheduled data pipeline) sehingga grafik metrik dan angka proyeksi diperbarui otomatis tanpa ekspor file manual terus-menerus.'],
                ],
            ],
            [
                'slug'              => 'jasa-whatsapp-marketing',
                'name'              => 'Jasa WhatsApp Marketing',
                'category'          => self::CATEGORY_AI_OTOMASI,
                'icon'              => 'whatsapp',
                'anim'              => 'social',
                'anim_label'        => 'WhatsApp Automation',
                'price_start'       => 1200000,
                'sort_order'        => 209,
                'short_description' => 'Sistem siaran promo tersegmentasi, follow-up otomatis, dan CRM inbox terpusat via WhatsApp Business API resmi anti-blokir untuk mendongkrak repeat order.',
                'description'       => "Di Indonesia, WhatsApp memiliki tingkat keterbacaan pesan di atas 85% jauh melampaui email. Jasa WhatsApp Marketing HVM Digital membantu bisnis Anda mengelola kampanye broadcast produk baru, pengingat tagihan, hingga follow-up prospek secara legal, aman, dan terpersonalisasi.\n\nDengan implementasi WhatsApp Business API (WABA) resmi maupun integrasi multi-CS dalam satu nomor perusahaan, seluruh riwayat chat tim sales terdokumentasi rapi tanpa khawatir nomor terkena banned atau data prospek dibawa kabur saat staf berganti.",
                'aeo_answer'        => 'Jasa WhatsApp Marketing HVM Digital membangun sistem broadcast promo tersegmentasi, follow-up prospek otomatis, serta inbox multi-CS terpusat menggunakan WhatsApp Business API resmi yang aman dan mendorong repeat order.',
                'deliverables'      => [
                    'Setup & verifikasi akun WhatsApp Business API resmi beserta template pesan resmi',
                    'Segmentasi kontak pelanggan & alur broadcast terpersonalisasi tanpa kesan spam',
                    'Dasbor inbox multi-agent agar puluhan staf CS bisa membalas lewat 1 nomor resmi',
                    'Pelaporan metrik terkirim, terbaca (read rate), balasan masuk, hingga konversi link',
                ],
                'meta_title'        => 'Jasa WhatsApp Marketing & WA Business API Resmi | HVM Digital',
                'meta_description'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa WhatsApp Marketing & WA Business API mulai Rp 1,2 jutaan. Cek paketnya!',
                'meta_keywords'     => 'jasa whatsapp marketing, whatsapp business api indonesia, wa blast resmi aman, sistem crm whatsapp',
                'faqs'              => [
                    ['question' => 'Bagaimana cara agar nomor WhatsApp bisnis tidak mudah diblokir saat broadcast promo?', 'answer' => 'Kunci keamanannya adalah memakai jalur WhatsApp Business API resmi berverifikasi Meta, menjaga segmentasi kontak yang sudah pernah berinteraksi (opt-in), dan menyertakan opsi berhenti berlangganan yang jelas.'],
                    ['question' => 'Apakah banyak admin CS bisa membalas pesan di satu nomor WhatsApp bisnis secara bersamaan?', 'answer' => 'Bisa, dasbor inbox terpusat memungkinkan beberapa staf CS atau sales menangani pesan pelanggan secara paralel dari 1 nomor perusahaan dengan pembagian antrean tiket yang rapi.'],
                    ['question' => 'Apakah WhatsApp Marketing ini bisa digabungkan dengan AI Chatbot Otomatis?', 'answer' => 'Sangat bisa. AI Chatbot menangani pertanyaan awal dan kualifikasi prospek di luar jam kerja, lalu tim sales manusia mengambil alih chat siap closing langsung di ruang kerja yang sama.'],
                    ['question' => 'Apakah ada biaya pesan resmi dari Meta pada WhatsApp Business API?', 'answer' => 'Ya, penggunaan WhatsApp Business API resmi menerapkan tarif per kategori percakapan dari Meta (Marketing/Utility/Service) yang dibayarkan transparan sesuai jumlah pengiriman aktual klien.'],
                ],
            ],
        ];
    }

    /**
     * Peta konfigurasi metadata tambahan untuk layanan inti yang sudah ada.
     */
    public static function coreServiceMeta(): array
    {
        return [
            'jasa-website'                       => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'website', 'anim_label' => 'Website Builder'],
            'jasa-pembuatan-website-profesional' => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'website', 'anim_label' => 'Website Builder'],
            'jasa-pembuatan-website'             => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'website', 'anim_label' => 'Website Builder'],
            'pembuatan-website'                  => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'website', 'anim_label' => 'Website Builder'],
            'jasa-seo'                           => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'seo',     'anim_label' => 'SEO Specialist'],
            'search-engine-optimization-seo'     => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'seo',     'anim_label' => 'SEO Specialist'],
            'jasa-optimasi-seo-halaman-1'        => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'seo',     'anim_label' => 'SEO Specialist'],
            'seo-sem'                            => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'seo',     'anim_label' => 'SEO Specialist'],
            'generative-engine-optimization-geo' => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'geo',     'anim_label' => 'GEO AI Search'],
            'jasa-generative-engine-optimization'=> ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'geo',     'anim_label' => 'GEO AI Search'],
            'aplikasi-custom-it-solution'        => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'app',     'anim_label' => 'App & IT Solution'],
            'jasa-pembuatan-aplikasi-mobile'     => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'app',     'anim_label' => 'Mobile App'],
            'desain-branding-perusahaan'         => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'brand',   'anim_label' => 'Brand Identity'],
            'desain-grafis-branding'             => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'brand',   'anim_label' => 'Brand Identity'],
            'jasa-desain-branding-perusahaan'    => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'brand',   'anim_label' => 'Brand Identity'],
            'content-creator'                    => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'content', 'anim_label' => 'Content Production'],
            'digital-ads-google-meta-ads'        => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'ads',     'anim_label' => 'Digital Ads'],
            'digital-advertising'                => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'ads',     'anim_label' => 'Digital Ads'],
            'jasa-digital-advertising'           => ['category' => self::CATEGORY_CORE_WEB, 'anim' => 'ads',     'anim_label' => 'Digital Ads'],
        ];
    }

    /**
     * Sinkronisasi katalog layanan ke DB secara idempoten dan aman (tidak menghapus gambar upload admin).
     */
    public static function syncToDatabase(bool $forceUpdateAll = false): void
    {
        if (!Schema::hasTable('services')) {
            return;
        }

        foreach (self::catalogEntries() as $entry) {
            $existing = Service::where('slug', $entry['slug'])->first();

            if (!$existing) {
                Service::create([
                    'name'              => $entry['name'],
                    'slug'              => $entry['slug'],
                    'icon'              => $entry['icon'],
                    'short_description' => $entry['short_description'],
                    'description'       => $entry['description'],
                    'price_start'       => $entry['price_start'],
                    'is_active'         => true,
                    'sort_order'        => $entry['sort_order'],
                    'meta_title'        => $entry['meta_title'],
                    'meta_description'  => $entry['meta_description'],
                    'meta_keywords'     => $entry['meta_keywords'],
                ]);
            } elseif ($forceUpdateAll || $entry['slug'] === 'social-media-management') {
                // Jangan timpa featured_image atau og_image yang sudah diunggah admin
                $existing->update([
                    'icon'              => $existing->icon ?: $entry['icon'],
                    'short_description' => $existing->short_description ?: $entry['short_description'],
                    'description'       => $existing->description ?: $entry['description'],
                    'price_start'       => $existing->price_start ?: $entry['price_start'],
                    'meta_title'        => $existing->meta_title ?: $entry['meta_title'],
                    'meta_description'  => $existing->meta_description ?: $entry['meta_description'],
                    'meta_keywords'     => $existing->meta_keywords ?: $entry['meta_keywords'],
                ]);
            }
        }
    }

    /**
     * Pastikan katalog 22 layanan baru selalu tersedia di DB (aman setelah deploy git pull tanpa SSH).
     */
    public static function ensureSynced(): void
    {
        $cacheKey = 'hvm_service_catalog_synced_v1';
        if (Cache::has($cacheKey)) {
            return;
        }

        try {
            if (!Schema::hasTable('services')) {
                return;
            }

            $expectedCount = count(self::catalogEntries());
            $presentCount  = Service::whereIn('slug', array_column(self::catalogEntries(), 'slug'))->count();

            if ($presentCount < $expectedCount) {
                self::syncToDatabase(false);
            }

            Cache::put($cacheKey, true, now()->addHours(12));
        } catch (\Throwable $e) {
            // Abaikan error sementara saat koneksi DB belum siap (misal saat package discovery)
        }
    }

    /**
     * Ambil entry katalog berdasarkan slug layanan.
     */
    public static function findBySlug(string $slug): ?array
    {
        foreach (self::catalogEntries() as $entry) {
            if ($entry['slug'] === $slug) {
                return $entry;
            }
        }

        return null;
    }

    /**
     * Tentukan kategori induk berdasarkan slug.
     */
    public static function categoryForSlug(string $slug): string
    {
        $entry = self::findBySlug($slug);
        if ($entry) {
            return $entry['category'];
        }

        $core = self::coreServiceMeta()[$slug] ?? null;
        if ($core) {
            return $core['category'];
        }

        return self::CATEGORY_CORE_WEB;
    }

    /**
     * Konfigurasi animasi & badge label untuk halaman detail layanan.
     */
    public static function illustrationConfig(string $slug): array
    {
        $entry = self::findBySlug($slug);
        if ($entry) {
            return [
                'label' => $entry['anim_label'],
                'anim'  => $entry['anim'],
            ];
        }

        $core = self::coreServiceMeta()[$slug] ?? null;
        if ($core) {
            return [
                'label' => $core['anim_label'],
                'anim'  => $core['anim'],
            ];
        }

        return ['label' => 'HVM Digital', 'anim' => 'default'];
    }

    /**
     * Kelompokkan koleksi Service model ke dalam struktur kategori induk terurut.
     */
    public static function groupServices($services): array
    {
        $categories = self::categories();
        $grouped = [];

        foreach ($categories as $key => $meta) {
            $grouped[$key] = array_merge($meta, ['items' => collect()]);
        }

        foreach ($services as $svc) {
            $catKey = self::categoryForSlug($svc->slug);
            if (!isset($grouped[$catKey])) {
                $catKey = self::CATEGORY_CORE_WEB;
            }
            $grouped[$catKey]['items']->push($svc);
        }

        return $grouped;
    }

    /**
     * Daftar path SVG terpusat untuk semua ikon layanan.
     */
    public static function iconPaths(): array
    {
        return [
            'globe'      => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>',
            'monitor'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
            'search'     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>',
            'ai'         => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>',
            'code'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>',
            'smartphone' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>',
            'palette'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>',
            'video'      => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>',
            'cpu'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>',
            'share'      => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>',
            'megaphone'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>',
            'trending'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>',
            'zap'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
            'briefcase'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
            'repeat'     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>',
            'file-text'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
            'star'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>',
            'target'     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm0-5C7.03 3 3 7.03 3 12s4.03 9 9 9 9-4.03 9-9-4.03-9-9-9z"/>',
            'mail'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
            'compass'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 2a10 10 0 100 20 10 10 0 000-20zm3.5 6.5l-2 5-5 2 2-5 5-2z"/>',
            'clipboard'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>',
            'message'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>',
            'database'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>',
            'receipt'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>',
            'workflow'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>',
            'plug'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>',
            'chart'      => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>',
            'whatsapp'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>',
            'default'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
        ];
    }
}
