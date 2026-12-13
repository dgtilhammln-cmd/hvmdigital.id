<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\InteractsWithArticles;
use App\Models\ArticleCategory;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('create_category')]
#[Description('Membuat kategori artikel baru (induk atau sub-kategori via parent_id) di database HVM Digital. Jika kategori dengan nama atau slug yang sama sudah ada, akan mengembalikan kategori yang sudah ada agar tidak duplikat. Role Magang tidak diizinkan membuat kategori.')]
class CreateCategoryTool extends Tool
{
    use InteractsWithArticles;

    public function handle(Request $request): Response
    {
        $actor = $this->resolveMcpActor();
        if ($actor && $actor->isIntern()) {
            return Response::error('Akses ditolak: akun role Magang tidak diizinkan membuat kategori baru. Hubungi Admin atau Copywriter.');
        }

        try {
            $validated = $request->validate([
                'name'             => 'required|string|max:120',
                'slug'             => 'nullable|string|max:140|unique:article_categories,slug',
                'parent_id'        => 'nullable|integer|exists:article_categories,id',
                'description'      => 'nullable|string|max:500',
                'meta_title'       => 'nullable|string|max:60',
                'meta_description' => 'nullable|string|max:160',
                'color'            => 'nullable|string|max:20',
                'sort_order'       => 'nullable|integer|min:0',
                'is_active'        => 'nullable|boolean',
            ]);
        } catch (ValidationException $e) {
            return Response::error('Validasi gagal: ' . collect($e->errors())->flatten()->implode('; '));
        }

        $cleanName = trim((string) $this->cleanEditorialText($validated['name']));
        $targetSlug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($cleanName);

        // Cegah duplikasi kategori dengan nama/slug sama
        $existing = ArticleCategory::where('slug', $targetSlug)
            ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($cleanName)])
            ->first();

        if ($existing) {
            return Response::json([
                'success'          => true,
                'already_existed'  => true,
                'message'          => "Kategori '{$existing->name}' sudah tersedia (ID {$existing->id}). Gunakan ID ini pada create_article atau update_article.",
                'category'         => $this->formatCategoryPayload($existing),
            ]);
        }

        $attrs = $this->prepareCategoryAttributes($validated);
        if (!array_key_exists('is_active', $attrs)) {
            $attrs['is_active'] = true;
        }
        if (!array_key_exists('sort_order', $attrs)) {
            $attrs['sort_order'] = 0;
        }

        $category = ArticleCategory::create($attrs);
        $category->refresh();

        $this->logMcpAction('create_category', [
            'category_id'   => $category->id,
            'category_name' => $category->name,
        ]);

        return Response::json([
            'success'         => true,
            'already_existed' => false,
            'message'         => "Kategori '{$category->name}' berhasil dibuat dengan ID {$category->id}.",
            'category'        => $this->formatCategoryPayload($category),
        ]);
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'name' => $schema->string()
                ->max(120)
                ->required()
                ->description('Nama kategori artikel baru (contoh: AI & Otomasi Bisnis).'),
            'slug' => $schema->string()
                ->max(140)
                ->description('Slug URL opsional. Jika kosong otomatis di-generate dari name.'),
            'parent_id' => $schema->integer()
                ->min(1)
                ->description('ID kategori induk opsional (ambil dari list_categories) jika ingin membuat sub-kategori.'),
            'description' => $schema->string()
                ->max(500)
                ->description('Deskripsi singkat kategori (maks 500 karakter, tanpa em-dash).'),
            'meta_title' => $schema->string()
                ->max(60)
                ->description('Meta Title SEO halaman kategori (maks 60 karakter).'),
            'meta_description' => $schema->string()
                ->max(160)
                ->description('Meta Description SEO halaman kategori (maks 160 karakter).'),
            'color' => $schema->string()
                ->max(20)
                ->description('Kode warna hex opsional (contoh: #009b4b).'),
            'sort_order' => $schema->integer()
                ->min(0)
                ->default(0)
                ->description('Urutan tampilan kategori (default 0).'),
            'is_active' => $schema->boolean()
                ->default(true)
                ->description('Status aktif kategori (default true).'),
        ];
    }
}
