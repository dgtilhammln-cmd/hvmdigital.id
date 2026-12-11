<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('articles')) {
            Schema::table('articles', function (Blueprint $table) {
                if (!Schema::hasColumn('articles', 'key_takeaways')) {
                    $table->json('key_takeaways')->nullable()->after('faqs');
                }
                if (!Schema::hasColumn('articles', 'entity_about')) {
                    $table->json('entity_about')->nullable()->after('key_takeaways');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('articles')) {
            Schema::table('articles', function (Blueprint $table) {
                if (Schema::hasColumn('articles', 'entity_about')) {
                    $table->dropColumn('entity_about');
                }
                if (Schema::hasColumn('articles', 'key_takeaways')) {
                    $table->dropColumn('key_takeaways');
                }
            });
        }
    }
};
