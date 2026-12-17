<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Portfolio;
use App\Models\Article;
use App\Services\GoogleReviewsService;
use App\Services\SeoService;
use App\Services\SchemaService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private SeoService           $seo,
        private SchemaService        $schema,
        private GoogleReviewsService $googleReviews
    ) {}

    public function index(): View
    {
        $hero_slides          = \App\Models\HeroSlide::where('is_active', true)->orderBy('order')->get();
        $services             = Service::active()->take(6)->get();
        $testimonials         = Testimonial::active()->get();
        $googleReviewsSummary = $this->googleReviews->getSummary($testimonials);
        $portfolios           = Portfolio::active()->with(['services', 'service'])->take(8)->get();
        $articles             = Article::published()->latest()->take(3)->get();

        $schemaReviews = $googleReviewsSummary['is_live'] ? $googleReviewsSummary['reviews'] : $testimonials;

        $seo = $this->seo->forPage('home', [
            'title'       => setting('home_meta_title', 'Jasa Digital Marketing & Website Surabaya Terpercaya | HVM Digital'),
            'description' => setting('home_meta_description', 'HVM Digital adalah agensi One-Stop Solution Digital Marketing & IT Solution di Surabaya. Website, SEO, Iklan Digital, dan Aplikasi Custom untuk bisnis Anda.'),
            'keywords'    => setting('home_meta_keywords', 'digital marketing surabaya, jasa website surabaya, IT solution surabaya, agensi digital surabaya, HVM Digital'),
            'schemas'     => [
                $this->schema->website(),                               // WebSite + SearchAction
                $this->schema->organization(),                          // Organization (@id anchored, AggregateRating)
                $this->schema->defaultLocalBusiness($schemaReviews),    // HQ LocalBusiness + Reviews
                $this->schema->bekasiBranchLocalBusiness($schemaReviews),// Bekasi Branch
                $this->schema->websiteProduct('Surabaya'),              // Product: harga low/high, offerCount
                $this->schema->webPage(                                 // WebPage: @id, isPartOf, breadcrumb
                    'https://hvm-digital.id/',
                    setting('home_meta_title', 'HVM Digital - Digital Marketing & IT Solution'),
                    setting('home_meta_description', 'Agensi Digital Marketing & IT Solution terpercaya di Surabaya.'),
                    [['name' => 'Home', 'url' => url('/')]]
                ),
                $this->schema->breadcrumb([['name' => 'Home', 'url' => url('/')]]),
            ],
        ]);

        return view('pages.home', compact('seo', 'hero_slides', 'services', 'testimonials', 'googleReviewsSummary', 'portfolios', 'articles'));
    }
}
