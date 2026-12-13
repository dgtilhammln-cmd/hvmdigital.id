<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Services\SeoService;
use App\Services\SchemaService;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(
        private SeoService    $seo,
        private SchemaService $schema
    ) {}

    public function about(): View
    {
        $testimonials = Testimonial::active()->take(4)->get();

        $seo = $this->seo->forPage('about', [
            'title'       => setting('about_meta_title', 'Tentang Kami - HVM Digital | Harbour Visionary Minds'),
            'description' => setting('about_meta_description', 'HVM Digital (Harbour Visionary Minds) adalah agensi digital marketing & IT solution berbasis di Surabaya. Kami hadir sebagai pelabuhan bagi ide-ide besar bisnis Anda.'),
            'keywords'    => setting('about_meta_keywords', 'tentang HVM Digital, harbour visionary minds, agensi digital Surabaya, profil perusahaan HVM'),
            'robots'      => 'noindex, nofollow',
            'schemas'     => [
                $this->schema->organization(),
                $this->schema->breadcrumb([
                    ['name' => 'Home', 'url' => url('/')],
                    ['name' => 'Tentang Kami', 'url' => route('about')],
                ]),
            ],
        ]);

        return view('pages.about', compact('seo', 'testimonials'));
    }

    public function author(): View
    {
        $articles = \App\Models\Article::published()->with('articleCategory')->latest()->take(9)->get();
        $authorUrl = route('author.hvm');

        $seo = $this->seo->generate([
            'title'       => 'Tim Editorial HVM Digital - Penulis & Strategist Digital Marketing',
            'description' => 'Profil resmi Tim Editorial HVM Digital - praktisi SEO, web development, dan digital marketing berbasis di Surabaya dan Bekasi.',
            'canonical'   => $authorUrl,
            'schemas'     => [
                $this->schema->organization(),
                $this->schema->website(),
                $this->schema->webPage(
                    $authorUrl,
                    'Tim Editorial HVM Digital',
                    'Profil resmi Tim Editorial HVM Digital - praktisi SEO, web development, dan digital marketing.',
                    [
                        ['name' => 'Beranda', 'url' => url('/')],
                        ['name' => 'Artikel', 'url' => route('articles')],
                        ['name' => 'Tim HVM Digital', 'url' => $authorUrl],
                    ]
                ),
            ],
        ]);

        return view('pages.author', compact('seo', 'articles'));
    }

    public function contact(): View
    {
        $seo = $this->seo->forPage('contact', [
            'title'       => setting('contact_meta_title', 'Kontak HVM Digital - Hubungi Kami Sekarang'),
            'description' => setting('contact_meta_description', 'Hubungi HVM Digital untuk konsultasi gratis. WhatsApp: +6285179982373. Email: bisnis@hvm-digital.id. Kantor Surabaya & Bekasi.'),
            'schemas'     => [
                $this->schema->organization(),
                $this->schema->defaultLocalBusiness(),
                $this->schema->breadcrumb([
                    ['name' => 'Beranda', 'url' => url('/')],
                    ['name' => 'Kontak', 'url' => route('contact')],
                ]),
            ],
        ]);

        return view('pages.contact', compact('seo'));
    }

    public function privacy(): View
    {
        $url = route('privacy');
        $seo = $this->seo->generate([
            'title'       => 'Kebijakan Privasi & Cookie - HVM Digital',
            'description' => 'Kebijakan privasi, penggunaan cookie analitik & atribusi, serta perlindungan data pengguna sesuai UU PDP di HVM Digital.',
            'canonical'   => $url,
            'schemas'     => [
                $this->schema->organization(),
                $this->schema->webPage(
                    $url,
                    'Kebijakan Privasi & Cookie - HVM Digital',
                    'Kebijakan privasi dan penggunaan cookie di HVM Digital.',
                    [
                        ['name' => 'Beranda', 'url' => url('/')],
                        ['name' => 'Kebijakan Privasi', 'url' => $url],
                    ]
                ),
            ],
        ]);

        return view('pages.privacy', compact('seo'));
    }
}
