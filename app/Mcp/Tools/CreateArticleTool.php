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
                'faqs'                  => 'nullable|array|max:12',
                'faqs.*.question'       => 'required_with:faqs|string|max:255',
                'faqs.*.answer'         => 'required_with:faqs|string',
                'entity_about'          => 'nullable|array',
                'featured_image_base64' => 'nullable|string',
                'featured_image_url'    => 'nullable|url|max:1000',
                'featured_image_path'   => 'nullable|string|max:255',
                'featured_image_alt'    => 'nullable|string|max:255',
                'og_image_base64'       => 'nullable|string',
                'og_image_url'          => 'nullable|url|max:1000',
                'og_image_path'         => 'nullable|string|max:255',
            ]);
        } catch (ValidationException $e) {
            return Response::error('Validasi gagal: ' . collect($e->errors())->flatten()->implode('; '));
        }

        $actor = $this->resolveMcpActor();
        $isIntern = $actor && $actor->isIntern();

        $requestedStatus = $validated['status'] ?? 'draft';
        $status = $isIntern ? 'draft' : $requestedStatus;
        $statusForcedDraft = $isIntern && $requestedStatus === 'published';

        $defaultAuthor = $actor?->name ?: 'Tim HVM Digital';
        $authorName = $isIntern
            ? $defaultAuthor
            : (trim((string) ($validated['author_name'] ?? $defaultAuthor)) ?: $defaultAuthor);

        $slugHint = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        $payload = [
            'title'            => $this->cleanEditorialText($validated['title']),
            'excerpt'          => $this->cleanEditorialText($validated['excerpt'] ?? null),
            'content'          => $this->sanitizeMcpContent($validated['content'] ?? '', $slugHint),
            'tags'             => $validated['tags'] ?? null,
            'status'           => $status,
            'author_name'      => $authorName,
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

        try {
            $payload = array_merge($payload, $this->resolveCategoryFields($validated));
            $payload = array_merge($payload, $this->resolveMcpFeaturedAndOgImages($validated, $slugHint));
        } catch (\Throwable $e) {
            return Response::error('Gagal memproses gambar thumbnail/OG: ' . $e->getMessage());
        }

        $article = Article::create($payload);
        $article->refresh();

        $this->logMcpAction('create_article', [
            'article_id' => $article->id,
            'status'     => $article->status,
            'forced'     => $statusForcedDraft,
        ]);

        $msg = $statusForcedDraft
            ? 'Artikel berhasil dibuat sebagai DRAFT (role Magang memerlukan persetujuan Admin untuk publikasi).'
            : 'Artikel berhasil dibuat.';

        return Response::json([
            'success' => true,
            'message' => $msg,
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
            'featured_image_base64' => $schema->string()
                ->description('Opsional data gambar base64/data-URI untuk thumbnail utama (otomatis dikonversi WebP + thumb 400px).'),
            'featured_image_url' => $schema->string()
                ->max(1000)
                ->description('Opsional URL gambar publik HTTP/HTTPS untuk thumbnail utama artikel.'),
            'featured_image_path' => $schema->string()
                ->max(255)
                ->description('Opsional path storage hasil tool upload_article_image (purpose=featured), contoh: articles/judul_abc123.webp.'),
            'featured_image_alt' => $schema->string()
                ->max(255)
                ->description('Opsional Alt Text SEO dan keterangan gambar thumbnail utama artikel.'),
            'og_image_base64' => $schema->string()
                ->description('Opsional gambar base64 khusus Open Graph social share.'),
            'og_image_url' => $schema->string()
                ->max(1000)
                ->description('Opsional URL gambar khusus Open Graph social share.'),
            'og_image_path' => $schema->string()
                ->max(255)
                ->description('Opsional path storage hasil upload_article_image (purpose=og).'),
        ];
    }
}
