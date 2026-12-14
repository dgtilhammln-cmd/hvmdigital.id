<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Portfolio extends Model
{
    use HasSlug;

    public const WEBSITE_SLUGS = [
        'jasa-website',
        'pembuatan-website',
        'jasa-pembuatan-website',
        'jasa-pembuatan-website-profesional',
    ];

    protected $fillable = [
        'title', 'slug', 'client', 'category', 'service_id', 'description',
        'tech_specs', 'featured_image', 'featured_image_thumb', 'gallery',
        'url', 'city', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'gallery'    => 'array',
        'tech_specs' => 'array',
        'is_active'  => 'boolean',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(function ($model) {
                if (!empty($model->slug)) {
                    return $model->slug;
                }
                return self::domainSlug($model->url, (string) $model->title);
            })
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function resolveRouteBinding($value, $field = null)
    {
        self::ensureServiceSchema();

        $found = parent::resolveRouteBinding($value, $field);
        if ($found) {
            return $found;
        }

        // Fallback: dukung lookup berbasis domain URL (mis. alfamultiteknindo-co-id) sebelum slug lama diperbarui
        return self::all()->first(function ($item) use ($value) {
            return self::domainSlug($item->url, (string) $item->title) === $value;
        });
    }

    /**
     * Hasilkan slug bersih berbasis domain URL (mis. alfamultiteknindo.co.id -> alfamultiteknindo-co-id).
     */
    public static function domainSlug(?string $url, string $fallbackTitle = ''): string
    {
        if (!empty($url)) {
            $normalized = str_starts_with($url, 'http') ? $url : ('https://' . ltrim($url, '/'));
            $host = parse_url($normalized, PHP_URL_HOST);
            if ($host) {
                $host = preg_replace('/^www\./i', '', strtolower($host));
                $slug = Str::slug(str_replace(['.', '_'], '-', $host));
                if ($slug !== '') {
                    return $slug;
                }
            }
        }

        return Str::slug($fallbackTitle) ?: 'proyek-hvm-digital';
    }

    public function getDomainHostAttribute(): ?string
    {
        if (empty($this->url)) {
            return null;
        }
        $normalized = str_starts_with($this->url, 'http') ? $this->url : ('https://' . ltrim($this->url, '/'));
        $host = parse_url($normalized, PHP_URL_HOST);
        return $host ? preg_replace('/^www\./i', '', strtolower($host)) : null;
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'portfolio_service')->withTimestamps();
    }

    /**
     * Pastikan kolom service_id, tech_specs & tabel pivot portfolio_service tersedia otomatis setelah deploy.
     */
    public static function ensureServiceSchema(): void
    {
        $cacheKey = 'hvm_portfolio_service_schema_v2';
        if (Cache::has($cacheKey)) {
            return;
        }

        try {
            if (!Schema::hasTable('portfolios')) {
                return;
            }

            if (!Schema::hasColumn('portfolios', 'service_id') || !Schema::hasColumn('portfolios', 'tech_specs')) {
                Schema::table('portfolios', function (Blueprint $table) {
                    if (!Schema::hasColumn('portfolios', 'service_id')) {
                        $table->unsignedBigInteger('service_id')->nullable()->after('category')->index();
                    }
                    if (!Schema::hasColumn('portfolios', 'tech_specs')) {
                        $table->json('tech_specs')->nullable()->after('description');
                    }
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

            Cache::put($cacheKey, true, now()->addHours(12));
        } catch (\Throwable $e) {
            // Abaikan error sementara saat koneksi database belum siap
        }
    }

    /**
     * ID layanan yang terpasang di portofolio (kombinasi pivot + kolom service_id utama).
     */
    public function getLinkedServiceIds(): array
    {
        $ids = $this->relationLoaded('services')
            ? $this->services->pluck('id')->all()
            : $this->services()->pluck('services.id')->all();

        if ($this->service_id && !in_array($this->service_id, $ids, true)) {
            $ids[] = (int) $this->service_id;
        }

        return array_values(array_unique(array_map('intval', $ids)));
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * Filter portofolio khusus layanan Website (untuk halaman layanan Website & seluruh landing kota).
     * Portofolio lama yang belum memiliki tag layanan tetap ditampilkan agar showcase eksisting aman.
     */
    public function scopeForWebsiteLanding($query)
    {
        self::ensureServiceSchema();

        return $query->where(function ($q) {
            $q->whereHas('services', fn($sq) => $sq->whereIn('services.slug', self::WEBSITE_SLUGS))
              ->orWhereHas('service', fn($sq) => $sq->whereIn('services.slug', self::WEBSITE_SLUGS))
              ->orWhere(function ($legacy) {
                  $legacy->whereNull('service_id')->whereDoesntHave('services');
              });
        });
    }

    /**
     * Filter portofolio berdasarkan layanan tertentu.
     */
    public function scopeForService($query, Service $service)
    {
        self::ensureServiceSchema();

        if (in_array($service->slug, self::WEBSITE_SLUGS, true)) {
            return $query->forWebsiteLanding();
        }

        return $query->where(function ($q) use ($service) {
            $q->where('service_id', $service->id)
              ->orWhereHas('services', fn($sq) => $sq->where('services.id', $service->id));
        });
    }
}
