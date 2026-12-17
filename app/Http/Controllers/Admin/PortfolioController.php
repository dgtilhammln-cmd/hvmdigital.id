<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Service;
use App\Services\ImageService;
use App\Services\ServiceCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    public function __construct(private ImageService $img) {}

    public function index()
    {
        Portfolio::ensureServiceSchema();

        $portfolios = Portfolio::with(['services', 'service'])
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(20);

        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create()
    {
        Portfolio::ensureServiceSchema();
        ServiceCatalog::ensureSynced();

        $groupedServices = ServiceCatalog::groupServices(Service::active()->get());

        return view('admin.portfolios.create', compact('groupedServices'));
    }

    public function store(Request $request)
    {
        Portfolio::ensureServiceSchema();

        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'slug'              => 'nullable|string|max:255|unique:portfolios,slug',
            'client'            => 'nullable|string|max:255',
            'category'          => 'nullable|string|max:100',
            'service_ids'       => 'nullable|array',
            'service_ids.*'     => 'integer|exists:services,id',
            'description'       => 'nullable|string',
            'tech_specs'        => 'nullable|array',
            'tech_specs.*.icon' => 'nullable|string|max:40',
            'tech_specs.*.label'=> 'nullable|string|max:120',
            'tech_specs.*.value'=> 'nullable|string|max:255',
            'url'               => 'nullable|url|max:255',
            'city'              => 'nullable|string|max:100',
            'is_active'         => 'boolean',
            'sort_order'        => 'nullable|integer',
            'featured_image'    => 'nullable|image|max:5120',
            'custom_filename'   => 'nullable|string|max:255',
        ]);

        $serviceIds = array_values(array_unique(array_map('intval', $request->input('service_ids', []))));
        unset($data['service_ids']);

        $data['service_id'] = $serviceIds[0] ?? null;
        $data['is_active']  = $request->boolean('is_active', true);
        $data['tech_specs'] = $this->cleanTechSpecs($request->input('tech_specs', []));
        $data['slug']       = $this->resolveUniqueSlug($request->input('slug'), $request->input('url'), $request->input('title'));

        if (empty($data['category']) && $data['service_id']) {
            $primaryService = Service::find($data['service_id']);
            if ($primaryService) {
                $data['category'] = mb_substr($primaryService->name, 0, 100);
            }
        }

        if ($request->hasFile('featured_image')) {
            $customName = $request->input('custom_filename') ?: 'portofolio-' . $request->title;
            $result = $this->img->uploadAndConvert($request->file('featured_image'), 'portfolios', 1920, 80, $customName);
            $data['featured_image']       = $result['path'];
            $data['featured_image_thumb'] = $result['thumb_path'];
        }

        $portfolio = Portfolio::create($data);
        $portfolio->services()->sync($serviceIds);

        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio berhasil disimpan!');
    }

    public function edit(Portfolio $portfolio)
    {
        Portfolio::ensureServiceSchema();
        ServiceCatalog::ensureSynced();

        $groupedServices    = ServiceCatalog::groupServices(Service::active()->get());
        $selectedServiceIds = $portfolio->getLinkedServiceIds();

        return view('admin.portfolios.edit', compact('portfolio', 'groupedServices', 'selectedServiceIds'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        Portfolio::ensureServiceSchema();

        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'slug'              => 'nullable|string|max:255|unique:portfolios,slug,' . $portfolio->id,
            'client'            => 'nullable|string|max:255',
            'category'          => 'nullable|string|max:100',
            'service_ids'       => 'nullable|array',
            'service_ids.*'     => 'integer|exists:services,id',
            'description'       => 'nullable|string',
            'tech_specs'        => 'nullable|array',
            'tech_specs.*.icon' => 'nullable|string|max:40',
            'tech_specs.*.label'=> 'nullable|string|max:120',
            'tech_specs.*.value'=> 'nullable|string|max:255',
            'url'               => 'nullable|url|max:255',
            'city'              => 'nullable|string|max:100',
            'is_active'         => 'boolean',
            'sort_order'        => 'nullable|integer',
            'featured_image'    => 'nullable|image|max:5120',
            'custom_filename'   => 'nullable|string|max:255',
        ]);

        $serviceIds = array_values(array_unique(array_map('intval', $request->input('service_ids', []))));
        unset($data['service_ids']);

        $data['service_id'] = $serviceIds[0] ?? null;
        $data['is_active']  = $request->boolean('is_active');
        $data['tech_specs'] = $this->cleanTechSpecs($request->input('tech_specs', []));
        $data['slug']       = $this->resolveUniqueSlug($request->input('slug'), $request->input('url'), $request->input('title'), $portfolio->id);

        if (empty($data['category']) && $data['service_id']) {
            $primaryService = Service::find($data['service_id']);
            if ($primaryService) {
                $data['category'] = mb_substr($primaryService->name, 0, 100);
            }
        }

        if ($request->hasFile('featured_image')) {
            if ($portfolio->featured_image) $this->img->delete($portfolio->featured_image);
            $customName = $request->input('custom_filename') ?: 'portofolio-' . $request->title;
            $result = $this->img->uploadAndConvert($request->file('featured_image'), 'portfolios', 1920, 80, $customName);
            $data['featured_image']       = $result['path'];
            $data['featured_image_thumb'] = $result['thumb_path'];
        }

        $portfolio->update($data);
        $portfolio->services()->sync($serviceIds);

        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio berhasil diperbarui!');
    }

    public function destroy(Portfolio $portfolio)
    {
        Portfolio::ensureServiceSchema();

        $portfolio->services()->detach();
        if ($portfolio->featured_image) $this->img->delete($portfolio->featured_image);
        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio berhasil dihapus!');
    }

    private function cleanTechSpecs(mixed $rows): ?array
    {
        if (!is_array($rows)) {
            return null;
        }

        $cleaned = collect($rows)
            ->map(fn ($r) => [
                'icon'  => trim((string) ($r['icon'] ?? 'auto')),
                'label' => trim((string) ($r['label'] ?? '')),
                'value' => trim((string) ($r['value'] ?? '')),
            ])
            ->filter(fn ($r) => $r['label'] !== '' && $r['value'] !== '')
            ->values()
            ->all();

        return !empty($cleaned) ? $cleaned : null;
    }

    private function resolveUniqueSlug(?string $customSlug, ?string $url, string $title, ?int $ignoreId = null): string
    {
        $base = trim((string) $customSlug) !== ''
            ? Str::slug($customSlug)
            : Portfolio::domainSlug($url, $title);

        if ($base === '') {
            $base = 'proyek-hvm-digital';
        }

        $slug = $base;
        $counter = 2;
        while (
            Portfolio::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
