@php($cover = $article->publishedRevision?->media?->first())
<article class="card" style="--accent:{{ $article->category->accent_color ?? '#2563A6' }}">
    <a class="card-media" href="{{ route('article', $article->slug) }}" aria-label="Buka {{ $article->publishedRevision->title }}">
        @if($cover)
            <img src="{{ Storage::disk($cover->disk)->url($cover->path) }}" alt="{{ $cover->pivot->alt_text ?: $cover->original_name }}" loading="lazy">
        @else
            <img src="/images/hero-tagaroa-editorial.png" alt="Ilustrasi editorial Tagaroa" loading="lazy">
        @endif
    </a>
    <div class="card-body">
        <div class="eyebrow">{{ $article->category->name ?? '' }}</div>
        <h3><a href="{{ route('article',$article->slug) }}">{{ $article->publishedRevision->title }}</a></h3>
        <p>{{ $article->publishedRevision->summary }}</p>
        <div class="meta">{{ optional($article->first_published_at)->timezone('Asia/Makassar')->translatedFormat('d M Y, H.i') }} WITA</div>
    </div>
</article>
