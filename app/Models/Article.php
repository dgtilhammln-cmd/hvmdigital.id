<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Article extends Model
{
    use HasSlug;

    protected $fillable = [
        'title', 'slug', 'excerpt', 'content', 'featured_image', 'featured_image_thumb', 'featured_image_alt',
        'category', 'article_category_id', 'tags', 'status', 'published_at', 'views',
        'meta_title', 'meta_description', 'meta_keywords', 'og_image', 'author_name',
        'faqs', 'key_takeaways', 'entity_about',
    ];

    public function articleCategory(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\ArticleCategory::class, 'article_category_id');
    }

    protected $casts = [
        'tags'          => 'array',
        'faqs'          => 'array',
        'key_takeaways' => 'array',
        'entity_about'  => 'array',
        'published_at'  => 'datetime',
    ];

    /**
     * Pastikan kolom key_takeaways, entity_about, dan featured_image_alt tersedia otomatis setelah deploy.
     */
    public static function ensureAeoGeoSchema(): void
    {
        $cacheKey = 'hvm_article_aeo_geo_schema_v2';
        if (Cache::has($cacheKey)) {
            return;
        }

        try {
            if (!Schema::hasTable('articles')) {
                return;
            }

            if (
                !Schema::hasColumn('articles', 'key_takeaways') ||
                !Schema::hasColumn('articles', 'entity_about') ||
                !Schema::hasColumn('articles', 'featured_image_alt')
            ) {
                Schema::table('articles', function (Blueprint $table) {
                    if (!Schema::hasColumn('articles', 'key_takeaways')) {
                        $table->json('key_takeaways')->nullable();
                    }
                    if (!Schema::hasColumn('articles', 'entity_about')) {
                        $table->json('entity_about')->nullable();
                    }
                    if (!Schema::hasColumn('articles', 'featured_image_alt')) {
                        $table->string('featured_image_alt', 255)->nullable();
                    }
                });
            }

            Cache::put($cacheKey, true, now()->addHours(12));
        } catch (\Throwable $e) {
            // Abaikan error sementara saat koneksi database belum siap
        }
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(function ($model) {
                return $model->slug ?: $model->title;
            })
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    public function scopeLatest(Builder $query): Builder
    {
        return $query->orderBy('published_at', 'desc');
    }

    public function getMetaTitleAttribute($value): string
    {
        return $value ?: $this->title;
    }

    public function getMetaDescriptionAttribute($value): string
    {
        return $value ?: ($this->excerpt ?: '');
    }

    public function incrementViews(): void
    {
        // Never mutate updated_at (dateModified) when recording page views
        static::withoutTimestamps(fn () => $this->increment('views'));
    }

    protected static function booted(): void
    {
        static::created(function (Article $article) {
            if ($article->status === 'published') {
                \App\Services\AdminWebPushService::broadcast([
                    'title' => 'Artikel Baru Terpublish',
                    'body' => $article->title,
                    'url' => url('/admin/articles/' . $article->slug . '/edit'),
                    'tag' => 'hvm-article-' . $article->id,
                ]);
            }
        });

        static::updated(function (Article $article) {
            if ($article->wasChanged('status') && $article->status === 'published') {
                \App\Services\AdminWebPushService::broadcast([
                    'title' => 'Artikel Terpublish dari Draft',
                    'body' => $article->title,
                    'url' => url('/admin/articles/' . $article->slug . '/edit'),
                    'tag' => 'hvm-article-' . $article->id,
                ]);
            }
        });
    }
}
