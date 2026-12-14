<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ubah slug layanan website utama menjadi 'jasa-website' secara idempoten.
     */
    public function up(): void
    {
        if (!Schema::hasTable('services')) {
            return;
        }

        $alreadyExists = DB::table('services')->where('slug', 'jasa-website')->exists();
        if (!$alreadyExists) {
            $oldService = DB::table('services')
                ->whereIn('slug', [
                    'jasa-pembuatan-website-profesional',
                    'jasa-pembuatan-website',
                    'pembuatan-website',
                ])
                ->orderByRaw("CASE slug
                    WHEN 'jasa-pembuatan-website-profesional' THEN 1
                    WHEN 'jasa-pembuatan-website' THEN 2
                    ELSE 3 END")
                ->first();

            if ($oldService) {
                DB::table('services')
                    ->where('id', $oldService->id)
                    ->update([
                        'slug'       => 'jasa-website',
                        'updated_at' => now(),
                    ]);
            }
        }

        Cache::forget('hvm_service_catalog_synced_v1');
    }

    public function down(): void
    {
        // Tidak mengubah balik slug URL yang sudah dipublikasikan.
    }
};
