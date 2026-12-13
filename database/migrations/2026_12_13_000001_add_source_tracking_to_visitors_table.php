<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('visitors', function (Blueprint $table) {
            if (!Schema::hasColumn('visitors', 'traffic_channel')) {
                $table->string('traffic_channel', 32)->nullable()->after('browser')->index();
            }
            if (!Schema::hasColumn('visitors', 'source_platform')) {
                $table->string('source_platform', 64)->nullable()->after('traffic_channel')->index();
            }
            if (!Schema::hasColumn('visitors', 'utm_source')) {
                $table->string('utm_source', 120)->nullable()->after('source_platform');
            }
            if (!Schema::hasColumn('visitors', 'utm_medium')) {
                $table->string('utm_medium', 120)->nullable()->after('utm_source');
            }
            if (!Schema::hasColumn('visitors', 'utm_campaign')) {
                $table->string('utm_campaign', 120)->nullable()->after('utm_medium');
            }
        });
    }

    public function down(): void
    {
        Schema::table('visitors', function (Blueprint $table) {
            foreach (['utm_campaign', 'utm_medium', 'utm_source', 'source_platform', 'traffic_channel'] as $col) {
                if (Schema::hasColumn('visitors', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
