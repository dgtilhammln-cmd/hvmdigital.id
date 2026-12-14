<?php

use App\Services\ServiceCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sinkronisasi meta_description berformat social-proof untuk seluruh layanan & settings SEO layanan.
     */
    public function up(): void
    {
        if (Schema::hasTable('services')) {
            // 1. Update seluruh layanan katalog (Digital Marketing + AI & Otomasi)
            foreach (ServiceCatalog::catalogEntries() as $entry) {
                DB::table('services')
                    ->where('slug', $entry['slug'])
                    ->update(['meta_description' => $entry['meta_description']]);
            }

            // 2. Update layanan inti (Website, SEO, GEO, App Custom, Branding, Content Creator, Digital Ads)
            $coreDescriptions = [
                'jasa-pembuatan-website-profesional'   => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa pembuatan website profesional mulai Rp 1 jutaan. Cek paketnya!',
                'jasa-pembuatan-website'               => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa pembuatan website profesional mulai Rp 1 jutaan. Cek paketnya!',
                'pembuatan-website'                    => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa pembuatan website profesional mulai Rp 1 jutaan. Cek paketnya!',
                'search-engine-optimization-seo'       => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa SEO halaman 1 Google terukur mulai Rp 2,5 jutaan/bln. Cek paketnya!',
                'jasa-optimasi-seo-halaman-1'          => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa SEO halaman 1 Google terukur mulai Rp 2,5 jutaan/bln. Cek paketnya!',
                'seo-sem'                              => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa SEO & SEM terukur halaman 1 Google mulai Rp 1,5 jutaan/bln. Cek paketnya!',
                'generative-engine-optimization-geo'   => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa GEO agar brand direkomendasikan ChatGPT & AI mulai Rp 2 jutaan. Cek paketnya!',
                'jasa-generative-engine-optimization'  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa GEO agar brand direkomendasikan ChatGPT & AI mulai Rp 2 jutaan. Cek paketnya!',
                'aplikasi-custom-it-solution'          => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa pembuatan aplikasi custom & IT solution mulai Rp 5 jutaan. Cek paketnya!',
                'jasa-pembuatan-aplikasi-mobile'       => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa pembuatan aplikasi mobile Android & iOS mulai Rp 8 jutaan. Cek paketnya!',
                'desain-branding-perusahaan'           => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa desain & branding perusahaan profesional mulai Rp 500 ribuan. Cek paketnya!',
                'desain-grafis-branding'               => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa desain & branding perusahaan profesional mulai Rp 500 ribuan. Cek paketnya!',
                'jasa-desain-branding-perusahaan'      => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa desain & branding perusahaan profesional mulai Rp 500 ribuan. Cek paketnya!',
                'content-creator'                      => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Content Creator IG, TikTok & YouTube mulai Rp 1,5 jutaan. Cek paketnya!',
                'digital-ads-google-meta-ads'          => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Digital Ads Google & Meta fokus konversi mulai Rp 2 jutaan. Cek paketnya!',
                'digital-advertising'                  => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Digital Ads Google & Meta fokus konversi mulai Rp 2 jutaan. Cek paketnya!',
                'jasa-digital-advertising'             => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa Digital Ads Google & Meta fokus konversi mulai Rp 2 jutaan. Cek paketnya!',
            ];

            foreach ($coreDescriptions as $slug => $metaDesc) {
                DB::table('services')
                    ->where('slug', $slug)
                    ->update(['meta_description' => $metaDesc]);
            }

            // 3. Fallback aman untuk layanan lain (jika ada baris tambahan di DB) yang belum memakai format baru
            $coveredSlugs = array_unique(array_merge(
                array_column(ServiceCatalog::catalogEntries(), 'slug'),
                array_keys($coreDescriptions)
            ));

            DB::table('services')
                ->whereNotIn('slug', $coveredSlugs)
                ->orderBy('id')
                ->get(['id', 'name', 'price_start'])
                ->each(function ($service): void {
                    $priceLabel = '';
                    if (!empty($service->price_start) && $service->price_start > 0) {
                        $priceLabel = $service->price_start >= 1000000
                            ? ' mulai Rp ' . rtrim(rtrim(number_format($service->price_start / 1000000, 1, ',', '.'), '0'), ',') . ' jutaan'
                            : ' mulai Rp ' . number_format((int) round($service->price_start / 1000), 0, ',', '.') . ' ribuan';
                    }

                    DB::table('services')
                        ->where('id', $service->id)
                        ->update([
                            'meta_description' => "Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Layanan {$service->name}{$priceLabel}. Cek paketnya!",
                        ]);
                });
        }

        if (Schema::hasTable('settings')) {
            DB::table('settings')->updateOrInsert(
                ['key' => 'services_meta_description'],
                [
                    'value' => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Solusi Digital Marketing, AI & Website mulai Rp 1 jutaan. Cek paketnya!',
                    'group' => 'seo',
                    'type'  => 'textarea',
                    'label' => 'Meta Description Layanan',
                ]
            );

            DB::table('settings')
                ->where('key', 'services.seo_meta_description')
                ->update([
                    'value' => 'Dipercaya 300+ Brand & Perusahaan Besar dengan rating 5.0 Google! Jasa SEO halaman 1 Google terukur mulai Rp 2,5 jutaan/bln. Cek paketnya!',
                ]);
        }
    }

    public function down(): void
    {
        // Perubahan copywriting meta_description tidak memerlukan rollback destruktif.
    }
};
