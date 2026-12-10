<?php

namespace App\Services;

use App\Models\Testimonial;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GoogleReviewsService
{
    private const DEFAULT_MAPS_URL = 'https://maps.app.goo.gl/Go9K4eZvAqbxz3iS6';
    private const DEFAULT_QUERY = 'HVM Digital Digital Marketing Agency Surabaya';
    private const DEFAULT_LAT = -7.3251497;
    private const DEFAULT_LNG = 112.7666982;

    /**
     * Ambil ulasan Google Maps secara live (dengan cache singkat 15 menit)
     * dan fallback aman ke tabel testimoni database jika API Key belum diisi.
     */
    public function getSummary(?Collection $dbTestimonials = null): array
    {
        $mapsUrl = setting('google_maps_url', self::DEFAULT_MAPS_URL) ?: self::DEFAULT_MAPS_URL;
        $apiKey  = trim((string) (setting('google_places_api_key') ?: env('GOOGLE_PLACES_API_KEY', '')));
        $placeId = trim((string) (setting('google_place_id') ?: env('GOOGLE_PLACE_ID', '')));

        $liveData = null;

        if ($apiKey !== '') {
            $ver = Cache::get('google_reviews_cache_ver', 1);
            $cacheKey = 'google_maps_reviews_v' . $ver . '_' . md5($apiKey . '|' . $placeId . '|' . $mapsUrl);
            $liveData = Cache::remember($cacheKey, now()->addMinutes(15), function () use ($apiKey, $placeId) {
                return $this->fetchFromGooglePlaces($apiKey, $placeId);
            });
        }

        if ($liveData && !empty($liveData['reviews'])) {
            return [
                'is_live'      => true,
                'rating'       => (float) ($liveData['rating'] ?? config('hvm.rating_value', 4.9)),
                'review_count' => (int) ($liveData['review_count'] ?? config('hvm.review_count', 127)),
                'maps_url'     => $liveData['maps_url'] ?: $mapsUrl,
                'reviews'      => collect($liveData['reviews']),
            ];
        }

        $items = ($dbTestimonials ?? Testimonial::active()->take(6)->get())->map(function ($t) {
            return (object) [
                'name'          => $t->name,
                'company'       => $t->company,
                'city'          => $t->city,
                'rating'        => (int) ($t->rating ?? 5),
                'content'       => $this->cleanText((string) $t->content),
                'photo'         => $t->photo ? get_image_url($t->photo) : null,
                'relative_time' => null,
                'author_url'    => null,
                'source'        => 'db',
            ];
        });

        return [
            'is_live'      => false,
            'rating'       => (float) ($liveData['rating'] ?? config('hvm.rating_value', 4.9)),
            'review_count' => (int) ($liveData['review_count'] ?? config('hvm.review_count', 127)),
            'maps_url'     => $mapsUrl,
            'reviews'      => $items,
        ];
    }

    private function fetchFromGooglePlaces(string $apiKey, string $placeId): ?array
    {
        try {
            if ($placeId === '') {
                $placeId = $this->resolvePlaceId($apiKey) ?? '';
            }

            if ($placeId === '') {
                return null;
            }

            // 1. Places API (New v1)
            $response = Http::timeout(8)
                ->withHeaders([
                    'X-Goog-Api-Key'   => $apiKey,
                    'X-Goog-FieldMask' => 'displayName,rating,userRatingCount,googleMapsUri,reviews',
                ])
                ->get("https://places.googleapis.com/v1/places/{$placeId}", [
                    'languageCode' => 'id',
                ]);

            if ($response->successful()) {
                $json = $response->json();
                $reviews = collect($json['reviews'] ?? [])->map(function ($r) {
                    $text = $r['text']['text'] ?? $r['originalText']['text'] ?? '';
                    return (object) [
                        'name'          => $r['authorAttribution']['displayName'] ?? 'Klien Google',
                        'company'       => $r['relativePublishTimeDescription'] ?? 'Ulasan Google Maps',
                        'city'          => null,
                        'rating'        => (int) ($r['rating'] ?? 5),
                        'content'       => $this->cleanText($text),
                        'photo'         => $r['authorAttribution']['photoUri'] ?? null,
                        'relative_time' => $r['relativePublishTimeDescription'] ?? null,
                        'author_url'    => $r['authorAttribution']['uri'] ?? null,
                        'created_at'    => null,
                        'source'        => 'google',
                    ];
                })->filter(fn($r) => $r->content !== '')->values()->all();

                return [
                    'rating'       => $json['rating'] ?? null,
                    'review_count' => $json['userRatingCount'] ?? null,
                    'maps_url'     => $json['googleMapsUri'] ?? null,
                    'reviews'      => $reviews,
                ];
            }

            // 2. Fallback Legacy Place Details API
            $legacy = Http::timeout(8)->get('https://maps.googleapis.com/maps/api/place/details/json', [
                'place_id' => $placeId,
                'fields'   => 'name,rating,user_ratings_total,url,reviews',
                'language' => 'id',
                'key'      => $apiKey,
            ]);

            if ($legacy->successful() && ($legacy->json('status') === 'OK')) {
                $result = $legacy->json('result', []);
                $reviews = collect($result['reviews'] ?? [])->map(function ($r) {
                    return (object) [
                        'name'          => $r['author_name'] ?? 'Klien Google',
                        'company'       => $r['relative_time_description'] ?? 'Ulasan Google Maps',
                        'city'          => null,
                        'rating'        => (int) ($r['rating'] ?? 5),
                        'content'       => $this->cleanText($r['text'] ?? ''),
                        'photo'         => $r['profile_photo_url'] ?? null,
                        'relative_time' => $r['relative_time_description'] ?? null,
                        'author_url'    => $r['author_url'] ?? null,
                        'created_at'    => null,
                        'source'        => 'google',
                    ];
                })->filter(fn($r) => $r->content !== '')->values()->all();

                return [
                    'rating'       => $result['rating'] ?? null,
                    'review_count' => $result['user_ratings_total'] ?? null,
                    'maps_url'     => $result['url'] ?? null,
                    'reviews'      => $reviews,
                ];
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return null;
    }

    private function resolvePlaceId(string $apiKey): ?string
    {
        return Cache::remember('google_place_id_resolved_' . md5($apiKey), now()->addDays(7), function () use ($apiKey) {
            try {
                $res = Http::timeout(8)
                    ->withHeaders([
                        'X-Goog-Api-Key'   => $apiKey,
                        'X-Goog-FieldMask' => 'places.id,places.displayName',
                    ])
                    ->post('https://places.googleapis.com/v1/places:searchText', [
                        'textQuery'    => self::DEFAULT_QUERY,
                        'locationBias' => [
                            'circle' => [
                                'center' => [
                                    'latitude'  => self::DEFAULT_LAT,
                                    'longitude' => self::DEFAULT_LNG,
                                ],
                                'radius' => 1000.0,
                            ],
                        ],
                    ]);

                if ($res->successful() && !empty($res->json('places.0.id'))) {
                    return $res->json('places.0.id');
                }
            } catch (\Throwable $e) {
                report($e);
            }
            return null;
        });
    }

    private function cleanText(string $text): string
    {
        return str_replace([' — ', '—', '&mdash;'], [' - ', '-', '-'], $text);
    }
}
