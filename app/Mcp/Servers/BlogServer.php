<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\CreateArticleTool;
use App\Mcp\Tools\CreateCategoryTool;
use App\Mcp\Tools\CreatePortfolioTool;
use App\Mcp\Tools\DeletePortfolioTool;
use App\Mcp\Tools\GenerateArticleThumbnailTool;
use App\Mcp\Tools\ListArticlesTool;
use App\Mcp\Tools\ListCategoriesTool;
use App\Mcp\Tools\ListPortfoliosTool;
use App\Mcp\Tools\ListServicesTool;
use App\Mcp\Tools\UpdateArticleTool;
use App\Mcp\Tools\UpdateCategoryTool;
use App\Mcp\Tools\UpdatePortfolioTool;
use App\Mcp\Tools\UploadArticleImageTool;
use App\Mcp\Tools\UploadPortfolioImageTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('HVM Digital Blog Server')]
#[Version('1.5.0')]
#[Instructions('Server MCP resmi untuk mengelola artikel blog, kategori artikel, portofolio klien, daftar layanan, dan gambar pada website HVM Digital (hvm-digital.id). Panduan resmi style thumbnail & gambar body artikel tersedia di https://hvm-digital.id/panduan-thumbnail. Sebelum membuat artikel baru, WAJIB: (1) panggil list_categories untuk mengecek atau memilih article_category_id yang valid (atau gunakan create_category / update_category bila diminta), dan (2) panggil list_articles dengan status="published" serta limit=50 atau search untuk mencegah duplikasi atau kanibalisasi SEO. Untuk gambar artikel: gunakan generate_article_thumbnail atau upload_article_image (keduanya mendukung URL publik, link share Google Drive publik dengan akses Anyone with the link yang otomatis dikonversi server ke direct download, base64, serta path /storage/ lokal). Server otomatis mengompres ke WebP + thumb 400px, mendukung custom_name, alt text, purpose="featured" atau "inline", dan set_as_og. Untuk mengelola Portofolio: (1) panggil list_portfolios dan list_services terlebih dahulu untuk mengecek proyek eksisting serta ID/slug layanan valid, (2) untuk gambar mockup laptop (rasio ideal 16:10, 1600x1000 px atau 1920x1200 px) gunakan upload_portfolio_image lalu gunakan create_portfolio, update_portfolio, atau delete_portfolio (dengan confirm=true), (3) jaga kerahasiaan merek/domain perusahaan klien apabila diminta (gunakan label sektor bisnis di client, url=null, dan bedakan sub-sektor/fitur pada judul & slug bila industri dan kota sama), dan (4) pada deskripsi serta tech_specs portofolio berfokuslah pada solusi perusahaan, arsitektur Laravel 13, serta struktur SEO/AEO/GEO friendly tanpa mencantumkan penyedia hosting atau jaringan. Patuhi aturan internal: tanpa em-dash dan ikuti batasan izin role akun.')]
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
        GenerateArticleThumbnailTool::class,
        CreateArticleTool::class,
        UpdateArticleTool::class,
        ListServicesTool::class,
        ListPortfoliosTool::class,
        UploadPortfolioImageTool::class,
        CreatePortfolioTool::class,
        UpdatePortfolioTool::class,
        DeletePortfolioTool::class,
    ];
}
