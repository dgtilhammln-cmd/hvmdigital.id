<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\InteractsWithPortfolios;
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

#[Name('upload_portfolio_image')]
#[Description('Mengunggah gambar mockup/screenshot portofolio dari image_base64 atau image_url ke storage publik (otomatis dikonversi ke WebP 1920px + thumbnail 400px). Ukuran ideal mockup laptop adalah 1600x1000 px atau 1920x1200 px (rasio 16:10 Landscape).')]
class UploadPortfolioImageTool extends Tool
{
    use InteractsWithPortfolios;

    public function handle(Request $request): Response
    {
        try {
            $this->ensureCanManagePortfolios();

            $validated = $request->validate([
                'image_base64' => 'nullable|string',
                'image_url'    => 'nullable|url|max:1000',
                'filename'     => 'nullable|string|max:120',
            ]);
        } catch (ValidationException $e) {
            return Response::error('Validasi gagal: ' . collect($e->errors())->flatten()->implode('; '));
        } catch (\Throwable $e) {
            return Response::error($e->getMessage());
        }

        $base64 = $validated['image_base64'] ?? null;
        $url    = $validated['image_url'] ?? null;
        if (empty($base64) && empty($url)) {
            return Response::error('Wajib mengisi salah satu dari image_base64 atau image_url.');
        }

        $slugName = Str::slug($validated['filename'] ?? 'portofolio-hvm-digital') ?: 'portofolio-hvm-digital';

        try {
            $result = app(ImageService::class)->uploadFromBase64OrUrl(
                $base64,
                $url,
                'portfolios',
                1920,
                80,
                $slugName,
                true
            );
        } catch (\Throwable $e) {
            return Response::error('Gagal memproses gambar portofolio: ' . $e->getMessage());
        }

        $publicBase = rtrim(config('app.url', 'https://hvm-digital.id'), '/');
        $fullUrl = $this->cleanPublicUrl($publicBase . $result['url']);

        $this->logMcpAction('upload_portfolio_image', [
            'path' => $result['path'],
        ]);

        return Response::json([
            'success'           => true,
            'message'           => 'Gambar portofolio berhasil diunggah dan dikonversi ke WebP.',
            'recommended_ratio' => '16:10 Landscape (ideal 1600x1000 px atau 1920x1200 px)',
            'path'              => $result['path'],
            'thumb_path'        => $result['thumb_path'],
            'url'               => $result['url'],
            'thumb_url'         => $result['thumb_url'],
            'full_url'          => $fullUrl,
            'size_kb'           => $result['size_kb'],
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
            'image_url' => $schema->string()->max(1000)
                ->description('URL gambar publik HTTP/HTTPS untuk disimpan lokal sebagai WebP di portfolios/. Pilih salah satu dengan image_base64.'),
            'filename' => $schema->string()->max(120)
                ->description('Nama file SEO-friendly tanpa ekstensi (contoh: portofolio-kontraktor-plts-surabaya).'),
        ];
    }
}
