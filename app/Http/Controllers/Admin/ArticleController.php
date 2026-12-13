<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Services\ImageService;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct(private ImageService $img) {}

    public function index()
    {
        $articles = Article::with('articleCategory')
            ->latest()
            ->paginate(20);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        Article::ensureAeoGeoSchema();

        $categories = ArticleCategory::whereNull('parent_id')
            ->where('is_active', true)
            ->with(['children' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')->orderBy('name')])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
        return view('admin.articles.create', compact('categories'));
    }

    public function show(Article $article)
    {
        return redirect()->route('admin.articles.edit', $article);
    }

    public function store(Request $request)
    {
        Article::ensureAeoGeoSchema();

        $data = $request->validate([
            'title'                        => 'required|string|max:255',
            'slug'                         => 'nullable|string|max:255|unique:articles,slug',
            'excerpt'                      => 'nullable|string',
            'content'                      => 'nullable|string',
            'category'                     => 'nullable|string|max:100',
            'article_category_id'          => 'nullable|exists:article_categories,id',
            'status'                       => 'required|in:draft,published',
            'meta_title'                   => 'nullable|string|max:60',
            'meta_description'             => 'nullable|string|max:160',
            'meta_keywords'                => 'nullable|string',
            'author_name'                  => 'nullable|string|max:100',
            'featured_image'               => 'nullable|image|max:5120',
            'featured_image_alt'           => 'nullable|string|max:255',
            'og_image'                     => 'nullable|image|max:5120',
            'custom_filename'              => 'nullable|string|max:255',
            'faqs'                         => 'nullable|array',
            'faqs.*.question'              => 'nullable|string|max:255',
            'faqs.*.answer'                => 'nullable|string',
            'key_takeaways_text'           => 'nullable|string',
            'entity_about'                 => 'nullable|array',
            'entity_about.type'            => 'nullable|in:Person,Organization,Thing',
            'entity_about.name'            => 'nullable|string|max:150',
            'entity_about.job_title'       => 'nullable|string|max:150',
            'entity_about.alternate_names' => 'nullable|string|max:255',
            'entity_about.same_as'         => 'nullable|string|max:1000',
            'entity_about.mentions'        => 'nullable|string|max:500',
        ]);

        $data = array_merge($data, $this->extractAeoGeoData($request));
        unset($data['key_takeaways_text']);

        $slugName = \Illuminate\Support\Str::slug($request->slug ?: $request->title);
        if (!empty($data['content'])) {
            $data['content'] = $this->img->localizeInlineImages((string) $data['content'], $slugName, 12);
        }
        if ($request->hasFile('featured_image')) {
            $customName = $request->input('custom_filename') ? \Illuminate\Support\Str::slug($request->input('custom_filename')) : $slugName;
            $result = $this->img->uploadAndConvert($request->file('featured_image'), 'articles', 1920, 80, $customName);
            $data['featured_image']       = $result['path'];
            $data['featured_image_thumb'] = $result['thumb_path'];
        }

        if ($request->hasFile('og_image')) {
            $customName = ($request->input('custom_filename') ? \Illuminate\Support\Str::slug($request->input('custom_filename')) : $slugName) . '-og';
            $result = $this->img->uploadAndConvert($request->file('og_image'), 'articles/og', 1200, 85, $customName);
            $data['og_image'] = $result['path'];
        }

        if (session('admin_role') === 'magang') {
            $data['status'] = 'draft';
        }

        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }

        // Clean empty faqs
        if (isset($data['faqs'])) {
            $data['faqs'] = array_values(array_filter($data['faqs'], fn($f) => !empty($f['question']) && !empty($f['answer'])));
        }

        Article::create($data);
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil disimpan!');
    }

    public function edit(Article $article)
    {
        Article::ensureAeoGeoSchema();

        $categories = ArticleCategory::whereNull('parent_id')
            ->where('is_active', true)
            ->with(['children' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')->orderBy('name')])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
        return view('admin.articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article)
    {
        Article::ensureAeoGeoSchema();

        $data = $request->validate([
            'title'                        => 'required|string|max:255',
            'slug'                         => 'nullable|string|max:255|unique:articles,slug,' . $article->id,
            'excerpt'                      => 'nullable|string',
            'content'                      => 'nullable|string',
            'category'                     => 'nullable|string|max:100',
            'article_category_id'          => 'nullable|exists:article_categories,id',
            'status'                       => 'required|in:draft,published',
            'meta_title'                   => 'nullable|string|max:60',
            'meta_description'             => 'nullable|string|max:160',
            'meta_keywords'                => 'nullable|string',
            'author_name'                  => 'nullable|string|max:100',
            'featured_image'               => 'nullable|image|max:5120',
            'featured_image_alt'           => 'nullable|string|max:255',
            'og_image'                     => 'nullable|image|max:5120',
            'custom_filename'              => 'nullable|string|max:255',
            'faqs'                         => 'nullable|array',
            'faqs.*.question'              => 'nullable|string|max:255',
            'faqs.*.answer'                => 'nullable|string',
            'key_takeaways_text'           => 'nullable|string',
            'entity_about'                 => 'nullable|array',
            'entity_about.type'            => 'nullable|in:Person,Organization,Thing',
            'entity_about.name'            => 'nullable|string|max:150',
            'entity_about.job_title'       => 'nullable|string|max:150',
            'entity_about.alternate_names' => 'nullable|string|max:255',
            'entity_about.same_as'         => 'nullable|string|max:1000',
            'entity_about.mentions'        => 'nullable|string|max:500',
        ]);

        $data = array_merge($data, $this->extractAeoGeoData($request));
        unset($data['key_takeaways_text']);

        $slugName = \Illuminate\Support\Str::slug($request->slug ?: $request->title);
        if (!empty($data['content'])) {
            $data['content'] = $this->img->localizeInlineImages((string) $data['content'], $slugName, 12);
        }
        if ($request->hasFile('featured_image')) {
            if ($article->featured_image) $this->img->delete($article->featured_image);
            $customName = $request->input('custom_filename') ? \Illuminate\Support\Str::slug($request->input('custom_filename')) : $slugName;
            $result = $this->img->uploadAndConvert($request->file('featured_image'), 'articles', 1920, 80, $customName);
            $data['featured_image']       = $result['path'];
            $data['featured_image_thumb'] = $result['thumb_path'];
        }

        if ($request->hasFile('og_image')) {
            if ($article->og_image) $this->img->delete($article->og_image);
            $customName = ($request->input('custom_filename') ? \Illuminate\Support\Str::slug($request->input('custom_filename')) : $slugName) . '-og';
            $result = $this->img->uploadAndConvert($request->file('og_image'), 'articles/og', 1200, 85, $customName);
            $data['og_image'] = $result['path'];
        }

        if (session('admin_role') === 'magang') {
            if ($article->status === 'published') {
                return back()->with('error', 'Akun Magang tidak dapat mengubah artikel yang sudah terbit.');
            }
            $data['status'] = 'draft';
        }

        if ($data['status'] === 'published' && !$article->published_at) {
            $data['published_at'] = now();
        }

        // Clean empty faqs
        if (isset($data['faqs'])) {
            $data['faqs'] = array_values(array_filter($data['faqs'], fn($f) => !empty($f['question']) && !empty($f['answer'])));
        } else {
            $data['faqs'] = null; // if all removed
        }

        $article->update($data);
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    public function uploadInlineImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:5120',
            'alt'   => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
        ]);

        $nameHint = trim((string) ($request->input('alt') ?: $request->input('title') ?: 'artikel-gambar'));
        $slugName = \Illuminate\Support\Str::slug($nameHint) ?: 'artikel-gambar';
        $result = $this->img->uploadAndConvert($request->file('image'), 'articles/inline', 1200, 85, $slugName);

        return response()->json([
            'url' => '/storage/' . ltrim($result['path'], '/'),
        ]);
    }

    public function destroy(Article $article)
    {
        if (session('admin_role') === 'magang') {
            return back()->with('error', 'Akun Magang tidak diizinkan menghapus artikel.');
        }

        if ($article->featured_image) $this->img->delete($article->featured_image);
        $article->delete();
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus!');
    }

    private function extractAeoGeoData(Request $request): array
    {
        $linesRaw = (string) $request->input('key_takeaways_text', '');
        $takeaways = collect(preg_split('/\r\n|\r|\n/', $linesRaw))
            ->map(fn ($line) => trim(strip_tags($line)))
            ->filter()
            ->take(5)
            ->values()
            ->all();

        $rawEnt = $request->input('entity_about', []);
        $splitCsv = fn ($val) => collect(explode(',', (string) $val))
            ->map(fn ($v) => trim($v))
            ->filter()
            ->values()
            ->all();

        $entityAbout = null;
        if (!empty($rawEnt['name']) || !empty($rawEnt['mentions']) || !empty($rawEnt['same_as'])) {
            $entityAbout = [
                'type'            => $rawEnt['type'] ?? 'Person',
                'name'            => trim((string) ($rawEnt['name'] ?? '')),
                'job_title'       => trim((string) ($rawEnt['job_title'] ?? '')),
                'alternate_names' => $splitCsv($rawEnt['alternate_names'] ?? ''),
                'same_as'         => $splitCsv($rawEnt['same_as'] ?? ''),
                'mentions'        => $splitCsv($rawEnt['mentions'] ?? ''),
            ];
        }

        return [
            'key_takeaways' => !empty($takeaways) ? $takeaways : null,
            'entity_about'  => $entityAbout,
        ];
    }
}
