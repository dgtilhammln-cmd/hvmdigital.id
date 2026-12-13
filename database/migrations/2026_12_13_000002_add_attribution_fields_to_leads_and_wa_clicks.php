<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            if (!Schema::hasColumn('leads', 'traffic_channel')) {
                $table->string('traffic_channel', 32)->nullable()->after('source_url')->index();
            }
            if (!Schema::hasColumn('leads', 'source_platform')) {
                $table->string('source_platform', 64)->nullable()->after('traffic_channel')->index();
            }
            if (!Schema::hasColumn('leads', 'first_landing_url')) {
                $table->string('first_landing_url', 1000)->nullable()->after('source_platform');
            }
            if (!Schema::hasColumn('leads', 'utm_source')) {
                $table->string('utm_source', 120)->nullable()->after('first_landing_url');
            }
            if (!Schema::hasColumn('leads', 'utm_medium')) {
                $table->string('utm_medium', 120)->nullable()->after('utm_source');
            }
            if (!Schema::hasColumn('leads', 'utm_campaign')) {
                $table->string('utm_campaign', 120)->nullable()->after('utm_medium');
            }
            if (!Schema::hasColumn('leads', 'referrer_url')) {
                $table->string('referrer_url', 1000)->nullable()->after('utm_campaign');
            }
            if (!Schema::hasColumn('leads', 'first_visit_at')) {
                $table->timestamp('first_visit_at')->nullable()->after('referrer_url');
            }
            if (!Schema::hasColumn('leads', 'device_type')) {
                $table->string('device_type', 20)->nullable()->after('first_visit_at');
            }
            if (!Schema::hasColumn('leads', 'cookie_consent')) {
                $table->string('cookie_consent', 32)->nullable()->after('device_type');
            }
        });

        Schema::table('wa_clicks', function (Blueprint $table) {
            if (!Schema::hasColumn('wa_clicks', 'traffic_channel')) {
                $table->string('traffic_channel', 32)->nullable()->after('city')->index();
            }
            if (!Schema::hasColumn('wa_clicks', 'source_platform')) {
                $table->string('source_platform', 64)->nullable()->after('traffic_channel')->index();
            }
            if (!Schema::hasColumn('wa_clicks', 'utm_source')) {
                $table->string('utm_source', 120)->nullable()->after('source_platform');
            }
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            foreach ([
                'cookie_consent', 'device_type', 'first_visit_at', 'referrer_url',
                'utm_campaign', 'utm_medium', 'utm_source', 'first_landing_url',
                'source_platform', 'traffic_channel',
            ] as $col) {
                if (Schema::hasColumn('leads', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('wa_clicks', function (Blueprint $table) {
            foreach (['utm_source', 'source_platform', 'traffic_channel'] as $col) {
                if (Schema::hasColumn('wa_clicks', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
