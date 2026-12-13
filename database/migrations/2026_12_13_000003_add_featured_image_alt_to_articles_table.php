<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('articles') && !Schema::hasColumn('articles', 'featured_image_alt')) {
            Schema::table('articles', function (Blueprint $table) {
                $table->string('featured_image_alt', 255)->nullable()->after('featured_image_thumb');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('articles') && Schema::hasColumn('articles', 'featured_image_alt')) {
            Schema::table('articles', function (Blueprint $table) {
                $table->dropColumn('featured_image_alt');
            });
        }
    }
};
