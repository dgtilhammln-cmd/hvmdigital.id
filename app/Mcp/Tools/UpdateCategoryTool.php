<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\InteractsWithArticles;
use App\Models\ArticleCategory;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('update_category')]
#[Description('Memperbarui detail kategori artikel yang sudah ada berdasarkan ID kategori (nama, deskripsi, parent_id, meta SEO, urutan, atau status aktif). Role Magang tidak diizinkan mengubah kategori.')]
class UpdateCategoryTool extends Tool
{
    use InteractsWithArticles;

    public function handle(Request $request): Response
    {
        $actor = $this->resolveMcpActor();
        if ($actor && $actor->isIntern()) {
            return Response::error('Akses ditolak: akun role Magang tidak diizinkan mengubah kategori.');
        }

        $id = $request->get('id');
        if (!$id || !is_numeric($id)) {
            return Response::error('Parameter id kategori wajib diisi dan berupa angka.');
        }

        $category = ArticleCategory::find((int) $id);
        if (!$category) {
            return Response::error("Kategori dengan ID {$id} tidak ditemukan.");
        }

        try {
            $validated = $request->validate([
                'id'               => 'required|integer|min:1',
                'name'             => 'sometimes|required|string|max:120',
                'slug'             => 'nullable|string|max:140|unique:article_categories,slug,' . $category->id,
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

        if (array_key_exists('parent_id', $validated) && (int) $validated['parent_id'] === (int) $category->id) {
            return Response::error('Kategori tidak boleh menjadi induk (parent_id) dari dirinya sendiri.');
        }

        $attrs = $this->prepareCategoryAttributes($validated);
        if ($attrs === []) {
            return Response::error('Tidak ada perubahan kategori yang dikirim.');
        }

        $category->update($attrs);
        $category->refresh();

        $this->logMcpAction('update_category', [
            'category_id'   => $category->id,
            'category_name' => $category->name,
        ]);

        return Response::json([
            'success'  => true,
            'message'  => "Kategori '{$category->name}' berhasil diperbarui.",
            'category' => $this->formatCategoryPayload($category),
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
                ->description('ID kategori artikel yang akan diperbarui.'),
            'name' => $schema->string()
                ->max(120)
                ->description('Nama baru kategori.'),
            'slug' => $schema->string()
                ->max(140)
                ->description('Slug URL baru kategori (opsional).'),
            'parent_id' => $schema->integer()
                ->min(1)
                ->description('ID kategori induk baru (opsional).'),
            'description' => $schema->string()
                ->max(500)
                ->description('Deskripsi kategori.'),
            'meta_title' => $schema->string()
                ->max(60)
                ->description('Meta Title SEO halaman kategori (maks 60 karakter).'),
            'meta_description' => $schema->string()
                ->max(160)
                ->description('Meta Description SEO halaman kategori (maks 160 karakter).'),
            'color' => $schema->string()
                ->max(20)
                ->description('Kode warna hex kategori.'),
            'sort_order' => $schema->integer()
                ->min(0)
                ->description('Urutan tampilan kategori.'),
            'is_active' => $schema->boolean()
                ->description('Status aktif/non-aktif kategori.'),
        ];
    }
}
