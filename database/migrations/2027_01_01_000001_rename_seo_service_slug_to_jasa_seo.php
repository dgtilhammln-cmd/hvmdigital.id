<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ubah slug & nama layanan SEO utama menjadi 'jasa-seo' / 'Jasa SEO' secara idempoten.
     */
    public function up(): void
    {
        if (!Schema::hasTable('services')) {
            return;
        }

        $existingNew = DB::table('services')->where('slug', 'jasa-seo')->first();
        if ($existingNew) {
            DB::table('services')
                ->where('id', $existingNew->id)
                ->update([
                    'name'       => 'Jasa SEO',
                    'updated_at' => now(),
                ]);
        } else {
            $oldService = DB::table('services')
                ->whereIn('slug', [
                    'search-engine-optimization-seo',
                    'jasa-optimasi-seo-halaman-1',
                    'seo-sem',
                ])
                ->orderByRaw("CASE slug
                    WHEN 'search-engine-optimization-seo' THEN 1
                    WHEN 'jasa-optimasi-seo-halaman-1' THEN 2
                    ELSE 3 END")
                ->first();

            if ($oldService) {
                DB::table('services')
                    ->where('id', $oldService->id)
                    ->update([
                        'slug'       => 'jasa-seo',
                        'name'       => 'Jasa SEO',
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
