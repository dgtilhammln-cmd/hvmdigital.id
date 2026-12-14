<?php

use Database\Seeders\PricingPackagesSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pricing_packages')) {
            return;
        }

        if (!Schema::hasColumn('pricing_packages', 'category')) {
            Schema::table('pricing_packages', function (Blueprint $table) {
                $table->string('category', 50)->default('website')->after('id')->index();
            });
        }

        // Pastikan baris lama yang kosong terisi 'website'
        DB::table('pricing_packages')
            ->whereNull('category')
            ->orWhere('category', '')
            ->update(['category' => 'website']);

        // Seed kategori default secara idempoten bila belum ada datanya
        $seedByCategory = [
            'website' => PricingPackagesSeeder::websitePackages(),
            'seo'     => PricingPackagesSeeder::seoPackages(),
            'ads'     => PricingPackagesSeeder::adsPackages(),
        ];

        foreach ($seedByCategory as $cat => $items) {
            $exists = DB::table('pricing_packages')->where('category', $cat)->exists();
            if (!$exists) {
                $now = now();
                foreach ($items as $item) {
                    DB::table('pricing_packages')->insert([
                        'category'    => $cat,
                        'name'        => $item['name'],
                        'price'       => $item['price'],
                        'description' => $item['description'],
                        'features'    => json_encode($item['features'], JSON_UNESCAPED_UNICODE),
                        'is_popular'  => (bool) $item['is_popular'],
                        'button_text' => $item['button_text'],
                        'wa_message'  => $item['wa_message'],
                        'theme_style' => $item['theme_style'],
                        'order'       => (int) $item['order'],
                        'created_at'  => $now,
                        'updated_at'  => $now,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pricing_packages') && Schema::hasColumn('pricing_packages', 'category')) {
            Schema::table('pricing_packages', function (Blueprint $table) {
                $table->dropIndex(['category']);
                $table->dropColumn('category');
            });
        }
    }
};
