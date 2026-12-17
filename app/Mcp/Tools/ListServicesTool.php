<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\InteractsWithPortfolios;
use App\Models\Service;
use App\Services\ServiceCatalog;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('list_services')]
#[Description('Mengambil daftar seluruh layanan aktif HVM Digital beserta ID, slug, nama, dan kelompok kategorinya. Gunakan sebelum membuat atau memperbarui portofolio agar service_ids / service_slugs valid.')]
#[IsReadOnly]
class ListServicesTool extends Tool
{
    use InteractsWithPortfolios;

    public function handle(Request $request): Response
    {
        ServiceCatalog::ensureSynced();

        $services = Service::active()->get();
        $grouped  = ServiceCatalog::groupServices($services);

        $flat = $services->map(fn (Service $svc) => [
            'id'             => $svc->id,
            'slug'           => $svc->slug,
            'name'           => $svc->name,
            'category_group' => ServiceCatalog::resolveCategoryKey($svc->slug),
        ])->values()->all();

        $groups = collect($grouped)->map(fn (array $g, string $key) => [
            'key'   => $key,
            'title' => $g['title'],
            'count' => $g['items']->count(),
        ])->values()->all();

        return Response::json([
            'total'    => count($flat),
            'groups'   => $groups,
            'services' => $flat,
        ]);
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [];
    }
}
