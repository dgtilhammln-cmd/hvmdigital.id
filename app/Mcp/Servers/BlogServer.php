<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\CreateArticleTool;
use App\Mcp\Tools\ListArticlesTool;
use App\Mcp\Tools\ListCategoriesTool;
use App\Mcp\Tools\UpdateArticleTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('HVM Digital Blog Server')]
#[Version('1.0.0')]
#[Instructions('Server MCP resmi untuk mengelola artikel blog dan kategori artikel pada website HVM Digital (hvm-digital.id). Sebelum membuat artikel baru, WAJIB: (1) panggil list_categories untuk memilih article_category_id yang valid, dan (2) panggil list_articles dengan status="published" serta limit=50 atau search berdasarkan target keyword untuk mengecek judul, slug, dan meta_keywords yang sudah terbit agar tidak terjadi duplikasi atau kanibalisasi SEO. Patuhi aturan SEO internal: meta_title idealnya 50-60 karakter (maks 60), meta_description idealnya 120-160 karakter (maks 160), hindari penggunaan em-dash, gunakan heading H2/H3 di dalam isi artikel, dan simpan sebagai draft kecuali diminta mempublikasikan langsung.')]
class BlogServer extends Server
{
    /**
     * @var array<int, class-string<\Laravel\Mcp\Server\Tool>>
     */
    protected array $tools = [
        ListCategoriesTool::class,
        ListArticlesTool::class,
        CreateArticleTool::class,
        UpdateArticleTool::class,
    ];
}
