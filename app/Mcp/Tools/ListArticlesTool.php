<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\InteractsWithArticles;
use App\Models\Article;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('list_articles')]
#[Description('Mengambil daftar 1 hingga 20 artikel terbaru dari database HVM Digital (ID, judul, slug, status, kategori, tanggal, URL), atau mengambil detail 1 artikel berdasarkan article_id.')]
#[IsReadOnly]
class ListArticlesTool extends Tool
{
    use InteractsWithArticles;

    public function handle(Request $request): Response
    {
        try {
            $validated = $request->validate([
                'article_id'          => 'nullable|integer|min:1',
                'limit'               => 'nullable|integer|min:1|max:20',
                'status'              => 'nullable|in:all,draft,published',
                'article_category_id' => 'nullable|integer|exists:article_categories,id',
                'search'              => 'nullable|string|max:120',
            ]);
        } catch (ValidationException $e) {
            return Response::error('Validasi gagal: ' . collect($e->errors())->flatten()->implode('; '));
        }

        if (!empty($validated['article_id'])) {
            $article = Article::with('articleCategory')->find($validated['article_id']);
            if (!$article) {
                return Response::error("Artikel dengan ID {$validated['article_id']} tidak ditemukan.");
            }

            return Response::json([
                'article' => array_merge($this->formatArticlePayload($article), [
                    'excerpt'       => $article->excerpt,
                    'content'       => $article->content,
                    'tags'          => $article->tags,
                    'meta_keywords' => $article->meta_keywords,
                    'key_takeaways' => $article->key_takeaways,
                    'faqs'          => $article->faqs,
                    'entity_about'  => $article->entity_about,
                ]),
            ]);
        }

        $limit = (int) ($validated['limit'] ?? 15);
        $status = $validated['status'] ?? 'all';

        $query = Article::with('articleCategory')
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->orderByDesc('id');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if (!empty($validated['article_category_id'])) {
            $query->where('article_category_id', $validated['article_category_id']);
        }

        if (!empty($validated['search'])) {
            $term = trim((string) $validated['search']);
            $query->where(function ($q) use ($term): void {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('slug', 'like', "%{$term}%");
            });
        }

        $articles = $query->take($limit)->get()->map(function (Article $article): array {
            return [
                'id'                  => $article->id,
                'title'               => $article->title,
                'slug'                => $article->slug,
                'status'              => $article->status,
                'article_category_id' => $article->article_category_id,
                'category'            => $article->articleCategory?->name ?? $article->category,
                'excerpt_preview'     => Str::limit(strip_tags((string) $article->excerpt), 140),
                'published_at'        => $article->published_at?->toIso8601String(),
                'created_at'          => $article->created_at?->toIso8601String(),
                'preview_url'         => route('articles.show', $article->slug),
            ];
        })->values()->all();

        return Response::json([
            'total'    => count($articles),
            'articles' => $articles,
        ]);
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'article_id' => $schema->integer()
                ->min(1)
                ->description('Opsional: isi dengan ID artikel tertentu untuk membaca detail lengkap termasuk content, faqs, key_takeaways, dan entity_about.'),
            'limit' => $schema->integer()
                ->min(1)
                ->max(20)
                ->default(15)
                ->description('Jumlah artikel terbaru yang ditampilkan (1-20, default 15).'),
            'status' => $schema->string()
                ->enum(['all', 'draft', 'published'])
                ->default('all')
                ->description('Filter status artikel: all, draft, atau published.'),
            'article_category_id' => $schema->integer()
                ->min(1)
                ->description('Opsional: filter berdasarkan ID kategori artikel.'),
            'search' => $schema->string()
                ->max(120)
                ->description('Opsional: cari artikel berdasarkan kata kunci judul atau slug.'),
        ];
    }
}
