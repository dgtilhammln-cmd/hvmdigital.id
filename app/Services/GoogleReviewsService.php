<?php

namespace App\Services;

use App\Models\Testimonial;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GoogleReviewsService
{
    private const DEFAULT_MAPS_URL = 'https://maps.app.goo.gl/Go9K4eZvAqbxz3iS6';
    private const DEFAULT_DATA_ID  = '0x2dd7fb54f8a8d10d:0x8b6bae6f0a6055fa';
    private const DEFAULT_QUERY    = 'HVM Digital Digital Marketing Agency Surabaya';
    private const DEFAULT_LAT      = -7.3251497;
    private const DEFAULT_LNG      = 112.7666982;

    /**
     * Ambil ulasan Google Maps secara live (SerpApi untuk seluruh 39+ ulasan atau Google Places API)
     * dan fallback aman ke seluruh testimoni database jika API Key belum diisi.
     */
    public function getSummary(?Collection $dbTestimonials = null): array
    {
        $mapsUrl   = setting('google_maps_url', self::DEFAULT_MAPS_URL) ?: self::DEFAULT_MAPS_URL;
        $serpKey   = trim((string) (setting('google_serpapi_key') ?: env('SERPAPI_API_KEY', '')));
        $apiKey    = trim((string) (setting('google_places_api_key') ?: env('GOOGLE_PLACES_API_KEY', '')));
        $placeId   = trim((string) (setting('google_place_id') ?: env('GOOGLE_PLACE_ID', '')));

        $liveData = null;

        if ($serpKey !== '' || $apiKey !== '') {
            $ver = Cache::get('google_reviews_cache_ver', 1);
            $cacheKey = 'google_maps_reviews_v' . $ver . '_' . md5($serpKey . '|' . $apiKey . '|' . $placeId . '|' . $mapsUrl);
            $liveData = Cache::remember($cacheKey, now()->addMinutes(15), function () use ($serpKey, $apiKey, $placeId) {
                if ($serpKey !== '') {
                    $serpResult = $this->fetchFromSerpApi($serpKey, $placeId);
                    if ($serpResult && !empty($serpResult['reviews'])) {
                        return $serpResult;
                    }
                }
                if ($apiKey !== '') {
                    return $this->fetchFromGooglePlaces($apiKey, $placeId);
                }
                return null;
            });
        }

        if ($liveData && !empty($liveData['reviews'])) {
            return [
                'is_live'      => true,
                'rating'       => (float) ($liveData['rating'] ?? config('hvm.rating_value', 5.0)),
                'review_count' => (int) ($liveData['review_count'] ?? config('hvm.review_count', 39)),
                'maps_url'     => $liveData['maps_url'] ?: $mapsUrl,
                'reviews'      => collect($liveData['reviews']),
            ];
        }

        $items = ($dbTestimonials ?? Testimonial::active()->get())->map(function ($t) {
            return (object) [
                'name'          => $t->name,
                'company'       => $t->company,
                'city'          => $t->city,
                'rating'        => (int) ($t->rating ?? 5),
                'content'       => $this->cleanText((string) $t->content),
                'photo'         => $t->photo ? get_image_url($t->photo) : null,
                'relative_time' => null,
                'author_meta'   => null,
                'author_url'    => null,
                'owner_reply'   => null,
                'created_at'    => $t->created_at ?? null,
                'source'        => 'db',
            ];
        });

        return [
            'is_live'      => false,
            'rating'       => (float) ($liveData['rating'] ?? config('hvm.rating_value', 5.0)),
            'review_count' => (int) ($liveData['review_count'] ?? config('hvm.review_count', 39)),
            'maps_url'     => $mapsUrl,
            'reviews'      => $items,
        ];
    }

    /**
     * SerpApi Google Maps Reviews Engine - mengambil seluruh ulasan beserta profil pengulas.
     */
    private function fetchFromSerpApi(string $serpKey, string $placeId): ?array
    {
        try {
            $allReviews = [];
            $nextToken  = null;
            $rating     = null;
            $totalCount = null;

            for ($page = 0; $page < 5; $page++) {
                $params = [
                    'engine'  => 'google_maps_reviews',
                    'hl'      => 'id',
                    'api_key' => $serpKey,
                ];
                if ($placeId !== '') {
                    $params['place_id'] = $placeId;
                } else {
                    $params['data_id'] = self::DEFAULT_DATA_ID;
                }
                if ($nextToken) {
                    $params['next_page_token'] = $nextToken;
                }

                $response = Http::timeout(10)->get('https://serpapi.com/search.json', $params);
                if (!$response->successful()) {
                    break;
                }

                $json = $response->json();
                $rating     = $rating ?? ($json['place_info']['rating'] ?? null);
                $totalCount = $totalCount ?? ($json['place_info']['reviews'] ?? null);

                foreach (($json['reviews'] ?? []) as $r) {
                    $user = $r['user'] ?? [];
                    $snippet = $r['snippet'] ?? ($r['extracted_snippet']['original'] ?? '');
                    if (trim((string) $snippet) === '') {
                        continue;
                    }
                    $metaParts = [];
                    if (!empty($user['reviews'])) {
                        $metaParts[] = $user['reviews'] . ' ulasan';
                    }
                    if (!empty($user['photos'])) {
                        $metaParts[] = $user['photos'] . ' foto';
                    }

                    $allReviews[] = (object) [
                        'name'          => $user['name'] ?? 'Klien Google',
                        'company'       => $r['date'] ?? 'Ulasan Google Maps',
                        'city'          => null,
                        'rating'        => (int) ($r['rating'] ?? 5),
                        'content'       => $this->cleanText((string) $snippet),
                        'photo'         => $user['thumbnail'] ?? null,
                        'relative_time' => $r['date'] ?? null,
                        'author_meta'   => count($metaParts) ? implode(' · ', $metaParts) : null,
                        'author_url'    => $user['link'] ?? null,
                        'owner_reply'   => $this->cleanText((string) ($r['response']['snippet'] ?? '')),
                        'created_at'    => null,
                        'source'        => 'google',
                    ];
                }

                $nextToken = $json['serpapi_pagination']['next_page_token'] ?? null;
                if (!$nextToken) {
                    break;
                }
            }

            if (!empty($allReviews)) {
                return [
                    'rating'       => $rating,
                    'review_count' => $totalCount ?? count($allReviews),
                    'maps_url'     => self::DEFAULT_MAPS_URL,
                    'reviews'      => $allReviews,
                ];
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return null;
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
                        'author_meta'   => null,
                        'author_url'    => $r['authorAttribution']['uri'] ?? null,
                        'owner_reply'   => null,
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
                        'author_meta'   => null,
                        'author_url'    => $r['author_url'] ?? null,
                        'owner_reply'   => null,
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
