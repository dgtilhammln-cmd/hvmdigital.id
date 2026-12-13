<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\CreateArticleTool;
use App\Mcp\Tools\CreateCategoryTool;
use App\Mcp\Tools\ListArticlesTool;
use App\Mcp\Tools\ListCategoriesTool;
use App\Mcp\Tools\UpdateArticleTool;
use App\Mcp\Tools\UpdateCategoryTool;
use App\Mcp\Tools\UploadArticleImageTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('HVM Digital Blog Server')]
#[Version('1.2.0')]
#[Instructions('Server MCP resmi untuk mengelola artikel blog, kategori artikel, dan gambar artikel pada website HVM Digital (hvm-digital.id). Sebelum membuat artikel baru, WAJIB: (1) panggil list_categories untuk mengecek atau memilih article_category_id yang valid (atau gunakan create_category / update_category bila diminta menambah/memperbarui kategori baru), dan (2) panggil list_articles dengan status="published" serta limit=50 atau search berdasarkan target keyword untuk mengecek judul, slug, dan meta_keywords yang sudah terbit agar tidak terjadi duplikasi atau kanibalisasi SEO. Untuk gambar: gunakan upload_article_image (via image_base64 atau image_url) beserta alt yang deskriptif agar mendapat URL WebP dan snippet <figure>/<img alt="..."> untuk disisipkan ke content atau digunakan di featured_image_path / featured_image_alt. Patuhi aturan SEO internal: meta_title idealnya 50-60 karakter (maks 60), meta_description idealnya 120-160 karakter (maks 160), hindari penggunaan em-dash, gunakan heading H2/H3 di dalam isi artikel, dan patuhi batasan role akun (akun Magang hanya dapat menyimpan draft).')]
class BlogServer extends Server
{
    /**
     * @var array<int, class-string<\Laravel\Mcp\Server\Tool>>
     */
    protected array $tools = [
        ListCategoriesTool::class,
        CreateCategoryTool::class,
        UpdateCategoryTool::class,
        ListArticlesTool::class,
        UploadArticleImageTool::class,
        CreateArticleTool::class,
        UpdateArticleTool::class,
    ];
}
