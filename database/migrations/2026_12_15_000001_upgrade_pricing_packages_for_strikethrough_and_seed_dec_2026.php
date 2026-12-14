<?php

use Database\Seeders\PricingPackagesSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom harga coret, badge diskon, periode, dan catatan bulanan + sinkronisasi paket Website Des 2026.
     */
    public function up(): void
    {
        if (!Schema::hasTable('pricing_packages')) {
            return;
        }

        Schema::table('pricing_packages', function (Blueprint $table) {
            if (!Schema::hasColumn('pricing_packages', 'original_price')) {
                $table->string('original_price')->nullable()->after('price');
            }
            if (!Schema::hasColumn('pricing_packages', 'discount_badge')) {
                $table->string('discount_badge', 50)->nullable()->after('original_price');
            }
            if (!Schema::hasColumn('pricing_packages', 'price_unit')) {
                $table->string('price_unit', 50)->nullable()->after('discount_badge');
            }
            if (!Schema::hasColumn('pricing_packages', 'price_note')) {
                $table->string('price_note', 120)->nullable()->after('price_unit');
            }
        });

        $now = now();
        $packages = PricingPackagesSeeder::websitePackages();

        foreach ($packages as $item) {
            $payload = [
                'category'       => 'website',
                'name'           => $item['name'],
                'price'          => $item['price'],
                'original_price' => $item['original_price'] ?? null,
                'discount_badge' => $item['discount_badge'] ?? null,
                'price_unit'     => $item['price_unit'] ?? null,
                'price_note'     => $item['price_note'] ?? null,
                'description'    => $item['description'],
                'features'       => json_encode($item['features'], JSON_UNESCAPED_UNICODE),
                'is_popular'     => (bool) $item['is_popular'],
                'button_text'    => $item['button_text'],
                'wa_message'     => $item['wa_message'],
                'theme_style'    => $item['theme_style'],
                'order'          => (int) $item['order'],
                'updated_at'     => $now,
            ];

            $existing = DB::table('pricing_packages')
                ->where('category', 'website')
                ->where(function ($q) use ($item) {
                    $q->where('theme_style', $item['theme_style'])
                      ->orWhere('name', $item['name']);
                })
                ->orderBy('id')
                ->first();

            if ($existing) {
                DB::table('pricing_packages')
                    ->where('id', $existing->id)
                    ->update($payload);
            } else {
                DB::table('pricing_packages')->insert(array_merge($payload, [
                    'created_at' => $now,
                ]));
            }
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('pricing_packages')) {
            return;
        }

        Schema::table('pricing_packages', function (Blueprint $table) {
            foreach (['price_note', 'price_unit', 'discount_badge', 'original_price'] as $col) {
                if (Schema::hasColumn('pricing_packages', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
