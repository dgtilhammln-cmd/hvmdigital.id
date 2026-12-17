<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Portfolio;
use App\Services\ImageService;
use App\Services\SeoService;
use App\Services\SchemaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(
        private SeoService    $seo,
        private SchemaService $schema,
        private ImageService  $img
    ) {}

    public function index(Request $request): View
    {
        $categorySlug = $request->get('kategori');
        $activeCategory = $categorySlug
            ? ArticleCategory::where('slug', $categorySlug)->first()
            : null;

        return $this->renderIndex($request, $activeCategory);
    }

    public function category(ArticleCategory $category, Request $request): View
    {
        return $this->renderIndex($request, $category);
    }

    private function renderIndex(Request $request, ?ArticleCategory $activeCategory): View
    {
        $parentCategories = ArticleCategory::with(['children' => fn($q) => $q->active()->ordered()])
            ->active()
            ->parents()
            ->ordered()
            ->withCount(['articles' => fn($q) => $q->published()])
            ->get();

        $query = Article::published()->with('articleCategory.parent');

        $search = $request->get('q');
        if ($search) {
            $query->where(fn($q) =>
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
            );
        }

        if ($activeCategory) {
            if ($activeCategory->isParent()) {
                $childIds = $activeCategory->children()->pluck('id')->push($activeCategory->id);
                $query->whereIn('article_category_id', $childIds);
            } else {
                $query->where('article_category_id', $activeCategory->id);
            }
        }

        $sort = $request->get('sort', 'newest');
        match ($sort) {
            'popular' => $query->orderBy('views', 'desc'),
            'oldest'  => $query->orderBy('published_at', 'asc'),
            default   => $query->orderBy('published_at', 'desc'),
        };

        $articles = $query->paginate(9)->withQueryString();

        $canonical = $activeCategory
            ? route('articles.category', $activeCategory->slug)
            : route('articles');

        if ($articles->currentPage() > 1 && !$search && $sort === 'newest') {
            $canonical .= '?page=' . $articles->currentPage();
        }

        $pageSuffix = $articles->currentPage() > 1 ? " - Halaman {$articles->currentPage()}" : '';
        $isFilteredQuery = (bool) ($search || $sort !== 'newest' || $request->has('kategori'));

        // Build exact BreadcrumbList matching articles/index.blade.php
        $breadcrumbItems = [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Artikel', 'url' => route('articles')],
        ];
        if ($activeCategory) {
            if ($activeCategory->parent) {
                $breadcrumbItems[] = [
                    'name' => $activeCategory->parent->name,
                    'url'  => route('articles.category', $activeCategory->parent->slug),
                ];
            }
            $breadcrumbItems[] = [
                'name' => $activeCategory->name,
                'url'  => route('articles.category', $activeCategory->slug),
            ];
        }

        if ($activeCategory || $isFilteredQuery || $articles->currentPage() > 1) {
            if ($activeCategory) {
                $title = ($activeCategory->meta_title ?: "{$activeCategory->name} - Blog & Insight | HVM Digital") . $pageSuffix;
                $description = $activeCategory->meta_description
                    ?: ($activeCategory->description ?: "Pelajari strategi digital marketing, website, dan optimasi SEO khusus kategori {$activeCategory->name} ({$articles->total()} artikel tersedia) bersama HVM Digital.") . ($pageSuffix ? " Halaman {$articles->currentPage()}." : '');
            } elseif ($search) {
                $title = "Hasil Pencarian: {$search} - Artikel | HVM Digital{$pageSuffix}";
                $description = "Daftar artikel dan panduan digital marketing untuk kata kunci {$search} dari tim HVM Digital.";
            } else {
                $baseTitle = setting('articles_meta_title', 'Blog & Insight - HVM Digital | Tips Digital Marketing');
                $baseDesc  = setting('articles_meta_description', 'Kumpulan artikel edukatif, insight terbaru seputar digital marketing, teknologi, dan panduan optimasi bisnis.');
                $title = "{$baseTitle}{$pageSuffix}";
                $description = "{$baseDesc} (Halaman {$articles->currentPage()}).";
            }

            $seo = $this->seo->generate([
                'title'       => $title,
                'description' => $description,
                'canonical'   => $canonical,
                'robots'      => $isFilteredQuery ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1',
                'schemas'     => [
                    $this->schema->organization(),
                    $this->schema->webPage($canonical, $title, $description, $breadcrumbItems),
                    $this->schema->breadcrumb($breadcrumbItems),
                ],
            ]);
        } else {
            $seo = $this->seo->forPage('articles', [
                'title'       => setting('articles_meta_title', 'Blog & Insight - HVM Digital | Tips Digital Marketing'),
                'description' => setting('articles_meta_description', 'Tips, strategi, dan insight digital marketing, pembuatan website, dan IT solution dari tim HVM Digital.'),
                'canonical'   => $canonical,
                'schemas'     => [
                    $this->schema->organization(),
                    $this->schema->breadcrumb($breadcrumbItems),
                ],
            ]);
        }

        $paginationPrevUrl = $articles->previousPageUrl();
        $paginationNextUrl = $articles->nextPageUrl();

        $websitePortfolios = $this->isWebsiteRelatedCategory($activeCategory)
            ? Portfolio::active()->with(['services', 'service'])->forWebsiteLanding()->take(8)->get()
            : collect();

        return view('articles.index', compact(
            'seo', 'articles', 'search',
            'parentCategories', 'activeCategory', 'sort',
            'paginationPrevUrl', 'paginationNextUrl', 'websitePortfolios'
        ));
    }

    public function show(Article $article): View
    {
        if ($article->status !== 'published') {
            abort(404);
        }

        $article->load('articleCategory.parent');

        $related = Article::published()
            ->where('id', '!=', $article->id)
            ->where(function ($q) use ($article) {
                if ($article->article_category_id) {
                    $q->where('article_category_id', $article->article_category_id);
                } elseif ($article->category) {
                    $q->where('category', $article->category);
                }
            })
            ->latest('published_at')
            ->take(3)
            ->get();

        if ($related->isEmpty()) {
            $related = Article::published()
                ->where('id', '!=', $article->id)
                ->latest('published_at')
                ->take(3)
                ->get();
        }

        // Normalize FAQs (domain & email consistency + em-dash)
        if ($article->faqs && is_array($article->faqs)) {
            $article->faqs = collect($article->faqs)->map(function ($faq) {
                return [
                    'question' => $this->normalizeArticleText((string) ($faq['question'] ?? '')),
                    'answer'   => $this->normalizeArticleText((string) ($faq['answer'] ?? '')),
                ];
            })->all();
        }

        $seo = $this->seo->forArticle($article);

        // 1. Otomatis lokalisasi gambar base64 & hotlink eksternal ke WebP lokal di storage agar aman & ringan
        $rawContent = (string) ($article->content ?? '');
        if (
            str_contains($rawContent, 'data:image/') ||
            preg_match('/(?:<img\b[^>]*\bsrc=|\!\[[^\]]*\]\()\s*["\']?(?:https?:)?\/\//i', $rawContent)
        ) {
            $cleanedContent = $this->img->localizeInlineImages($rawContent, $article->slug, 5);
            if ($cleanedContent !== $rawContent) {
                $article->content = $cleanedContent;
                $article->updateQuietly(['content' => $cleanedContent]);
                $rawContent = $cleanedContent;
            }
        }

        $parsedHtml = Str::markdown($rawContent);
        $parsedHtml = $this->sanitizeArticleHtml($parsedHtml, (string) $article->title);

        $wordCount = str_word_count(strip_tags($parsedHtml));
        $article->reading_time = max(1, (int) ceil($wordCount / 200));
        $article->word_count   = $wordCount;

        // 2. Server-Side TOC Parser & Heading ID injection
        $toc = [];
        $index = 0;
        $parsedHtml = preg_replace_callback('/<(h[23])\b([^>]*)>(.*?)<\/\1>/is', function ($matches) use (&$toc, &$index) {
            $tag   = strtolower($matches[1]);
            $attrs = $matches[2];
            $inner = $matches[3];
            $plainTitle = trim(strip_tags($inner));
            if ($plainTitle === '') {
                return '';
            }

            if (preg_match('/\bid=(["\'])([^"\']+)\1/i', $attrs, $idMatch)) {
                $id = $idMatch[2];
            } else {
                $id = Str::slug($plainTitle) ?: 'heading-' . $index;
                $attrs = rtrim($attrs) . ' id="' . e($id) . '"';
            }

            $toc[] = [
                'level' => (int) substr($tag, 1),
                'title' => $plainTitle,
                'id'    => $id,
            ];
            $index++;
            return "<{$tag}{$attrs}>{$inner}</{$tag}>";
        }, $parsedHtml);

        // 3. AEO Key Takeaways (Ringkasan TL;DR - bukan duplikat TOC)
        $keyTakeawaysHtml = $this->buildKeyTakeawaysBox($article, $parsedHtml);

        // 4. Clean Baca Juga internal link card
        $bacaJugaHtml = '';
        if ($related->isNotEmpty()) {
            $bacaJuga = $related->first();
            $bacaJugaHtml = '<div class="my-8 p-5 bg-gray-50 dark:bg-[#0d1f15] border-l-4 border-[#009b4b] dark:border-[#9acb03] shadow-sm rounded-r-xl"><span class="font-bold text-black dark:text-[#9acb03]">Baca Juga:</span> <a href="' . e(route('articles.show', $bacaJuga->slug)) . '" class="font-semibold text-black dark:text-white hover:underline underline-offset-4">' . e($this->normalizeArticleText($bacaJuga->title)) . '</a></div>';
        }

        // Inject Key Takeaways before first paragraph safely (no orphan </p>)
        if ($keyTakeawaysHtml !== '') {
            if (preg_match('/<p\b/i', $parsedHtml)) {
                $parsedHtml = preg_replace('/<p\b/i', $keyTakeawaysHtml . '<p', $parsedHtml, 1);
            } else {
                $parsedHtml = $keyTakeawaysHtml . $parsedHtml;
            }
        }

        // Inject Baca Juga cleanly after 3rd complete </p>
        if ($bacaJugaHtml !== '') {
            if (preg_match_all('/<\/p>/i', $parsedHtml, $pMatches, PREG_OFFSET_CAPTURE) && count($pMatches[0]) >= 3) {
                $thirdClose = $pMatches[0][2];
                $insertPos  = $thirdClose[1] + strlen($thirdClose[0]);
                $parsedHtml = substr_replace($parsedHtml, "\n" . $bacaJugaHtml, $insertPos, 0);
            } else {
                $parsedHtml .= "\n" . $bacaJugaHtml;
            }
        }

        // 5. Final HTML cleanup & Core Web Vitals lazy loading on inline images
        $parsedHtml = $this->cleanupHtmlTags($parsedHtml);
        $parsedHtml = preg_replace('/<img(?![^>]*loading=)/i', '<img loading="lazy"', $parsedHtml);
        $parsedHtml = preg_replace('/<img(?![^>]*decoding=)/i', '<img decoding="async"', $parsedHtml);

        $article->parsed_content = $parsedHtml;
        $article->toc = $toc;
        $services = \App\Models\Service::active()->take(6)->get();
        $websitePortfolios = $this->isWebsiteRelatedCategory($article->articleCategory, $article->category)
            ? Portfolio::active()->with(['services', 'service'])->forWebsiteLanding()->take(8)->get()
            : collect();

        return view('articles.show', compact('seo', 'article', 'related', 'services', 'websitePortfolios'));
    }

    private function isWebsiteRelatedCategory(?ArticleCategory $category = null, ?string $fallbackLabel = null): bool
    {
        $parts = array_filter([
            $category?->slug,
            $category?->name,
            $category?->parent?->slug,
            $category?->parent?->name,
            $fallbackLabel,
        ]);

        if (empty($parts)) {
            return false;
        }

        $haystack = strtolower(implode(' ', $parts));
        foreach (['website', 'wordpress', 'aplikasi-web', 'aplikasi web', 'toko online', 'landing page', 'hosting-domain', 'hosting & domain'] as $kw) {
            if (str_contains($haystack, $kw)) {
                return true;
            }
        }

        return false;
    }

    public function incrementView(Article $article): JsonResponse
    {
        if ($article->status !== 'published') {
            return response()->json(['views' => 0], 404);
        }

        $article->incrementViews();
        $article->refresh();

        return response()->json(['views' => (int) $article->views]);
    }

    public function feed(): Response
    {
        $articles = Article::published()->with('articleCategory')->latest()->take(20)->get();
        $siteUrl  = 'https://hvm-digital.id';
        $siteName = setting('site_name', 'HVM Digital');
        $siteDesc = setting('site_description', 'Agensi Digital Marketing & IT Solution Terpercaya di Indonesia.');

        $itemsXml = $articles->map(function ($article) {
            $link = route('articles.show', $article->slug);
            $desc = e($this->normalizeArticleText(strip_tags((string) ($article->meta_description ?: $article->excerpt))));
            $title = e($this->normalizeArticleText($article->title));
            $pubDate = ($article->published_at ?? $article->created_at)?->toRssString() ?? now()->toRssString();
            $cat = e($article->articleCategory?->name ?? $article->category ?? 'Digital Marketing');

            return <<<XML
    <item>
      <title>{$title}</title>
      <link>{$link}</link>
      <guid isPermaLink="true">{$link}</guid>
      <description>{$desc}</description>
      <category>{$cat}</category>
      <pubDate>{$pubDate}</pubDate>
    </item>
XML;
        })->implode("\n");

        $lastBuild = ($articles->first()?->published_at ?? now())->toRssString();
        $feedUrl   = route('articles.feed');
        $safeName  = e($siteName);
        $safeDesc  = e($siteDesc);

        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
  <channel>
    <title>{$safeName} - Artikel &amp; Insight</title>
    <link>{$siteUrl}/artikel</link>
    <description>{$safeDesc}</description>
    <language>id-ID</language>
    <lastBuildDate>{$lastBuild}</lastBuildDate>
    <atom:link href="{$feedUrl}" rel="self" type="application/rss+xml" />
{$itemsXml}
  </channel>
</rss>
XML;

        return response($xml, 200)->header('Content-Type', 'application/rss+xml; charset=utf-8');
    }

    private function normalizeArticleText(string $text): string
    {
        $text = str_replace([' — ', '—', '&mdash;'], [' - ', '-', '-'], $text);
        $text = str_ireplace('bisnis@hvmdigital.id', 'bisnis@hvm-digital.id', $text);
        return (string) preg_replace(
            '/(https?:\/\/(?:www\.)?)hvmdigital\.id\b|(?<![\/@.\w])(?:www\.)?hvmdigital\.id\b/i',
            '$1hvm-digital.id',
            $text
        );
    }

    private function sanitizeArticleHtml(string $html, string $fallbackAlt = 'Ilustrasi Artikel HVM Digital'): string
    {
        // Fix broken markdown links accidentally stored inside HTML href attributes: href="[#id](https://...)"
        $html = preg_replace('/href=(["\'])\[[^\]]+\]\(([^)"\']+)\)\1/i', 'href="$2"', $html);

        // Clean domain & email inconsistencies without modifying social handles like instagram.com/hvmdigital.id
        $html = $this->normalizeArticleText($html);

        // Strip empty <h1> tags (e.g. <h1><br></h1>) & demote any in-body <h1> to <h2>
        $html = preg_replace('/<h1\b[^>]*>(?:\s|<br\s*\/?>|&nbsp;)*<\/h1>/i', '', $html);
        $html = preg_replace('/<(\/?)h1\b([^>]*)>/i', '<$1h2$2>', $html);

        // Pastikan setiap <img> di body memiliki atribut alt deskriptif (fallback judul artikel jika kosong)
        $safeFallbackAlt = e(trim((string) $this->normalizeArticleText($fallbackAlt)) ?: 'Ilustrasi Artikel HVM Digital');
        $html = (string) preg_replace_callback('/<img\b([^>]*)>/i', function (array $m) use ($safeFallbackAlt): string {
            $attrs = $m[1];
            if (preg_match('/\balt=(["\'])(.*?)\1/i', $attrs, $am)) {
                if (trim(html_entity_decode($am[2], ENT_QUOTES, 'UTF-8')) !== '') {
                    return '<img' . $attrs . '>';
                }
                $attrs = preg_replace('/\balt=(["\'])(.*?)\1/i', ' alt="' . $safeFallbackAlt . '"', $attrs, 1);
                return '<img' . $attrs . '>';
            }
            return '<img' . rtrim($attrs) . ' alt="' . $safeFallbackAlt . '">';
        }, $html);

        $html = $this->cleanupHtmlTags($html);

        // Upgrade standalone paragraph images (tunggal atau sejajar samping) ke <figure>/<figcaption> semantik
        return (string) preg_replace_callback(
            '/<p\b[^>]*>\s*((?:(?:<a\b[^>]*>\s*)?<img\b[^>]*>(?:\s*<\/a>)?(?:\s|&nbsp;|<br\s*\/?>)*)+)<\/p>/i',
            function (array $m): string {
                $block = $m[1];
                if (!preg_match_all('/(?:<a\b[^>]*>\s*)?<img\b[^>]*>(?:\s*<\/a>)?/i', $block, $itemMatches)) {
                    return $m[0];
                }

                $items = $itemMatches[0];
                $buildFigure = function (string $itemHtml, bool $inRow): string {
                    $caption = '';
                    if (preg_match('/<img\b[^>]*\balt=(["\'])(.*?)\1/i', $itemHtml, $am)) {
                        $caption = trim(html_entity_decode($am[2], ENT_QUOTES, 'UTF-8'));
                    }

                    $widthCss = '';
                    if (preg_match('/\bstyle=(["\'])[^"\']*\bwidth\s*:\s*([0-9]+(?:\.[0-9]+)?%)/i', $itemHtml, $wm)) {
                        $widthCss = $wm[2];
                    } elseif (preg_match('/\bwidth=(["\'])([0-9]+(?:\.[0-9]+)?%)\1/i', $itemHtml, $wm)) {
                        $widthCss = $wm[2];
                    }

                    // Bersihkan inline float/width agar grid responsif di mobile tidak pecah
                    $cleanItem = $itemHtml;
                    if ($inRow) {
                        $cleanItem = (string) preg_replace('/\s*\bstyle=(["\'])[^"\']*\1/i', '', $cleanItem);
                        $cleanItem = (string) preg_replace('/\s*\bwidth=(["\'])[0-9.]+%\1/i', '', $cleanItem);
                    }

                    $figAttr = $inRow
                        ? ($widthCss !== '' ? ' style="--img-w: ' . e($widthCss) . ';"' : '')
                        : ' class="my-6"';

                    $fig = '<figure' . $figAttr . '>' . $cleanItem;
                    if ($caption !== '') {
                        $fig .= '<figcaption class="mt-2 text-center text-xs text-black/60 dark:text-white/50 font-light">' . e($caption) . '</figcaption>';
                    }
                    $fig .= '</figure>';
                    return $fig;
                };

                if (count($items) === 1) {
                    return $buildFigure($items[0], false);
                }

                $figures = array_map(fn (string $it) => $buildFigure($it, true), $items);
                return '<div class="hvm-img-row">' . implode('', $figures) . '</div>';
            },
            $html
        );
    }

    private function cleanupHtmlTags(string $html): string
    {
        // Remove empty paragraphs and orphan closing </p> after block elements
        $html = preg_replace('/<p\b[^>]*>(?:\s|<br\s*\/?>|&nbsp;)*<\/p>/i', '', $html);
        $html = preg_replace('/(<\/(?:div|section|blockquote|figure|ul|ol|table|h[1-6])>)\s*<\/p>/i', '$1', $html);
        $html = preg_replace('/<p\b[^>]*>\s*(<(?:div|section|blockquote|figure|ul|ol|table|h[1-6])\b)/i', '$1', $html);
        return $html;
    }

    private function buildKeyTakeawaysBox(Article $article, string $parsedHtml): string
    {
        $bullets = [];

        // 1. Prioritas: Key Takeaways manual dari Admin CMS (3-5 poin fakta lengkap)
        if (!empty($article->key_takeaways) && is_array($article->key_takeaways)) {
            foreach ($article->key_takeaways as $point) {
                $cleanPoint = trim($this->normalizeArticleText(strip_tags((string) $point)));
                if ($cleanPoint !== '') {
                    $bullets[] = $cleanPoint;
                }
            }
        }

        // 2. Fallback otomatis: hanya kalimat fakta utuh (tidak pernah terpotong "..." dan tidak berakhiran ":")
        if (count($bullets) < 2) {
            if (!empty($article->excerpt)) {
                $cleanExcerpt = trim($this->normalizeArticleText(strip_tags($article->excerpt)));
                if ($cleanExcerpt !== '' && !str_ends_with($cleanExcerpt, ':') && mb_strlen($cleanExcerpt) <= 220) {
                    $bullets[] = $cleanExcerpt;
                } elseif (preg_match('/^(.{40,210}?[.!?])(?:\s|$)/u', $cleanExcerpt, $exSent)) {
                    $bullets[] = trim($exSent[1]);
                }
            }

            if (preg_match_all('/<h2\b[^>]*>.*?<\/h2>\s*<p\b[^>]*>(.*?)<\/p>/is', $parsedHtml, $secMatches)) {
                foreach ($secMatches[1] as $rawParagraph) {
                    if (count($bullets) >= 4) {
                        break;
                    }
                    $plain = trim(preg_replace('/\s+/', ' ', strip_tags($rawParagraph)));
                    if (mb_strlen($plain) < 40 || str_ends_with($plain, ':')) {
                        continue;
                    }
                    if (preg_match('/^(.{40,220}?[.!?])(?:\s|$)/u', $plain, $sentMatch)) {
                        $cand = trim($sentMatch[1]);
                        if (!str_ends_with($cand, ':')) {
                            $bullets[] = $cand;
                        }
                    }
                }
            }

            if (count($bullets) < 2 && !empty($article->faqs) && is_array($article->faqs)) {
                foreach ($article->faqs as $faq) {
                    if (count($bullets) >= 4) {
                        break;
                    }
                    $ans = trim($this->normalizeArticleText(strip_tags((string) ($faq['answer'] ?? ''))));
                    if ($ans !== '' && !str_ends_with($ans, ':')) {
                        if (preg_match('/^(.{40,220}?[.!?])(?:\s|$)/u', $ans, $faqSent)) {
                            $bullets[] = trim($faqSent[1]);
                        } elseif (mb_strlen($ans) <= 220) {
                            $bullets[] = $ans;
                        }
                    }
                }
            }
        }

        $bullets = array_values(array_unique(array_filter($bullets)));
        if (count($bullets) < 2) {
            return '';
        }

        $itemsHtml = collect($bullets)
            ->map(fn ($b) => '<li>' . e($b) . '</li>')
            ->implode('');

        return '<div id="key-takeaways" class="my-8 p-6 bg-gradient-to-br from-gray-50 to-white dark:bg-none dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/20 shadow-sm rounded-2xl">'
            . '<h2 class="font-bold text-base sm:text-lg text-black dark:text-[#9acb03] mb-3 mt-0 flex items-center gap-2">'
            . '<svg class="w-5 h-5 shrink-0 text-[#009b4b] dark:text-[#9acb03]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>'
            . '<span>Ringkasan Utama</span>'
            . '</h2>'
            . '<ul class="list-disc list-inside space-y-2 text-sm text-black/80 dark:text-gray-300 leading-relaxed mb-0">'
            . $itemsHtml
            . '</ul>'
            . '</div>';
    }
}
