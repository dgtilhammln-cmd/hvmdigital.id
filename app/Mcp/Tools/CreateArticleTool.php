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

#[Name('create_article')]
#[Description('Membuat artikel blog baru di database HVM Digital. Gunakan list_categories terlebih dahulu untuk memilih article_category_id yang valid. Meta Title maksimal 60 karakter (ideal 50-60) dan Meta Description maksimal 160 karakter (ideal 120-160).')]
class CreateArticleTool extends Tool
{
    use InteractsWithArticles;

    public function handle(Request $request): Response
    {
        Article::ensureAeoGeoSchema();

        try {
            $validated = $request->validate([
                'title'               => 'required|string|max:255',
                'slug'                => 'nullable|string|max:255|unique:articles,slug',
                'excerpt'             => 'nullable|string',
                'content'             => 'nullable|string',
                'article_category_id' => 'nullable|integer|exists:article_categories,id',
                'category'            => 'nullable|string|max:100',
                'tags'                => 'nullable|array',
                'tags.*'              => 'string|max:60',
                'status'              => 'nullable|in:draft,published',
                'author_name'         => 'nullable|string|max:100',
                'meta_title'          => 'nullable|string|max:60',
                'meta_description'    => 'nullable|string|max:160',
                'meta_keywords'       => 'nullable|string|max:500',
                'key_takeaways'       => 'nullable|array|max:5',
                'key_takeaways.*'     => 'string|max:400',
                'faqs'                => 'nullable|array|max:12',
                'faqs.*.question'     => 'required_with:faqs|string|max:255',
                'faqs.*.answer'       => 'required_with:faqs|string',
                'entity_about'        => 'nullable|array',
            ]);
        } catch (ValidationException $e) {
            return Response::error('Validasi gagal: ' . collect($e->errors())->flatten()->implode('; '));
        }

        $status = $validated['status'] ?? 'draft';
        $slugHint = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        $payload = [
            'title'            => $this->cleanEditorialText($validated['title']),
            'excerpt'          => $this->cleanEditorialText($validated['excerpt'] ?? null),
            'content'          => $this->sanitizeMcpContent($validated['content'] ?? '', $slugHint),
            'tags'             => $validated['tags'] ?? null,
            'status'           => $status,
            'author_name'      => trim((string) ($validated['author_name'] ?? 'Tim HVM Digital')) ?: 'Tim HVM Digital',
            'meta_title'       => isset($validated['meta_title']) ? $this->cleanEditorialText($validated['meta_title']) : null,
            'meta_description' => isset($validated['meta_description']) ? $this->cleanEditorialText($validated['meta_description']) : null,
            'meta_keywords'    => isset($validated['meta_keywords']) ? $this->cleanEditorialText($validated['meta_keywords']) : null,
            'key_takeaways'    => $this->normalizeTakeaways($validated['key_takeaways'] ?? null),
            'faqs'             => $this->normalizeFaqs($validated['faqs'] ?? null),
            'entity_about'     => $this->normalizeEntityAbout($validated['entity_about'] ?? null),
        ];

        if (!empty($validated['slug'])) {
            $payload['slug'] = Str::slug($validated['slug']);
        }

        if ($status === 'published') {
            $payload['published_at'] = now();
        }

        $payload = array_merge($payload, $this->resolveCategoryFields($validated));

        $article = Article::create($payload);
        $article->refresh();

        return Response::json([
            'success' => true,
            'message' => 'Artikel berhasil dibuat.',
            'article' => $this->formatArticlePayload($article),
        ]);
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'title' => $schema->string()
                ->max(255)
                ->required()
                ->description('Judul utama artikel (tanpa em-dash).'),
            'slug' => $schema->string()
                ->max(255)
                ->description('Opsional slug URL artikel (contoh: strategi-seo-bisnis-lokal). Jika kosong, otomatis di-generate dari title.'),
            'content' => $schema->string()
                ->description('Isi lengkap artikel dalam HTML semantik atau Markdown (disarankan memakai heading <h2>/<h3>, tanpa H1 dan tanpa em-dash).'),
            'excerpt' => $schema->string()
                ->description('Ringkasan singkat artikel (1-2 kalimat).'),
            'article_category_id' => $schema->integer()
                ->min(1)
                ->description('ID kategori valid dari hasil tool list_categories.'),
            'category' => $schema->string()
                ->max(100)
                ->description('Opsional label nama kategori fallback jika article_category_id tidak diisi.'),
            'tags' => $schema->array()
                ->items($schema->string())
                ->description('Opsional daftar tag artikel.'),
            'status' => $schema->string()
                ->enum(['draft', 'published'])
                ->default('draft')
                ->description('Status publikasi: draft (disarankan default) atau published.'),
            'author_name' => $schema->string()
                ->max(100)
                ->default('Tim HVM Digital')
                ->description('Nama penulis artikel (default: Tim HVM Digital).'),
            'meta_title' => $schema->string()
                ->max(60)
                ->description('Judul SEO SERP (idealnya 50-60 karakter, batas maksimum 60 karakter).'),
            'meta_description' => $schema->string()
                ->max(160)
                ->description('Deskripsi SEO SERP (idealnya 120-160 karakter, batas maksimum 160 karakter).'),
            'meta_keywords' => $schema->string()
                ->max(500)
                ->description('Kata kunci meta dipisah koma.'),
            'key_takeaways' => $schema->array()
                ->max(5)
                ->items($schema->string())
                ->description('3-5 kalimat fakta utama ringkas untuk AEO Key Takeaways.'),
            'faqs' => $schema->array()
                ->max(12)
                ->items($schema->object([
                    'question' => $schema->string()->max(255)->required(),
                    'answer'   => $schema->string()->required(),
                ]))
                ->description('Daftar tanya jawab FAQ artikel untuk Schema FAQPage & tampilan FAQ.'),
            'entity_about' => $schema->object([
                'type'            => $schema->string()->enum(['Person', 'Organization', 'Thing'])->default('Person'),
                'name'            => $schema->string()->max(150),
                'job_title'       => $schema->string()->max(150),
                'alternate_names' => $schema->array()->items($schema->string()),
                'same_as'         => $schema->array()->items($schema->string()),
                'mentions'        => $schema->array()->items($schema->string()),
            ])->description('Opsional entitas topik utama untuk GEO Schema (khusus artikel profil tokoh/brand).'),
        ];
    }
}
