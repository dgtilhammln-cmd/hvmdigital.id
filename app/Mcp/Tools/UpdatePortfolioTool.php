<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\InteractsWithPortfolios;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('update_portfolio')]
#[Description('Memperbarui data portofolio yang sudah ada berdasarkan portfolio_id (partial update: cukup kirim field yang ingin diubah beserta layanan/gambar baru bila perlu).')]
class UpdatePortfolioTool extends Tool
{
    use InteractsWithPortfolios;

    public function handle(Request $request): Response
    {
        Portfolio::ensureServiceSchema();

        try {
            $this->ensureCanManagePortfolios();

            $validated = $request->validate([
                'portfolio_id'           => 'required|integer|exists:portfolios,id',
                'title'                  => 'sometimes|required|string|max:255',
                'slug'                   => 'nullable|string|max:255',
                'client'                 => 'nullable|string|max:255',
                'category'               => 'nullable|string|max:100',
                'service_ids'            => 'nullable|array',
                'service_ids.*'          => 'integer|exists:services,id',
                'service_slugs'          => 'nullable|array',
                'service_slugs.*'        => 'string|max:150',
                'description'            => 'nullable|string',
                'tech_specs'             => 'nullable|array|max:16',
                'tech_specs.*.icon'      => 'nullable|string|max:40',
                'tech_specs.*.label'     => 'required_with:tech_specs|string|max:120',
                'tech_specs.*.value'     => 'required_with:tech_specs|string|max:255',
                'url'                    => 'nullable|url|max:255',
                'city'                   => 'nullable|string|max:100',
                'is_active'              => 'nullable|boolean',
                'sort_order'             => 'nullable|integer',
                'featured_image_base64'  => 'nullable|string',
                'featured_image_url'     => 'nullable|url|max:1000',
                'featured_image_path'    => 'nullable|string|max:255',
                'custom_filename'        => 'nullable|string|max:255',
            ]);
        } catch (ValidationException $e) {
            return Response::error('Validasi gagal: ' . collect($e->errors())->flatten()->implode('; '));
        } catch (\Throwable $e) {
            return Response::error($e->getMessage());
        }

        $portfolio = Portfolio::findOrFail($validated['portfolio_id']);
        $updates   = [];

        foreach (['title', 'client', 'category', 'description'] as $textField) {
            if (array_key_exists($textField, $validated)) {
                $val = $validated[$textField];
                $updates[$textField] = $val !== null ? $this->cleanEditorialText((string) $val) : null;
            }
        }

        if (array_key_exists('url', $validated)) {
            $updates['url'] = $validated['url'] ?: null;
        }
        if (array_key_exists('city', $validated)) {
            $updates['city'] = $validated['city'] !== null ? trim((string) $validated['city']) : null;
        }
        if (array_key_exists('is_active', $validated) && $validated['is_active'] !== null) {
            $updates['is_active'] = (bool) $validated['is_active'];
        }
        if (array_key_exists('sort_order', $validated) && $validated['sort_order'] !== null) {
            $updates['sort_order'] = (int) $validated['sort_order'];
        }
        if (array_key_exists('tech_specs', $validated)) {
            $updates['tech_specs'] = $this->normalizePortfolioTechSpecs($validated['tech_specs']);
        }

        if (array_key_exists('slug', $validated) && trim((string) ($validated['slug'] ?? '')) !== '') {
            $updates['slug'] = $this->resolveUniquePortfolioSlug(
                $validated['slug'],
                $updates['url'] ?? $portfolio->url,
                $updates['title'] ?? $portfolio->title,
                $portfolio->id
            );
        }

        $serviceIds = $this->resolvePortfolioServiceIds($validated, false);
        if ($serviceIds !== null) {
            $updates['service_id'] = $serviceIds[0] ?? null;
            if (!array_key_exists('category', $updates) && empty($portfolio->category) && $updates['service_id']) {
                $primarySvc = Service::find($updates['service_id']);
                if ($primarySvc) {
                    $updates['category'] = Str::limit($primarySvc->name, 100, '');
                }
            }
        }

        $slugHint = $updates['slug'] ?? $portfolio->slug;
        try {
            $updates = array_merge($updates, $this->resolveMcpPortfolioImages($validated, $slugHint, $portfolio));
        } catch (\Throwable $e) {
            return Response::error('Gagal memproses gambar portofolio: ' . $e->getMessage());
        }

        if (!empty($updates)) {
            $portfolio->update($updates);
        }
        if ($serviceIds !== null) {
            $portfolio->services()->sync($serviceIds);
        }
        $portfolio->refresh();

        $this->logMcpAction('update_portfolio', [
            'portfolio_id' => $portfolio->id,
            'slug'         => $portfolio->slug,
        ]);

        return Response::json([
            'success'   => true,
            'message'   => 'Portofolio berhasil diperbarui.',
            'portfolio' => $this->formatPortfolioPayload($portfolio, true),
        ]);
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'portfolio_id' => $schema->integer()->min(1)->required()
                ->description('ID portofolio yang akan diperbarui (dapatkan dari list_portfolios).'),
            'title' => $schema->string()->max(255)
                ->description('Judul proyek baru.'),
            'slug' => $schema->string()->max(255)
                ->description('Slug URL baru (dicek unik otomatis bila berubah).'),
            'client' => $schema->string()->max(255)
                ->description('Label sektor/klien baru.'),
            'category' => $schema->string()->max(100)
                ->description('Label kategori proyek baru.'),
            'service_ids' => $schema->array()->items($schema->integer()->min(1))
                ->description('Daftar ID layanan baru (mengganti relasi layanan portofolio).'),
            'service_slugs' => $schema->array()->items($schema->string())
                ->description('Daftar slug layanan baru (mengganti/menambah service_ids).'),
            'description' => $schema->string()
                ->description('Deskripsi baru proyek (fokus perusahaan, Laravel 13, SEO/AEO/GEO).'),
            'tech_specs' => $schema->array()->items(
                $schema->object([
                    'icon'  => $schema->string()->enum(['auto', 'code', 'zap', 'search', 'chart', 'chat', 'target', 'layers', 'shield', 'globe']),
                    'label' => $schema->string()->max(120)->required(),
                    'value' => $schema->string()->max(255)->required(),
                ])
            )->description('Daftar Ringkasan Teknis Web baru (menggantikan list lama).'),
            'city' => $schema->string()->max(100)
                ->description('Kota baru klien.'),
            'url' => $schema->string()->max(255)
                ->description('URL live baru (atau null untuk menyembunyikan domain).'),
            'featured_image_base64' => $schema->string()
                ->description('Upload gambar mockup baru via base64 (rasio 16:10).'),
            'featured_image_url' => $schema->string()->max(1000)
                ->description('Upload gambar mockup baru dari URL publik.'),
            'featured_image_path' => $schema->string()->max(255)
                ->description('Path gambar baru di portfolios/ atau images/portfolio/.'),
            'custom_filename' => $schema->string()->max(255)
                ->description('Opsional nama file WebP baru tanpa ekstensi.'),
            'is_active' => $schema->boolean()
                ->description('Status aktif publikasi (true/false).'),
            'sort_order' => $schema->integer()
                ->description('Urutan tampil baru.'),
        ];
    }
}
