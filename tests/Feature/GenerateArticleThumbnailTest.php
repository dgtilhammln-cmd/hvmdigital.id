<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Services\GeminiThumbnailService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GenerateArticleThumbnailTest extends TestCase
{
    use RefreshDatabase;

    private function makeSamplePngBase64(int $width = 800, int $height = 450): string
    {
        $im = imagecreatetruecolor($width, $height);
        $green = imagecolorallocate($im, 23, 163, 74);
        imagefill($im, 0, 0, $green);
        ob_start();
        imagepng($im);
        $binary = (string) ob_get_clean();
        imagedestroy($im);

        return base64_encode($binary);
    }

    public function test_guideline_page_is_accessible_and_shows_reference(): void
    {
        $response = $this->get('/panduan-thumbnail');

        $response->assertStatus(200);
        $response->assertSee('thumbnail-reference.jpg', false);
        $response->assertSee('generate_article_thumbnail', false);
        $response->assertSee('upload_article_image', false);
    }

    public function test_featured_thumbnail_via_mocked_gemini_updates_article_and_creates_webp_and_thumb(): void
    {
        Storage::fake('public');
        config()->set('thumbnail.api_key', 'fake-test-key');
        config()->set('thumbnail.model', 'gemini-2.5-flash-image');
        config()->set('thumbnail.daily_limit', 10);

        $sampleB64 = $this->makeSamplePngBase64();

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'inlineData' => [
                                'mimeType' => 'image/png',
                                'data'     => $sampleB64,
                            ],
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $article = Article::create([
            'title'   => 'Cara Mengatasi Admin Kewalahan Balas Chat',
            'slug'    => 'cara-mengatasi-admin-kewalahan-balas-chat',
            'content' => '<p>Konten uji.</p>',
            'status'  => 'draft',
        ]);

        $result = app(GeminiThumbnailService::class)->generate([
            'article_id'         => $article->id,
            'purpose'            => 'featured',
            'headline'           => 'Admin Kewalahan Balas Chat!',
            'subtitle'           => 'Ini Penyebabnya!',
            'scene_prompt'       => 'Indonesian office admin looking stressed at smartphone',
            'featured_image_alt' => 'Admin kantor kewalahan membalas chat pelanggan di smartphone',
            'custom_name'        => 'admin-kewalahan-balas-chat-wa',
            'set_as_og'          => true,
        ]);

        $article->refresh();

        $this->assertTrue($result['success']);
        $this->assertSame('completed', $result['status']);
        $this->assertSame('gemini', $result['background_source']);
        $this->assertSame('admin-kewalahan-balas-chat-wa', $result['custom_name']);

        $this->assertNotNull($article->featured_image);
        $this->assertStringStartsWith('articles/admin-kewalahan-balas-chat-wa_', $article->featured_image);
        $this->assertStringEndsWith('.webp', $article->featured_image);
        $this->assertStringStartsWith('articles/thumb_admin-kewalahan-balas-chat-wa_', (string) $article->featured_image_thumb);
        $this->assertSame('Admin kantor kewalahan membalas chat pelanggan di smartphone', $article->featured_image_alt);
        $this->assertStringStartsWith('articles/og/admin-kewalahan-balas-chat-wa-og_', (string) $article->og_image);

        Storage::disk('public')->assertExists($article->featured_image);
        Storage::disk('public')->assertExists((string) $article->featured_image_thumb);
        Storage::disk('public')->assertExists((string) $article->og_image);
    }

    public function test_dry_run_does_not_update_article_in_database(): void
    {
        Storage::fake('public');

        $article = Article::create([
            'title'   => 'Artikel Dry Run',
            'slug'    => 'artikel-dry-run',
            'content' => '<p>Konten uji.</p>',
            'status'  => 'draft',
        ]);

        $result = app(GeminiThumbnailService::class)->generate([
            'article_id'         => $article->id,
            'purpose'            => 'featured',
            'image_base64'       => $this->makeSamplePngBase64(),
            'featured_image_alt' => 'Preview thumbnail artikel dry run',
            'custom_name'        => 'preview-dry-run',
            'dry_run'            => true,
        ]);

        $article->refresh();

        $this->assertSame('dry_run', $result['status']);
        $this->assertStringStartsWith('articles/preview/preview-dry-run_', $result['featured_image']);
        $this->assertNull($article->featured_image);
        $this->assertNull($article->featured_image_alt);
        Storage::disk('public')->assertExists($result['featured_image']);
    }

    public function test_inline_purpose_returns_escaped_html_snippet(): void
    {
        Storage::fake('public');

        $result = app(GeminiThumbnailService::class)->generate([
            'purpose'            => 'inline',
            'image_base64'       => $this->makeSamplePngBase64(),
            'featured_image_alt' => 'Tim sedang rapat <script>alert(1)</script>',
            'caption'            => 'Ilustrasi diskusi tim HVM Digital',
            'custom_name'        => 'ilustrasi-rapat-tim',
        ]);

        $this->assertSame('inline', $result['purpose']);
        $this->assertStringStartsWith('articles/inline/ilustrasi-rapat-tim_', $result['featured_image']);
        $this->assertStringNotContainsString('<script>', (string) $result['html_snippet']);
        $this->assertStringContainsString('&lt;script&gt;', (string) $result['html_snippet']);
        $this->assertStringContainsString('<figcaption>Ilustrasi diskusi tim HVM Digital</figcaption>', (string) $result['html_snippet']);
        Storage::disk('public')->assertExists($result['featured_image']);
    }

    public function test_ssrf_url_is_blocked(): void
    {
        Storage::fake('public');

        $this->expectException(\InvalidArgumentException::class);

        app(GeminiThumbnailService::class)->generate([
            'purpose'            => 'inline',
            'image_url'          => 'http://127.0.0.1/secret.png',
            'featured_image_alt' => 'Tes blokir SSRF',
        ]);
    }

    public function test_google_drive_share_link_is_converted_and_downloaded(): void
    {
        Storage::fake('public');
        $binary = base64_decode($this->makeSamplePngBase64(), true);

        Http::fake([
            'drive.usercontent.google.com/*' => Http::response($binary, 200, [
                'Content-Type' => 'image/png',
            ]),
        ]);

        $article = Article::create([
            'title'   => 'Artikel Google Drive',
            'slug'    => 'artikel-google-drive',
            'content' => '<p>Konten uji.</p>',
            'status'  => 'draft',
        ]);

        $result = app(GeminiThumbnailService::class)->generate([
            'article_id'         => $article->id,
            'purpose'            => 'featured',
            'image_url'          => 'https://drive.google.com/file/d/1AbCdEfGhIjKlMnOpQrStUvWxYz/view?usp=sharing',
            'featured_image_alt' => 'Thumbnail artikel dari Google Drive',
            'custom_name'        => 'thumbnail-google-drive',
            'set_as_og'          => true,
        ]);

        $article->refresh();

        $this->assertTrue($result['success']);
        $this->assertStringStartsWith('articles/thumbnail-google-drive_', (string) $article->featured_image);
        $this->assertStringStartsWith('articles/thumb_thumbnail-google-drive_', (string) $article->featured_image_thumb);
        $this->assertStringStartsWith('articles/og/thumbnail-google-drive-og_', (string) $article->og_image);
        Http::assertSent(fn ($req) => str_contains($req->url(), 'drive.usercontent.google.com/download?id=1AbCdEfGhIjKlMnOpQrStUvWxYz&export=download&confirm=t'));
    }

    public function test_google_drive_private_html_response_gives_clear_error(): void
    {
        Storage::fake('public');

        Http::fake([
            'drive.usercontent.google.com/*' => Http::response('<!DOCTYPE html><html>Sign in</html>', 200, [
                'Content-Type' => 'text/html; charset=utf-8',
            ]),
        ]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Anyone with the link');

        app(GeminiThumbnailService::class)->generate([
            'purpose'            => 'inline',
            'image_url'          => 'https://drive.google.com/file/d/1PrivateFileId123456/view?usp=sharing',
            'featured_image_alt' => 'Tes Drive private',
        ]);
    }
}
