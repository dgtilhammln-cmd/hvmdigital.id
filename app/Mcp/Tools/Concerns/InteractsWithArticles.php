<?php

namespace App\Mcp\Tools\Concerns;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\User;
use App\Services\ImageService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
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
        if (
            str_contains($clean, 'data:image/') ||
            preg_match('/(?:<img\b[^>]*\bsrc=|\!\[[^\]]*\]\()\s*["\']?(?:https?:)?\/\//i', $clean)
        ) {
            $clean = app(ImageService::class)->localizeInlineImages($clean, $slugHint, 12);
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
            'featured_image'      => $article->featured_image,
            'featured_image_url'  => $article->featured_image ? $this->cleanPublicUrl(url('storage/' . ltrim($article->featured_image, '/'))) : null,
            'featured_image_alt'  => $article->featured_image_alt,
            'og_image_url'        => $article->og_image ? $this->cleanPublicUrl(url('storage/' . ltrim($article->og_image, '/'))) : null,
            'meta_title'          => $article->getRawOriginal('meta_title'),
            'meta_description'    => $article->getRawOriginal('meta_description'),
            'published_at'        => $article->published_at?->toIso8601String(),
            'updated_at'          => $article->updated_at?->toIso8601String(),
            'preview_url'         => $this->cleanPublicUrl(route('articles.show', $article->slug)),
            'admin_edit_url'      => $this->cleanPublicUrl(route('admin.articles.edit', $article)),
        ];
    }

    /**
     * Proses upload/assign thumbnail (featured_image + thumb) dan og_image dari request MCP.
     *
     * @return array<string, mixed>
     */
    protected function resolveMcpFeaturedAndOgImages(array $validated, string $slugHint): array
    {
        $result = [];
        $imgService = app(ImageService::class);

        $featuredB64  = $validated['featured_image_base64'] ?? null;
        $featuredUrl  = $validated['featured_image_url'] ?? null;
        $featuredPath = $validated['featured_image_path'] ?? null;

        if (!empty($featuredB64) || !empty($featuredUrl)) {
            $altHint = trim((string) ($validated['featured_image_alt'] ?? ''));
            $customName = $altHint !== '' ? Str::slug($altHint) : $slugHint;
            $saved = $imgService->uploadFromBase64OrUrl(
                $featuredB64,
                $featuredUrl,
                'articles',
                1920,
                80,
                $customName ?: $slugHint,
                true
            );
            $result['featured_image']       = $saved['path'];
            $result['featured_image_thumb'] = $saved['thumb_path'];
        } elseif (!empty($featuredPath)) {
            $cleanPath = $this->validateSafeArticleStoragePath($featuredPath);
            $result['featured_image'] = $cleanPath;
            $dir = dirname($cleanPath);
            $thumbCandidate = ($dir === '.' ? '' : $dir . '/') . 'thumb_' . basename($cleanPath);
            $result['featured_image_thumb'] = Storage::disk('public')->exists($thumbCandidate)
                ? $thumbCandidate
                : $cleanPath;
        }

        if (array_key_exists('featured_image_alt', $validated)) {
            $alt = $this->cleanEditorialText($validated['featured_image_alt']);
            $result['featured_image_alt'] = ($alt !== null && trim($alt) !== '') ? trim($alt) : null;
        }

        $ogB64  = $validated['og_image_base64'] ?? null;
        $ogUrl  = $validated['og_image_url'] ?? null;
        $ogPath = $validated['og_image_path'] ?? null;

        if (!empty($ogB64) || !empty($ogUrl)) {
            $savedOg = $imgService->uploadFromBase64OrUrl(
                $ogB64,
                $ogUrl,
                'articles/og',
                1200,
                85,
                $slugHint . '-og',
                false
            );
            $result['og_image'] = $savedOg['path'];
        } elseif (!empty($ogPath)) {
            $result['og_image'] = $this->validateSafeArticleStoragePath($ogPath);
        }

        return $result;
    }

    /**
     * Pastikan path relatif storage artikel aman (tidak keluar folder articles/ dan file benar ada).
     */
    protected function validateSafeArticleStoragePath(string $path): string
    {
        $normalized = ltrim(str_replace('\\', '/', trim($path)), '/');
        if (str_starts_with($normalized, 'storage/')) {
            $normalized = substr($normalized, 8);
        }

        if (str_contains($normalized, '..') || !str_starts_with($normalized, 'articles/')) {
            throw new \InvalidArgumentException('Path gambar harus berada di dalam direktori articles/.');
        }
        if (!Storage::disk('public')->exists($normalized)) {
            throw new \InvalidArgumentException("File gambar '{$normalized}' tidak ditemukan di storage publik.");
        }

        return $normalized;
    }

    /**
     * Ambil user yang sedang terautentikasi via OAuth/Guard pada request MCP saat ini.
     */
    protected function resolveMcpActor(): ?User
    {
        $user = Auth::guard('api')->user() ?: Auth::user();
        return $user instanceof User ? $user : null;
    }

    /**
     * Catat audit aktivitas editorial MCP untuk pelacakan tim & anak magang.
     */
    protected function logMcpAction(string $action, array $context = []): void
    {
        $actor = $this->resolveMcpActor();
        Log::info('MCP_EDITORIAL_ACTION', array_merge([
            'action'    => $action,
            'user_id'   => $actor?->id,
            'user_name' => $actor?->name ?? 'System Token',
            'user_role' => $actor?->role ?? 'admin_token',
        ], $context));
    }

    /**
     * Siapkan payload atribut kategori yang bersih & konsisten untuk Create/UpdateCategoryTool.
     *
     * @return array<string, mixed>
     */
    protected function prepareCategoryAttributes(array $validated): array
    {
        $attrs = [];

        foreach (['name', 'description', 'meta_title', 'meta_description'] as $textField) {
            if (array_key_exists($textField, $validated)) {
                $cleaned = $this->cleanEditorialText($validated[$textField] !== null ? (string) $validated[$textField] : null);
                $attrs[$textField] = $cleaned !== null ? trim($cleaned) : null;
            }
        }

        if (array_key_exists('slug', $validated) && !empty($validated['slug'])) {
            $attrs['slug'] = Str::slug((string) $validated['slug']);
        }
        if (array_key_exists('parent_id', $validated)) {
            $attrs['parent_id'] = $validated['parent_id'] ?: null;
        }
        if (array_key_exists('color', $validated)) {
            $attrs['color'] = $validated['color'] ? trim((string) $validated['color']) : null;
        }
        if (array_key_exists('sort_order', $validated) && $validated['sort_order'] !== null) {
            $attrs['sort_order'] = (int) $validated['sort_order'];
        }
        if (array_key_exists('is_active', $validated) && $validated['is_active'] !== null) {
            $attrs['is_active'] = (bool) $validated['is_active'];
        }

        return $attrs;
    }

    /**
     * Format ringkasan kategori konsisten untuk response MCP.
     *
     * @return array<string, mixed>
     */
    protected function formatCategoryPayload(ArticleCategory $category): array
    {
        $category->loadMissing('parent');

        return [
            'id'               => $category->id,
            'name'             => $category->name,
            'slug'             => $category->slug,
            'parent_id'        => $category->parent_id,
            'parent_name'      => $category->parent?->name,
            'description'      => $category->description,
            'meta_title'       => $category->getRawOriginal('meta_title'),
            'meta_description' => $category->meta_description,
            'color'            => $category->color,
            'sort_order'       => (int) ($category->sort_order ?? 0),
            'is_active'        => (bool) $category->is_active,
            'url'              => $this->cleanPublicUrl(route('articles.category', $category->slug)),
        ];
    }
}
