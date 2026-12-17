<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\InteractsWithPortfolios;
use App\Models\Portfolio;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('delete_portfolio')]
#[Description('Menghapus portofolio secara permanen berdasarkan portfolio_id (wajib menyertakan confirm=true sebagai pengaman).')]
class DeletePortfolioTool extends Tool
{
    use InteractsWithPortfolios;

    public function handle(Request $request): Response
    {
        Portfolio::ensureServiceSchema();

        try {
            $this->ensureCanManagePortfolios();

            $validated = $request->validate([
                'portfolio_id' => 'required|integer|exists:portfolios,id',
                'confirm'      => 'required|accepted',
            ]);
        } catch (ValidationException $e) {
            return Response::error('Validasi gagal: ' . collect($e->errors())->flatten()->implode('; '));
        } catch (\Throwable $e) {
            return Response::error($e->getMessage());
        }

        $portfolio = Portfolio::findOrFail($validated['portfolio_id']);
        $deletedId    = $portfolio->id;
        $deletedTitle = $portfolio->title;
        $deletedSlug  = $portfolio->slug;

        $portfolio->services()->detach();
        $this->deleteManagedPortfolioImage($portfolio->featured_image);
        $portfolio->delete();

        $this->logMcpAction('delete_portfolio', [
            'portfolio_id' => $deletedId,
            'slug'         => $deletedSlug,
        ]);

        return Response::json([
            'success'      => true,
            'message'      => "Portofolio '{$deletedTitle}' (ID {$deletedId}) berhasil dihapus.",
            'deleted_id'   => $deletedId,
            'deleted_slug' => $deletedSlug,
        ]);
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'portfolio_id' => $schema->integer()->min(1)->required()
                ->description('ID portofolio yang akan dihapus.'),
            'confirm' => $schema->boolean()->required()
                ->description('Wajib diisi true sebagai konfirmasi penghapusan permanen.'),
        ];
    }
}
