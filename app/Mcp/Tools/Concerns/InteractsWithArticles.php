<?php

namespace App\Mcp\Tools\Concerns;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Services\ImageService;
use Illuminate\Support\Str;

trait InteractsWithArticles
{
    /**
     * Bersihkan konten HTML/Markdown artikel MCP sekaligus mengekstrak gambar base64 ke storage.
     */
    protected function sanitizeMcpContent(?string $content, string $slugHint = 'article'): ?string
    {
        if ($content === null) {
            return null;
        }

        $clean = (string) $this->cleanEditorialText($content);
        if (str_contains($clean, 'data:image/')) {
            $clean = app(ImageService::class)->extractInlineDataImages($clean, $slugHint);
        }

        return $clean;
    }

    /**
     * Pastikan URL hasil route() tidak mengandung segmen /public yang tidak diinginkan.
     */
    protected function cleanPublicUrl(string $url): string
    {
        return (string) preg_replace('#^(https?://[^/]+)/public(?=/|$)#i', '$1', $url);
    }
    /**
     * Normalisasi em-dash dan domain lama agar konsisten dengan aturan SEO/GEO HVM Digital.
     */
    protected function cleanEditorialText(?string $text): ?string
    {
        if ($text === null) {
            return null;
        }

        $text = str_replace([' — ', '—', '&mdash;'], [' - ', '-', '-'], $text);
        $text = str_ireplace('bisnis@hvmdigital.id', 'bisnis@hvm-digital.id', $text);

        return (string) preg_replace(
            '/(https?:\/\/(?:www\.)?)hvmdigital\.id\b|(?<![\/@.\w])(?:www\.)?hvmdigital\.id\b/i',
            '$1hvm-digital.id',
            $text
        );
    }

    /**
     * Bersihkan array FAQs agar tidak menyimpan baris kosong.
     */
    protected function normalizeFaqs(mixed $rawFaqs): ?array
    {
        if (!is_array($rawFaqs)) {
            return null;
        }

        $cleaned = [];
        foreach ($rawFaqs as $item) {
            if (!is_array($item)) {
                continue;
            }
            $q = trim((string) $this->cleanEditorialText($item['question'] ?? ''));
            $a = trim((string) $this->cleanEditorialText($item['answer'] ?? ''));
            if ($q !== '' && $a !== '') {
                $cleaned[] = [
                    'question' => Str::limit($q, 255, ''),
                    'answer'   => $a,
                ];
            }
        }

        return $cleaned !== [] ? $cleaned : [];
    }

    /**
     * Bersihkan array Key Takeaways (maks 5 kalimat ringkas untuk AEO).
     */
    protected function normalizeTakeaways(mixed $rawTakeaways): ?array
    {
        if (!is_array($rawTakeaways)) {
            return null;
        }

        $cleaned = collect($rawTakeaways)
            ->map(fn ($line) => trim((string) $this->cleanEditorialText((string) $line)))
            ->filter()
            ->take(5)
            ->values()
            ->all();

        return $cleaned !== [] ? $cleaned : null;
    }

    /**
     * Normalisasi payload entity_about untuk Schema WebPage & Article.
     */
    protected function normalizeEntityAbout(mixed $rawEntity): ?array
    {
        if (!is_array($rawEntity)) {
            return null;
        }

        $splitList = function (mixed $val): array {
            if (is_array($val)) {
                return collect($val)->map(fn ($v) => trim((string) $v))->filter()->values()->all();
            }
            if (is_string($val)) {
                return collect(explode(',', $val))->map(fn ($v) => trim($v))->filter()->values()->all();
            }
            return [];
        };

        $name = trim((string) ($rawEntity['name'] ?? ''));
        $sameAs = $splitList($rawEntity['same_as'] ?? []);
        $mentions = $splitList($rawEntity['mentions'] ?? []);

        if ($name === '' && $sameAs === [] && $mentions === []) {
            return null;
        }

        $type = in_array($rawEntity['type'] ?? '', ['Person', 'Organization', 'Thing'], true)
            ? $rawEntity['type']
            : 'Person';

        return [
            'type'            => $type,
            'name'            => $name,
            'job_title'       => trim((string) ($rawEntity['job_title'] ?? '')),
            'alternate_names' => $splitList($rawEntity['alternate_names'] ?? []),
            'same_as'         => $sameAs,
            'mentions'        => $mentions,
        ];
    }

    /**
     * Sinkronkan relasi article_category_id dengan kolom string category.
     */
    protected function resolveCategoryFields(array $validated, ?Article $existing = null): array
    {
        $result = [];

        if (array_key_exists('article_category_id', $validated)) {
            $catId = $validated['article_category_id'];
            if ($catId === null) {
                $result['article_category_id'] = null;
                if (array_key_exists('category', $validated)) {
                    $result['category'] = $this->cleanEditorialText($validated['category']);
                }
            } else {
                $category = ArticleCategory::find($catId);
                if ($category) {
                    $result['article_category_id'] = $category->id;
                    $result['category'] = $validated['category'] ?? $category->name;
                }
            }
        } elseif (array_key_exists('category', $validated)) {
            $result['category'] = $this->cleanEditorialText($validated['category']);
        } elseif ($existing === null) {
            $result['category'] = 'Digital Marketing';
        }

        return $result;
    }

    /**
     * Format ringkasan artikel konsisten untuk response MCP.
     */
    protected function formatArticlePayload(Article $article): array
    {
        $article->loadMissing('articleCategory');

        return [
            'id'                  => $article->id,
            'title'               => $article->title,
            'slug'                => $article->slug,
            'status'              => $article->status,
            'article_category_id' => $article->article_category_id,
            'category'            => $article->articleCategory?->name ?? $article->category,
            'author_name'         => $article->author_name,
            'meta_title'          => $article->getRawOriginal('meta_title'),
            'meta_description'    => $article->getRawOriginal('meta_description'),
            'published_at'        => $article->published_at?->toIso8601String(),
            'updated_at'          => $article->updated_at?->toIso8601String(),
            'preview_url'         => $this->cleanPublicUrl(route('articles.show', $article->slug)),
            'admin_edit_url'      => $this->cleanPublicUrl(route('admin.articles.edit', $article)),
        ];
    }
}
