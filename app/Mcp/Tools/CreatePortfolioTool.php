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

#[Name('create_portfolio')]
#[Description('Membuat entri portofolio baru di HVM Digital lengkap dengan layanan terkait (service_ids / service_slugs), deskripsi dampak & SEO/AEO/GEO, tech_specs ber-icon, serta screenshot WebP otomatis. Wajib cek list_portfolios dan list_services terlebih dahulu agar tidak terjadi duplikasi.')]
class CreatePortfolioTool extends Tool
{
    use InteractsWithPortfolios;

    public function handle(Request $request): Response
    {
        Portfolio::ensureServiceSchema();

        try {
            $this->ensureCanManagePortfolios();

            $validated = $request->validate([
                'title'                  => 'required|string|max:255',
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

        $title = (string) $this->cleanEditorialText($validated['title']);
        $url   = $validated['url'] ?? null;
        $slug  = $this->resolveUniquePortfolioSlug($validated['slug'] ?? null, $url, $title);

        $serviceIds       = $this->resolvePortfolioServiceIds($validated, true) ?? [];
        $primaryServiceId = $serviceIds[0] ?? null;

        $category = isset($validated['category'])
            ? $this->cleanEditorialText($validated['category'])
            : null;
        if (empty($category) && $primaryServiceId) {
            $primarySvc = Service::find($primaryServiceId);
            if ($primarySvc) {
                $category = Str::limit($primarySvc->name, 100, '');
            }
        }

        $payload = [
            'title'       => $title,
            'slug'        => $slug,
            'client'      => isset($validated['client']) ? $this->cleanEditorialText($validated['client']) : null,
            'category'    => $category,
            'service_id'  => $primaryServiceId,
            'description' => isset($validated['description']) ? $this->cleanEditorialText($validated['description']) : null,
            'tech_specs'  => $this->normalizePortfolioTechSpecs($validated['tech_specs'] ?? null),
            'url'         => $url,
            'city'        => isset($validated['city']) ? trim((string) $validated['city']) : null,
            'is_active'   => array_key_exists('is_active', $validated) && $validated['is_active'] !== null
                ? (bool) $validated['is_active']
                : true,
            'sort_order'  => isset($validated['sort_order']) ? (int) $validated['sort_order'] : 0,
        ];

        try {
            $payload = array_merge($payload, $this->resolveMcpPortfolioImages($validated, $slug));
        } catch (\Throwable $e) {
            return Response::error('Gagal memproses gambar portofolio: ' . $e->getMessage());
        }

        $portfolio = Portfolio::create($payload);
        if (!empty($serviceIds)) {
            $portfolio->services()->sync($serviceIds);
        }
        $portfolio->refresh();

        $this->logMcpAction('create_portfolio', [
            'portfolio_id' => $portfolio->id,
            'slug'         => $portfolio->slug,
        ]);

        return Response::json([
            'success'   => true,
            'message'   => 'Portofolio berhasil dibuat.',
            'portfolio' => $this->formatPortfolioPayload($portfolio, true),
        ]);
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'title' => $schema->string()->max(255)->required()
                ->description('Judul proyek portofolio (tanpa menyebut merek perusahaan klien bila perlu anonimitas, bedakan sub-sektor/fitur bila industri & kota sama).'),
            'slug' => $schema->string()->max(255)
                ->description('Opsional slug URL (/portofolio/{slug}). Kosongkan agar otomatis dibuat dari judul/domain dan dipastikan unik.'),
            'client' => $schema->string()->max(255)
                ->description('Label sektor bisnis atau klien (disarankan memakai label sektor seperti "Sektor Energi Terbarukan Industri" jika rahasia).'),
            'category' => $schema->string()->max(100)
                ->description('Label kategori proyek (otomatis terisi dari layanan utama bila dikosongkan).'),
            'service_ids' => $schema->array()->items($schema->integer()->min(1))
                ->description('Daftar ID layanan dari list_services untuk menghubungkan portofolio ke halaman layanan terkait.'),
            'service_slugs' => $schema->array()->items($schema->string())
                ->description('Alternatif/tambahan slug layanan (mis: ["jasa-website", "search-engine-optimization-seo", "generative-engine-optimization-geo"]).'),
            'description' => $schema->string()
                ->description('Deskripsi proyek yang berfokus pada solusi bisnis perusahaan, Laravel 13, serta struktur SEO, AEO, & GEO friendly (tanpa menyebut vendor hosting/CDN dan tanpa em-dash).'),
            'tech_specs' => $schema->array()->items(
                $schema->object([
                    'icon'  => $schema->string()->enum(['auto', 'code', 'zap', 'search', 'chart', 'chat', 'target', 'layers', 'shield', 'globe'])
                        ->description('Pilihan icon card teknis.'),
                    'label' => $schema->string()->max(120)->required()->description('Nama spesifikasi (hindari hosting/jaringan).'),
                    'value' => $schema->string()->max(255)->required()->description('Nilai spesifikasi (mis: Laravel 13 & PHP 8.3).'),
                ])
            )->description('Daftar Ringkasan Teknis Web ber-icon pada halaman detail portofolio.'),
            'city' => $schema->string()->max(100)
                ->description('Opsional area kota klien (mis: Jakarta, Surabaya, Sidoarjo, Semarang).'),
            'url' => $schema->string()->max(255)
                ->description('Opsional URL live website klien (kosongkan/null jika domain harus dirahasiakan).'),
            'featured_image_base64' => $schema->string()
                ->description('Gambar mockup base64 (ideal 1600x1000 px rasio 16:10, otomatis dikonversi WebP).'),
            'featured_image_url' => $schema->string()->max(1000)
                ->description('URL gambar publik untuk diunduh dan disimpan lokal sebagai WebP.'),
            'featured_image_path' => $schema->string()->max(255)
                ->description('Path relatif gambar hasil upload_portfolio_image (mis: portfolios/file.webp) atau asset default (mis: images/portfolio/portoweb1.webp).'),
            'custom_filename' => $schema->string()->max(255)
                ->description('Opsional nama file WebP SEO-friendly tanpa ekstensi.'),
            'is_active' => $schema->boolean()->default(true)
                ->description('Status tampil di publik (true = aktif).'),
            'sort_order' => $schema->integer()->default(0)
                ->description('Urutan tampil (angka kecil tampil lebih dulu).'),
        ];
    }
}
