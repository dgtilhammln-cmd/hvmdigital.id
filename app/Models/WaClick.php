<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class WaClick extends Model
{
    protected $fillable = [
        'page_url', 'page_title', 'ip_address', 'source', 'city',
        'traffic_channel', 'source_platform', 'utm_source',
    ];

    /**
     * Pastikan kolom atribusi pada tabel wa_clicks tersedia otomatis setelah deploy.
     */
    public static function ensureAttributionSchema(): void
    {
        $cacheKey = 'hvm_waclick_attribution_schema_v1';
        if (Cache::has($cacheKey)) {
            return;
        }

        try {
            if (!Schema::hasTable('wa_clicks')) {
                return;
            }

            if (!Schema::hasColumn('wa_clicks', 'traffic_channel') || !Schema::hasColumn('wa_clicks', 'source_platform')) {
                Schema::table('wa_clicks', function (Blueprint $table) {
                    if (!Schema::hasColumn('wa_clicks', 'traffic_channel')) {
                        $table->string('traffic_channel', 32)->nullable()->index();
                    }
                    if (!Schema::hasColumn('wa_clicks', 'source_platform')) {
                        $table->string('source_platform', 64)->nullable()->index();
                    }
                    if (!Schema::hasColumn('wa_clicks', 'utm_source')) {
                        $table->string('utm_source', 120)->nullable();
                    }
                });
            }

            Cache::put($cacheKey, true, now()->addHours(12));
        } catch (\Throwable) {
            // Abaikan error sementara saat koneksi database belum siap
        }
    }
}
