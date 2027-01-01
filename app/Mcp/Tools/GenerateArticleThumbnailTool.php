<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\InteractsWithArticles;
use App\Services\GeminiThumbnailService;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('generate_article_thumbnail')]
#[Description('Membuat atau mengimpor thumbnail artikel (purpose="featured") maupun ilustrasi body artikel (purpose="inline") menggunakan Gemini (Nano Banana) + gambar master referensi HVM Digital, otomatis kompres ke WebP + thumb 400px, mendukung custom_name & alt text SEO, serta langsung memasangnya ke artikel.')]
class GenerateArticleThumbnailTool extends Tool
{
    use InteractsWithArticles;

    public function handle(Request $request): Response
    {
        try {
            $validated = $request->validate([
                'article_id'           => 'nullable|integer|min:1',
                'purpose'              => 'nullable|in:featured,inline',
                'headline'             => 'nullable|string|max:90',
                'subtitle'             => 'nullable|string|max:100',
                'scene_prompt'         => 'nullable|string|max:800',
                'featured_image_alt'   => 'required|string|max:255',
                'custom_name'          => 'nullable|string|max:120',
                'caption'              => 'nullable|string|max:255',
                'image_base64'         => 'nullable|string',
                'image_url'            => 'nullable|url|max:1000',
                'set_as_og'            => 'nullable|boolean',
                'dry_run'              => 'nullable|boolean',
            ]);
        } catch (ValidationException $e) {
            return Response::error('Validasi gagal: ' . collect($e->errors())->flatten()->implode('; '));
        }

        $purpose = $validated['purpose'] ?? 'featured';
        if ($purpose === 'featured' && empty($validated['article_id'])) {
            return Response::error('Parameter article_id wajib diisi saat purpose="featured".');
        }

        $needsPrompt = empty($validated['image_base64']) && empty($validated['image_url']);
        if ($needsPrompt && empty($validated['scene_prompt'])) {
            return Response::error('Wajib mengisi scene_prompt (untuk Gemini Nano Banana) atau salah satu dari image_base64 / image_url.');
        }
        if ($purpose === 'featured' && $needsPrompt && empty($validated['headline'])) {
            return Response::error('Parameter headline wajib diisi saat generate thumbnail featured lewat Gemini.');
        }

        $payload = [
            'article_id'         => $validated['article_id'] ?? null,
            'purpose'            => $purpose,
            'headline'           => $this->cleanEditorialText($validated['headline'] ?? ''),
            'subtitle'           => $this->cleanEditorialText($validated['subtitle'] ?? ''),
            'scene_prompt'       => $this->cleanEditorialText($validated['scene_prompt'] ?? ''),
            'featured_image_alt' => $this->cleanEditorialText($validated['featured_image_alt']),
            'custom_name'        => $validated['custom_name'] ?? '',
            'caption'            => $this->cleanEditorialText($validated['caption'] ?? ''),
            'image_base64'       => $validated['image_base64'] ?? null,
            'image_url'          => $validated['image_url'] ?? null,
            'set_as_og'          => (bool) ($validated['set_as_og'] ?? false),
            'dry_run'            => (bool) ($validated['dry_run'] ?? false),
        ];

        try {
            $result = app(GeminiThumbnailService::class)->generate($payload);
        } catch (\Throwable $e) {
            return Response::error('Gagal generate thumbnail: ' . $e->getMessage());
        }

        $this->logMcpAction('generate_article_thumbnail', [
            'article_id' => $result['article_id'],
            'purpose'    => $purpose,
            'dry_run'    => $payload['dry_run'],
            'source'     => $result['background_source'],
            'path'       => $result['featured_image'],
        ]);

        return Response::json($result);
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'article_id' => $schema->integer()
                ->min(1)
                ->description('ID artikel target (wajib untuk purpose="featured", opsional untuk purpose="inline").'),
            'purpose' => $schema->string()
                ->enum(['featured', 'inline'])
                ->default('featured')
                ->description('featured = thumbnail utama artikel (pakai master template lengkung hijau + thumb 400px), inline = gambar di dalam isi body artikel (tanpa template lengkung hijau).'),
            'headline' => $schema->string()
                ->max(90)
                ->description('Teks headline pendek di dalam lengkung hijau (wajib untuk featured saat generate via Gemini, ideal 3-6 kata).'),
            'subtitle' => $schema->string()
                ->max(100)
                ->description('Kalimat subtitle pendek di bawah headline pada thumbnail (opsional).'),
            'scene_prompt' => $schema->string()
                ->max(800)
                ->description('Deskripsi adegan foto orang/objek di sisi kanan thumbnail (atau ilustrasi body untuk purpose="inline"). Wajib jika tidak mengirim image_base64/image_url.'),
            'featured_image_alt' => $schema->string()
                ->max(255)
                ->required()
                ->description('Alt text SEO deskriptif format sentence case: [siapa/objek terlihat] + [sedang melakukan apa] + [konteks artikel].'),
            'custom_name' => $schema->string()
                ->max(120)
                ->description('Nama file kustom SEO-friendly tanpa ekstensi (contoh: admin-kewalahan-balas-chat-whatsapp).'),
            'caption' => $schema->string()
                ->max(255)
                ->description('Teks figcaption opsional untuk gambar body (purpose="inline").'),
            'image_base64' => $schema->string()
                ->description('Opsional: import langsung gambar jadi dari base64 / data-URI (melewati panggilan Gemini API).'),
            'image_url' => $schema->string()
                ->max(1000)
                ->description('Opsional: import langsung gambar dari URL HTTP/HTTPS publik ATAU link share Google Drive publik (Anyone with the link, otomatis dikonversi ke direct download).'),
            'set_as_og' => $schema->boolean()
                ->default(false)
                ->description('Jika true dan purpose="featured", otomatis simpan juga salinan ke kolom og_image artikel.'),
            'dry_run' => $schema->boolean()
                ->default(false)
                ->description('Jika true, simpan hasil ke folder preview tanpa mengubah database artikel.'),
        ];
    }
}
