<?php

namespace App\Mcp\Tools\Concerns;

use App\Models\Portfolio;
use App\Models\Service;
use App\Services\ImageService;
use App\Services\ServiceCatalog;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait InteractsWithPortfolios
{
    use InteractsWithArticles;

    /**
     * Daftar icon valid untuk Ringkasan Teknis Web portofolio.
     *
     * @var array<int, string>
     */
    protected array $allowedPortfolioSpecIcons = [
        'auto', 'code', 'zap', 'search', 'chart', 'chat', 'target', 'layers', 'shield', 'globe',
    ];

    /**
     * Pastikan aktor OAuth memiliki izin mengakses halaman Portofolio.
     */
    protected function ensureCanManagePortfolios(): void
    {
        $actor = $this->resolveMcpActor();
        if ($actor !== null && !$actor->canAccessPage('portfolios')) {
            throw new \RuntimeException('Forbidden: akun Anda tidak memiliki izin mengelola Portofolio.');
        }
    }

    /**
     * Selesaikan ID layanan dari service_ids dan/atau service_slugs.
     *
     * @return array<int, int>|null Null jika tidak ada field layanan dikirim saat update
     */
    protected function resolvePortfolioServiceIds(array $validated, bool $isCreate = false): ?array
    {
        $hasIds   = array_key_exists('service_ids', $validated);
        $hasSlugs = array_key_exists('service_slugs', $validated);

        if (!$hasIds && !$hasSlugs) {
            return $isCreate ? [] : null;
        }

        ServiceCatalog::ensureSynced();

        $ids = [];
        if ($hasIds && is_array($validated['service_ids'])) {
            $ids = array_map('intval', $validated['service_ids']);
        }

        if ($hasSlugs && is_array($validated['service_slugs']) && $validated['service_slugs'] !== []) {
            $slugs = array_values(array_unique(array_filter(array_map(
                fn ($s) => trim((string) $s),
                $validated['service_slugs']
            ))));
            if ($slugs !== []) {
                $slugIds = Service::whereIn('slug', $slugs)->pluck('id')->all();
                $ids = array_merge($ids, $slugIds);
            }
        }

        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if ($ids === []) {
            return [];
        }

        return Service::whereIn('id', $ids)->pluck('id')->map(fn ($id) => (int) $id)->all();
    }

    /**
     * Hasilkan slug unik portofolio dengan fallback -2, -3 jika sudah ada.
     */
    protected function resolveUniquePortfolioSlug(?string $customSlug, ?string $url, string $title, ?int $ignoreId = null): string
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

    /**
     * Bersihkan array tech_specs portofolio (ikon, tanpa emdash, tanpa info hosting/jaringan).
     */
    protected function normalizePortfolioTechSpecs(mixed $rawSpecs): ?array
    {
        if (!is_array($rawSpecs)) {
            return null;
        }

        $cleaned = [];
        foreach ($rawSpecs as $row) {
            if (!is_array($row)) {
                continue;
            }
            $label = trim((string) $this->cleanEditorialText((string) ($row['label'] ?? '')));
            $value = trim((string) $this->cleanEditorialText((string) ($row['value'] ?? '')));
            if ($label === '' || $value === '') {
                continue;
            }

            $lowerLabel = strtolower($label);
            if (str_contains($lowerLabel, 'hosting') || str_contains($lowerLabel, 'jaringan')) {
                continue;
            }

            $icon = strtolower(trim((string) ($row['icon'] ?? 'auto')));
            if (!in_array($icon, $this->allowedPortfolioSpecIcons, true)) {
                $icon = 'auto';
            }

            $cleaned[] = [
                'icon'  => $icon,
                'label' => Str::limit($label, 120, ''),
                'value' => Str::limit($value, 255, ''),
            ];
        }

        return $cleaned !== [] ? $cleaned : [];
    }

    /**
     * Proses upload atau assignment gambar portofolio (konversi otomatis ke WebP + thumb 400px).
     *
     * @return array<string, mixed>
     */
    protected function resolveMcpPortfolioImages(array $validated, string $slugHint, ?Portfolio $existing = null): array
    {
        $result     = [];
        $imgService = app(ImageService::class);

        $b64  = $validated['featured_image_base64'] ?? null;
        $url  = $validated['featured_image_url'] ?? null;
        $path = $validated['featured_image_path'] ?? null;

        if (!empty($b64) || !empty($url)) {
            $customName = trim((string) ($validated['custom_filename'] ?? ''));
            $saved = $imgService->uploadFromBase64OrUrl(
                $b64,
                $url,
                'portfolios',
                1920,
                80,
                $customName !== '' ? Str::slug($customName) : ('portofolio-' . $slugHint),
                true
            );
            $this->deleteManagedPortfolioImage($existing?->featured_image);
            $result['featured_image']       = $saved['path'];
            $result['featured_image_thumb'] = $saved['thumb_path'];
        } elseif (!empty($path)) {
            $cleanPath = $this->validateSafePortfolioImagePath($path);
            if ($existing && $existing->featured_image !== $cleanPath) {
                $this->deleteManagedPortfolioImage($existing->featured_image);
            }
            $result['featured_image'] = $cleanPath;

            if (str_starts_with($cleanPath, 'portfolios/')) {
                $dir = dirname($cleanPath);
                $thumbCandidate = ($dir === '.' ? '' : $dir . '/') . 'thumb_' . basename($cleanPath);
                $result['featured_image_thumb'] = Storage::disk('public')->exists($thumbCandidate)
                    ? $thumbCandidate
                    : $cleanPath;
            } else {
                $result['featured_image_thumb'] = $cleanPath;
            }
        }

        return $result;
    }

    /**
     * Validasi path gambar lokal portofolio (mendukung portfolios/... di storage public atau images/portfolio/... di public/).
     */
    protected function validateSafePortfolioImagePath(string $path): string
    {
        $normalized = ltrim(str_replace('\\', '/', trim($path)), '/');
        if (str_starts_with($normalized, 'storage/')) {
            $normalized = substr($normalized, 8);
        }

        if (str_contains($normalized, '..')) {
            throw new \InvalidArgumentException('Path gambar portofolio tidak valid.');
        }

        if (str_starts_with($normalized, 'portfolios/')) {
            if (!Storage::disk('public')->exists($normalized)) {
                throw new \InvalidArgumentException("File gambar '{$normalized}' tidak ditemukan di storage publik.");
            }
            return $normalized;
        }

        if (str_starts_with($normalized, 'images/portfolio/')) {
            if (!file_exists(public_path($normalized))) {
                throw new \InvalidArgumentException("File gambar '{$normalized}' tidak ditemukan di public/images/portfolio/.");
            }
            return $normalized;
        }

        throw new \InvalidArgumentException('Path gambar harus berada di direktori portfolios/ atau images/portfolio/.');
    }

    /**
     * Hapus gambar portofolio hanya jika merupakan file hasil upload di storage public/portfolios/.
     */
    protected function deleteManagedPortfolioImage(?string $path): void
    {
        if (!$path || !str_starts_with($path, 'portfolios/')) {
            return;
        }

        try {
            app(ImageService::class)->delete($path);
        } catch (\Throwable $e) {
            // Abaikan error penghapusan file lama
        }
    }

    /**
     * Format payload portofolio konsisten untuk response MCP.
     *
     * @return array<string, mixed>
     */
    protected function formatPortfolioPayload(Portfolio $portfolio, bool $withDetails = false): array
    {
        $portfolio->loadMissing(['services', 'service']);

        $linkedServices = $portfolio->services->count()
            ? $portfolio->services
            : ($portfolio->service ? collect([$portfolio->service]) : collect());

        $rawImg = $portfolio->featured_image ?: $portfolio->featured_image_thumb;
        $imgUrl = $rawImg ? $this->cleanPublicUrl(get_image_url($rawImg)) : null;

        $rawThumb = $portfolio->featured_image_thumb ?: $portfolio->featured_image;
        $thumbUrl = $rawThumb ? $this->cleanPublicUrl(get_image_url($rawThumb)) : null;

        $payload = [
            'id'                       => $portfolio->id,
            'title'                    => $portfolio->title,
            'slug'                     => $portfolio->slug,
            'client'                   => $portfolio->client,
            'category'                 => $portfolio->category,
            'city'                     => $portfolio->city,
            'url'                      => $portfolio->url,
            'is_active'                => (bool) $portfolio->is_active,
            'sort_order'               => (int) ($portfolio->sort_order ?? 0),
            'services'                 => $linkedServices->map(fn (Service $s) => [
                'id'   => $s->id,
                'slug' => $s->slug,
                'name' => $s->name,
            ])->values()->all(),
            'featured_image'           => $portfolio->featured_image,
            'featured_image_url'       => $imgUrl,
            'featured_image_thumb_url' => $thumbUrl,
            'tech_specs_count'         => is_array($portfolio->tech_specs) ? count($portfolio->tech_specs) : 0,
            'updated_at'               => $portfolio->updated_at?->toIso8601String(),
            'public_url'               => $this->cleanPublicUrl(route('portfolio.show', $portfolio)),
            'admin_edit_url'           => $this->cleanPublicUrl(route('admin.portfolios.edit', $portfolio)),
        ];

        if ($withDetails) {
            $payload['description'] = $portfolio->description;
            $payload['tech_specs']  = $portfolio->tech_specs ?? [];
        }

        return $payload;
    }
}
