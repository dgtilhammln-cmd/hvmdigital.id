<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Testimonial;
use App\Services\GoogleReviewsService;
use App\Services\SeoService;
use App\Services\SchemaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    // Cities grouped by region for filter
    const REGIONS = [
        'barat'  => ['Jakarta','Surabaya','Bandung','Semarang','Yogyakarta','Solo','Bekasi','Bogor',
                     'Depok','Tangerang','Cirebon','Medan','Palembang','Pekanbaru','Batam','Padang',
                     'Denpasar','Malang','Sidoarjo','Gresik','Lamongan','Kediri','Madiun','Jember',
                     'Banyuwangi','Ngawi','Purwokerto'],
        'tengah' => ['Samarinda','Balikpapan','Pontianak','Banjarmasin','Makassar','Manado'],
        'timur'  => ['Mataram','Kupang','Jayapura','Ambon','Ternate'],
    ];

    public function __construct(
        private SeoService           $seo,
        private SchemaService        $schema,
        private GoogleReviewsService $googleReviews
    ) {}

    public function index(Request $request): View
    {
        Portfolio::ensureServiceSchema();

        $category    = $request->query('kategori');
        $region      = $request->query('wilayah');   // barat | tengah | timur
        $serviceSlug = $request->query('layanan');

        $query = Portfolio::active()->with(['services', 'service']);

        if ($serviceSlug) {
            $selectedService = Service::where('slug', $serviceSlug)->first();
            if ($selectedService) {
                $query->forService($selectedService);
            }
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($region && isset(self::REGIONS[$region])) {
            $query->whereIn('city', self::REGIONS[$region]);
        }

        $portfolios = $query->paginate(12)->withQueryString();
        $categories = \DB::table('portfolios')->where('is_active', true)->whereNotNull('category')
                        ->groupBy('category')->pluck('category')->filter()->values();
        $cities     = \DB::table('portfolios')->where('is_active', true)->whereNotNull('city')
                        ->groupBy('city')->pluck('city')->filter()->values();
        $services   = Service::active()->get();

        $seo = $this->seo->forPage('portfolio', [
            'title'       => setting('portfolio_meta_title', 'Portfolio HVM Digital - Karya Nyata Klien Kami'),
            'description' => setting('portfolio_meta_description', 'Lihat portofolio website, digital marketing, AI, dan aplikasi yang telah HVM Digital bangun untuk klien di seluruh Indonesia.'),
            'keywords'    => setting('portfolio_meta_keywords', 'portfolio HVM Digital, contoh website profesional, jasa website Surabaya Jakarta, karya digital agency'),
            'schemas'     => [
                $this->schema->organization(),
                $this->schema->breadcrumb([
                    ['name' => 'Home',       'url' => url('/')],
                    ['name' => 'Portfolio',  'url' => route('portfolio')],
                ]),
            ],
        ]);

        return view('pages.portfolio', compact('seo', 'portfolios', 'categories', 'cities', 'category', 'region', 'services', 'serviceSlug'));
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
                $this->schema->website(),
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
