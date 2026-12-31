<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Service sederhana untuk menghasilkan thumbnail artikel (atau gambar inline body)
 * melalui Gemini Image API (Nano Banana) berbasis gambar master referensi HVM Digital,
 * lalu mengompres hasilnya ke WebP + versi thumb_ 400px lewat ImageService yang sudah ada.
 */
class GeminiThumbnailService
{
    public function __construct(
        private readonly ImageService $imageService
    ) {}

    /**
     * @param  array<string, mixed>  $options
     * @return array<string, mixed>
     */
    public function generate(array $options): array
    {
        $purpose = ($options['purpose'] ?? 'featured') === 'inline' ? 'inline' : 'featured';
        $dryRun  = (bool) ($options['dry_run'] ?? false);
        $setAsOg = (bool) ($options['set_as_og'] ?? false);

        $article = null;
        if (!empty($options['article_id'])) {
            $article = Article::findOrFail((int) $options['article_id']);
        } elseif ($purpose === 'featured') {
            throw new \InvalidArgumentException('Parameter article_id wajib diisi untuk purpose="featured".');
        }

        $headline    = trim((string) ($options['headline'] ?? ''));
        $subtitle    = trim((string) ($options['subtitle'] ?? ''));
        $scenePrompt = trim((string) ($options['scene_prompt'] ?? ''));
        $altText     = trim((string) ($options['featured_image_alt'] ?? ''));
        $customName  = trim((string) ($options['custom_name'] ?? ''));
        $caption     = trim((string) ($options['caption'] ?? ''));

        $directBase64 = $options['image_base64'] ?? null;
        $directUrl    = $options['image_url'] ?? null;

        if (!empty($directBase64) || !empty($directUrl)) {
            $source = !empty($directBase64) ? 'base64' : 'url';
            $imageBase64 = $directBase64;
            $imageUrl    = $directUrl;

            // Shortcut aman: jika URL mengarah ke file lokal /storage/articles/... milik sendiri,
            // baca langsung dari disk public agar tidak terkena blokir loopback/firewall Hostinger.
            if (empty($imageBase64) && !empty($imageUrl)) {
                $localBase64 = $this->readOwnStorageImageAsBase64((string) $imageUrl);
                if ($localBase64 !== null) {
                    $imageBase64 = $localBase64;
                    $imageUrl    = null;
                    $source      = 'local_storage';
                }
            }
        } else {
            if ($scenePrompt === '') {
                throw new \InvalidArgumentException('Isi scene_prompt untuk generate lewat Gemini, atau kirim image_base64 / image_url.');
            }
            $prompt = $purpose === 'featured'
                ? $this->buildFeaturedPrompt($headline, $subtitle, $scenePrompt)
                : $this->buildInlinePrompt($scenePrompt);

            $imageBase64 = $this->callGeminiImageApi($prompt, $purpose === 'featured');
            $imageUrl    = null;
            $source      = 'gemini';
        }

        $nameHint = $customName !== ''
            ? $customName
            : ($altText !== '' ? $altText : ($article?->slug ?: 'hvm-article-image'));
        $slugName = Str::limit(Str::slug($nameHint) ?: 'hvm-article-image', 64, '');

        $width   = (int) config('thumbnail.width', 1200);
        $quality = (int) config('thumbnail.webp_quality', 82);

        if ($dryRun) {
            $dir       = $purpose === 'featured' ? 'articles/preview' : 'articles/inline/preview';
            $withThumb = $purpose === 'featured';
        } else {
            $dir       = $purpose === 'featured' ? 'articles' : 'articles/inline';
            $withThumb = $purpose === 'featured';
        }

        // Reuse pipeline kompresi WebP + thumb 400px resmi milik ImageService
        $saved = $this->imageService->uploadFromBase64OrUrl(
            $imageBase64,
            $imageUrl,
            $dir,
            $width,
            $quality,
            $slugName,
            $withThumb
        );

        $ogPath = null;
        if (!$dryRun && $article !== null && $purpose === 'featured') {
            $updates = [
                'featured_image'       => $saved['path'],
                'featured_image_thumb' => $saved['thumb_path'] ?? $saved['path'],
                'featured_image_alt'   => $altText !== '' ? $altText : $article->featured_image_alt,
            ];

            if ($setAsOg) {
                $ogSaved = $this->imageService->uploadFromBase64OrUrl(
                    $imageBase64,
                    $imageUrl,
                    'articles/og',
                    1200,
                    85,
                    $slugName . '-og',
                    false
                );
                $ogPath = $ogSaved['path'];
                $updates['og_image'] = $ogPath;
            }

            $article->update($updates);
        }

        $publicBase = rtrim((string) config('app.url', 'https://hvm-digital.id'), '/');
        $cleanUrl   = fn (?string $path): ?string => $path
            ? $publicBase . '/storage/' . ltrim($path, '/')
            : null;

        $htmlSnippet = null;
        if ($purpose === 'inline') {
            $safeAlt = e($altText !== '' ? $altText : 'Ilustrasi Artikel HVM Digital');
            $htmlSnippet = '<figure class="my-6"><img src="' . e($saved['url']) . '" alt="' . $safeAlt . '" loading="lazy" decoding="async">';
            if ($caption !== '') {
                $htmlSnippet .= '<figcaption>' . e($caption) . '</figcaption>';
            }
            $htmlSnippet .= '</figure>';
        }

        return [
            'success'                  => true,
            'status'                   => $dryRun ? 'dry_run' : 'completed',
            'purpose'                  => $purpose,
            'article_id'               => $article?->id,
            'slug'                     => $article?->slug,
            'custom_name'              => $slugName,
            'featured_image'           => $saved['path'],
            'featured_image_url'       => $cleanUrl($saved['path']),
            'featured_image_thumb_url' => $cleanUrl($saved['thumb_path']),
            'og_image_url'             => $cleanUrl($ogPath ?? $article?->og_image),
            'featured_image_alt'       => $altText !== '' ? $altText : null,
            'dimensions'               => $width . 'x' . (int) config('thumbnail.height', 675),
            'file_size_kb'             => $saved['size_kb'],
            'background_source'        => $source,
            'html_snippet'             => $htmlSnippet,
            'guideline_url'            => $publicBase . '/' . ltrim((string) config('thumbnail.guideline_path', '/panduan-thumbnail'), '/'),
            'message'                  => $dryRun
                ? 'Preview thumbnail berhasil dibuat (database tidak diubah).'
                : ($purpose === 'featured'
                    ? 'Thumbnail artikel berhasil dibuat, dikompres ke WebP + thumb 400px, dan dipasang ke artikel.'
                    : 'Gambar body artikel berhasil dibuat, dikompres ke WebP, dan siap disisipkan via html_snippet.'),
        ];
    }

    /**
     * Panggil Gemini Image Generation API (Nano Banana) dengan opsional gambar master referensi.
     */
    protected function callGeminiImageApi(string $prompt, bool $withReference): string
    {
        $apiKey = trim((string) config('thumbnail.api_key', ''));
        if ($apiKey === '') {
            throw new \RuntimeException(
                'THUMBNAIL_AI_API_KEY belum diisi di file .env server. Isi API key Gemini terlebih dahulu atau kirim image_base64 / image_url.'
            );
        }

        $dailyLimit = max(1, (int) config('thumbnail.daily_limit', 30));
        $cacheKey   = 'hvm_thumbnail_ai_count_' . now()->format('Y-m-d');
        $usedToday  = (int) Cache::get($cacheKey, 0);
        if ($usedToday >= $dailyLimit) {
            throw new \RuntimeException("Batas harian generate gambar AI ({$dailyLimit}/hari) sudah tercapai.");
        }

        $model   = trim((string) config('thumbnail.model', 'gemini-2.5-flash-image'));
        $baseUrl = rtrim((string) config('thumbnail.base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $timeout = max(15, (int) config('thumbnail.timeout', 90));

        $parts = [];
        if ($withReference) {
            $refFullPath = public_path(ltrim((string) config('thumbnail.reference_image', 'images/thumbnail-reference.jpg'), '/'));
            if (is_file($refFullPath)) {
                $mime = mime_content_type($refFullPath) ?: 'image/jpeg';
                $parts[] = [
                    'inline_data' => [
                        'mime_type' => $mime,
                        'data'      => base64_encode((string) file_get_contents($refFullPath)),
                    ],
                ];
            }
        }
        $parts[] = ['text' => $prompt];

        $endpoint = "{$baseUrl}/models/{$model}:generateContent?key=" . urlencode($apiKey);

        $response = Http::timeout($timeout)
            ->acceptJson()
            ->post($endpoint, [
                'contents' => [
                    ['parts' => $parts],
                ],
                'generationConfig' => [
                    'responseModalities' => ['IMAGE', 'TEXT'],
                ],
            ]);

        if (!$response->successful()) {
            // Pastikan API key tidak pernah ikut tampil di pesan error
            $safeBody = str_replace($apiKey, '[REDACTED]', Str::limit($response->body(), 300, '...'));
            throw new \RuntimeException("Gemini API gagal (HTTP {$response->status()}): {$safeBody}");
        }

        $json = $response->json();
        $candidates = is_array($json['candidates'] ?? null) ? $json['candidates'] : [];
        foreach ($candidates as $candidate) {
            $contentParts = $candidate['content']['parts'] ?? [];
            foreach ($contentParts as $part) {
                $inline = $part['inlineData'] ?? $part['inline_data'] ?? null;
                if (is_array($inline) && !empty($inline['data'])) {
                    Cache::put($cacheKey, $usedToday + 1, now()->endOfDay());
                    return (string) $inline['data'];
                }
            }
        }

        throw new \RuntimeException('Respons Gemini API tidak mengandung data gambar. Coba perjelas scene_prompt atau cek model THUMBNAIL_AI_MODEL.');
    }

    private function buildFeaturedPrompt(string $headline, string $subtitle, string $scenePrompt): string
    {
        $subtitleLine = $subtitle !== ''
            ? "2. Smaller white subtitle directly below the headline: \"{$subtitle}\""
            : '2. Keep subtitle area clean or omit subtitle if not needed.';

        return <<<PROMPT
Edit the attached reference thumbnail image strictly while keeping the EXACT same layout, vibrant green curved arc on the left (~40% width) with the subtle dark vertical accent bar and bottom-left triangle accents, the white "HVM Digital" logo on the top-right, and the green rounded pill button "Baca Selengkapnya →" on the bottom-right.

Replace ONLY these elements:
1. Main bold white headline inside the green arc: "{$headline}"
{$subtitleLine}
3. Right-side candid realistic photograph of an Indonesian business person or team matching this context: "{$scenePrompt}"

Output aspect ratio 16:9 (1200x675). Sharp crisp Indonesian text with ZERO typos, natural lighting, professional agency editorial photography look. Do NOT move, distort, or redraw the HVM Digital logo, green curved arc, or "Baca Selengkapnya →" pill.
PROMPT;
    }

    private function readOwnStorageImageAsBase64(string $url): ?string
    {
        $parts = parse_url(trim($url));
        if (!is_array($parts)) {
            return null;
        }

        $host = strtolower((string) ($parts['host'] ?? ''));
        $appHost = strtolower((string) parse_url((string) config('app.url', 'https://hvm-digital.id'), PHP_URL_HOST));
        $ownHosts = array_filter(array_unique([$appHost, 'hvm-digital.id', 'www.hvm-digital.id', 'hvmdigital.id', 'www.hvmdigital.id']));
        if ($host === '' || !in_array($host, $ownHosts, true)) {
            return null;
        }

        $path = ltrim((string) ($parts['path'] ?? ''), '/');
        if (!str_starts_with($path, 'storage/articles/')) {
            return null;
        }

        $relative = substr($path, 8);
        if (str_contains($relative, '..')) {
            return null;
        }

        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        if (!$disk->exists($relative)) {
            return null;
        }

        $binary = $disk->get($relative);
        return ($binary !== null && strlen($binary) >= 32) ? base64_encode($binary) : null;
    }

    private function buildInlinePrompt(string $scenePrompt): string
    {
        $suffix = trim((string) config('thumbnail.inline_style_suffix', ''));

        return "Create a clean 16:9 editorial visual for a business article: {$scenePrompt}. Style requirements: {$suffix}.";
    }
}
