<?php

use App\Models\PricingPackage;
use Database\Seeders\PricingPackagesSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        foreach (PricingPackagesSeeder::metaAdsPackages() as $pkg) {
            PricingPackage::updateOrCreate(
                ['category' => $pkg['category'], 'name' => $pkg['name']],
                $pkg
            );
        }
    }

    public function down(): void
    {
        PricingPackage::where('category', 'meta-ads')->delete();
    }
};
