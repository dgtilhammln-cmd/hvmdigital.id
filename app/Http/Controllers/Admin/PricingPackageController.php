<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PricingPackage;
use Illuminate\Http\Request;

class PricingPackageController extends Controller
{
    public function index(Request $request)
    {
        $activeCategory = $request->query('category', 'all');
        $categories     = PricingPackage::CATEGORIES;

        $query = PricingPackage::query()
            ->orderByRaw("CASE category WHEN 'website' THEN 1 WHEN 'seo' THEN 2 WHEN 'ads' THEN 3 WHEN 'meta-ads' THEN 4 ELSE 5 END")
            ->orderBy('order');

        if ($activeCategory !== 'all' && array_key_exists($activeCategory, $categories)) {
            $query->where('category', $activeCategory);
        } else {
            $activeCategory = 'all';
        }

        $packages = $query->get();

        $counts = PricingPackage::selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return view('admin.pricing_packages.index', compact('packages', 'categories', 'activeCategory', 'counts'));
    }

    public function create(Request $request)
    {
        $categories      = PricingPackage::CATEGORIES;
        $defaultCategory = array_key_exists((string) $request->query('category'), $categories)
            ? (string) $request->query('category')
            : 'website';

        return view('admin.pricing_packages.create', compact('categories', 'defaultCategory'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePackage($request);

        PricingPackage::create($validated);

        return redirect()
            ->route('admin.pricing_packages.index', ['category' => $validated['category']])
            ->with('success', 'Paket harga berhasil ditambahkan.');
    }

    public function edit(PricingPackage $pricingPackage)
    {
        $categories = PricingPackage::CATEGORIES;
        return view('admin.pricing_packages.edit', compact('pricingPackage', 'categories'));
    }

    public function update(Request $request, PricingPackage $pricingPackage)
    {
        $validated = $this->validatePackage($request);

        $pricingPackage->update($validated);

        return redirect()
            ->route('admin.pricing_packages.index', ['category' => $validated['category']])
            ->with('success', 'Paket harga berhasil diperbarui.');
    }

    public function destroy(PricingPackage $pricingPackage)
    {
        $category = $pricingPackage->category ?? 'website';
        $pricingPackage->delete();

        return redirect()
            ->route('admin.pricing_packages.index', ['category' => $category])
            ->with('success', 'Paket harga berhasil dihapus.');
    }

    private function validatePackage(Request $request): array
    {
        $validated = $request->validate([
            'category'       => 'required|in:website,seo,ads,meta-ads',
            'name'           => 'required|string|max:255',
            'price'          => 'required|string|max:255',
            'original_price' => 'nullable|string|max:255',
            'discount_badge' => 'nullable|string|max:50',
            'price_unit'     => 'nullable|string|max:50',
            'price_note'     => 'nullable|string|max:120',
            'description'    => 'nullable|string',
            'features'       => 'nullable|array',
            'is_popular'     => 'boolean',
            'button_text'    => 'required|string|max:255',
            'wa_message'     => 'nullable|string',
            'theme_style'    => 'required|in:starter,professional,enterprise,custom',
            'order'          => 'required|integer',
        ]);

        $validated['is_popular'] = $request->has('is_popular');

        if (isset($validated['features']) && is_array($validated['features'])) {
            $validated['features'] = array_values(array_filter(
                $validated['features'],
                fn ($v) => is_string($v) && trim($v) !== ''
            ));
        } else {
            $validated['features'] = [];
        }

        return $validated;
    }
}
