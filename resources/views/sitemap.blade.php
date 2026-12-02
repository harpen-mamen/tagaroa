<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('home') }}</loc></url>
    @foreach($categories as $category)
        <url><loc>{{ route('category', $category->slug) }}</loc><lastmod>{{ $category->updated_at->toAtomString() }}</lastmod></url>
        @foreach(config('editorial_sections.'.$category->slug, []) as $section)
            <url><loc>{{ route('category.section', [$category->slug, $section['slug']]) }}</loc></url>
        @endforeach
    @endforeach
    @foreach($articles as $article)
        <url><loc>{{ route('article', $article->slug) }}</loc><lastmod>{{ $article->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
</urlset>
