<?php

namespace App\Mcp\Tools;

use App\Models\ArticleCategory;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('list_categories')]
#[Description('Mengambil daftar kategori artikel HVM Digital yang tersedia beserta ID, slug, dan relasi parent-child agar dapat memilih article_category_id yang valid sebelum membuat atau mengedit artikel.')]
#[IsReadOnly]
class ListCategoriesTool extends Tool
{
    public function handle(Request $request): Response
    {
        $includeInactive = (bool) $request->get('include_inactive', false);

        $query = ArticleCategory::with('parent')
            ->ordered();

        if (!$includeInactive) {
            $query->active();
        }

        $categories = $query->get()->map(fn (ArticleCategory $cat) => [
            'id'                       => $cat->id,
            'name'                     => $cat->name,
            'slug'                     => $cat->slug,
            'parent_id'                => $cat->parent_id,
            'parent_name'              => $cat->parent?->name,
            'is_active'                => (bool) $cat->is_active,
            'published_articles_count' => $cat->article_count,
        ])->values()->all();

        return Response::json([
            'total'      => count($categories),
            'categories' => $categories,
        ]);
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'include_inactive' => $schema->boolean()
                ->default(false)
                ->description('Set true untuk ikut menampilkan kategori non-aktif.'),
        ];
    }
}
