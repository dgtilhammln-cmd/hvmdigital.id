<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\ImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BulkThumbnailController extends Controller
{
    public function __construct(
        private readonly ImageService $imageService
    ) {}

    public function index(Request $request)
    {
        $filter = (string) $request->get('filter', 'missing');
        if (!in_array($filter, ['missing', 'draft', 'all'], true)) {
            $filter = 'missing';
        }

        $query = Article::with('articleCategory')->orderByDesc('id');

        if ($filter === 'missing') {
            $query->where(function ($q) {
                $q->whereNull('featured_image')->orWhere('featured_image', '');
            });
        } elseif ($filter === 'draft') {
            $query->where('status', 'draft');
        }

        $articles = $query->paginate(20)->withQueryString();

        $stats = [
            'missing' => Article::where(fn ($q) => $q->whereNull('featured_image')->orWhere('featured_image', ''))->count(),
            'draft'   => Article::where('status', 'draft')->count(),
            'total'   => Article::count(),
        ];

        return view('admin.articles.bulk-thumbnails', compact('articles', 'filter', 'stats'));
    }

    /**
     * Upload & pasang thumbnail langsung ke satu artikel (AJAX, WebP + thumb 400px + opsional OG & Publish).
     */
    public function attach(Request $request, Article $article): JsonResponse
    {
        $validated = $request->validate([
            'image'              => 'required|file|image|mimes:jpg,jpeg,png,webp|max:10240',
            'featured_image_alt' => 'nullable|string|max:255',
            'custom_name'        => 'nullable|string|max:120',
            'set_as_og'          => 'nullable|boolean',
            'publish_now'        => 'nullable|boolean',
        ]);

        $file = $request->file('image');
        $alt = trim((string) ($validated['featured_image_alt'] ?? ''));
        $customName = trim((string) ($validated['custom_name'] ?? ''));
        $slugName = Str::limit(
            Str::slug($customName !== '' ? $customName : ($article->slug ?: $article->title)) ?: 'artikel-hvm',
            64,
            ''
        );

        $saved = $this->imageService->uploadAndConvert(
            $file,
            'articles',
            (int) config('thumbnail.width', 1200),
            (int) config('thumbnail.webp_quality', 82),
            $slugName
        );

        $updates = [
            'featured_image'       => $saved['path'],
            'featured_image_thumb' => $saved['thumb_path'],
        ];

        if ($alt !== '') {
            $updates['featured_image_alt'] = $alt;
        }

        $ogUrl = null;
        if ($request->boolean('set_as_og')) {
            $ogSaved = $this->imageService->uploadAndConvert(
                $file,
                'articles/og',
                1200,
                85,
                $slugName . '-og'
            );
            $updates['og_image'] = $ogSaved['path'];
            $ogUrl = $ogSaved['url'];
        }

        if ($request->boolean('publish_now')) {
            $updates['status'] = 'published';
            if ($article->published_at === null) {
                $updates['published_at'] = now();
            }
        }

        $article->update($updates);

        $baseUrl = rtrim((string) config('app.url', url('/')), '/');
        $fullUrl = str_starts_with($saved['url'], 'http')
            ? $saved['url']
            : ($baseUrl . '/' . ltrim($saved['url'], '/'));

        return response()->json([
            'success'   => true,
            'message'   => $request->boolean('publish_now')
                ? 'Thumbnail terpasang & artikel langsung dipublikasikan!'
                : 'Thumbnail WebP berhasil dipasang!',
            'id'        => $article->id,
            'status'    => $article->status,
            'image_url' => $saved['url'],
            'thumb_url' => $saved['thumb_url'],
            'full_url'  => $fullUrl,
            'og_url'    => $ogUrl,
            'size_kb'   => $saved['size_kb'],
            'alt'       => $article->featured_image_alt,
        ]);
    }

    /**
     * Batch upload banyak gambar sekaligus ke storage/public/articles/bulk untuk mendapatkan daftar direct URL.
     */
    public function batchUpload(Request $request): JsonResponse
    {
        $request->validate([
            'images'   => 'required|array|min:1|max:20',
            'images.*' => 'required|file|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        $baseUrl = rtrim((string) config('app.url', url('/')), '/');
        $items = [];

        foreach ($request->file('images') as $index => $file) {
            $origName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $cleanName = (string) preg_replace('/\b(gemini[-_ ]?generated[-_ ]?image|gemini|chatgpt[-_ ]?image|dall[-_ ]?e)\b/i', '', $origName);
            $cleanName = (string) preg_replace('/\b[0-9a-f]{8,}\b/i', '', $cleanName);
            $slugName = Str::slug(trim($cleanName, " -_"));
            if ($slugName === '' || ctype_digit($slugName)) {
                $slugName = 'hvm-artikel-' . ($index + 1);
            }
            $slugName = Str::limit($slugName, 64, '');

            $saved = $this->imageService->uploadAndConvert(
                $file,
                'articles/bulk',
                (int) config('thumbnail.width', 1200),
                (int) config('thumbnail.webp_quality', 82),
                $slugName
            );

            $fullUrl = str_starts_with($saved['url'], 'http')
                ? $saved['url']
                : ($baseUrl . '/' . ltrim($saved['url'], '/'));

            $items[] = [
                'original'  => basename($saved['path']),
                'path'      => $saved['path'],
                'url'       => $saved['url'],
                'full_url'  => $fullUrl,
                'thumb_url' => $saved['thumb_url'],
                'size_kb'   => $saved['size_kb'],
            ];
        }

        return response()->json([
            'success' => true,
            'count'   => count($items),
            'items'   => $items,
        ]);
    }
}
