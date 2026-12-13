<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Visitor extends Model
{
    protected $fillable = [
        'session_id', 'ip_address', 'page_url', 'page_title',
        'referer', 'user_agent', 'device_type', 'browser',
        'traffic_channel', 'source_platform', 'utm_source', 'utm_medium', 'utm_campaign',
        'country', 'city',
    ];

    /**
     * Pastikan kolom sumber trafik AI/UTM tersedia otomatis setelah deploy.
     */
    public static function ensureSourceTrackingSchema(): void
    {
        $cacheKey = 'hvm_visitor_source_schema_v1';
        if (Cache::has($cacheKey)) {
            return;
        }

        try {
            if (!Schema::hasTable('visitors')) {
                return;
            }

            $missing = !Schema::hasColumn('visitors', 'traffic_channel')
                || !Schema::hasColumn('visitors', 'source_platform')
                || !Schema::hasColumn('visitors', 'utm_source')
                || !Schema::hasColumn('visitors', 'utm_medium')
                || !Schema::hasColumn('visitors', 'utm_campaign');

            if ($missing) {
                Schema::table('visitors', function (Blueprint $table) {
                    if (!Schema::hasColumn('visitors', 'traffic_channel')) {
                        $table->string('traffic_channel', 32)->nullable()->index();
                    }
                    if (!Schema::hasColumn('visitors', 'source_platform')) {
                        $table->string('source_platform', 64)->nullable()->index();
                    }
                    if (!Schema::hasColumn('visitors', 'utm_source')) {
                        $table->string('utm_source', 120)->nullable();
                    }
                    if (!Schema::hasColumn('visitors', 'utm_medium')) {
                        $table->string('utm_medium', 120)->nullable();
                    }
                    if (!Schema::hasColumn('visitors', 'utm_campaign')) {
                        $table->string('utm_campaign', 120)->nullable();
                    }
                });
            }

            Cache::put($cacheKey, true, now()->addHours(12));
        } catch (\Throwable) {
            // Abaikan error sementara saat koneksi database belum siap
        }
    }
}
