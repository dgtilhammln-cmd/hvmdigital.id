<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\InteractsWithPortfolios;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('list_portfolios')]
#[Description('Mengambil daftar portofolio HVM Digital (1-100 item dengan filter search, layanan, atau status aktif) atau membaca detail lengkap 1 portofolio beserta description dan tech_specs berdasarkan portfolio_id atau slug.')]
#[IsReadOnly]
class ListPortfoliosTool extends Tool
{
    use InteractsWithPortfolios;

    public function handle(Request $request): Response
    {
        Portfolio::ensureServiceSchema();

        try {
            $validated = $request->validate([
                'portfolio_id' => 'nullable|integer|min:1',
                'slug'         => 'nullable|string|max:255',
                'limit'        => 'nullable|integer|min:1|max:100',
                'page'         => 'nullable|integer|min:1',
                'is_active'    => 'nullable|in:all,active,inactive',
                'service_slug' => 'nullable|string|max:150',
                'search'       => 'nullable|string|max:120',
            ]);
        } catch (ValidationException $e) {
            return Response::error('Validasi gagal: ' . collect($e->errors())->flatten()->implode('; '));
        }

        if (!empty($validated['portfolio_id']) || !empty($validated['slug'])) {
            $portfolio = !empty($validated['portfolio_id'])
                ? Portfolio::with(['services', 'service'])->find($validated['portfolio_id'])
                : Portfolio::with(['services', 'service'])->where('slug', trim((string) $validated['slug']))->first();

            if (!$portfolio) {
                return Response::error('Portofolio tidak ditemukan.');
            }

            return Response::json([
                'portfolio' => $this->formatPortfolioPayload($portfolio, true),
            ]);
        }

        $limit    = (int) ($validated['limit'] ?? 20);
        $page     = (int) ($validated['page'] ?? 1);
        $isActive = $validated['is_active'] ?? 'all';

        $query = Portfolio::with(['services', 'service'])
            ->orderBy('sort_order')
            ->orderByDesc('id');

        if ($isActive === 'active') {
            $query->where('is_active', true);
        } elseif ($isActive === 'inactive') {
            $query->where('is_active', false);
        }

        if (!empty($validated['service_slug'])) {
            $svc = Service::where('slug', trim((string) $validated['service_slug']))->first();
            if ($svc) {
                $query->forService($svc);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if (!empty($validated['search'])) {
            $term = trim((string) $validated['search']);
            $query->where(function ($q) use ($term): void {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('slug', 'like', "%{$term}%")
                  ->orWhere('client', 'like', "%{$term}%")
                  ->orWhere('city', 'like', "%{$term}%")
                  ->orWhere('category', 'like', "%{$term}%");
            });
        }

        $totalMatching = (clone $query)->count();
        $lastPage      = max(1, (int) ceil($totalMatching / $limit));
        $offset        = ($page - 1) * $limit;

        $items = $query->skip($offset)->take($limit)->get()
            ->map(fn (Portfolio $p) => $this->formatPortfolioPayload($p, false))
            ->values()
            ->all();

        return Response::json([
            'total_returned' => count($items),
            'pagination'     => [
                'page'           => $page,
                'per_page'       => $limit,
                'total_matching' => $totalMatching,
                'last_page'      => $lastPage,
                'has_more'       => $page < $lastPage,
            ],
            'portfolios' => $items,
        ]);
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'portfolio_id' => $schema->integer()->min(1)
                ->description('Isi untuk mengambil detail lengkap 1 portofolio berdasarkan ID.'),
            'slug' => $schema->string()->max(255)
                ->description('Alternatif: ambil detail lengkap 1 portofolio berdasarkan slug.'),
            'limit' => $schema->integer()->min(1)->max(100)->default(20)
                ->description('Jumlah item per halaman (1-100).'),
            'page' => $schema->integer()->min(1)->default(1)
                ->description('Nomor halaman pagination.'),
            'is_active' => $schema->string()->enum(['all', 'active', 'inactive'])->default('all')
                ->description('Filter status publikasi portofolio.'),
            'service_slug' => $schema->string()->max(150)
                ->description('Filter portofolio berdasarkan slug layanan (contoh: jasa-website).'),
            'search' => $schema->string()->max(120)
                ->description('Kata kunci pencarian judul, slug, sektor klien, kategori, atau kota.'),
        ];
    }
}
