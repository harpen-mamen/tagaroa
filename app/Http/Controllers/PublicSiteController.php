<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\ExternalNewsItem;
use App\Models\SpecialEdition;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PublicSiteController extends Controller
{
    public function home()
    {
        $latest = Article::published()->with(['category', 'publishedRevision.format', 'publishedRevision.media', 'authors'])->latest('first_published_at')->limit(14)->get();
        $lead = $latest->first();
        $used = $lead ? [$lead->id] : [];
        $sections = Category::where('is_active', true)->orderBy('display_order')->get()->mapWithKeys(function ($category) use (&$used) {
            $items = Article::published()->where('category_id', $category->id)->whereNotIn('id', $used)->with(['publishedRevision.format', 'publishedRevision.media', 'authors'])->latest('first_published_at')->limit(4)->get();
            $used = [...$used, ...$items->pluck('id')->all()];

            return [$category->slug => $items];
        });
        $edition = SpecialEdition::where('status', 'published')->where('published_at', '<=', now())->latest('published_at')->first();
        $worldNews = ExternalNewsItem::visible()->with('source')->latest('published_at')->limit(5)->get();

        return view('home', compact('latest', 'lead', 'sections', 'edition', 'worldNews'));
    }

    public function category(string $slug)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $sections = config("editorial_sections.$slug", []);
        // Landing rubrik hanya menampilkan cuplikan singkat. Daftar lengkap ada
        // di halaman subrubrik agar halaman awal tetap ringkas.
        $articles = Article::published()
            ->whereBelongsTo($category)
            ->with(['publishedRevision.format', 'publishedRevision.media', 'authors', 'category'])
            ->latest('first_published_at')
            ->limit(3)
            ->get();

        return view('category', compact('category', 'sections', 'articles'));
    }

    public function categorySection(string $slug, string $sectionSlug)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $sections = config("editorial_sections.$slug", []);
        $section = collect($sections)->firstWhere('slug', $sectionSlug);
        abort_unless($section, 404);

        $articles = Article::published()
            ->whereBelongsTo($category)
            ->when(isset($section['format']), fn (Builder $query) => $query->whereHas('publishedRevision.format', fn (Builder $format) => $format->where('slug', $section['format'])))
            ->when(isset($section['tag']), fn (Builder $query) => $query->whereHas('tags', fn (Builder $tag) => $tag->where('slug', $section['tag'])))
            ->with(['publishedRevision.format', 'publishedRevision.media', 'authors', 'category'])
            ->latest('first_published_at')
            ->paginate(12);

        return view('category-section', compact('category', 'sections', 'section', 'articles'));
    }

    public function article(string $slug)
    {
        $article = Article::published()
            ->where('slug', $slug)
            ->with(['category', 'publishedRevision.format', 'publishedRevision.media', 'authors', 'tags', 'corrections'])
            ->firstOrFail();

        $related = Article::published()
            ->where('id', '<>', $article->id)
            ->where('category_id', $article->category_id)
            ->with(['category', 'publishedRevision.format', 'publishedRevision.media', 'authors'])
            ->latest('first_published_at')
            ->limit(3)
            ->get();

        return view('article', compact('article', 'related'));
    }

    public function search(Request $request)
    {
        $term = trim((string) $request->string('q'));
        $categorySlug = trim((string) $request->string('category'));
        $categories = Category::where('is_active', true)->orderBy('display_order')->get();
        $articles = Article::published()
            ->with(['publishedRevision.format', 'publishedRevision.media', 'category', 'authors'])
            ->when($term !== '', function (Builder $query) use ($term) {
                $query->whereHas('publishedRevision', function (Builder $revision) use ($term) {
                    $revision->where('title', 'like', "%{$term}%")
                        ->orWhere('summary', 'like', "%{$term}%")
                        ->orWhere('body', 'like', "%{$term}%");
                });
            })
            ->when($categorySlug !== '', fn (Builder $query) => $query->whereHas('category', fn (Builder $category) => $category->where('slug', $categorySlug)))
            ->when($term === '', fn (Builder $query) => $query->whereKey(0))
            ->latest('first_published_at')
            ->paginate(12)
            ->withQueryString();

        return view('search', compact('articles', 'categories', 'term', 'categorySlug'));
    }

    public function world()
    {
        $worldNews = ExternalNewsItem::visible()->with('source')->latest('published_at')->paginate(24)->withQueryString();

        return view('world', compact('worldNews'));
    }

    public function sitemap()
    {
        $articles = Article::published()->select(['slug', 'updated_at'])->latest('updated_at')->get();
        $categories = Category::where('is_active', true)->select(['slug', 'updated_at'])->get();

        return response()->view('sitemap', compact('articles', 'categories'))->header('Content-Type', 'application/xml');
    }

    public function editions()
    {
        $editions = SpecialEdition::where('status', 'published')->where('published_at', '<=', now())->latest('published_at')->paginate(12);

        return view('editions', compact('editions'));
    }

    public function edition(string $slug)
    {
        $edition = SpecialEdition::where('slug', $slug)->where('status', 'published')->where('published_at', '<=', now())->with(['articles' => fn ($q) => $q->published()->with(['publishedRevision', 'category'])])->firstOrFail();

        return view('edition', compact('edition'));
    }
}
