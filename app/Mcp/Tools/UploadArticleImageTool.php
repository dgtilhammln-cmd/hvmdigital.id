<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\InteractsWithArticles;
use App\Services\ImageService;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('upload_article_image')]
#[Description('Mengunggah gambar artikel (untuk isi body editor, thumbnail featured_image, atau og_image) dari base64 atau URL publik. Gambar otomatis dikompresi ke format WebP SEO-friendly dan mengembalikan path, URL publik, serta snippet HTML <figure>/<img alt="..."> siap sisip.')]
class UploadArticleImageTool extends Tool
{
    use InteractsWithArticles;

    public function handle(Request $request): Response
    {
        try {
            $validated = $request->validate([
                'image_base64' => 'nullable|string',
                'image_url'    => 'nullable|url|max:1000',
                'alt'          => 'nullable|string|max:255',
                'caption'      => 'nullable|string|max:255',
                'link_url'     => 'nullable|url|max:1000',
                'filename'     => 'nullable|string|max:120',
                'purpose'      => 'nullable|in:inline,featured,og',
            ]);
        } catch (ValidationException $e) {
            return Response::error('Validasi gagal: ' . collect($e->errors())->flatten()->implode('; '));
        }

        $base64 = $validated['image_base64'] ?? null;
        $url    = $validated['image_url'] ?? null;
        if (empty($base64) && empty($url)) {
            return Response::error('Wajib mengisi salah satu dari image_base64 atau image_url.');
        }

        $purpose = $validated['purpose'] ?? 'inline';
        $altText = trim((string) ($this->cleanEditorialText($validated['alt'] ?? '') ?? ''));
        $caption = trim((string) ($this->cleanEditorialText($validated['caption'] ?? '') ?? ''));
        $linkUrl = trim((string) ($validated['link_url'] ?? ''));

        $nameHint = $validated['filename'] ?? ($altText !== '' ? $altText : 'hvm-article-image');
        $slugName = Str::slug($nameHint) ?: 'hvm-article-image';

        [$dir, $maxWidth, $quality, $withThumb] = match ($purpose) {
            'featured' => ['articles', 1920, 80, true],
            'og'       => ['articles/og', 1200, 85, false],
            default    => ['articles/inline', 1200, 85, false],
        };

        try {
            $result = app(ImageService::class)->uploadFromBase64OrUrl(
                $base64,
                $url,
                $dir,
                $maxWidth,
                $quality,
                $slugName,
                $withThumb
            );
        } catch (\Throwable $e) {
            return Response::error('Gagal memproses gambar: ' . $e->getMessage());
        }

        $publicBase = rtrim(config('app.url', 'https://hvm-digital.id'), '/');
        $fullUrl = $this->cleanPublicUrl($publicBase . $result['url']);

        $safeAlt = e($altText !== '' ? $altText : 'Ilustrasi Artikel HVM Digital');
        $imgTag = '<img src="' . e($result['url']) . '" alt="' . $safeAlt . '" loading="lazy" decoding="async">';
        if ($linkUrl !== '') {
            $imgTag = '<a href="' . e($linkUrl) . '" target="_blank" rel="noopener noreferrer">' . $imgTag . '</a>';
        }
        $snippet = '<figure class="my-6">' . $imgTag;
        if ($caption !== '') {
            $snippet .= '<figcaption>' . e($caption) . '</figcaption>';
        }
        $snippet .= '</figure>';

        $this->logMcpAction('upload_article_image', [
            'purpose' => $purpose,
            'path'    => $result['path'],
        ]);

        return Response::json([
            'success'      => true,
            'message'      => 'Gambar berhasil diunggah dan dikonversi ke WebP.',
            'purpose'      => $purpose,
            'path'         => $result['path'],
            'thumb_path'   => $result['thumb_path'],
            'url'          => $result['url'],
            'thumb_url'    => $result['thumb_url'],
            'full_url'     => $fullUrl,
            'alt'          => $altText !== '' ? $altText : null,
            'size_kb'      => $result['size_kb'],
            'html_snippet' => $snippet,
        ]);
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'image_base64' => $schema->string()
                ->description('Data gambar base64 (boleh dengan prefix data:image/png;base64,... atau raw base64). Pilih salah satu dengan image_url.'),
            'image_url' => $schema->string()
                ->max(1000)
                ->description('URL gambar publik HTTP/HTTPS atau link share Google Drive publik (Anyone with the link) untuk diambil lalu disimpan sebagai WebP lokal di server. Pilih salah satu dengan image_base64.'),
            'alt' => $schema->string()
                ->max(255)
                ->description('Teks alternatif (Alt Text) deskriptif untuk SEO & aksesibilitas.'),
            'caption' => $schema->string()
                ->max(255)
                ->description('Keterangan gambar (figcaption) opsional di bawah gambar.'),
            'link_url' => $schema->string()
                ->max(1000)
                ->description('URL tautan opsional jika gambar dapat diklik.'),
            'filename' => $schema->string()
                ->max(120)
                ->description('Nama file SEO-friendly opsional tanpa ekstensi (contoh: strategi-seo-umkm).'),
            'purpose' => $schema->string()
                ->enum(['inline', 'featured', 'og'])
                ->default('inline')
                ->description('Tujuan gambar: inline (isi body artikel), featured (thumbnail utama + thumb 400px), atau og (Open Graph).'),
        ];
    }
}
