<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'admin_pin_hash')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('admin_pin_hash', 255)->nullable()->after('password');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'admin_pin_hash')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('admin_pin_hash');
            });
        }
    }
};
