<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Testimonial;
use App\Services\GoogleReviewsService;
use App\Services\SeoService;
use App\Services\SchemaService;
use App\Services\ServiceCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function __construct(
        private SeoService           $seo,
        private SchemaService        $schema,
        private GoogleReviewsService $googleReviews
    ) {}

    public function index(Request $request): View
    {
        Portfolio::ensureServiceSchema();
        ServiceCatalog::ensureSynced();

        $serviceSlug = $request->query('layanan');
        $activeGroup = $request->query('grup');

        $services        = Service::active()->get();
        $groupedServices = ServiceCatalog::groupServices($services);

        $query = Portfolio::active()->with(['services', 'service']);

        if ($serviceSlug) {
            $selectedService = $services->firstWhere('slug', $serviceSlug)
                ?? Service::where('slug', $serviceSlug)->first();
            if ($selectedService) {
                $query->forService($selectedService);
                $activeGroup = ServiceCatalog::resolveCategoryKey($selectedService->slug);
            }
        } elseif ($activeGroup && isset($groupedServices[$activeGroup])) {
            $groupServiceIds = $groupedServices[$activeGroup]['items']->pluck('id')->all();
            if (!empty($groupServiceIds)) {
                $query->where(function ($q) use ($groupServiceIds) {
                    $q->whereIn('service_id', $groupServiceIds)
                      ->orWhereHas('services', fn($sq) => $sq->whereIn('services.id', $groupServiceIds));
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $portfolios = $query->paginate(12)->withQueryString();

        $seo = $this->seo->forPage('portfolio', [
            'title'       => setting('portfolio_meta_title', 'Portfolio HVM Digital - Karya Nyata Klien Kami'),
            'description' => setting('portfolio_meta_description', 'Lihat portofolio website, digital marketing, AI, dan aplikasi yang telah HVM Digital bangun untuk klien di seluruh Indonesia.'),
            'keywords'    => setting('portfolio_meta_keywords', 'portfolio HVM Digital, contoh website profesional, jasa website Surabaya Jakarta, karya digital agency'),
            'schemas'     => [
                $this->schema->organization(),
                $this->schema->breadcrumb([
                    ['name' => 'Beranda',   'url' => url('/')],
                    ['name' => 'Portfolio', 'url' => route('portfolio')],
                ]),
            ],
        ]);

        return view('pages.portfolio', compact('seo', 'portfolios', 'services', 'groupedServices', 'serviceSlug', 'activeGroup'));
    }

    public function show(Portfolio $portfolio): View
    {
        if (!$portfolio->is_active) {
            abort(404);
        }

        $portfolio->load(['services', 'service']);

        $relatedPortfolios = Portfolio::active()
            ->with(['services', 'service'])
            ->where('id', '!=', $portfolio->id)
            ->take(4)
            ->get();

        $testimonials         = Testimonial::active()->get();
        $googleReviewsSummary = $this->googleReviews->getSummary($testimonials);

        $domainHost = $portfolio->domain_host;
        $pageUrl    = route('portfolio.show', $portfolio);
        $metaTitle  = ($portfolio->client ? "{$portfolio->client} - " : '') . "{$portfolio->title} | Portofolio HVM Digital";
        $metaDesc   = $portfolio->description
            ? \Illuminate\Support\Str::limit(strip_tags($portfolio->description), 155)
            : "Studi kasus dan ringkasan teknis proyek {$portfolio->title}" . ($domainHost ? " ({$domainHost})" : '') . " yang dikembangkan oleh HVM Digital.";

        $rawImg  = $portfolio->featured_image ?: $portfolio->featured_image_thumb;
        $ogImage = $rawImg ? get_image_url($rawImg) : asset('images/portfolio/portoweb1.webp');
        if (!str_starts_with($ogImage, 'http')) {
            $ogImage = url($ogImage);
        }

        $breadcrumbItems = [
            ['name' => 'Beranda',   'url' => url('/')],
            ['name' => 'Portfolio', 'url' => route('portfolio')],
            ['name' => $portfolio->client ?: $portfolio->title, 'url' => $pageUrl],
        ];

        $creativeWorkSchema = [
            '@context'    => 'https://schema.org',
            '@type'       => 'CreativeWork',
            '@id'         => rtrim($pageUrl, '/') . '/#creativework',
            'name'        => $portfolio->title,
            'description' => $metaDesc,
            'url'         => $pageUrl,
            'image'       => $ogImage,
            'creator'     => ['@id' => SchemaService::ORG_ID],
            'publisher'   => ['@id' => SchemaService::ORG_ID],
            'inLanguage'  => 'id-ID',
        ];
        if ($portfolio->url) {
            $creativeWorkSchema['sameAs'] = str_starts_with($portfolio->url, 'http') ? $portfolio->url : ('https://' . $portfolio->url);
        }

        $seo = $this->seo->generate([
            'title'            => $metaTitle,
            'description'      => $metaDesc,
            'canonical'        => $pageUrl,
            'og_image'         => $ogImage,
            'og_image_width'   => 1200,
            'og_image_height'  => 630,
            'include_geo_meta' => true,
            'schemas'          => [
                $this->schema->organization(),
                $this->schema->webPage($pageUrl, $metaTitle, $metaDesc, $breadcrumbItems, optional($portfolio->updated_at)->toIso8601String(), $creativeWorkSchema),
                $creativeWorkSchema,
                $this->schema->breadcrumb($breadcrumbItems),
            ],
        ]);

        return view('pages.portfolio-show', compact(
            'seo',
            'portfolio',
            'relatedPortfolios',
            'testimonials',
            'googleReviewsSummary'
        ));
    }
}
