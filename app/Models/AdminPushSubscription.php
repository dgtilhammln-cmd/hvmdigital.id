<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class AdminPushSubscription extends Model
{
    protected $table = 'admin_push_subscriptions';

    protected $fillable = [
        'user_id',
        'endpoint',
        'endpoint_hash',
        'public_key',
        'auth_token',
        'content_encoding',
        'user_agent',
        'last_used_at',
    ];

    protected $casts = [
        'last_used_at' => 'datetime',
    ];

    public static function ensureSchema(): void
    {
        $cacheKey = 'hvm_admin_push_schema_v1';
        if (Cache::has($cacheKey)) {
            return;
        }

        try {
            if (!Schema::hasTable('admin_push_subscriptions')) {
                Schema::create('admin_push_subscriptions', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('user_id')->nullable()->index();
                    $table->string('endpoint', 1000);
                    $table->string('endpoint_hash', 64)->unique();
                    $table->string('public_key', 255);
                    $table->string('auth_token', 255);
                    $table->string('content_encoding', 32)->default('aes128gcm');
                    $table->string('user_agent', 255)->nullable();
                    $table->timestamp('last_used_at')->nullable();
                    $table->timestamps();
                });
            }
            Cache::put($cacheKey, true, now()->addHours(12));
        } catch (\Throwable) {
            // Abaikan bila koneksi DB belum siap saat bootstrap
        }
    }
}
