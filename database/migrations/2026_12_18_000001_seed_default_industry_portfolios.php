<?php

use Database\Seeders\PortfolioSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new PortfolioSeeder())->run();
    }

    public function down(): void
    {
        $slugs = [
            'website-distributor-genset-jakarta',
            'website-kontraktor-plts-solar-panel-surabaya',
            'website-kontraktor-aspal-sidoarjo',
            'website-lawfirm-jakarta',
            'website-turbine-ventilator-jakarta',
            'website-coach-sepak-bola',
            'website-distributor-cat-surabaya',
            'website-importir-piring-keramik-semarang',
        ];

        $ids = \DB::table('portfolios')->whereIn('slug', $slugs)->pluck('id');
        if ($ids->isNotEmpty()) {
            if (\Illuminate\Support\Facades\Schema::hasTable('portfolio_service')) {
                \DB::table('portfolio_service')->whereIn('portfolio_id', $ids)->delete();
            }
            \DB::table('portfolios')->whereIn('id', $ids)->delete();
        }
    }
};
