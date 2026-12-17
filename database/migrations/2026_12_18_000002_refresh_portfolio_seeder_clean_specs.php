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
        // Biarkan data portofolio yang sudah diperbarui tetap aman saat rollback
    }
};
