<?php

namespace App\Http\Controllers;

use App\Models\LandingPage;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\Portfolio;
use App\Services\GoogleReviewsService;
use App\Services\SeoService;
use App\Services\SchemaService;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    public function __construct(
        private SeoService           $seo,
        private SchemaService        $schema,
        private GoogleReviewsService $googleReviews
    ) {}

    public function show(string $city): View
    {
        return $this->renderCity($city, 'website');
    }

    public function showSeo(string $city): View
    {
        return $this->renderCity($city, 'seo');
    }

    private function renderCity(string $city, string $serviceType = 'website'): View
    {
        $rawConfig = config("cities.{$city}");
        if (!$rawConfig) abort(404);

        $isSeo = $serviceType === 'seo';
        $cityConfig = $isSeo ? array_merge($rawConfig, [
            'h1'          => $rawConfig['seo_h1'] ?? "Jasa SEO {$rawConfig['name']} Halaman 1 Google, Terukur & Terpercaya",
            'title'       => $rawConfig['seo_title'] ?? "Jasa SEO {$rawConfig['name']} Halaman 1 Google & Terpercaya | HVM Digital",
            'description' => $rawConfig['seo_description'] ?? $rawConfig['description'],
            'keywords'    => $rawConfig['seo_keywords'] ?? $rawConfig['keywords'],
            'slug'        => $rawConfig['seo_slug'] ?? "layanan/jasa-seo/jasa-seo-{$rawConfig['key']}",
        ]) : $rawConfig;

        $landing = LandingPage::where('city_key', $city)->where('is_active', true)->first();

        // FAQ: DB city-specific + city profile fallback FAQs
        $faqs = Faq::active()
            ->where(fn($q) => $q->whereNull('city_key')->orWhere('city_key', $city))
            ->get();

        // Schema FAQs: profile-specific ALWAYS first (matches blade FAQ priority)
        $profileFaqs = $isSeo ? [] : config("city-profiles.{$city}.faqs", []);
        $schemaFaqs  = array_map(fn($pf) => ['question' => $pf['q'], 'answer' => $pf['a']], $profileFaqs);
        if (count($schemaFaqs) < 2) {
            foreach ($faqs->toArray() as $dbFaq) {
                $schemaFaqs[] = $dbFaq;
            }
        }

        // Tampilkan seluruh testimoni general & Google Reviews tanpa filter per kota
        $testimonials = Testimonial::active()->get();
        $googleReviewsSummary = $this->googleReviews->getSummary($testimonials);

        $portfolios = Portfolio::active()
            ->with(['services', 'service'])
            ->forWebsiteLanding()
            ->get();

        // Per-city OG image - prefer DB og_image, then file-based, then default
        $ogImage = null;
        if ($landing && $landing->og_image) {
            $ogImage = get_image_url($landing->og_image);
        } else {
            foreach (["images/cities/{$city}.webp", "images/cities/{$city}.png"] as $tryPath) {
                $fullPath = public_path($tryPath);
                if (file_exists($fullPath) && filesize($fullPath) > 1024) {
                    $ogImage = asset($tryPath);
                    break;
                }
            }
            if (!$ogImage) {
                foreach (['images/og-default.webp', 'images/og-default.png', 'images/logohvm.png'] as $fallback) {
                    if (file_exists(public_path($fallback))) {
                        $ogImage = asset($fallback);
                        break;
                    }
                }
                $ogImage ??= asset('images/logohvm.png');
            }
        }

        // Canonical: always production URL (SITE_URL env > DB setting > APP_URL fallback)
        $canonicalBase = env('SITE_URL') ?: setting('site_url', config('app.url'));
        if (str_contains((string) $canonicalBase, 'localhost') || str_contains((string) $canonicalBase, '127.0.0.1')) {
            $canonicalBase = 'https://hvm-digital.id';
        }
        $canonical = rtrim((string) $canonicalBase, '/') . '/' . ($cityConfig['slug'] ?? '');

        $breadcrumbs = [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Layanan', 'url' => route('services')],
            [
                'name' => $isSeo ? 'Jasa SEO' : 'Jasa Website',
                'url'  => route('services.show', $isSeo ? 'search-engine-optimization-seo' : 'jasa-pembuatan-website-profesional'),
            ],
            [
                'name' => $isSeo ? "Jasa SEO {$cityConfig['name']}" : "Jasa Pembuatan Website {$cityConfig['name']}",
                'url'  => $canonical,
            ],
        ];

        // ── Extra schemas: Product (harga), WebPage (@id), Reviews ──────────
        $extraSchemas = [
            $this->schema->websiteProduct($cityConfig['name'], $serviceType),
            $this->schema->webPage(
                $canonical,
                $cityConfig['title'],
                $cityConfig['description'],
                $breadcrumbs
            ),
        ];

        $seo = $this->seo->forCity($cityConfig, [
            'service_type'  => $serviceType,
            'faqs'          => $schemaFaqs,
            'og_image'      => $ogImage,
            'canonical'     => $canonical,
            'breadcrumbs'   => $breadcrumbs,
            'extra_schemas' => $extraSchemas,
        ]);

        return view('pages.landing.city', compact(
            'seo', 'cityConfig', 'landing', 'faqs', 'testimonials', 'googleReviewsSummary', 'portfolios', 'city', 'serviceType', 'breadcrumbs'
        ));
    }
}
