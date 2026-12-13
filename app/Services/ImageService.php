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
}
