<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Models\Service;
use App\Services\ServiceCatalog;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Portfolio::ensureServiceSchema();
        ServiceCatalog::ensureSynced();

        $websiteService = Service::whereIn('slug', [
            'jasa-website',
            'jasa-pembuatan-website-profesional',
            'pembuatan-website',
        ])->first();

        $seoService = Service::whereIn('slug', ['jasa-seo', 'search-engine-optimization-seo'])->first();
        $geoService = Service::where('slug', 'generative-engine-optimization-geo')->first();

        $linkedServiceIds = array_values(array_unique(array_filter([
            $websiteService?->id,
            $seoService?->id,
            $geoService?->id,
        ])));

        $primaryServiceId = $websiteService?->id ?? ($linkedServiceIds[0] ?? null);

        $baseTechSpecs = [
            ['icon' => 'code',   'label' => 'Framework & Engine',  'value' => 'Laravel 13 & PHP 8.3'],
            ['icon' => 'zap',    'label' => 'Performa & Mobile',   'value' => 'Ringan, Cepat & Responsive Mobile-First'],
            ['icon' => 'search', 'label' => 'SEO, AEO & GEO',      'value' => 'Schema JSON-LD, Open Graph & AI Search Ready'],
            ['icon' => 'chart',  'label' => 'Analitik & Konversi', 'value' => 'Google Analytics GA4 & WhatsApp Business Chat'],
        ];

        $items = [
            [
                'slug'        => 'website-distributor-genset-jakarta',
                'title'       => 'Website Distributor Genset Jakarta',
                'client'      => 'Sektor Energi & Genset B2B',
                'category'    => 'Jasa Website, SEO & GEO',
                'city'        => 'Jakarta',
                'featured_image'       => 'images/portfolio/portoweb1.webp',
                'featured_image_thumb' => 'images/portfolio/portoweb1.webp',
                'impact'      => 'Peningkatan permintaan penawaran (RFQ) genset industri di Jakarta & Jabodetabek',
                'description' => "Pengembangan website B2B untuk perusahaan distributor genset industri di Jakarta dengan fokus utama pada peningkatan kredibilitas korporat dan kemudahan pengajuan penawaran proyek (RFQ). Pengunjung dari kalangan manajer pengadaan dan kontraktor dapat menelusuri kategori kapasitas KVA, spesifikasi pemakaian gedung atau pabrik, hingga menghubungi tim sales secara instan melalui WhatsApp Business.\n\nDibangun menggunakan Laravel 13 agar sistem berjalan ringan, aman, dan stabil dengan tampilan responsif mobile-first. Seluruh struktur halaman dirancang ramah SEO, AEO, dan GEO menggunakan Schema JSON-LD serta Open Graph agar layanan distributor genset klien mudah menembus halaman atas Google Search sekaligus akurat direkomendasikan oleh AI Search (Google AI Overview, ChatGPT, Gemini, dan Perplexity) tanpa mengekspos merek internal.",
                'sort_order'  => 1,
            ],
            [
                'slug'        => 'website-kontraktor-plts-solar-panel-surabaya',
                'title'       => 'Website Kontraktor PLTS / Solar Panel Surabaya',
                'client'      => 'Sektor Energi Terbarukan Industri',
                'category'    => 'Jasa Website, SEO & GEO',
                'city'        => 'Surabaya',
                'featured_image'       => 'images/portfolio/portoweb2.webp',
                'featured_image_thumb' => 'images/portfolio/portoweb2.webp',
                'impact'      => 'Kenaikan lead survei atap pabrik & konsultasi efisiensi listrik PLTS di Surabaya',
                'description' => "Perancangan website perusahaan kontraktor PLTS / solar panel komersial dan industri di Surabaya guna membantu calon klien memahami dampak efisiensi biaya listrik pabrik serta alur survei teknis lokasi. Penyajian informasi dibuat terstruktur agar pemilik usaha dan tim engineering langsung percaya dan terdorong menjadwalkan konsultasi.\n\nSistem dibangun di atas Laravel 13 dengan performa muat cepat dan tata letak adaptif di perangkat desktop maupun seluler. Fondasi SEO lokal Surabaya, AEO berbasis tanya-jawab teknis, serta GEO friendly memastikan profil bisnis klien lebih mudah dikutip oleh mesin pencari maupun platform AI generatif saat calon buyer mencari jasa instalasi solar panel industri.",
                'sort_order'  => 2,
            ],
            [
                'slug'        => 'website-kontraktor-aspal-sidoarjo',
                'title'       => 'Website Kontraktor Aspal Sidoarjo',
                'client'      => 'Sektor Konstruksi & Infrastruktur Jalan',
                'category'    => 'Jasa Website, SEO & GEO',
                'city'        => 'Sidoarjo',
                'featured_image'       => 'images/portfolio/portoweb3.webp',
                'featured_image_thumb' => 'images/portfolio/portoweb3.webp',
                'impact'      => 'Pertumbuhan inquiry survei pengaspalan area pabrik, pergudangan & komersial Sidoarjo',
                'description' => "Website layanan kontraktor pengaspalan hotmix di Sidoarjo yang disiapkan untuk mempercepat proses penawaran harga, permintaan survei lapangan, dan penyajian jenis pekerjaan mulai dari jalan kawasan industri, area pergudangan, hingga lapangan parkir komersial.\n\nDitenagai framework Laravel 13 yang rapi dan efisien, website ini menghadirkan pengalaman akses cepat meski dibuka dari lokasi proyek dengan jaringan seluler terbatas. Penerapan optimasi SEO, AEO, dan GEO terintegrasi GA4 membantu perusahaan menjangkau klien proyek di Sidoarjo dan Jawa Timur melalui hasil pencarian Google maupun ringkasan jawaban AI.",
                'sort_order'  => 3,
            ],
            [
                'slug'        => 'website-lawfirm-jakarta',
                'title'       => 'Website Lawfirm Jakarta',
                'client'      => 'Sektor Firma Hukum & Konsultan Legal',
                'category'    => 'Jasa Website, SEO & GEO',
                'city'        => 'Jakarta',
                'featured_image'       => 'images/portfolio/portoweb4.webp',
                'featured_image_thumb' => 'images/portfolio/portoweb4.webp',
                'impact'      => 'Citra profesional firma hukum & peningkatan reservasi konsultasi legal korporat Jakarta',
                'description' => "Membangun website korporat untuk firma hukum di Jakarta dengan pendekatan desain yang elegan, berwibawa, dan mudah dinavigasi oleh calon klien bisnis maupun individu. Struktur konten menekankan kejelasan area praktik legal, mekanisme pendampingan perusahaan, dan alur penjadwalan konsultasi privat yang terjaga kerahasiaannya.\n\nArsitektur Laravel 13 memungkinkan pengelolaan artikel wawasan hukum yang terstruktur, cepat diakses, serta siap SEO, AEO, dan GEO. Dengan dukungan Schema JSON-LD yang valid, halaman layanan dan edukasi hukum klien memiliki peluang tinggi muncul sebagai rujukan terpercaya di pencarian Google dan asisten AI modern.",
                'sort_order'  => 4,
            ],
            [
                'slug'        => 'website-turbine-ventilator-jakarta',
                'title'       => 'Website Turbine Ventilator Jakarta',
                'client'      => 'Sektor Manufaktur & Ventilasi Industri',
                'category'    => 'Jasa Website, SEO & GEO',
                'city'        => 'Jakarta',
                'featured_image'       => 'images/portfolio/portoweb1.webp',
                'featured_image_thumb' => 'images/portfolio/portoweb1.webp',
                'impact'      => 'Bertambahnya order pemasangan ventilator atap gudang & pabrik di wilayah Jakarta',
                'description' => "Website perusahaan spesialis turbine ventilator atap industri dan pergudangan di Jakarta yang menyoroti manfaat langsung bagi operasional pabrik: sirkulasi udara lebih sejuk tanpa konsumsi listrik tambahan serta ketahanan material jangka panjang.\n\nDibangun dengan Laravel 13 yang aman dan ringan, seluruh katalog ukuran ventilator hingga panduan teknis pemasangan mudah dipelajari tim pengadaan pabrik. Implementasi SEO lokal Jakarta, AEO, dan GEO friendly membantu calon klien industri menemukan solusi ventilasi perusahaan melalui pencarian organik maupun rekomendasi AI dengan jalur konversi cepat ke WhatsApp Business.",
                'sort_order'  => 5,
            ],
            [
                'slug'        => 'website-coach-sepak-bola',
                'title'       => 'Website Coach Sepak Bola',
                'client'      => 'Sektor Pelatihan & Pengembangan Atlet',
                'category'    => 'Jasa Website, SEO & GEO',
                'city'        => null,
                'featured_image'       => 'images/portfolio/portoweb2.webp',
                'featured_image_thumb' => 'images/portfolio/portoweb2.webp',
                'impact'      => 'Personal branding pelatih lebih kredibel & alur pendaftaran program latihan tertata rapi',
                'description' => "Platform digital untuk program pelatihan dan personal branding coach sepak bola yang dirancang agar orang tua atlet, pemain muda, maupun manajemen klub dapat melihat kurikulum latihan, jadwal sesi, serta rekam jejak kepelatihan secara jelas.\n\nMenggunakan Laravel 13 sebagai fondasi sistem sehingga konten program, galeri latihan, dan formulir pendaftaran berjalan lancar di smartphone dengan konsumsi data ringan. Struktur halaman sudah dioptimalkan secara SEO, AEO, dan GEO agar mudah ditemukan saat calon peserta mencari program coaching dan klinik sepak bola terpercaya di Google Search maupun AI Search.",
                'sort_order'  => 6,
            ],
            [
                'slug'        => 'website-distributor-cat-surabaya',
                'title'       => 'Website Distributor Cat Surabaya',
                'client'      => 'Sektor Material Bangunan & Coating',
                'category'    => 'Jasa Website, SEO & GEO',
                'city'        => 'Surabaya',
                'featured_image'       => 'images/portfolio/portoweb3.webp',
                'featured_image_thumb' => 'images/portfolio/portoweb3.webp',
                'impact'      => 'Mempercepat order grosir toko bangunan & proyek kontraktor di Surabaya - Jatim',
                'description' => "Website perusahaan distributor cat bangunan dan pelapis industri di Surabaya yang dirancang untuk menjembatani kebutuhan toko mitra serta kontraktor proyek. Pengunjung dapat memeriksa kategori aplikasi cat interior, eksterior, hingga lantai industri dan langsung meminta daftar harga grosir.\n\nDibangun memakai Laravel 13 dengan performa render cepat, navigasi katalog yang sederhana, dan kesiapan penuh SEO, AEO, serta GEO friendly. Optimasi struktur data produk membuat pencarian terkait suplai cat proyek di Surabaya mudah mengarah langsung ke kanal pemesanan WhatsApp Business perusahaan.",
                'sort_order'  => 7,
            ],
            [
                'slug'        => 'website-importir-piring-keramik-semarang',
                'title'       => 'Website Importir Piring Keramik Semarang',
                'client'      => 'Sektor Importir Tableware & Horeca',
                'category'    => 'Jasa Website, SEO & GEO',
                'city'        => 'Semarang',
                'featured_image'       => 'images/portfolio/portoweb4.webp',
                'featured_image_thumb' => 'images/portfolio/portoweb4.webp',
                'impact'      => 'Kenaikan permintaan sampel & pengadaan tableware grosir hotel/restoran di Semarang',
                'description' => "Website showcase B2B untuk perusahaan importir piring keramik dan perlengkapan makan sektor hotel, restoran, serta katering (Horeca) di Semarang. Fokus tampilan diarahkan pada ketajaman visual koleksi produk dan kejelasan alur pemesanan partai besar untuk buyer komersial.\n\nSistem berjalan di atas Laravel 13 yang modern, mobile-friendly, serta responsif saat buyer menelusuri seri produk dari perangkat ponsel maupun desktop. Dengan fondasi SEO lokal Semarang, AEO, dan GEO friendly, katalog produk tableware klien siap menjangkau buyer Horeca lewat pencarian Google dan rekomendasi AI.",
                'sort_order'  => 8,
            ],
        ];

        foreach ($items as $item) {
            $existing = Portfolio::where('slug', $item['slug'])->first();
            $keepCustomImage = $existing
                && !empty($existing->featured_image)
                && !str_starts_with((string) $existing->featured_image, 'images/portfolio/');

            $impactSpec = [
                ['icon' => 'target', 'label' => 'Dampak untuk Bisnis', 'value' => $item['impact']],
            ];

            $payload = [
                'title'                => $item['title'],
                'client'               => $item['client'],
                'category'             => $item['category'],
                'service_id'           => $primaryServiceId,
                'description'          => $item['description'],
                'tech_specs'           => array_merge($baseTechSpecs, $impactSpec),
                'featured_image'       => $keepCustomImage ? $existing->featured_image : $item['featured_image'],
                'featured_image_thumb' => $keepCustomImage ? ($existing->featured_image_thumb ?: $existing->featured_image) : $item['featured_image_thumb'],
                'url'                  => $existing?->url ?: null,
                'city'                 => $item['city'],
                'is_active'            => true,
                'sort_order'           => $item['sort_order'],
            ];

            $portfolio = Portfolio::updateOrCreate(
                ['slug' => $item['slug']],
                $payload
            );

            if (!empty($linkedServiceIds)) {
                $portfolio->services()->syncWithoutDetaching($linkedServiceIds);
            }
        }
    }
}
