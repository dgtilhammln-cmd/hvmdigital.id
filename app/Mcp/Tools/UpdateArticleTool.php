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

#[Name('update_article')]
#[Description('Mengedit konten, metadata SEO/GEO, kategori, atau mengubah status artikel (misalnya draft menjadi published) berdasarkan ID artikel di database HVM Digital.')]
class UpdateArticleTool extends Tool
{
    use InteractsWithArticles;

    public function handle(Request $request): Response
    {
        Article::ensureAeoGeoSchema();

        $id = $request->get('id');
        if (!$id || !is_numeric($id)) {
            return Response::error('Parameter id artikel wajib diisi dan berupa angka.');
        }

        $article = Article::find((int) $id);
        if (!$article) {
            return Response::error("Artikel dengan ID {$id} tidak ditemukan.");
        }

        $actor = $this->resolveMcpActor();
        $isIntern = $actor && $actor->isIntern();
        if ($isIntern && $article->status === 'published') {
            return Response::error('Akses ditolak: akun Magang tidak diizinkan mengubah artikel yang sudah berstatus published.');
        }

        try {
            $validated = $request->validate([
                'id'                  => 'required|integer|min:1',
                'title'               => 'sometimes|required|string|max:255',
                'slug'                => 'nullable|string|max:255|unique:articles,slug,' . $article->id,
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

        $updates = [];
        $slugHint = !empty($validated['slug']) ? Str::slug($validated['slug']) : ($article->slug ?: Str::slug($validated['title'] ?? $article->title));
        $textFields = ['title', 'excerpt', 'content', 'meta_title', 'meta_description', 'meta_keywords'];
        foreach ($textFields as $field) {
            if (array_key_exists($field, $validated)) {
                $updates[$field] = $field === 'content'
                    ? $this->sanitizeMcpContent($validated[$field], $slugHint)
                    : $this->cleanEditorialText($validated[$field]);
            }
        }

        if (array_key_exists('slug', $validated) && !empty($validated['slug'])) {
            $updates['slug'] = Str::slug($validated['slug']);
        }

        if ($isIntern && ($validated['status'] ?? null) === 'published') {
            return Response::error('Akses ditolak: akun Magang hanya dapat menyimpan artikel sebagai draft. Minta Admin/Copywriter untuk menerbitkan.');
        }

        if (array_key_exists('author_name', $validated) && !$isIntern) {
            $updates['author_name'] = trim((string) $validated['author_name']) ?: ($actor?->name ?: 'Tim HVM Digital');
        }

        if (array_key_exists('tags', $validated)) {
            $updates['tags'] = $validated['tags'];
        }

        if (array_key_exists('key_takeaways', $validated)) {
            $updates['key_takeaways'] = $this->normalizeTakeaways($validated['key_takeaways']);
        }

        if (array_key_exists('faqs', $validated)) {
            $updates['faqs'] = $this->normalizeFaqs($validated['faqs']);
        }

        if (array_key_exists('entity_about', $validated)) {
            $updates['entity_about'] = $this->normalizeEntityAbout($validated['entity_about']);
        }

        if (array_key_exists('status', $validated) && $validated['status'] !== null) {
            $updates['status'] = $validated['status'];
            if ($validated['status'] === 'published' && !$article->published_at) {
                $updates['published_at'] = now();
            }
        }

        try {
            $updates = array_merge($updates, $this->resolveCategoryFields($validated, $article));
            $updates = array_merge($updates, $this->resolveMcpFeaturedAndOgImages($validated, $slugHint));
        } catch (\Throwable $e) {
            return Response::error('Gagal memproses gambar thumbnail/OG: ' . $e->getMessage());
        }

        if ($updates === []) {
            return Response::error('Tidak ada field perubahan yang dikirim.');
        }

        $article->update($updates);
        $article->refresh();

        $this->logMcpAction('update_article', [
            'article_id' => $article->id,
            'status'     => $article->status,
        ]);

        return Response::json([
            'success' => true,
            'message' => 'Artikel berhasil diperbarui.',
            'article' => $this->formatArticlePayload($article),
        ]);
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'id' => $schema->integer()
                ->min(1)
                ->required()
                ->description('ID artikel yang akan diedit atau diubah statusnya.'),
            'title' => $schema->string()
                ->max(255)
                ->description('Judul baru artikel.'),
            'slug' => $schema->string()
                ->max(255)
                ->description('Slug URL baru artikel (opsional).'),
            'content' => $schema->string()
                ->description('Konten baru artikel dalam HTML semantik atau Markdown.'),
            'excerpt' => $schema->string()
                ->description('Ringkasan singkat artikel.'),
            'article_category_id' => $schema->integer()
                ->min(1)
                ->description('ID kategori artikel dari list_categories.'),
            'category' => $schema->string()
                ->max(100)
                ->description('Label nama kategori (opsional).'),
            'tags' => $schema->array()
                ->items($schema->string())
                ->description('Daftar tag artikel.'),
            'status' => $schema->string()
                ->enum(['draft', 'published'])
                ->description('Ubah status artikel: draft atau published.'),
            'author_name' => $schema->string()
                ->max(100)
                ->description('Nama penulis artikel.'),
            'meta_title' => $schema->string()
                ->max(60)
                ->description('Meta Title SEO (maksimum 60 karakter, ideal 50-60).'),
            'meta_description' => $schema->string()
                ->max(160)
                ->description('Meta Description SEO (maksimum 160 karakter, ideal 120-160).'),
            'meta_keywords' => $schema->string()
                ->max(500)
                ->description('Kata kunci meta dipisah koma.'),
            'key_takeaways' => $schema->array()
                ->max(5)
                ->items($schema->string())
                ->description('3-5 poin ringkasan fakta AEO.'),
            'faqs' => $schema->array()
                ->max(12)
                ->items($schema->object([
                    'question' => $schema->string()->max(255)->required(),
                    'answer'   => $schema->string()->required(),
                ]))
                ->description('Daftar FAQ artikel.'),
            'entity_about' => $schema->object([
                'type'            => $schema->string()->enum(['Person', 'Organization', 'Thing'])->default('Person'),
                'name'            => $schema->string()->max(150),
                'job_title'       => $schema->string()->max(150),
                'alternate_names' => $schema->array()->items($schema->string()),
                'same_as'         => $schema->array()->items($schema->string()),
                'mentions'        => $schema->array()->items($schema->string()),
            ])->description('Entitas topik utama untuk GEO Schema.'),
            'featured_image_base64' => $schema->string()
                ->description('Data gambar base64/data-URI untuk mengganti thumbnail utama artikel.'),
            'featured_image_url' => $schema->string()
                ->max(1000)
                ->description('URL gambar publik HTTP/HTTPS untuk mengganti thumbnail utama artikel.'),
            'featured_image_path' => $schema->string()
                ->max(255)
                ->description('Path storage hasil upload_article_image (purpose=featured).'),
            'featured_image_alt' => $schema->string()
                ->max(255)
                ->description('Alt Text SEO dan keterangan gambar thumbnail utama.'),
            'og_image_base64' => $schema->string()
                ->description('Gambar base64 khusus Open Graph social share.'),
            'og_image_url' => $schema->string()
                ->max(1000)
                ->description('URL gambar khusus Open Graph social share.'),
            'og_image_path' => $schema->string()
                ->max(255)
                ->description('Path storage hasil upload_article_image (purpose=og).'),
        ];
    }
}
