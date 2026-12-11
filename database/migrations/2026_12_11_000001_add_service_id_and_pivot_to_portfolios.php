<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('portfolios', 'service_id')) {
            Schema::table('portfolios', function (Blueprint $table) {
                $table->unsignedBigInteger('service_id')->nullable()->after('category')->index();
            });
        }

        if (!Schema::hasTable('portfolio_service')) {
            Schema::create('portfolio_service', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('portfolio_id')->index();
                $table->unsignedBigInteger('service_id')->index();
                $table->timestamps();

                $table->unique(['portfolio_id', 'service_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_service');

        if (Schema::hasColumn('portfolios', 'service_id')) {
            Schema::table('portfolios', function (Blueprint $table) {
                $table->dropColumn('service_id');
            });
        }
    }
};
