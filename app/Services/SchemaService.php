<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Service;
use App\Models\Testimonial;

/**
 * SchemaService - JSON-LD Structured Data Generator untuk HVM Digital.
 *
 * Arsitektur @id anchoring:
 *   - Organization  → @id: https://hvm-digital.id/#organization
 *   - WebSite       → @id: https://hvm-digital.id/#website
 *   - HQ            → @id: https://hvm-digital.id/#hq
 *   - Bekasi Branch → @id: https://hvm-digital.id/#branch-bekasi
 *
 * Semua schema saling terhubung via @id sehingga membentuk Knowledge Graph
 * yang kuat (mirip pola Jasterweb & situs authority tinggi).
 */
class SchemaService
{
    // ─── CONSTANTS ────────────────────────────────────────────────────────────

    private const BASE_URL  = 'https://hvm-digital.id';
    public const LOGO_URL   = 'https://hvm-digital.id/images/logohvm.png';
    private const ORG_ID    = 'https://hvm-digital.id/#organization';
    private const SITE_ID   = 'https://hvm-digital.id/#website';
    private const HQ_ID     = 'https://hvm-digital.id/#hq';
    private const BEKASI_ID = 'https://hvm-digital.id/#branch-bekasi';

    // ─── PRIMITIVES ───────────────────────────────────────────────────────────

    /**
     * AggregateRating - digunakan di semua LocalBusiness/Organization schema.
     * Data dari config/hvm.php agar cukup ubah di satu tempat.
     * WAJIB: Ulasan harus tampil secara visual di halaman (syarat Google).
     */
    public function aggregateRating(): array
    {
        return [
            '@type'       => 'AggregateRating',
            'ratingValue' => config('hvm.rating_value', '5.0'),
            'reviewCount' => config('hvm.review_count', '3.998'),
            'bestRating'  => '5',
            'worstRating' => '1',
        ];
    }

    /**
     * Individual Reviews - diambil dari Testimonial model (DB).
     * Google mewajibkan review tampil secara visual di halaman.
     * Ambil max 5 review terbaik (rating 5 bintang) untuk kualitas sinyal.
     *
     * @param  \Illuminate\Support\Collection|null $testimonials  Jika null, query otomatis.
     */
    public function reviews($testimonials = null): array
    {
        try {
            $items = $testimonials
                ?? Testimonial::active()->where('rating', 5)->take(5)->get();

            return $items->map(fn($t) => [
                '@type'         => 'Review',
                'author'        => [
                    '@type' => 'Person',
                    'name'  => $t->name,
                ],
                'reviewRating'  => [
                    '@type'       => 'Rating',
                    'ratingValue' => (string) ($t->rating ?? 5),
                    'bestRating'  => '5',
                    'worstRating' => '1',
                ],
                'reviewBody'    => $t->content,
                'datePublished' => $t->created_at?->format('Y-m-d') ?? now()->format('Y-m-d'),
                'itemReviewed'  => [
                    '@type' => 'LocalBusiness',
                    '@id'   => self::HQ_ID,
                    'name'  => 'HVM Digital',
                ],
            ])->toArray();
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Product schema untuk layanan pembuatan website.
     * Menampilkan range harga low/high + offerCount di SERP (seperti Jasterweb).
     */
    public function websiteProduct(string $city = 'Seluruh Indonesia', string $serviceType = 'website'): array
    {
        $isSeo = $serviceType === 'seo';

        return [
            '@context'      => 'https://schema.org',
            '@type'         => 'Product',
            'name'          => $isSeo ? "Jasa Optimasi SEO Halaman 1 Google {$city}" : "Jasa Pembuatan Website Profesional {$city}",
            'description'   => $isSeo
                ? "Jasa optimasi SEO Halaman 1 Google dan GEO (AI Search) terukur untuk bisnis & perusahaan di {$city}. Laporan transparan dan riset kata kunci buyer intent."
                : "Jasa pembuatan website profesional, responsif, cepat, dan SEO-friendly untuk bisnis & perusahaan di {$city}. Harga terjangkau, support 1 tahun.",
            'brand'         => [
                '@type' => 'Brand',
                'name'  => 'HVM Digital',
                '@id'   => self::ORG_ID,
            ],
            'image'         => self::LOGO_URL,
            'url'           => url()->current(),
            'offers'        => [
                '@type'         => 'AggregateOffer',
                'priceCurrency' => 'IDR',
                'lowPrice'      => $isSeo ? '2500000' : config('hvm.price_low', '9250000'),
                'highPrice'     => $isSeo ? '8500000' : config('hvm.price_high', '16000000'),
                'offerCount'    => '4',
                'availability'  => 'https://schema.org/InStock',
                'validFrom'     => '2026-01-01',
                'seller'        => [
                    '@type' => 'Organization',
                    '@id'   => self::ORG_ID,
                    'name'  => 'HVM Digital',
                ],
            ],
        ];
    }

    /**
     * WebPage schema dengan @id, isPartOf (→ WebSite), breadcrumb.
     * Menghubungkan halaman ke graph utama via @id anchoring.
     */
    public function webPage(string $url, string $name, string $description, array $breadcrumbItems = [], ?string $dateModified = null, ?array $about = null, ?string $datePublished = null): array
    {
        $schema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'WebPage',
            '@id'             => rtrim($url, '/') . '/#webpage',
            'url'             => $url,
            'name'            => $name,
            'description'     => $description,
            'isPartOf'        => ['@id' => self::SITE_ID],
            'about'           => $about ?? ['@id' => self::ORG_ID],
            'copyrightHolder' => ['@id' => self::ORG_ID],
            'inLanguage'      => 'id-ID',
        ];

        if ($datePublished) {
            $schema['datePublished'] = $datePublished;
        }

        if ($dateModified) {
            $schema['dateModified'] = $dateModified;
        }

        if (!empty($breadcrumbItems)) {
            $schema['breadcrumb'] = $this->breadcrumb($breadcrumbItems);
        }

        return $schema;
    }

    // ─── ORGANIZATION & BUSINESS ──────────────────────────────────────────────

    /**
     * Organization schema - @id anchored, single authoritative entity.
     */
    public function organization(): array
    {
        return [
            '@context'      => 'https://schema.org',
            '@type'         => 'Organization',
            '@id'           => self::ORG_ID,
            'name'          => 'HVM Digital',
            'alternateName' => ['HVM', 'HVM Digital Indonesia'],
            'url'           => self::BASE_URL,
            'logo'          => [
                '@type'  => 'ImageObject',
                '@id'    => self::BASE_URL . '/#logo',
                'url'    => self::LOGO_URL,
                'width'  => '200',
                'height' => '60',
            ],
            'image'       => self::LOGO_URL,
            'description' => 'Agensi Digital Marketing & IT Solution berpengalaman, spesialis pembuatan website profesional, SEO, Google Ads, dan aplikasi custom untuk bisnis di seluruh Indonesia.',
            'telephone'   => '+6285179982373',
            'email'       => config('hvm.email', 'bisnis@hvm-digital.id'),
            'contactPoint' => [
                '@type'             => 'ContactPoint',
                'telephone'         => '+6285179982373',
                'contactType'       => 'customer service',
                'availableLanguage' => 'Indonesian',
                'areaServed'        => 'ID',
                'hoursAvailable'    => 'Mo,Tu,We,Th,Fr,Sa 08:00-21:00',
            ],
            'address' => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'Jl. Rungkut Lor VII Dalam',
                'addressLocality' => 'Surabaya',
                'addressRegion'   => 'Jawa Timur',
                'postalCode'      => '60293',
                'addressCountry'  => 'ID',
            ],
            'sameAs' => [
                'https://www.instagram.com/hvmdigital.id',
                'https://www.tiktok.com/@hvmdigital.id',
                'https://www.linkedin.com/company/hvm-digital-id',
                'https://www.threads.net/@hvmdigital',
                'https://x.com/hvmdigital',
            ],
            'knowsAbout' => [
                'Search Engine Optimization (SEO)',
                'Generative Engine Optimization (GEO)',
                'Web Development & Design',
                'Mobile App Development',
                'Social Media Marketing',
                'Google Ads (PPC)',
                'Meta Ads (Facebook & Instagram Ads)',
                'Custom Web Applications',
                'Enterprise IT Solutions',
                'Corporate Branding & Identity',
            ],
            'knowsLanguage' => ['id', 'en'],
        ];
    }

    /**
     * WebSite schema dengan SearchAction - @id anchored.
     * Memungkinkan Google menampilkan sitelinks searchbox.
     */
    public function website(): array
    {
        return [
            '@context'        => 'https://schema.org',
            '@type'           => 'WebSite',
            '@id'             => self::SITE_ID,
            'name'            => 'HVM Digital',
            'alternateName'   => ['HVM', 'HVM Digital Indonesia'],
            'url'             => self::BASE_URL . '/',
            'description'     => 'Agensi Digital Marketing & IT Solution terpercaya di Indonesia.',
            'inLanguage'      => 'id-ID',
            'publisher'       => ['@id' => self::ORG_ID],
            'potentialAction' => [
                '@type'       => 'SearchAction',
                'target'      => [
                    '@type'       => 'EntryPoint',
                    'urlTemplate' => self::BASE_URL . '/artikel?q={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    /**
     * HQ LocalBusiness - @id anchored, dengan reviews dari DB.
     */
    public function defaultLocalBusiness($testimonials = null): array
    {
        $schema = [
            '@context'       => 'https://schema.org',
            '@type'          => ['LocalBusiness', 'ProfessionalService'],
            '@id'            => self::HQ_ID,
            'parentOrganization' => ['@id' => self::ORG_ID],
            'name'           => 'HVM Digital',
            'image'          => self::LOGO_URL,
            'url'            => self::BASE_URL,
            'telephone'      => '+6285179982373',
            'email'          => config('hvm.email', 'bisnis@hvm-digital.id'),
            'priceRange'     => config('hvm.price_range', 'Rp 500.000 - Rp 50.000.000'),
            'currenciesAccepted' => 'IDR',
            'paymentAccepted'    => 'Cash, Transfer Bank',
            'openingHours'   => 'Mo,Tu,We,Th,Fr,Sa 08:00-21:00',
            'hasMap'         => 'https://www.google.com/maps/search/?api=1&query=HVM+Digital+Surabaya+Jl.+Rungkut+Lor+VII+Dalam',
            'address' => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'Jl. Rungkut Lor VII Dalam',
                'addressLocality' => 'Surabaya',
                'addressRegion'   => 'Jawa Timur',
                'postalCode'      => '60293',
                'addressCountry'  => 'ID',
            ],
            'geo' => [
                '@type'     => 'GeoCoordinates',
                'latitude'  => -7.3195,
                'longitude' => 112.7667,
            ],
            'areaServed'     => ['Surabaya', 'Sidoarjo', 'Gresik', 'Jawa Timur', 'Indonesia'],
            'openingHoursSpecification' => [
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'],
                'opens'     => '08:00',
                'closes'    => '21:00',
            ],
        ];

        return $schema;
    }

    /**
     * Bekasi Branch LocalBusiness - branchOf HQ, @id anchored.
     */
    public function bekasiBranchLocalBusiness($testimonials = null): array
    {
        $schema = [
            '@context'   => 'https://schema.org',
            '@type'      => ['LocalBusiness', 'ProfessionalService'],
            '@id'        => self::BEKASI_ID,
            'branchOf'   => ['@id' => self::HQ_ID],
            'name'       => 'HVM Digital - Bekasi',
            'image'      => self::LOGO_URL,
            'url'        => self::BASE_URL,
            'telephone'  => '+6285179982373',
            'email'      => config('hvm.email', 'bisnis@hvm-digital.id'),
            'priceRange' => config('hvm.price_range', 'Rp 500.000 - Rp 50.000.000'),
            'currenciesAccepted' => 'IDR',
            'paymentAccepted'    => 'Cash, Transfer Bank',
            'openingHours'       => 'Mo,Tu,We,Th,Fr,Sa 08:00-21:00',
            'hasMap'     => 'https://www.google.com/maps/search/?api=1&query=HVM+Digital+Bekasi+Sentra+Bisnis+Kota+Harapan+Indah',
            'address' => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'Sentra Bisnis Kota Harapan Indah Blok SS No 11',
                'addressLocality' => 'Bekasi',
                'addressRegion'   => 'Jawa Barat',
                'postalCode'      => '17132',
                'addressCountry'  => 'ID',
            ],
            'geo' => [
                '@type'     => 'GeoCoordinates',
                'latitude'  => -6.1822,
                'longitude' => 106.9792,
            ],
            'areaServed'      => ['Bekasi', 'Jakarta', 'Bogor', 'Depok', 'Tangerang', 'Jawa Barat'],
            'openingHoursSpecification' => [
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'],
                'opens'     => '08:00',
                'closes'    => '21:00',
            ],
        ];

        return $schema;
    }

    /**
     * City-specific LocalBusiness - unik per kota, @id anchored, branchOf HQ.
     *
     * Keunikan per kota diambil dari config/city-profiles.php:
     *   - description  → tagline + industri dominan kota
     *   - name         → nama HVM Digital spesifik kota + tagline singkat
     *   - knowsAbout   → industri utama kota tersebut
     *   - slogan       → kalimat value proposition spesifik kota
     *
     * CATATAN: Tidak menyebut tahun berdiri.
     *   Deskripsi cukup "berpengalaman menangani bisnis" tanpa klaim tahun.
     */
    public function localBusiness(string $city, array $cityData, $testimonials = null, string $serviceType = 'website'): array
    {
        $isSeo = $serviceType === 'seo';
        // ── Postal code per kota ──────────────────────────────────────────────
        $postalMap = [
            'jakarta'     => '10110', 'surabaya'    => '60111', 'bali'        => '80117',
            'denpasar'    => '80117', 'medan'       => '20111', 'makassar'    => '90111',
            'yogyakarta'  => '55111', 'bandung'     => '40111', 'semarang'    => '50111',
            'malang'      => '65111', 'solo'        => '57111', 'surakarta'   => '57111',
            'palembang'   => '30111', 'pekanbaru'   => '28111', 'batam'       => '29432',
            'balikpapan'  => '76111', 'samarinda'   => '75111', 'pontianak'   => '78111',
            'manado'      => '95111', 'kupang'      => '85111', 'jayapura'    => '99111',
            'mataram'     => '83111', 'banjarmasin' => '70111', 'cirebon'     => '45111',
            'bogor'       => '16111', 'depok'       => '16411', 'bekasi'      => '17111',
            'tangerang'   => '15111', 'gresik'      => '61111', 'sidoarjo'    => '61211',
            'lamongan'    => '62211', 'banyuwangi'  => '68411', 'jember'      => '68111',
            'kediri'      => '64111', 'madiun'      => '63111', 'purwokerto'  => '53111',
            'ngawi'       => '63211',
        ];

        $cityKey      = strtolower($cityData['key'] ?? $city);
        $postalCode   = $postalMap[$cityKey] ?? ($cityData['postal_code'] ?? '');
        $provinceName = $cityData['province'] ?? '';
        $cityId       = self::BASE_URL . ($isSeo ? "/#lb-seo-{$cityKey}" : "/#lb-{$cityKey}");

        // ── Data unik dari city-profiles ──────────────────────────────────────
        $profile    = config("city-profiles.{$cityKey}", []);
        $tagline    = $profile['tagline']   ?? "Kota bisnis potensial di {$provinceName}";
        $industries = $profile['industries'] ?? ['Bisnis & UMKM', 'Digital Marketing', 'E-Commerce'];

        // Deskripsi unik: tagline + value proposition spesifik kota
        // Tidak menyebut tahun - cukup "berpengalaman"
        $industryList = implode(', ', array_slice($industries, 0, 3));
        $description  = $isSeo
            ? "HVM Digital - jasa optimasi SEO halaman 1 Google & GEO (AI Search) berpengalaman untuk bisnis di {$city}. Spesialis melayani sektor {$industryList} di {$city} dan sekitarnya. {$tagline}."
            : "HVM Digital - jasa pembuatan website & digital marketing berpengalaman untuk bisnis di {$city}. "
                . "Spesialis melayani sektor {$industryList} di {$city} dan sekitarnya. "
                . "{$tagline}.";

        // Slogan unik per kota untuk signal differensiasi
        $slogan = $isSeo
            ? "Jasa optimasi SEO halaman 1 Google & GEO terpercaya untuk bisnis {$city} - {$tagline}"
            : "Website profesional & digital marketing terpercaya untuk bisnis {$city} - {$tagline}";

        // ── areaServed ────────────────────────────────────────────────────────
        $areaRaw    = array_merge(
            [$city],
            ($provinceName !== $city) ? [$provinceName] : ['Provinsi ' . $city],
            array_slice($cityData['nearby'] ?? [], 0, 5)
        );
        $areaServed = array_values(array_unique(array_filter($areaRaw)));

        // ── Offers unik: 3 layanan dengan konteks kota & industri ─────────────
        $primaryIndustry = $industries[0] ?? 'bisnis lokal';
        $offers = [
            [
                '@type'       => 'Offer',
                'itemOffered' => [
                    '@type'       => 'Service',
                    'name'        => "Jasa Pembuatan Website {$city}",
                    'description' => "Website profesional responsif & SEO-friendly untuk bisnis {$primaryIndustry} dan UMKM di {$city}.",
                ],
            ],
            [
                '@type'       => 'Offer',
                'itemOffered' => [
                    '@type'       => 'Service',
                    'name'        => "Jasa SEO {$city}",
                    'description' => "Optimasi halaman 1 Google untuk keyword bisnis {$city} - targetkan pelanggan lokal secara organik.",
                ],
            ],
            [
                '@type'       => 'Offer',
                'itemOffered' => [
                    '@type'       => 'Service',
                    'name'        => "Google & Meta Ads {$city}",
                    'description' => "Kampanye iklan digital PPC yang ditargetkan untuk menjangkau calon pelanggan di wilayah {$city} dan {$provinceName}.",
                ],
            ],
        ];

        $schema = [
            '@context'       => 'https://schema.org',
            '@type'          => ['LocalBusiness', 'ProfessionalService'],
            '@id'            => $cityId,
            'branchOf'       => ['@id' => self::HQ_ID],
            'name'           => $isSeo ? "HVM Digital - Jasa SEO {$city}" : "HVM Digital - Jasa Website & Digital Marketing {$city}",
            'description'    => $description,
            'slogan'         => $slogan,
            'image'          => asset("images/cities/{$cityKey}.webp"),
            'url'            => url()->current(),
            'telephone'      => '+6285179982373',
            'email'          => config('hvm.email', 'bisnis@hvm-digital.id'),
            'priceRange'     => config('hvm.price_range', 'Rp 500.000 - Rp 50.000.000'),
            'currenciesAccepted' => 'IDR',
            'paymentAccepted'    => 'Cash, Transfer Bank',
            'address' => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'Jl. Rungkut Lor VII Dalam',
                'addressLocality' => $city,
                'addressRegion'   => $provinceName,
                'postalCode'      => $postalCode,
                'addressCountry'  => 'ID',
            ],
            'geo' => [
                '@type'     => 'GeoCoordinates',
                'latitude'  => $cityData['lat'] ?? 0,
                'longitude' => $cityData['lng'] ?? 0,
            ],
            'areaServed' => collect($areaServed)->map(function ($a) use ($provinceName) {
                $isProvince = str_contains($a, 'Provinsi') || $a === $provinceName;
                return ['@type' => $isProvince ? 'AdministrativeArea' : 'City', 'name' => $a];
            })->values()->toArray(),
            'knowsAbout'      => $industries, // unik per kota dari city-profiles
            'hasOfferCatalog' => [
                '@type'           => 'OfferCatalog',
                'name'            => "Layanan Website & Digital Marketing untuk {$city}",
                'itemListElement' => $offers,
            ],
            'openingHoursSpecification' => [
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'],
                'opens'     => '08:00',
                'closes'    => '21:00',
            ],
        ];

        return $schema;
    }

    // ─── SERVICE / PRODUCT ────────────────────────────────────────────────────

    /**
     * Service schema - diperkuat dengan provider @id, areaServed, dan offers.
     */
    public function service(Service $service): array
    {
        return [
            '@context'    => 'https://schema.org',
            '@type'       => 'Service',
            '@id'         => url('/layanan/' . $service->slug) . '/#service',
            'name'        => $service->name,
            'description' => $service->short_description,
            'serviceType' => $service->name,
            'provider'    => ['@id' => self::ORG_ID],
            'areaServed'  => ['@type' => 'Country', 'name' => 'Indonesia'],
            'offers'      => [
                '@type'         => 'Offer',
                'priceCurrency' => 'IDR',
                'price'         => '500000',
                'availability'  => 'https://schema.org/InStock',
                'seller'        => ['@id' => self::ORG_ID],
            ],
        ];
    }

    /**
     * SEO Service schema khusus - lebih detail.
     */
    public function seoService(): array
    {
        return [
            '@context'    => 'https://schema.org',
            '@type'       => 'Service',
            '@id'         => self::BASE_URL . '/layanan/search-engine-optimization-seo/#service',
            'name'        => 'Jasa Optimasi SEO Halaman 1',
            'serviceType' => 'Search Engine Optimization',
            'provider'    => ['@id' => self::ORG_ID],
            'areaServed'  => ['@type' => 'Country', 'name' => 'Indonesia'],
            'description' => 'Optimasi SEO B2B untuk bisnis dan perusahaan agar mendominasi halaman 1 Google dengan trafik organik tertarget dan konversi tinggi.',
        ];
    }

    // ─── ARTICLE ──────────────────────────────────────────────────────────────

    /**
     * Bersihkan prefix editorial dari nama Person (mis. "Mengenal Nadya Shavira" -> "Nadya Shavira").
     */
    private function stripPersonTitlePrefixes(string $name): string
    {
        $clean = trim($name);
        $pattern = '/^(?:mengenal(?:\s+lebih\s+dekat)?|siapa\s+itu|siapa|profil(?:\s+lengkap)?|biodata(?:\s+lengkap)?|biografi|kisah(?:\s+sukses)?|fakta(?:\s+menarik)?|tentang|sosok)(?:\s+(?:dan|&)\s+(?:biodata|profil|fakta))?\s+/iu';
        for ($i = 0; $i < 3; $i++) {
            $next = trim((string) preg_replace($pattern, '', $clean));
            if ($next === $clean || $next === '') {
                break;
            }
            $clean = $next;
        }
        $clean = trim((string) preg_replace('/\s*[:,|-]\s*(?:Profil|Biodata|Owner|Founder|Pemilik|Terlengkap|Lengkap|Terbaru).*$/iu', '', $clean));
        return trim((string) preg_replace('/\b(?:Terlengkap|Lengkap|Terbaru|Di|Dan|Pemilik|Owner|Founder)\b.*$/iu', '', $clean));
    }

    /**
     * Tentukan entitas utama (about) & entitas disebut (mentions) untuk Article dan WebPage.
     */
    public function resolveArticleEntities(Article $article): array
    {
        $rawContent = $article->content ?? '';
        $bodyText   = strip_tags(\Illuminate\Support\Str::markdown($rawContent));
        $catName    = $article->articleCategory?->name ?? $article->category ?? 'Digital Marketing';
        $articleUrl = rtrim(route('articles.show', $article->slug), '/');

        // Kumpulkan semua URL eksternal (sosial media / website non-HVM) untuk pencocokan sameAs entitas
        $allExternalUrls = [];
        if (preg_match_all('#https?://(?:www\.)?(?:instagram\.com|tiktok\.com|youtube\.com|linkedin\.com/in|threads\.net|x\.com)/[^\s"\'<>)]+#i', $rawContent, $allUrlMatches)) {
            $allExternalUrls = collect($allUrlMatches[0])
                ->map(fn ($u) => rtrim($u, '/.,;'))
                ->reject(fn ($u) => str_contains(strtolower($u), 'hvmdigital') || str_contains(strtolower($u), 'hvm-digital'))
                ->unique()
                ->values()
                ->all();
        }

        $matchBrandSameAs = function (string $brandName) use ($allExternalUrls): ?string {
            $normBrand = preg_replace('/[^a-z0-9]/', '', strtolower($brandName));
            if ($normBrand === '' || strlen($normBrand) < 3) {
                return null;
            }
            foreach ($allExternalUrls as $extUrl) {
                $path = strtolower((string) parse_url($extUrl, PHP_URL_PATH));
                $normPath = preg_replace('/[^a-z0-9]/', '', $path);
                if ($normPath !== '' && (str_contains($normPath, $normBrand) || str_contains($normBrand, $normPath))) {
                    return $extUrl;
                }
            }
            return null;
        };

        // 1. Prioritas: Entitas manual yang diisi dari Admin CMS
        $manual = is_array($article->entity_about) ? $article->entity_about : [];
        if (!empty($manual['name'])) {
            $entType   = $manual['type'] ?: 'Person';
            $cleanName = $entType === 'Person'
                ? $this->stripPersonTitlePrefixes((string) $manual['name'])
                : trim((string) $manual['name']);
            $cleanName = $cleanName !== '' ? $cleanName : trim((string) $manual['name']);

            $node = [
                '@type' => $entType,
                '@id'   => $articleUrl . '/#' . (\Illuminate\Support\Str::slug($cleanName) ?: 'subject'),
                'name'  => $cleanName,
            ];

            if (!empty($manual['alternate_names'])) {
                $alts = array_values(array_filter((array) $manual['alternate_names']));
                if (!empty($alts)) {
                    $node['alternateName'] = count($alts) === 1 ? $alts[0] : $alts;
                }
            }

            if ($entType === 'Person' && !empty($manual['job_title'])) {
                $node['jobTitle'] = trim((string) $manual['job_title']);
            }

            if (!empty($manual['same_as'])) {
                $sameAs = array_values(array_filter((array) $manual['same_as']));
                if (!empty($sameAs)) {
                    $node['sameAs'] = $sameAs;
                }
            }

            $mentions = [];
            if (!empty($manual['mentions'])) {
                foreach ((array) $manual['mentions'] as $m) {
                    $mName = trim((string) $m);
                    if ($mName !== '') {
                        $mItem = ['@type' => 'Organization', 'name' => $mName];
                        if ($mSameAs = $matchBrandSameAs($mName)) {
                            $mItem['sameAs'] = $mSameAs;
                        }
                        $mentions[] = $mItem;
                    }
                }
            }

            return ['about' => $node, 'mentions' => $mentions];
        }

        // 2. Fallback Otomatis untuk Artikel Profil / Tokoh
        $combinedText = trim((string) $article->title . "\n" . $bodyText);
        $externalProfiles = $allExternalUrls;
        $handleCandidates = [];

        $subjectName = null;
        if (preg_match('/(?:profil|biodata|siapa(?:\s+itu)?|mengenal|kisah|fakta)(?:\s+lengkap|\s+terlengkap)?(?:\s+(?:dan|&)\s+(?:biodata|profil|fakta))*\s+([A-Z][a-zA-Z.\'\-]+(?:\s+[A-Z][a-zA-Z.\'\-]+){1,3})/iu', (string) $article->title, $m1)) {
            $subjectName = $this->stripPersonTitlePrefixes(trim($m1[1]));
        } elseif (preg_match('/^([A-Z][a-zA-Z.\'\-]+(?:\s+[A-Z][a-zA-Z.\'\-]+){1,3})\s*(?:\(([^)]+)\)|:)/u', trim((string) $article->title), $m2)) {
            $subjectName = $this->stripPersonTitlePrefixes(trim($m2[1]));
            if (!empty($m2[2])) {
                $handleCandidates[] = ltrim(trim($m2[2]), '@');
            }
        }

        $mentions = [];
        $mentionNamesSeen = [];
        $pushMention = function (string $orgName) use (&$mentions, &$mentionNamesSeen, $subjectName, $matchBrandSameAs): void {
            $stopWords = ['HVM Digital', 'Indonesia', 'Jakarta', 'Surabaya', 'Bekasi', 'Instagram', 'TikTok', 'YouTube', 'Google', 'Shopee', 'Tokopedia', 'Profil', 'Biodata', 'Bisnisnya'];
            $cleanOrg = trim($orgName, " .,:;\"'");
            if ($cleanOrg === '' || mb_strlen($cleanOrg) < 3 || in_array($cleanOrg, $stopWords, true)) {
                return;
            }
            if ($subjectName && strcasecmp($cleanOrg, $subjectName) === 0) {
                return;
            }
            $key = strtolower($cleanOrg);
            if (isset($mentionNamesSeen[$key])) {
                return;
            }
            $mentionNamesSeen[$key] = true;
            $item = ['@type' => 'Organization', 'name' => $cleanOrg];
            if ($brandUrl = $matchBrandSameAs($cleanOrg)) {
                $item['sameAs'] = $brandUrl;
            }
            $mentions[] = $item;
        };

        if (preg_match_all('/\b(?:owner|founder|co-founder|pendiri|pemilik|ceo|brand|merek|bisnis|perusahaan)\s+(?:dari\s+|skincare\s+|produk\s+|brand\s+)?([A-Z][A-Za-z0-9&.\-]+(?:\s+[A-Z][A-Za-z0-9&.\-]+){0,2})/u', $combinedText, $orgMatches)) {
            foreach (array_slice($orgMatches[1], 0, 5) as $orgCandidate) {
                $pushMention($orgCandidate);
            }
        }

        // Tangkap juga domain/brand .id yang disebut eksplisit (misal Beenboo.id)
        if (preg_match_all('/\b([A-Z][a-zA-Z0-9]+\.(?:id|co\.id))\b/u', $bodyText, $domainBrands)) {
            foreach ($domainBrands[1] as $db) {
                if (!str_contains(strtolower($db), 'hvmdigital') && !str_contains(strtolower($db), 'hvm-digital')) {
                    $pushMention($db);
                }
            }
        }
        $mentions = array_slice($mentions, 0, 4);

        // Filter sameAs tokoh agar tidak tercampur dengan akun brand pada Organization mentions
        $brandUrls = collect($mentions)->pluck('sameAs')->filter()->all();
        $personSameAs = array_values(array_diff($externalProfiles, $brandUrls));
        $effectiveProfiles = !empty($personSameAs) ? $personSameAs : $externalProfiles;
        $personalHandles = [];
        foreach ($effectiveProfiles as $profileUrl) {
            if (preg_match('#(?:instagram\.com|tiktok\.com|threads\.net|x\.com)/@?([A-Za-z0-9_.]+)#i', $profileUrl, $hm)) {
                $h = ltrim($hm[1], '@');
                if ($h !== '' && !in_array(strtolower($h), ['p', 'reel', 'explore', 'stories', 'in'], true)) {
                    $personalHandles[] = $h;
                }
            }
        }
        $handleCandidates = array_merge($handleCandidates, $personalHandles);

        if ($subjectName && (!empty($externalProfiles) || preg_match('/\b(?:profil|biodata|siapa|mengenal)\b/i', (string) $article->title))) {
            $personNode = [
                '@type' => 'Person',
                '@id'   => $articleUrl . '/#' . (\Illuminate\Support\Str::slug($subjectName) ?: 'person'),
                'name'  => $subjectName,
            ];

            $altNames = array_values(array_unique(array_filter($handleCandidates)));
            if (!empty($altNames)) {
                $personNode['alternateName'] = count($altNames) === 1 ? $altNames[0] : $altNames;
            }

            // Deteksi profesi ringkas jika tertulis eksplisit di konten (tanpa mengarang)
            $lowerBody = strtolower($bodyText);
            $hasEntrepreneur = (bool) preg_match('/\b(pengusaha|pebisnis|founder|owner|pendiri)\b/i', $lowerBody);
            $hasCreator      = (bool) preg_match('/\b(content creator|kreator konten|selebgram|influencer|tiktoker)\b/i', $lowerBody);
            if ($hasEntrepreneur && $hasCreator) {
                $personNode['jobTitle'] = 'Pengusaha & Content Creator';
            } elseif ($hasEntrepreneur) {
                $personNode['jobTitle'] = 'Pengusaha';
            } elseif ($hasCreator) {
                $personNode['jobTitle'] = 'Content Creator';
            }

            if (!empty($effectiveProfiles)) {
                $personNode['sameAs'] = $effectiveProfiles;
            }

            return ['about' => $personNode, 'mentions' => $mentions];
        }

        $fallbackAbout = [
            '@type' => 'Thing',
            'name'  => $catName,
        ];

        return ['about' => $fallbackAbout, 'mentions' => $mentions];
    }

    /**
     * Article schema - @id linked, publisher → ORG_ID, isPartOf → SITE_ID, mainEntityOfPage → WebPage.
     * Menyelaraskan entitas about/mentions untuk GEO AI discovery dan dedup author/publisher.
     */
    public function article(Article $article): array
    {
        $rawContent = $article->content ?? '';
        $bodyText   = strip_tags(\Illuminate\Support\Str::markdown($rawContent));
        $wordCount  = str_word_count($bodyText);
        $catName    = $article->articleCategory?->name ?? $article->category ?? 'Digital Marketing';
        $articleUrl = rtrim(route('articles.show', $article->slug), '/');

        $imagePath = $article->og_image ?: $article->featured_image;
        $imageUrl  = $imagePath
            ? (str_starts_with($imagePath, 'http') ? $imagePath : url(get_image_url($imagePath)))
            : url(asset('images/logohvm.png'));

        $rawAuthor = trim((string) ($article->author_name ?? ''));
        if ($rawAuthor !== '' && strcasecmp($rawAuthor, 'Tim HVM Digital') !== 0) {
            $authorSchema = [
                '@type'    => 'Person',
                'name'     => $rawAuthor,
                'url'      => route('author.hvm'),
                'worksFor' => ['@id' => self::ORG_ID],
            ];
        } else {
            // Hindari duplikasi entitas #author vs #organization
            $authorSchema = ['@id' => self::ORG_ID];
        }

        $entities      = $this->resolveArticleEntities($article);
        $datePublished = $article->published_at?->toIso8601String();
        $dateModified  = ($article->updated_at && $article->published_at && $article->updated_at->gt($article->published_at))
            ? $article->updated_at->toIso8601String()
            : $datePublished;

        $schema = [
            '@context'         => 'https://schema.org',
            '@type'            => 'Article',
            '@id'              => $articleUrl . '/#article',
            'isPartOf'         => ['@id' => self::SITE_ID],
            'headline'         => $article->title,
            'description'      => $article->excerpt,
            'inLanguage'       => 'id-ID',
            'image'            => [
                '@type'  => 'ImageObject',
                '@id'    => $articleUrl . '/#image',
                'url'    => $imageUrl,
                'width'  => '1200',
                'height' => '630',
            ],
            'thumbnailUrl'     => $imageUrl,
            'author'           => $authorSchema,
            'publisher'        => ['@id' => self::ORG_ID],
            'datePublished'    => $datePublished,
            'dateModified'     => $dateModified,
            'wordCount'        => $wordCount,
            'articleSection'   => $catName,
            'about'            => $entities['about'],
            'mainEntityOfPage' => ['@id' => $articleUrl . '/#webpage'],
            'speakable'        => [
                '@type'       => 'SpeakableSpecification',
                'cssSelector' => ['h1', '#key-takeaways', '#article-content'],
            ],
        ];

        if (!empty($entities['mentions'])) {
            $schema['mentions'] = $entities['mentions'];
        }

        return $schema;
    }

    // ─── HELPERS ──────────────────────────────────────────────────────────────

    /**
     * FAQPage schema.
     */
    public function faq(array $faqs, ?string $description = null): array
    {
        $clean = function (?string $text): string {
            $text = str_replace([' — ', '—', '&mdash;'], [' - ', '-', '-'], (string) $text);
            $text = str_ireplace('bisnis@hvmdigital.id', 'bisnis@hvm-digital.id', $text);
            return (string) preg_replace(
                '/(https?:\/\/(?:www\.)?)hvmdigital\.id\b|(?<![\/@.\w])(?:www\.)?hvmdigital\.id\b/i',
                '$1hvm-digital.id',
                $text
            );
        };

        return [
            '@context'    => 'https://schema.org',
            '@type'       => 'FAQPage',
            'description' => $clean($description ?: 'Daftar pertanyaan yang sering diajukan beserta jawaban lengkap.'),
            'mainEntity'  => collect($faqs)->map(fn($faq) => [
                '@type'          => 'Question',
                'name'           => $clean(is_array($faq) ? ($faq['question'] ?? '') : ($faq->question ?? '')),
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => $clean(is_array($faq) ? ($faq['answer'] ?? '') : ($faq->answer ?? '')),
                ],
            ])->toArray(),
        ];
    }

    /**
     * BreadcrumbList schema.
     */
    public function breadcrumb(array $items): array
    {
        return [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => collect($items)->map(fn($item, $i) => [
                '@type'  => 'ListItem',
                'position' => $i + 1,
                'name'   => $item['name'],
                'item'   => $item['url'],
            ])->toArray(),
        ];
    }
}
