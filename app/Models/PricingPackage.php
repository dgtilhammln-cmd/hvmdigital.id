<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingPackage extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'website'  => 'Pembuatan Website',
        'seo'      => 'SEO (Search Engine Optimization)',
        'ads'      => 'Google Ads',
        'meta-ads' => 'Meta Ads (FB & IG Ads)',
    ];

    protected $fillable = [
        'category',
        'name',
        'price',
        'original_price',
        'discount_badge',
        'price_unit',
        'price_note',
        'description',
        'features',
        'is_popular',
        'button_text',
        'wa_message',
        'theme_style',
        'order',
    ];

    protected $casts = [
        'features'   => 'array',
        'is_popular' => 'boolean',
    ];

    public function scopeCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category ?? 'website'] ?? ucfirst((string) ($this->category ?? 'website'));
    }
}
