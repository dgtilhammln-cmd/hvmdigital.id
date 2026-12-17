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

        $seoService = Service::where('slug', 'search-engine-optimization-seo')->first();
        $geoService = Service::where('slug', 'generative-engine-optimization-geo')->first();

        $linkedServiceIds = array_values(array_unique(array_filter([
            $websiteService?->id,
            $seoService?->id,
            $geoService?->id,
        ])));

        $primaryServiceId = $websiteService?->id ?? ($linkedServiceIds[0] ?? null);

        $baseTechSpecs = [
            ['label' => 'Framework & Bahasa', 'value' => 'Laravel 13 & PHP 8.3.37'],
            ['label' => 'Hosting & Jaringan', 'value' => 'Hostinger, Hostinger CDN & HTTP/3'],
            ['label' => 'Library & CDN JS',   'value' => 'Swiper 11.2.10, AOS 2.3.1, Lozad.js (Unpkg & jsDelivr)'],
            ['label' => 'Performa & Tipografi', 'value' => 'Lozad.js Lazy Load, Priority Hints & Google Font API'],
            ['label' => 'SEO, AEO & GEO',     'value' => 'Open Graph, Schema JSON-LD (SEO / AEO / GEO Friendly)'],
            ['label' => 'Analitik & Chat',    'value' => 'Google Analytics GA4 & WhatsApp Business Chat'],
        ];

        $items = [
            [
                'slug'        => 'website-distributor-genset-jakarta',
                'title'       => 'Website Distributor Genset Jakarta',
                'client'      => 'Sektor Energi & Genset B2B',
                'category'    => 'Jasa Pembuatan Website & SEO/GEO',
                'city'        => 'Jakarta',
                'featured_image'       => 'images/portfolio/portoweb1.webp',
                'featured_image_thumb' => 'images/portfolio/portoweb1.webp',
                'impact'      => 'Katalog kapasitas KVA & konversi RFQ WhatsApp untuk pengadaan proyek Jakarta',
                'description' => "Pengembangan website B2B distributor genset industri wilayah Jakarta dan Jabodetabek dengan fokus pada perolehan RFQ dan pengadaan proyek. Arsitektur informasi disusun berdasarkan kapasitas KVA, kebutuhan daya gedung/pabrik, dan layanan purna jual agar mudah dipindai pengambil keputusan pengadaan.\n\nDibangun di atas Laravel 13 dan PHP 8.3.37 dengan optimasi Google Font API, Priority Hints, serta Lozad.js melalui Unpkg & jsDelivr CDN di infrastruktur Hostinger CDN HTTP/3. Struktur halaman dirancang SEO, AEO, dan GEO friendly menggunakan Open Graph serta Schema JSON-LD terstruktur agar merek klien (dirahasiakan) mudah ditemukan di pencarian lokal Google maupun rekomendasi jawaban AI saat calon buyer mencari distributor genset Jakarta, terhubung langsung dengan GA4 dan WhatsApp Business Chat.",
                'sort_order'  => 1,
            ],
            [
                'slug'        => 'website-kontraktor-plts-solar-panel-surabaya',
                'title'       => 'Website Kontraktor PLTS / Solar Panel Surabaya',
                'client'      => 'Sektor Energi Terbarukan Industri',
                'category'    => 'Jasa Pembuatan Website & SEO/GEO',
                'city'        => 'Surabaya',
                'featured_image'       => 'images/portfolio/portoweb2.webp',
                'featured_image_thumb' => 'images/portfolio/portoweb2.webp',
                'impact'      => 'Edukasi ROI efisiensi listrik pabrik & lead survei lokasi PLTS Surabaya - Jatim',
                'description' => "Perancangan platform digital untuk kontraktor PLTS / solar panel skala komersial dan industri di Surabaya serta Jawa Timur. Fokus utama diarahkan pada penyajian estimasi penghematan tagihan listrik, alur survei atap pabrik, dan kredibilitas portofolio teknis tanpa membuka identitas merek perusahaan.\n\nDitenagai Laravel 13, PHP 8.3.37, Swiper 11.2.10, AOS 2.3.1, dan Lozad.js dengan Hostinger CDN HTTP/3 serta Priority Hints agar loading super ringan saat diakses tim engineering di lapangan. Implementasi SEO, AEO, dan GEO friendly dilengkapi Open Graph, struktur tanya-jawab hemat energi untuk Answer Engine & AI Search, serta pelacakan konversi Google Analytics GA4 langsung ke WhatsApp Business Chat.",
                'sort_order'  => 2,
            ],
            [
                'slug'        => 'website-kontraktor-aspal-sidoarjo',
                'title'       => 'Website Kontraktor Aspal Sidoarjo',
                'client'      => 'Sektor Konstruksi & Infrastruktur Jalan',
                'category'    => 'Jasa Pembuatan Website & SEO/GEO',
                'city'        => 'Sidoarjo',
                'featured_image'       => 'images/portfolio/portoweb3.webp',
                'featured_image_thumb' => 'images/portfolio/portoweb3.webp',
                'impact'      => 'Lonjakan permintaan survei pengaspalan hotmix kawasan industri & pergudangan Sidoarjo',
                'description' => "Website layanan jasa pengaspalan hotmix dan perbaikan jalan kawasan industri di Sidoarjo yang dirancang khusus untuk mempercepat konversi pengajuan RAB dan survei lokasi. Informasi paket pengaspalan area pabrik, pergudangan, dan perumahan disajikan ringkas untuk meningkatkan trust calon pemberi kerja.\n\nMenggunakan Laravel 13 dan PHP 8.3.37 pada server Hostinger dengan dukungan HTTP/3, Hostinger CDN, Swiper 11.2.10, AOS 2.3.1, Lozad.js, serta Google Font API. Optimasi SEO lokal Sidoarjo, AEO, dan GEO friendly memastikan layanan klien mudah muncul di hasil pencarian Google maupun ringkasan AI berbasis lokasi, disertai pengukuran lead akurat lewat Google Analytics GA4 dan WhatsApp Business Chat.",
                'sort_order'  => 3,
            ],
            [
                'slug'        => 'website-lawfirm-jakarta',
                'title'       => 'Website Lawfirm Jakarta',
                'client'      => 'Sektor Firma Hukum & Konsultan Legal',
                'category'    => 'Jasa Pembuatan Website & SEO/GEO',
                'city'        => 'Jakarta',
                'featured_image'       => 'images/portfolio/portoweb4.webp',
                'featured_image_thumb' => 'images/portfolio/portoweb4.webp',
                'impact'      => 'Otoritas digital korporat & peningkatan jadwal konsultasi hukum bisnis di Jakarta',
                'description' => "Membangun kehadiran digital berwibawa untuk firma hukum korporasi dan litigasi bisnis di Jakarta dengan tetap menjaga kerahasiaan identitas internal. Struktur konten menekankan kejelasan area praktik hukum perusahaan, mekanisme retainer, dan kemudahan penjadwalan konsultasi privat.\n\nArsitektur dibangun dengan Laravel 13, PHP 8.3.37, Hostinger CDN HTTP/3, AOS 2.3.1, Swiper 11.2.10, Lozad.js, dan Priority Hints. Strategi SEO, AEO, dan GEO friendly memaksimalkan visibilitas artikel edukasi hukum serta jawaban otoritatif di mesin pencari maupun platform AI generatif dengan Open Graph lengkap, Google Analytics GA4, dan integrasi WhatsApp Business Chat.",
                'sort_order'  => 4,
            ],
            [
                'slug'        => 'website-turbine-ventilator-jakarta',
                'title'       => 'Website Turbine Ventilator Jakarta',
                'client'      => 'Sektor Manufaktur & Ventilasi Gudang',
                'category'    => 'Jasa Pembuatan Website & SEO/GEO',
                'city'        => 'Jakarta',
                'featured_image'       => 'images/portfolio/portoweb1.webp',
                'featured_image_thumb' => 'images/portfolio/portoweb1.webp',
                'impact'      => 'Peningkatan inquiry pemasangan ventilator atap gudang & pabrik tanpa beban listrik',
                'description' => "Website spesialis manufaktur dan pemasangan turbine ventilator atap pabrik serta gudang di Jakarta dan kawasan industri sekitarnya. Desain difokuskan pada demonstrasi dampak sirkulasi udara bebas listrik dan penurunan suhu ruang kerja guna mendorong permintaan penawaran unit skala proyek.\n\nDikembangkan memakai Laravel 13 (PHP 8.3.37), Hostinger dengan Hostinger CDN & HTTP/3, Swiper 11.2.10, AOS 2.3.1, Lozad.js via Unpkg & jsDelivr, dan Google Font API. Fondasi SEO, AEO, dan GEO friendly beserta Open Graph dan Google Analytics GA4 membantu buyer B2B menemukan solusi ventilasi industri secara organik dan langsung terhubung ke WhatsApp Business Chat.",
                'sort_order'  => 5,
            ],
            [
                'slug'        => 'website-coach-sepak-bola',
                'title'       => 'Website Coach Sepak Bola',
                'client'      => 'Sektor Pelatihan & Akademi Olahraga',
                'category'    => 'Jasa Pembuatan Website & SEO/GEO',
                'city'        => null,
                'featured_image'       => 'images/portfolio/portoweb2.webp',
                'featured_image_thumb' => 'images/portfolio/portoweb2.webp',
                'impact'      => 'Personal branding pelatih profesional & sistem pendaftaran sesi coaching lebih tertata',
                'description' => "Platform personal branding dan program pelatihan untuk coach sepak bola profesional yang berfokus pada peningkatan pendaftaran program private training, klinik kepelatihan, dan kolaborasi klub tanpa menonjolkan merek akademi tertentu.\n\nDibangun menggunakan Laravel 13 dan PHP 8.3.37 di atas Hostinger CDN HTTP/3 lengkap dengan galeri interaktif Swiper 11.2.10, animasi ringan AOS 2.3.1, lazy load Lozad.js, serta Priority Hints agar video/foto aksi tampil cepat di perangkat mobile. Struktur SEO, AEO, dan GEO friendly dilengkapi Open Graph, pelacakan GA4, dan jalur pendaftaran instan melalui WhatsApp Business Chat.",
                'sort_order'  => 6,
            ],
            [
                'slug'        => 'website-distributor-cat-surabaya',
                'title'       => 'Website Distributor Cat Surabaya',
                'client'      => 'Sektor Distributor Material & Coating',
                'category'    => 'Jasa Pembuatan Website & SEO/GEO',
                'city'        => 'Surabaya',
                'featured_image'       => 'images/portfolio/portoweb3.webp',
                'featured_image_thumb' => 'images/portfolio/portoweb3.webp',
                'impact'      => 'Katalog tipe cat proyek & percepatan order grosir kontraktor Surabaya dan Jatim',
                'description' => "Website distributor cat bangunan dan protective coating industri di Surabaya yang dirancang untuk mempermudah toko bahan bangunan serta kontraktor memilih spesifikasi produk, menghitung kebutuhan liter per meter persegi, dan mengajukan order grosir.\n\nMengusung tech stack Laravel 13, PHP 8.3.37, Hostinger CDN HTTP/3, Google Font API, Swiper 11.2.10, AOS 2.3.1, dan Lozad.js melalui Unpkg & jsDelivr. Optimasi SEO lokal, AEO, dan GEO friendly memastikan kueri seputar suplai cat proyek Surabaya terindeks kuat di Google Search sekaligus akurat dikutip oleh AI Search, terukur oleh GA4 dan langsung masuk ke WhatsApp Business Chat.",
                'sort_order'  => 7,
            ],
            [
                'slug'        => 'website-importir-piring-keramik-semarang',
                'title'       => 'Website Importir Piring Keramik Semarang',
                'client'      => 'Sektor Importir Tableware & Horeca',
                'category'    => 'Jasa Pembuatan Website & SEO/GEO',
                'city'        => 'Semarang',
                'featured_image'       => 'images/portfolio/portoweb4.webp',
                'featured_image_thumb' => 'images/portfolio/portoweb4.webp',
                'impact'      => 'Display koleksi tableware horeca yang menarik & kenaikan permintaan grosir restoran/hotel',
                'description' => "Website showcase B2B untuk importir piring keramik dan perlengkapan tableware hotel, restoran, serta katering (Horeca) di Semarang. Penyajian visual katalog difokuskan pada daya tahan material, variasi motif, serta kemudahan permintaan sampel dan harga grosir.\n\nDikembangkan dengan Laravel 13, PHP 8.3.37, Hostinger CDN HTTP/3, Swiper 11.2.10 untuk slider koleksi produk, AOS 2.3.1, Lozad.js, Google Font API, dan Priority Hints untuk gambar beresolusi tinggi yang tetap ringan. Struktur SEO, AEO, dan GEO friendly bersama Open Graph, Google Analytics GA4, dan WhatsApp Business Chat memperluas jangkauan buyer Horeca di Jawa Tengah hingga nasional.",
                'sort_order'  => 8,
            ],
        ];

        foreach ($items as $item) {
            $existing = Portfolio::where('slug', $item['slug'])->first();
            $keepCustomImage = $existing
                && !empty($existing->featured_image)
                && !str_starts_with((string) $existing->featured_image, 'images/portfolio/');

            $impactSpec = [
                ['label' => 'Fokus Dampak Bisnis', 'value' => $item['impact']],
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
