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
                'category'       => 'website',
                'name'           => 'Starter',
                'original_price' => 'Rp 13.200.000',
                'discount_badge' => 'Hemat 30%',
                'price'          => 'Rp 9.250.000',
                'price_unit'     => '/tahun',
                'price_note'     => '(±Rp 771 rb/bulan)',
                'description'    => 'Website company profile yang rapi dan kredibel untuk UMKM dan usaha rintisan.',
                'features'       => [
                    'Website hingga 5 halaman',
                    'Domain, hosting, dan SSL 12 bulan',
                    'Admin panel: kelola produk dan konten tanpa batas',
                    'Form kontak, tombol WhatsApp, dan notifikasi inquiry ke email',
                    'SEO on-page dasar',
                    'Embed video YouTube dan Google Maps',
                ],
                'is_popular'     => false,
                'button_text'    => 'Mulai dengan Starter',
                'wa_message'     => 'Halo HVM Digital, saya tertarik paket Starter website (Rp 9.250.000/tahun)',
                'theme_style'    => 'starter',
                'order'          => 1,
            ],
            [
                'category'       => 'website',
                'name'           => 'Professional',
                'original_price' => 'Rp 17.800.000',
                'discount_badge' => 'Hemat 30%',
                'price'          => 'Rp 12.500.000',
                'price_unit'     => '/tahun',
                'price_note'     => '(±Rp 1,04 jt/bulan)',
                'description'    => 'Untuk bisnis yang ingin tumbuh dan mendapatkan leads secara konsisten.',
                'features'       => [
                    'Semua fitur Starter, plus:',
                    'Website hingga 8 halaman',
                    'Optimasi SEO dan GEO friendly (basic)',
                    'Bantuan konten: halaman utama dan 6 artikel',
                    'Dashboard CRM dan leads tracking (basic), plus report 2 bulan sekali',
                    'Setup GA4, GSC, dan GTM dengan conversion tracking',
                    'Setup Google Business Profile',
                    'Email bisnis @domain (3 akun)',
                    'Optimasi speed (target skor PageSpeed mobile 80+)',
                ],
                'is_popular'     => true,
                'button_text'    => 'Pilih Professional',
                'wa_message'     => 'Halo HVM Digital, saya tertarik paket Professional website (Rp 12.500.000/tahun)',
                'theme_style'    => 'professional',
                'order'          => 2,
            ],
            [
                'category'       => 'website',
                'name'           => 'Enterprise',
                'original_price' => 'Rp 22.800.000',
                'discount_badge' => 'Hemat 30%',
                'price'          => 'Rp 16.000.000',
                'price_unit'     => '/tahun',
                'price_note'     => '(±Rp 1,33 jt/bulan)',
                'description'    => 'Solusi komprehensif untuk perusahaan B2B dan bisnis skala menengah-besar.',
                'features'       => [
                    'Semua fitur Professional, plus:',
                    'Website hingga 15 halaman dengan exclusive design (UI/UX custom sesuai brand)',
                    'Katalog produk dengan form Request Quotation (RFQ) dan unduh brosur PDF',
                    'Multi-bahasa (ID/EN)',
                    'Optimasi SEO dan GEO friendly (pro)',
                    'Hosting premium dan CDN, loading <3 detik, Core Web Vitals lulus',
                    'Dashboard CRM dan leads tracking penuh, plus report bulanan',
                    'Bantuan konten: 12 artikel',
                    'Email bisnis @domain (5 akun) dan revisi desain hingga 5x',
                ],
                'is_popular'     => false,
                'button_text'    => 'Diskusi Enterprise',
                'wa_message'     => 'Halo HVM Digital, saya tertarik paket Enterprise website (Rp 16.000.000/tahun)',
                'theme_style'    => 'enterprise',
                'order'          => 3,
            ],
            [
                'category'       => 'website',
                'name'           => 'Custom',
                'original_price' => null,
                'discount_badge' => null,
                'price'          => 'Sesuai Kebutuhan',
                'price_unit'     => null,
                'price_note'     => 'Scope fleksibel & custom integrasi',
                'description'    => 'Punya spesifikasi di luar paket? Kami kerjakan 100% sesuai kebutuhan bisnis Anda.',
                'features'       => [
                    'Scope Kerja Fleksibel',
                    'Teknologi Bebas Pilih',
                    'Integrasi Sistem Existing (ERP/CRM)',
                    'Aplikasi Web & Mobile',
                    'Maintenance Kontrak',
                    'Dedicated PM',
                    'SLA & Garansi Uptime',
                    'Konsultasi Strategi',
                ],
                'is_popular'     => false,
                'button_text'    => 'Diskusi Kebutuhan Custom',
                'wa_message'     => 'Halo HVM Digital, saya ingin diskusi kebutuhan custom website',
                'theme_style'    => 'custom',
                'order'          => 4,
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
