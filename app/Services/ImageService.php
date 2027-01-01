<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;

class ImageService
{
    private ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * Upload, compress, and convert image to WebP with custom/slugified SEO friendly naming.
     * Returns array with path, thumb_path, url, thumb_url, size_kb.
     */
    public function uploadAndConvert(
        $file,
        string $directory = 'uploads',
        int $maxWidth = 1920,
        int $quality = 80,
        ?string $customName = null
    ): array {
        if ($customName) {
            $filename = \Illuminate\Support\Str::slug(pathinfo($customName, PATHINFO_FILENAME));
        } else {
            $orig = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $filename = \Illuminate\Support\Str::slug($orig);
        }

        if (empty($filename)) {
            $filename = uniqid();
        }

        // Add a short 5-char unique suffix to prevent collisions while keeping the filename short and clean for SEO
        $filename = $filename . '_' . substr(md5(uniqid()), 0, 5);
        $webpPath  = "{$directory}/{$filename}.webp";
        $thumbPath = "{$directory}/thumb_{$filename}.webp";

        // Main image
        $image = $this->manager->decodePath($file->getRealPath());
        if ($image->width() > $maxWidth) {
            $image->scale(width: $maxWidth);
        }
        $encoded = $image->encode(new \Intervention\Image\Encoders\WebpEncoder(quality: $quality));
        Storage::disk('public')->put($webpPath, (string) $encoded);

        // Thumbnail 400px
        $thumb        = $this->manager->decodePath($file->getRealPath());
        $encodedThumb = $thumb->scale(width: 400)->encode(new \Intervention\Image\Encoders\WebpEncoder(quality: 75));
        Storage::disk('public')->put($thumbPath, (string) $encodedThumb);

        return [
            'path'       => $webpPath,
            'thumb_path' => $thumbPath,
            'url'        => Storage::disk('public')->url($webpPath),
            'thumb_url'  => Storage::disk('public')->url($thumbPath),
            'size_kb'    => round(strlen((string) $encoded) / 1024, 2),
        ];
    }

    /**
     * Delete image and its thumbnail from storage.
     */
    public function delete(string $path): void
    {
        // Delete image, thumbnail, and responsive width variants
        Storage::disk('public')->delete($path);

        $dir      = dirname($path);
        $basename = basename($path);
        $nameOnly = pathinfo($basename, PATHINFO_FILENAME);
        $thumbPath = $dir . '/thumb_' . $basename;
        Storage::disk('public')->delete($thumbPath);

        foreach ([640, 960, 1200] as $w) {
            Storage::disk('public')->delete("{$dir}/{$nameOnly}-{$w}w.webp");
        }
    }

    /**
     * Hasilkan varian lebar responsif WebP (640w, 960w, 1200w) secara lazy-cached untuk gambar lokal.
     */
    public function ensureResponsiveVariants(string $relativePath, array $widths = [640, 960, 1200]): array
    {
        $disk = Storage::disk('public');
        if (!$disk->exists($relativePath)) {
            return [];
        }

        $dir      = dirname($relativePath);
        $prefix   = ($dir === '.' || $dir === '') ? '' : ($dir . '/');
        $nameOnly = pathinfo($relativePath, PATHINFO_FILENAME);

        $variants = [];
        try {
            $sourcePath = $disk->path($relativePath);
            $sourceImg  = null;
            $origWidth  = null;

            foreach ($widths as $w) {
                $variantPath = "{$prefix}{$nameOnly}-{$w}w.webp";
                if (!$disk->exists($variantPath)) {
                    if ($sourceImg === null) {
                        $sourceImg = $this->manager->decodePath($sourcePath);
                        $origWidth = $sourceImg->width();
                    }
                    if ($origWidth > 0 && $w <= $origWidth) {
                        $resized = $this->manager->decodePath($sourcePath);
                        $resized->scaleDown(width: $w);
                        $encoded = $resized->encode(new \Intervention\Image\Encoders\WebpEncoder(quality: 80));
                        $disk->put($variantPath, (string) $encoded);
                    }
                }

                if ($disk->exists($variantPath)) {
                    $variants[$w] = $disk->url($variantPath);
                }
            }
        } catch (\Throwable $e) {
            return [];
        }

        return $variants;
    }

    /**
     * Upload image preserving original format (JPEG/PNG) with custom/slugified SEO friendly naming.
     */
    public function uploadOriginal(
        $file,
        string $directory = 'uploads',
        int $maxWidth = 1200,
        ?string $customName = null
    ): array {
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'ico'])) {
            $extension = 'png';
        }

        if ($customName) {
            $filename = \Illuminate\Support\Str::slug(pathinfo($customName, PATHINFO_FILENAME));
        } else {
            $orig = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $filename = \Illuminate\Support\Str::slug($orig);
        }

        if (empty($filename)) {
            $filename = uniqid();
        }

        $filename = $filename . '_' . substr(md5(uniqid()), 0, 5) . '.' . $extension;
        $path     = "{$directory}/{$filename}";

        if ($extension === 'ico') {
            Storage::disk('public')->put($path, file_get_contents($file->getRealPath()));
        } else {
            $image = $this->manager->decodePath($file->getRealPath());
            if ($image->width() > $maxWidth) {
                $image->scaleDown(width: $maxWidth);
            }

            $encoder = match ($extension) {
                'jpg', 'jpeg' => new \Intervention\Image\Encoders\JpegEncoder(quality: 90),
                'gif'         => new \Intervention\Image\Encoders\GifEncoder(),
                default       => new \Intervention\Image\Encoders\PngEncoder(),
            };

            $encoded = $image->encode($encoder);
            Storage::disk('public')->put($path, (string) $encoded);
        }

        return [
            'path' => $path,
            'url'  => Storage::disk('public')->url($path),
        ];
    }

    /**
     * Ekstrak gambar base64 (data:image/...) di dalam konten HTML menjadi file WebP asli di storage/public.
     */
    public function extractInlineDataImages(string $html, string $slugHint = 'article'): string
    {
        if (!str_contains($html, 'data:image/')) {
            return $html;
        }

        $safePrefix = \Illuminate\Support\Str::slug($slugHint) ?: 'article';
        $safePrefix = \Illuminate\Support\Str::limit($safePrefix, 48, '');
        $disk = Storage::disk('public');

        return (string) preg_replace_callback(
            '/\bsrc=(["\'])(data:image\/(png|jpe?g|webp|gif);base64,([^"\']+))\1/i',
            function (array $matches) use ($safePrefix, $disk): string {
                $quote   = $matches[1];
                $dataUri = $matches[2];
                $extRaw  = strtolower($matches[3]);
                $b64Data = preg_replace('/\s+/', '', $matches[4]);
                $hash    = substr(sha1((string) $b64Data), 0, 10);

                $webpPath = "articles/inline/{$safePrefix}-{$hash}.webp";
                if (!$disk->exists($webpPath)) {
                    try {
                        $image = $this->manager->decodeDataUri($dataUri);
                        if ($image->width() > 1200) {
                            $image->scaleDown(width: 1200);
                        }
                        $encoded = $image->encode(new \Intervention\Image\Encoders\WebpEncoder(quality: 85));
                        $disk->put($webpPath, (string) $encoded);
                    } catch (\Throwable $e) {
                        $rawBinary = base64_decode((string) $b64Data, true);
                        if ($rawBinary === false || strlen($rawBinary) < 32) {
                            return $matches[0];
                        }
                        $fallbackExt = $extRaw === 'jpeg' ? 'jpg' : $extRaw;
                        $fallbackPath = "articles/inline/{$safePrefix}-{$hash}.{$fallbackExt}";
                        if (!$disk->exists($fallbackPath)) {
                            $disk->put($fallbackPath, $rawBinary);
                        }
                        return 'src=' . $quote . '/storage/' . ltrim($fallbackPath, '/') . $quote;
                    }
                }

                return 'src=' . $quote . '/storage/' . ltrim($webpPath, '/') . $quote;
            },
            $html
        );
    }

    /**
     * Unduh gambar eksternal (hotlink) & base64 inline di dalam konten artikel, konversi ke WebP lokal,
     * hapus srcset eksternal berukuran raksasa, dan lewati domain sendiri.
     */
    public function localizeInlineImages(string $html, string $slugHint = 'article', int $timeoutSeconds = 10): string
    {
        if (trim($html) === '') {
            return $html;
        }

        // 1. Konversi data:image/...;base64 terlebih dahulu
        if (str_contains($html, 'data:image/')) {
            $html = $this->extractInlineDataImages($html, $slugHint);
        }

        $appHost = strtolower((string) parse_url((string) config('app.url', 'https://hvm-digital.id'), PHP_URL_HOST));
        $ownHosts = array_filter(array_unique([
            $appHost,
            'hvm-digital.id',
            'www.hvm-digital.id',
            'hvmdigital.id',
            'www.hvmdigital.id',
            'localhost',
            '127.0.0.1',
        ]));

        $urlCache = [];
        $fetchExternal = function (string $rawUrl, ?string $altHint) use ($slugHint, $timeoutSeconds, $ownHosts, &$urlCache): ?string {
            $decodedUrl = html_entity_decode(trim($rawUrl), ENT_QUOTES, 'UTF-8');
            if ($decodedUrl === '') {
                return null;
            }
            if (str_starts_with($decodedUrl, '//')) {
                $decodedUrl = 'https:' . $decodedUrl;
            }
            if (!preg_match('/^https?:\/\//i', $decodedUrl)) {
                return null;
            }

            $host = strtolower((string) parse_url($decodedUrl, PHP_URL_HOST));
            if ($host === '' || in_array($host, $ownHosts, true)) {
                return null;
            }

            if (isset($urlCache[$decodedUrl])) {
                return $urlCache[$decodedUrl];
            }

            try {
                $nameHint = ($altHint !== null && trim($altHint) !== '') ? trim($altHint) : $slugHint;
                $saved = $this->uploadFromBase64OrUrl(
                    null,
                    $decodedUrl,
                    'articles/inline',
                    1200,
                    82,
                    $nameHint,
                    false,
                    $timeoutSeconds
                );
                return $urlCache[$decodedUrl] = $saved['url'];
            } catch (\Throwable) {
                return null;
            }
        };

        // 2. Lokalisasi tag <img src="https://..."> & hapus srcset/data-src eksternal agar gambar berat tidak ikut dimuat
        if (stripos($html, '<img') !== false) {
            $html = (string) preg_replace_callback('/<img\b([^>]*)>/i', function (array $m) use ($fetchExternal): string {
                $attrs = $m[1];
                if (!preg_match('/\bsrc=(["\'])(.*?)\1/i', $attrs, $srcMatch)) {
                    return $m[0];
                }

                $altHint = null;
                if (preg_match('/\balt=(["\'])(.*?)\1/i', $attrs, $altMatch)) {
                    $altHint = html_entity_decode($altMatch[2], ENT_QUOTES, 'UTF-8');
                }

                $localUrl = $fetchExternal($srcMatch[2], $altHint);
                if ($localUrl === null) {
                    return $m[0];
                }

                $updatedAttrs = (string) preg_replace(
                    '/\bsrc=(["\']).*?\1/i',
                    'src="' . e($localUrl) . '"',
                    $attrs,
                    1
                );
                // Hapus srcset / sizes / data-src lama dari situs sumber (mis. WordPress 3840w)
                $updatedAttrs = (string) preg_replace('/\s+\b(?:srcset|sizes|data-src|data-srcset)=(["\']).*?\1/i', '', $updatedAttrs);

                return '<img' . $updatedAttrs . '>';
            }, $html);
        }

        // 3. Lokalisasi sintaks gambar Markdown ![alt](https://...) bila ada
        if (str_contains($html, '](')) {
            $html = (string) preg_replace_callback('/!\[([^\]]*)\]\(((?:https?:)?\/\/[^)\s]+)(?:\s+"[^"]*")?\)/i', function (array $m) use ($fetchExternal): string {
                $altText = $m[1];
                $localUrl = $fetchExternal($m[2], $altText);
                if ($localUrl === null) {
                    return $m[0];
                }
                return '![' . $altText . '](' . $localUrl . ')';
            }, $html);
        }

        return $html;
    }

    /**
     * Simpan gambar dari string Base64/Data-URI atau URL publik (HTTP/HTTPS) sebagai WebP SEO-friendly.
     *
     * @return array{path: string, thumb_path: ?string, url: string, thumb_url: ?string, size_kb: float}
     */
    public function uploadFromBase64OrUrl(
        ?string $base64Input = null,
        ?string $imageUrl = null,
        string $directory = 'articles/inline',
        int $maxWidth = 1920,
        int $quality = 82,
        ?string $customName = null,
        bool $withThumb = false,
        int $timeoutSeconds = 15
    ): array {
        $binary = null;

        if ($base64Input !== null && trim($base64Input) !== '') {
            $raw = trim($base64Input);
            if (preg_match('/^data:image\/[a-z0-9+.-]+;base64,(.+)$/is', $raw, $m)) {
                $raw = $m[1];
            }
            $decoded = base64_decode((string) preg_replace('/\s+/', '', $raw), true);
            if ($decoded === false || strlen($decoded) < 32) {
                throw new \InvalidArgumentException('Data gambar base64 tidak valid atau rusak.');
            }
            if (strlen($decoded) > 6 * 1024 * 1024) {
                throw new \InvalidArgumentException('Ukuran gambar base64 melebihi batas maksimum 6 MB.');
            }
            $binary = $decoded;
        } elseif ($imageUrl !== null && trim($imageUrl) !== '') {
            $url = trim($imageUrl);
            if (!filter_var($url, FILTER_VALIDATE_URL)) {
                throw new \InvalidArgumentException('Format URL gambar tidak valid.');
            }
            $parts = parse_url($url);
            $scheme = strtolower($parts['scheme'] ?? '');
            $host = strtolower($parts['host'] ?? '');
            if (!in_array($scheme, ['http', 'https'], true) || $host === '') {
                throw new \InvalidArgumentException('URL gambar harus menggunakan protokol HTTP atau HTTPS.');
            }

            // Otomatis ubah link share Google Drive menjadi direct download URL
            $driveDirectUrl = $this->normalizeGoogleDriveUrl($url);
            $isGoogleDrive = $driveDirectUrl !== null;
            if ($isGoogleDrive) {
                $url = $driveDirectUrl;
                $parts = parse_url($url);
                $host = strtolower($parts['host'] ?? '');
            }

            // Bypass aman untuk URL /storage/ milik domain sendiri (hindari blokir SSRF/loopback Hostinger)
            $appHost = strtolower((string) parse_url((string) config('app.url', 'https://hvm-digital.id'), PHP_URL_HOST));
            $ownHosts = array_filter(array_unique([$appHost, 'hvm-digital.id', 'www.hvm-digital.id', 'hvmdigital.id', 'www.hvmdigital.id']));
            $rawPath = ltrim((string) ($parts['path'] ?? ''), '/');
            if (in_array($host, $ownHosts, true) && str_starts_with($rawPath, 'storage/')) {
                $relative = substr($rawPath, 8);
                if (str_contains($relative, '..') || str_contains($relative, '\\')) {
                    throw new \InvalidArgumentException('Path gambar lokal tidak valid.');
                }
                $disk = Storage::disk('public');
                if (!$disk->exists($relative)) {
                    throw new \InvalidArgumentException("File gambar '{$relative}' tidak ditemukan di storage publik.");
                }
                $rootReal = realpath($disk->path(''));
                $fileReal = realpath($disk->path($relative));
                if ($rootReal === false || $fileReal === false || !str_starts_with($fileReal, $rootReal)) {
                    throw new \InvalidArgumentException('Akses path gambar di luar direktori storage publik ditolak.');
                }
                $localBinary = $disk->get($relative);
                if ($localBinary === null || strlen($localBinary) < 32 || strlen($localBinary) > 10 * 1024 * 1024) {
                    throw new \InvalidArgumentException('Ukuran file gambar lokal tidak valid atau melebihi 10 MB.');
                }
                $binary = $localBinary;
            } else {
                // Cegah akses SSRF ke jaringan lokal / privat
                $resolvedIps = gethostbynamel($host) ?: [];
                if (filter_var($host, FILTER_VALIDATE_IP)) {
                    $resolvedIps = [$host];
                }
                foreach ($resolvedIps as $ip) {
                    if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                        throw new \InvalidArgumentException('Host URL gambar tidak diizinkan.');
                    }
                }

                $response = \Illuminate\Support\Facades\Http::timeout($timeoutSeconds)
                    ->withOptions(['allow_redirects' => true])
                    ->withHeaders(['User-Agent' => 'HVM-Digital-ImageFetcher/1.0'])
                    ->get($url);

                if (!$response->successful()) {
                    throw new \RuntimeException('Gagal mengunduh gambar dari URL (HTTP ' . $response->status() . ').');
                }

                $contentType = strtolower((string) $response->header('Content-Type'));
                $body = $response->body();

                if ($isGoogleDrive && (str_contains($contentType, 'text/html') || str_starts_with(ltrim($body), '<!DOCTYPE') || str_starts_with(ltrim($body), '<html'))) {
                    throw new \RuntimeException('Link Google Drive mengembalikan halaman HTML, bukan file gambar. Pastikan akses file disetel ke "Anyone with the link" (Siapa saja yang memiliki link) dan berupa file gambar (JPG/PNG/WebP), bukan folder.');
                }

                if (strlen($body) < 32 || strlen($body) > 10 * 1024 * 1024) {
                    throw new \InvalidArgumentException('Ukuran file gambar dari URL tidak valid atau melebihi 10 MB.');
                }
                $binary = $body;
            }
        } else {
            throw new \InvalidArgumentException('Wajib menyediakan image_base64 atau image_url.');
        }

        // Decode & pastikan benar-benar file gambar yang valid
        $image = $this->manager->decodeBinary($binary);
        if ($image->width() > $maxWidth) {
            $image->scaleDown(width: $maxWidth);
        }

        $safeBase = $customName ? \Illuminate\Support\Str::slug(pathinfo($customName, PATHINFO_FILENAME)) : 'article-image';
        $safeBase = \Illuminate\Support\Str::limit($safeBase ?: 'article-image', 64, '');
        $filename = $safeBase . '_' . substr(sha1($binary), 0, 6);
        $dir = trim($directory, '/');
        $webpPath = "{$dir}/{$filename}.webp";

        $encoded = $image->encode(new \Intervention\Image\Encoders\WebpEncoder(quality: $quality));
        Storage::disk('public')->put($webpPath, (string) $encoded);

        $thumbPath = null;
        $thumbUrl = null;
        if ($withThumb) {
            $thumbImg = $this->manager->decodeBinary($binary);
            $encodedThumb = $thumbImg->scaleDown(width: 400)->encode(new \Intervention\Image\Encoders\WebpEncoder(quality: 75));
            $thumbPath = "{$dir}/thumb_{$filename}.webp";
            Storage::disk('public')->put($thumbPath, (string) $encodedThumb);
            $thumbUrl = '/storage/' . ltrim($thumbPath, '/');
        }

        return [
            'path'       => $webpPath,
            'thumb_path' => $thumbPath,
            'url'        => '/storage/' . ltrim($webpPath, '/'),
            'thumb_url'  => $thumbUrl,
            'size_kb'    => round(strlen((string) $encoded) / 1024, 2),
        ];
    }

    /**
     * Ubah berbagai format URL share Google Drive menjadi direct download URL.
     * Mendukung:
     * - https://drive.google.com/file/d/{FILE_ID}/view?...
     * - https://drive.google.com/open?id={FILE_ID}
     * - https://drive.google.com/uc?id={FILE_ID}...
     * - https://drive.usercontent.google.com/download?id={FILE_ID}...
     */
    public function normalizeGoogleDriveUrl(string $url): ?string
    {
        $parts = parse_url(trim($url));
        if (!is_array($parts)) {
            return null;
        }

        $host = strtolower((string) ($parts['host'] ?? ''));
        if (!in_array($host, ['drive.google.com', 'docs.google.com', 'drive.usercontent.google.com'], true)) {
            return null;
        }

        $path = (string) ($parts['path'] ?? '');
        $fileId = null;

        if (preg_match('#/file/d/([a-zA-Z0-9_-]{10,})#', $path, $m)) {
            $fileId = $m[1];
        } else {
            parse_str((string) ($parts['query'] ?? ''), $query);
            if (!empty($query['id']) && is_string($query['id']) && preg_match('/^[a-zA-Z0-9_-]{10,}$/', $query['id'])) {
                $fileId = $query['id'];
            }
        }

        if ($fileId === null) {
            return null;
        }

        return 'https://drive.usercontent.google.com/download?id=' . urlencode($fileId) . '&export=download&confirm=t';
    }
}
