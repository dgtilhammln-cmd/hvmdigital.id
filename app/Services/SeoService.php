<?php

namespace App\Services;

class SeoService
{
    public function __construct(private SchemaService $schema) {}

    public function getCurrentPageKey(): ?string
    {
        try {
            $route = request()->route();
            if (!$route) {
                return null;
            }
            $routeName = $route->getName();
            if (!$routeName) {
                return null;
            }

            // Map route names to keys used in mappings
            if ($routeName === 'home') return 'home';
            if ($routeName === 'about') return 'about';
            if ($routeName === 'services') return 'services';
            if ($routeName === 'portfolio') return 'portfolio';
            if ($routeName === 'articles') return 'articles';
            if ($routeName === 'contact') return 'contact';
            if ($routeName === 'internship.index') return 'internship';
            if ($routeName === 'career.index') return 'career';
            if ($routeName === 'services.seo') return 'services.seo';

            // City landing pages: city.{cityKey}
            if (str_starts_with($routeName, 'city.')) {
                return $routeName;
            }

            // Service details: services.show
            if ($routeName === 'services.show') {
                $service = $route->parameter('service');
                if ($service instanceof \App\Models\Service) {
                    return "service.{$service->slug}";
                }
                if (is_string($service)) {
                    return "service.{$service}";
                }
            }

            // Article details: articles.show
            if ($routeName === 'articles.show') {
                $article = $route->parameter('article');
                if ($article instanceof \App\Models\Article) {
                    return "article.{$article->slug}";
                }
                if (is_string($article)) {
                    return "article.{$article}";
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return null;
    }

    public function getCustomOgImage(): ?string
    {
        try {
            $key = $this->getCurrentPageKey();
            if (!$key) {
                return null;
            }

            // Find the latest mapping for this key
            $mapping = \App\Models\SeoOpengraph::where('pages', 'LIKE', '%"' . $key . '"%')->latest()->first();
            if ($mapping && $mapping->image_path) {
                return get_image_url($mapping->image_path);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return null;
    }

    public function generate(array $data): array
    {
        $siteName = setting('site_name', config('hvm.name'));
        
        $customOgImage = $this->getCustomOgImage();
        $ogImage = $data['og_image'] ?? null;
        
        if ($customOgImage) {
            $ogImage = $customOgImage;
        }

        if (!$ogImage) {
            $ogImage = setting('og_image_default') 
                ? get_image_url(setting('og_image_default')) 
                : (setting('favicon') ? get_image_url(setting('favicon')) : (file_exists(public_path('favicon.png')) ? asset('favicon.png') : asset('images/logohvm.png')));
        }

        $title          = $this->stripEmDash((string) ($data['title'] ?? $siteName));
        $description    = $this->stripEmDash((string) ($data['description'] ?? setting('site_description', 'Agensi Digital Marketing & IT Solution Terpercaya di Indonesia. Dapatkan peningkatan trafik hingga 300% & konversi tinggi untuk bisnis Anda bersama HVM Digital.')));
        $keywords       = $this->stripEmDash((string) ($data['keywords'] ?? setting('site_keywords', 'digital marketing, jasa website, IT solution, Indonesia')));
        $ogTitle        = $this->stripEmDash((string) ($data['og_title'] ?? $title));
        $ogDescription  = $this->stripEmDash((string) ($data['og_description'] ?? $description));
        $cleanSiteName  = $this->stripEmDash((string) $siteName);
        $cleanSchemas   = $this->stripEmDashRecursive($data['schemas'] ?? []);

        return [
            // Basic Meta
            'title'       => $title,
            'description' => $description,
            'keywords'    => $keywords,
            'canonical'   => $data['canonical'] ?? url()->current(),
            'robots'      => $data['robots'] ?? 'index, follow',
            'author'      => $cleanSiteName,
            'language'    => 'Indonesian',

            // Open Graph
            'og_title'        => $ogTitle,
            'og_description'  => $ogDescription,
            'og_image'        => $ogImage,
            'og_image_width'  => $data['og_image_width'] ?? '1200',
            'og_image_height' => $data['og_image_height'] ?? '630',
            'og_type'         => $data['og_type'] ?? 'website',
            'og_url'          => $data['og_url'] ?? url()->current(),
            'og_site_name'    => $cleanSiteName,
            'og_locale'       => 'id_ID',

            // Twitter Card
            'twitter_card'        => 'summary_large_image',
            'twitter_domain'      => parse_url(config('app.url'), PHP_URL_HOST) ?? 'hvm-digital.id',
            'twitter_title'       => $title,
            'twitter_description' => $description,
            'twitter_image'       => $ogImage,

            // JSON-LD Schemas
            'schemas' => $cleanSchemas,

            // Article Dates (if provided)
            'og_updated_time'        => $data['og_updated_time'] ?? null,
            'article_published_time' => $data['article_published_time'] ?? null,
            'article_modified_time'  => $data['article_modified_time'] ?? null,

            // Geo Meta (only on local / business pages, omitted on articles)
            'include_geo_meta' => $data['include_geo_meta'] ?? false,
            'geo_region'       => $data['geo_region']    ?? config('hvm.default_geo_region', 'ID-JI'),
            'geo_placename'    => $data['geo_placename'] ?? config('hvm.default_placename', 'Surabaya'),
            'geo_position'     => $data['geo_position']  ?? config('hvm.default_position', '-7.3195;112.7667'),
            'icbm'             => $data['icbm']          ?? config('hvm.default_icbm', '-7.3195, 112.7667'),
        ];
    }

    private function stripEmDash(string $text): string
    {
        $text = str_replace([' — ', '—', '&mdash;'], [' - ', '-', '-'], $text);
        $text = str_ireplace('bisnis@hvmdigital.id', 'bisnis@hvm-digital.id', $text);
        return (string) preg_replace(
            '/(https?:\/\/(?:www\.)?)hvmdigital\.id\b|(?<![\/@.\w])(?:www\.)?hvmdigital\.id\b/i',
            '$1hvm-digital.id',
            $text
        );
    }

    private function stripEmDashRecursive(mixed $value): mixed
    {
        if (is_string($value)) {
            return $this->stripEmDash($value);
        }
        if (is_array($value)) {
            foreach ($value as $k => $v) {
                $value[$k] = $this->stripEmDashRecursive($v);
            }
        }
        return $value;
    }


    /**
     * Build SEO for a city landing page.
     */
    public function forCity(array $cityConfig, array $landingData = []): array
    {
        $serviceType = $landingData['service_type'] ?? 'website';
        $canonical   = $landingData['canonical'] ?? url()->current();
        $breadcrumbs = $landingData['breadcrumbs'] ?? [
            ['name' => 'Beranda', 'url' => url('/')],
            ['name' => 'Layanan', 'url' => route('services')],
            [
                'name' => $serviceType === 'seo' ? 'Jasa SEO' : 'Jasa Website',
                'url'  => route('services.show', $serviceType === 'seo' ? 'search-engine-optimization-seo' : 'jasa-pembuatan-website-profesional'),
            ],
            [
                'name' => ($serviceType === 'seo' ? 'Jasa SEO ' : 'Jasa Pembuatan Website ') . $cityConfig['name'],
                'url'  => $canonical,
            ],
        ];

        $schemas = [
            $this->schema->organization(),
            $this->schema->localBusiness($cityConfig['name'], $cityConfig, $landingData['testimonials'] ?? null, $serviceType),
            $this->schema->breadcrumb($breadcrumbs),
        ];

        if (!empty($landingData['faqs'])) {
            $schemas[] = $this->schema->faq($landingData['faqs']);
        }

        // Merge extra schemas dari controller (Product, WebPage, dll)
        if (!empty($landingData['extra_schemas'])) {
            $schemas = array_merge($schemas, $landingData['extra_schemas']);
        }

        // Kota yang di-index oleh Google (Surabaya, Lamongan, Gresik, Bali/Denpasar, Sidoarjo, Solo)
        $indexedCities = ['surabaya', 'lamongan', 'gresik', 'denpasar', 'sidoarjo', 'solo'];
        $cityKey = $cityConfig['key'] ?? '';
        $robots = in_array($cityKey, $indexedCities)
            ? 'index, follow, max-image-preview:large, max-snippet:-1'
            : 'noindex, follow';

        return $this->generate([
            'title'         => $cityConfig['title'],
            'description'   => $cityConfig['description'],
            'keywords'      => $cityConfig['keywords'] ?? '',
            // Forward controller-set canonical & og_image (prevents localhost canonical)
            'canonical'     => $landingData['canonical'] ?? null,
            'og_image'      => $landingData['og_image'] ?? null,
            'og_url'        => $landingData['canonical'] ?? url()->current(),
            'geo_region'    => $cityConfig['geo_region'],
            'geo_placename' => $cityConfig['name'],
            'geo_position'  => ($cityConfig['lat'] ?? 0) . ';' . ($cityConfig['lng'] ?? 0),
            'icbm'          => ($cityConfig['lat'] ?? 0) . ', ' . ($cityConfig['lng'] ?? 0),
            'schemas'          => $schemas,
            'robots'           => $robots,
            'include_geo_meta' => true,
        ]);
    }

    /**
     * Build SEO for an article page (aligned entities, breadcrumbs, and timestamps).
     */
    public function forArticle(\App\Models\Article $article): array
    {
        \App\Models\Article::ensureAeoGeoSchema();

        $articleUrl   = rtrim(route('articles.show', $article->slug), '/');
        $rawMetaTitle = trim((string) $article->getRawOriginal('meta_title'));
        $rawHeadline  = $this->stripEmDash((string) $article->title);
        $title        = $rawMetaTitle !== '' ? $this->stripEmDash($rawMetaTitle) : $rawHeadline;

        // Jika meta title default terlalu panjang (> 65 char), rapikan tanpa memotong kata
        if ($rawMetaTitle === '' && mb_strlen($title) > 65) {
            $short = preg_split('/\s[-–—|:]\s|\s+Di\s+/u', $title)[0];
            if (mb_strlen($short) >= 30 && mb_strlen($short) <= 65) {
                $title = $short;
            }
        }

        $desc = (string) ($article->meta_description ?: $article->excerpt ?: $title);

        // Build breadcrumb identical to visible article breadcrumb
        $breadcrumbItems = [
            ['name' => 'Beranda', 'url' => url('/')],
            ['name' => 'Artikel', 'url' => route('articles')],
        ];
        if ($article->articleCategory) {
            if ($article->articleCategory->parent) {
                $breadcrumbItems[] = [
                    'name' => $article->articleCategory->parent->name,
                    'url'  => route('articles.category', $article->articleCategory->parent->slug),
                ];
            }
            $breadcrumbItems[] = [
                'name' => $article->articleCategory->name,
                'url'  => route('articles.category', $article->articleCategory->slug),
            ];
        } elseif ($article->category) {
            $breadcrumbItems[] = [
                'name' => $article->category,
                'url'  => route('articles'),
            ];
        }
        $breadcrumbItems[] = [
            'name' => $article->title,
            'url'  => $articleUrl,
        ];

        $dateModified = ($article->updated_at && $article->published_at && $article->updated_at->gt($article->published_at))
            ? $article->updated_at->toIso8601String()
            : $article->published_at?->toIso8601String();

        $entities      = $this->schema->resolveArticleEntities($article);
        $datePublished = $article->published_at?->toIso8601String();
        $webPageAbout  = isset($entities['about']['@id'])
            ? ['@id' => $entities['about']['@id']]
            : $entities['about'];

        $schemas = [
            $this->schema->organization(),
            $this->schema->webPage($articleUrl, $title, $desc, $breadcrumbItems, $dateModified, $webPageAbout, $datePublished),
            $this->schema->article($article),
        ];

        if ($article->faqs && is_array($article->faqs) && count($article->faqs) > 0) {
            $schemas[] = $this->schema->faq($article->faqs, "Tanya jawab seputar {$title}");
        }

        // Use og_image if specified, otherwise fallback to featured_image, else default.
        $imagePath = $article->og_image ?: $article->featured_image;
        if ($imagePath) {
            $rawUrl = get_image_url($imagePath);
            $ogImage = str_starts_with($rawUrl, 'http') ? $rawUrl : url($rawUrl);
        } else {
            $ogImage = url(asset('images/logohvm.png'));
        }

        return $this->generate([
            'title'           => $title,
            'description'     => $desc,
            'author'          => $article->author_name ?: setting('site_name', config('hvm.name')),
            'og_type'         => 'article',
            'og_image'        => $ogImage,
            'og_image_width'  => '1200',
            'og_image_height' => '630',
            'robots'          => 'index, follow, max-image-preview:large, max-snippet:-1',
            'schemas'         => $schemas,
            'include_geo_meta' => false,

            // Sinyal waktu publikasi & update - hanya berubah jika artikel benar-benar diedit
            'article_published_time' => $article->published_at?->toAtomString(),
            'article_modified_time'  => $dateModified,
            'og_updated_time'        => $dateModified,
        ]);
    }

    /**
     * Build SEO for any static page using admin-managed settings.
     * Admin keys: {pageKey}_meta_title, {pageKey}_meta_description, {pageKey}_meta_keywords
     * Example: home_meta_title, about_meta_description, services_meta_keywords
     */
    public function forPage(string $pageKey, array $override = []): array
    {
        $siteName    = setting('site_name', 'HVM Digital');
        $title       = setting("{$pageKey}_meta_title", $override['title'] ?? $siteName);
        $description = setting("{$pageKey}_meta_description", $override['description'] ?? setting('site_description', ''));
        $keywords    = setting("{$pageKey}_meta_keywords", $override['keywords'] ?? setting('site_keywords', ''));

        $ogImageSetting = setting("{$pageKey}_og_image");
        $ogImage = $ogImageSetting ? get_image_url($ogImageSetting) : ($override['og_image'] ?? null);

        $defaultSchemas = [$this->schema->organization()];
        if ($pageKey === 'home') {
            array_unshift($defaultSchemas, $this->schema->website());
        }
        $baseSchemas = $override['schemas'] ?? $defaultSchemas;

        // Retrieve and append page-specific FAQs if present
        $faqs = \App\Models\Faq::active()->where('category', "page:{$pageKey}")->get();
        if ($faqs->count() > 0) {
            $baseSchemas[] = $this->schema->faq($faqs->toArray());
        }

        return $this->generate(array_merge([
            'include_geo_meta' => in_array($pageKey, ['home', 'contact', 'services', 'services.seo'], true),
        ], $override, [
            'title'       => $title,
            'description' => $description,
            'keywords'    => $keywords,
            'og_image'    => $ogImage,
            'schemas'     => $baseSchemas,
        ]));
    }
}
