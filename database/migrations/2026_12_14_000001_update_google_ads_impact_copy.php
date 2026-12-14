<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('services')) {
            return;
        }

        DB::table('services')
            ->where('slug', 'jasa-google-ads')
            ->update([
                'short_description' => 'Datangkan leads WhatsApp dan pembeli siap transaksi dari pencarian teratas Google Ads dengan filter negative keywords dan tracking ROAS yang transparan.',
                'description'       => "Jasa Google Ads HVM Digital berfokus pada dampak bisnis nyata: memperbanyak chat WhatsApp berkualitas, pengisian formulir penawaran, dan closing penjualan dengan biaya akuisisi terkendali.\n\nTim spesialis kami menempatkan iklan Anda di posisi paling menguntungkan pada Search Ads, Display Ads, Shopping Ads, YouTube Ads, Performance Max, hingga App Ads, lengkap dengan penyaringan negative keywords mingguan, integrasi Google Tag Manager & GA4, serta laporan ROAS transparan.",
                'meta_title'        => 'Jasa Google Ads untuk Leads & Profit Terukur | HVM Digital',
                'meta_description'  => 'Ubah pencarian Google jadi prospek WhatsApp dan penjualan nyata. Jasa Google Ads HVM Digital fokus pada ROI, minim klik fiktif, dan tracking akurat.',
                'updated_at'        => now(),
            ]);
    }

    public function down(): void
    {
        // Biarkan konten terbaru tetap tersimpan bila rollback.
    }
};
