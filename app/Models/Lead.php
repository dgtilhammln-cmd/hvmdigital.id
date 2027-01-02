<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'phone', 'company', 'needs', 'source_url',
        'traffic_channel', 'source_platform', 'first_landing_url',
        'utm_source', 'utm_medium', 'utm_campaign', 'referrer_url',
        'first_visit_at', 'device_type', 'cookie_consent',
        'status', 'notes',
        'assigned_to',
        'followup_at', 'last_contacted_at',
    ];

    protected $casts = [
        'followup_at'       => 'datetime',
        'last_contacted_at' => 'datetime',
        'first_visit_at'    => 'datetime',
    ];

    /**
     * Pastikan kolom atribusi sumber prospek tersedia otomatis setelah deploy.
     */
    public static function ensureAttributionSchema(): void
    {
        $cacheKey = 'hvm_lead_attribution_schema_v1';
        if (Cache::has($cacheKey)) {
            return;
        }

        try {
            if (!Schema::hasTable('leads')) {
                return;
            }

            $missing = !Schema::hasColumn('leads', 'traffic_channel')
                || !Schema::hasColumn('leads', 'source_platform')
                || !Schema::hasColumn('leads', 'first_landing_url')
                || !Schema::hasColumn('leads', 'cookie_consent');

            if ($missing) {
                Schema::table('leads', function (Blueprint $table) {
                    if (!Schema::hasColumn('leads', 'traffic_channel')) {
                        $table->string('traffic_channel', 32)->nullable()->index();
                    }
                    if (!Schema::hasColumn('leads', 'source_platform')) {
                        $table->string('source_platform', 64)->nullable()->index();
                    }
                    if (!Schema::hasColumn('leads', 'first_landing_url')) {
                        $table->string('first_landing_url', 1000)->nullable();
                    }
                    if (!Schema::hasColumn('leads', 'utm_source')) {
                        $table->string('utm_source', 120)->nullable();
                    }
                    if (!Schema::hasColumn('leads', 'utm_medium')) {
                        $table->string('utm_medium', 120)->nullable();
                    }
                    if (!Schema::hasColumn('leads', 'utm_campaign')) {
                        $table->string('utm_campaign', 120)->nullable();
                    }
                    if (!Schema::hasColumn('leads', 'referrer_url')) {
                        $table->string('referrer_url', 1000)->nullable();
                    }
                    if (!Schema::hasColumn('leads', 'first_visit_at')) {
                        $table->timestamp('first_visit_at')->nullable();
                    }
                    if (!Schema::hasColumn('leads', 'device_type')) {
                        $table->string('device_type', 20)->nullable();
                    }
                    if (!Schema::hasColumn('leads', 'cookie_consent')) {
                        $table->string('cookie_consent', 32)->nullable();
                    }
                });
            }

            Cache::put($cacheKey, true, now()->addHours(12));
        } catch (\Throwable) {
            // Abaikan error sementara saat koneksi database belum siap
        }
    }

    // Status labels & colors
    public static array $statusLabels = [
        'new'       => 'Baru',
        'contacted' => 'Dicontact',
        'proposal'  => 'Proposal',
        'closing'   => 'Closing',
        'won'       => 'Won ✅',
        'lost'      => 'Lost ❌',
    ];

    public static array $statusColors = [
        'new'       => '#6366f1',
        'contacted' => '#f59e0b',
        'proposal'  => '#3b82f6',
        'closing'   => '#8b5cf6',
        'won'       => '#10b981',
        'lost'      => '#ef4444',
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::$statusLabels[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::$statusColors[$this->status] ?? '#6b7280';
    }

    public function getIsFollowupOverdueAttribute(): bool
    {
        return $this->followup_at && $this->followup_at->isPast()
            && !in_array($this->status, ['won', 'lost']);
    }

    // Relations
    public function assignedAgent()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function tags()
    {
        return $this->belongsToMany(LeadTag::class, 'lead_tag');
    }

    // Scopes
    public function scopeNeedsFollowup($query)
    {
        return $query->whereNotNull('followup_at')
            ->where('followup_at', '<=', now())
            ->whereNotIn('status', ['won', 'lost']);
    }

    protected static function booted(): void
    {
        static::created(function (Lead $lead) {
            $detail = trim(($lead->name ?: 'Calon klien') . ($lead->company ? ' (' . $lead->company . ')' : ''));
            $needs = $lead->needs ? ' - ' . \Illuminate\Support\Str::limit($lead->needs, 80) : '';
            \App\Services\AdminWebPushService::broadcast([
                'title' => 'Lead Baru Masuk',
                'body' => $detail . $needs,
                'url' => url('/admin/leads'),
                'tag' => 'hvm-lead-' . $lead->id,
            ]);
        });
    }
}
