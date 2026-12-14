<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PricingPackage;

class PricingPackagesSeeder extends Seeder
{
    public static function websitePackages(): array
    {
        return [
            [
                'category'    => 'website',
                'name'        => 'Starter',
                'price'       => 'Rp 1 Juta',
                'description' => 'Untuk UMKM & usaha rintisan yang butuh kehadiran online cepat.',
                'features'    => [
                    '1-3 Halaman Website',
                    'Mobile-Friendly',
                    'Domain .com 1 Tahun',
                    'Hosting SSD 1 Tahun',
                    'SSL Certificate',
                    'Form Kontak WA',
                    'SEO On-Page Dasar',
                    'Selesai 5-7 Hari',
                ],
                'is_popular'  => false,
                'button_text' => 'Mulai dengan Starter',
                'wa_message'  => 'Halo HVM Digital, saya tertarik paket Starter untuk website',
                'theme_style' => 'starter',
                'order'       => 1,
            ],
            [
                'category'    => 'website',
                'name'        => 'Professional',
                'price'       => 'Rp 5 Juta',
                'description' => 'Pilihan terbaik bisnis yang ingin tumbuh digital dan generate leads konsisten.',
                'features'    => [
                    '5-10 Halaman Website',
                    'Desain Premium Custom',
                    'Domain .com/.id 1 Tahun',
                    'Hosting SSD 5 GB',
                    'SSL + Backup Otomatis',
                    'Blog & CMS Mandiri',
                    'SEO On-Page Lengkap',
                    'Google Analytics 4',
                    'WhatsApp Live Chat',
                    'Revisi 3x Gratis',
                    'Support 30 Hari',
                    'Selesai 10-14 Hari',
                ],
                'is_popular'  => true,
                'button_text' => 'Pilih Professional',
                'wa_message'  => 'Halo HVM Digital, saya tertarik paket Professional untuk website',
                'theme_style' => 'professional',
                'order'       => 2,
            ],
            [
                'category'    => 'website',
                'name'        => 'Enterprise',
                'price'       => 'Rp 10 Juta',
                'description' => 'Solusi digital komprehensif untuk perusahaan dan bisnis skala menengah-besar.',
                'features'    => [
                    'Halaman Tidak Terbatas',
                    'Toko Online & E-Commerce',
                    'Payment Gateway',
                    'Dashboard Admin Custom',
                    'Multi-bahasa (ID & EN)',
                    'API & Integrasi Sistem',
                    'GTM + Meta Pixel Setup',
                    'Revisi Tanpa Batas',
                    'Support 3 Bulan',
                ],
                'is_popular'  => false,
                'button_text' => 'Diskusi Enterprise',
                'wa_message'  => 'Halo HVM Digital, saya tertarik paket Enterprise untuk website',
                'theme_style' => 'enterprise',
                'order'       => 3,
            ],
            [
                'category'    => 'website',
                'name'        => 'Custom',
                'price'       => 'Sesuai Kebutuhan',
                'description' => 'Punya spesifikasi di luar paket? Kami kerjakan 100% sesuai kebutuhan bisnis Anda.',
                'features'    => [
                    'Scope Kerja Fleksibel',
                    'Teknologi Bebas Pilih',
                    'Integrasi Sistem Existing',
                    'Aplikasi Web & Mobile',
                    'Maintenance Kontrak',
                    'Dedicated PM',
                    'SLA & Garansi Uptime',
                    'Konsultasi Strategi',
                ],
                'is_popular'  => false,
                'button_text' => 'Diskusi Kebutuhan Custom',
                'wa_message'  => 'Halo HVM Digital, saya ingin diskusi kebutuhan custom website',
                'theme_style' => 'custom',
                'order'       => 4,
            ],
        ];
    }

    public static function seoPackages(): array
    {
        return [
            [
                'category'    => 'seo',
                'name'        => 'Starter SEO',
                'price'       => 'Rp 2,5 Juta/bln',
                'description' => 'Cocok untuk UMKM & bisnis lokal yang ingin mulai masuk Halaman 1 Google.',
                'features'    => [
                    'Riset 10 Kata Kunci Prioritas',
                    'Audit & Perbaikan SEO On-Page',
                    'Optimasi Meta Title & Deskripsi',
                    'Setup Search Console & GA4',
                    'Optimasi Kecepatan Dasar',
                    '2 Artikel SEO (1.000+ Kata)/bln',
                    'Laporan Ranking Bulanan',
                ],
                'is_popular'  => false,
                'button_text' => 'Mulai dengan Starter SEO',
                'wa_message'  => 'Halo HVM Digital, saya tertarik paket Starter SEO',
                'theme_style' => 'starter',
                'order'       => 1,
            ],
            [
                'category'    => 'seo',
                'name'        => 'Growth SEO',
                'price'       => 'Rp 4,5 Juta/bln',
                'description' => 'Pilihan terbaik untuk bisnis berkembang yang ingin mendominasi kata kunci bernilai tinggi.',
                'features'    => [
                    'Riset 25 Kata Kunci Buyer Intent',
                    'Audit Technical SEO & Web Vitals',
                    'Optimasi On-Page & Internal Link',
                    'Schema Markup (JSON-LD) AEO/GEO',
                    '4 Artikel SEO/AEO/GEO/bln',
                    '5 Backlink Otoritas / Bulan',
                    'Optimasi Google Business Profile',
                    'Dashboard Analitik & Leads',
                    'Laporan Performa 2 Mingguan',
                ],
                'is_popular'  => true,
                'button_text' => 'Pilih Growth SEO',
                'wa_message'  => 'Halo HVM Digital, saya tertarik paket Growth SEO',
                'theme_style' => 'professional',
                'order'       => 2,
            ],
            [
                'category'    => 'seo',
                'name'        => 'Authority SEO',
                'price'       => 'Rp 8,5 Juta/bln',
                'description' => 'Untuk perusahaan skala menengah-besar & industri kompetitif yang membidik dominasi pasar nasional.',
                'features'    => [
                    'Riset 50+ Keyword Nasional & B2B',
                    'Full Technical SEO & Crawl Budget',
                    'Strategi SEO + GEO (ChatGPT & Gemini)',
                    '8 Artikel Otoritatif / Bulan',
                    '12 Backlink Media & Otoritas / Bln',
                    'Optimasi Halaman Konversi (CRO)',
                    'Dedicated SEO Strategist',
                    'Meeting Evaluasi Bulanan',
                ],
                'is_popular'  => false,
                'button_text' => 'Diskusi Authority SEO',
                'wa_message'  => 'Halo HVM Digital, saya tertarik paket Authority SEO',
                'theme_style' => 'enterprise',
                'order'       => 3,
            ],
            [
                'category'    => 'seo',
                'name'        => 'Custom SEO',
                'price'       => 'Sesuai Kebutuhan',
                'description' => 'Punya target multidomain, e-commerce ribuan produk, atau proyek migrasi website?',
                'features'    => [
                    'Scope Keyword & Wilayah Fleksibel',
                    'Programmatic SEO / Marketplace',
                    'Digital PR & Media Placement',
                    'Audit Migrasi Domain Aman',
                    'Integrasi Konten & Tim Internal',
                    'Dedicated Project Manager',
                    'SLA & Garansi White-Hat SEO',
                ],
                'is_popular'  => false,
                'button_text' => 'Diskusi Custom SEO',
                'wa_message'  => 'Halo HVM Digital, saya ingin diskusi kebutuhan custom SEO',
                'theme_style' => 'custom',
                'order'       => 4,
            ],
        ];
    }

    public static function adsPackages(): array
    {
        return [
            [
                'category'    => 'ads',
                'name'        => 'Starter Ads',
                'price'       => 'Rp 1,5 Juta/bln',
                'description' => 'Untuk bisnis yang baru mulai beriklan di Google Search dengan anggaran iklan terkendali.',
                'features'    => [
                    'Setup 1 Kampanye Google Search',
                    'Riset Kata Kunci Buyer Intent',
                    'Filter Negative Keywords Awal',
                    'Copywriting 3 Variasi Iklan',
                    'Setup Conversion Tracking Dasar',
                    'Optimasi Mingguan',
                    'Laporan Bulanan Transparan',
                ],
                'is_popular'  => false,
                'button_text' => 'Mulai dengan Starter Ads',
                'wa_message'  => 'Halo HVM Digital, saya tertarik paket Starter Google Ads',
                'theme_style' => 'starter',
                'order'       => 1,
            ],
            [
                'category'    => 'ads',
                'name'        => 'Growth Ads',
                'price'       => 'Rp 3 Juta/bln',
                'description' => 'Pilihan favorit bisnis untuk mendatangkan leads WhatsApp & penjualan harian secara konsisten.',
                'features'    => [
                    'Hingga 3 Kampanye (Search & Retargeting)',
                    'Riset Kompetitor & Keyword Mendalam',
                    'Negative Keywords Update Mingguan',
                    'Setup GTM, GA4 & Tracking WhatsApp',
                    'Ekstensi Iklan Sitelink & Callout',
                    'A/B Testing Copywriting Iklan',
                    'Optimasi Bidding & Budget Harian',
                    'Rekomendasi Perbaikan Landing Page',
                    'Laporan ROAS & CPL 2 Mingguan',
                ],
                'is_popular'  => true,
                'button_text' => 'Pilih Growth Ads',
                'wa_message'  => 'Halo HVM Digital, saya tertarik paket Growth Google Ads',
                'theme_style' => 'professional',
                'order'       => 2,
            ],
            [
                'category'    => 'ads',
                'name'        => 'Scale Ads',
                'price'       => 'Rp 5,5 Juta/bln',
                'description' => 'Untuk brand & perusahaan yang siap scale up dengan multi-format Google Ads penuh.',
                'features'    => [
                    'Full-Funnel (Search, Display, PMax, YT)',
                    'Google Shopping & Merchant Center',
                    'Enhanced Conversions Server-Side',
                    'Dynamic Remarketing Lintas Kanal',
                    'Audit Anti-Fraud & Klik Fiktif',
                    'Dedicated Performance Marketer',
                    'Laporan Realtime & Review Mingguan',
                ],
                'is_popular'  => false,
                'button_text' => 'Diskusi Scale Ads',
                'wa_message'  => 'Halo HVM Digital, saya tertarik paket Scale Google Ads',
                'theme_style' => 'enterprise',
                'order'       => 3,
            ],
            [
                'category'    => 'ads',
                'name'        => 'Custom Ads',
                'price'       => 'Sesuai Kebutuhan',
                'description' => 'Kelola anggaran iklan skala besar, multi-cabang, atau kombinasi Google + Meta + TikTok Ads.',
                'features'    => [
                    'Strategi Multi-Channel Terpadu',
                    'Penargetan Multi-Kota / Regional',
                    'Pembuatan Landing Page Konversi',
                    'Integrasi CRM & Lead Scoring',
                    'Dashboard Looker Studio Custom',
                    'Dedicated Senior Strategist',
                    'Fleksibel Skala Budget Besar',
                ],
                'is_popular'  => false,
                'button_text' => 'Diskusi Custom Ads',
                'wa_message'  => 'Halo HVM Digital, saya ingin diskusi kebutuhan custom Google Ads',
                'theme_style' => 'custom',
                'order'       => 4,
            ],
        ];
    }

    public function run(): void
    {
        $all = array_merge(
            self::websitePackages(),
            self::seoPackages(),
            self::adsPackages()
        );

        PricingPackage::truncate();
        foreach ($all as $pkg) {
            PricingPackage::create($pkg);
        }
    }
}
