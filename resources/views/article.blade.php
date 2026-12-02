@extends('layouts.public')

@php
    $revision = $article->publishedRevision;
    $media = $revision->media;
    $hero = $media->first();
    $body = trim((string) $revision->body);
    $paragraphs = preg_split('/\R{2,}/', $body, -1, PREG_SPLIT_NO_EMPTY);
    $wordCount = str_word_count(strip_tags($body));
    $readingMinutes = max(1, (int) ceil($wordCount / 200));
@endphp

@section('title', $revision->title)
@section('meta_description', $revision->summary ?: $revision->title)

@section('content')
    <div class="article-reading-progress" aria-hidden="true"><span></span></div>

    <article class="article-page">
        <div class="wrap">
            <nav class="article-breadcrumb" aria-label="Posisi halaman">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('category', $article->category->slug) }}">{{ $article->category->name }}</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Bacaan</span>
            </nav>

            <div class="article-intro @unless($hero) article-intro-no-hero @endunless">
            <header class="article-header">
                <div class="article-kicker">
                    <span>{{ $article->category->name }}</span>
                    <i aria-hidden="true"></i>
                    <span>{{ $revision->format->name }}</span>
                </div>
                <h1>{{ $revision->title }}</h1>
                @if($revision->summary)
                    <p class="article-dek">{{ $revision->summary }}</p>
                @endif

                <div class="article-byline-row">
                    <div class="article-byline">
                        <span class="article-avatar" aria-hidden="true">{{ strtoupper(substr($article->authors->pluck('author_name')->first() ?: 'R', 0, 1)) }}</span>
                        <div>
                            <span class="article-byline-label">Ditulis oleh</span>
                            <strong>{{ $article->authors->pluck('author_name')->join(', ') ?: 'Redaksi Tagaroa' }}</strong>
                        </div>
                    </div>
                    <div class="article-facts">
                        <span>{{ $article->first_published_at->timezone('Asia/Makassar')->translatedFormat('d F Y') }} · WITA</span>
                        <span>{{ $readingMinutes }} menit baca</span>
                    </div>
                </div>
            </header>

            @if($hero)
                <figure class="article-hero">
                    <img src="{{ Storage::disk($hero->disk)->url($hero->path) }}" alt="{{ $hero->pivot->alt_text ?: $hero->original_name }}">
                    @if($hero->pivot->caption || $hero->pivot->credit)
                        <figcaption>{{ $hero->pivot->caption }} @if($hero->pivot->credit)<span>— {{ $hero->pivot->credit }}</span>@endif</figcaption>
                    @endif
                </figure>
            @endif
            </div>

            <div class="article-layout">
                <aside class="article-tools" aria-label="Alat bantu membaca">
                    <span class="article-tools-label">Baca nyaman</span>
                    <button type="button" data-font-size="decrease" aria-label="Perkecil ukuran teks">A−</button>
                    <button type="button" data-font-size="reset" aria-label="Kembalikan ukuran teks">A</button>
                    <button type="button" data-font-size="increase" aria-label="Perbesar ukuran teks">A+</button>
                    <a href="#article-body" aria-label="Mulai membaca">↓</a>
                </aside>

                <div class="article-main">
                    <div class="article-body" id="article-body">
                        @foreach($paragraphs as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    @if($revision->video_url)
                        <div class="article-video-link">
                            <a class="btn" rel="noopener noreferrer" href="{{ $revision->video_url }}">Tonton video liputan <span aria-hidden="true">↗</span></a>
                        </div>
                    @endif

                    @if($media->count() > 1)
                        <div class="article-gallery" aria-label="Galeri foto artikel">
                            @foreach($media->skip(1) as $item)
                                <figure class="media-item">
                                    <img src="{{ Storage::disk($item->disk)->url($item->path) }}" alt="{{ $item->pivot->alt_text ?: $item->original_name }}" loading="lazy">
                                    @if($item->pivot->caption || $item->pivot->credit)
                                        <figcaption>{{ $item->pivot->caption }} @if($item->pivot->credit)<span>— {{ $item->pivot->credit }}</span>@endif</figcaption>
                                    @endif
                                </figure>
                            @endforeach
                        </div>
                    @endif

                    @if($revision->data_sources)
                        <aside class="article-sources">
                            <h2>Sumber data</h2>
                            <p>{{ $revision->data_sources }}</p>
                        </aside>
                    @endif

                    <footer class="article-footer">
                        @if($article->tags->isNotEmpty())
                            <div class="article-tags" aria-label="Topik artikel">
                                @foreach($article->tags as $tag)
                                    <span>#{{ $tag->name }}</span>
                                @endforeach
                            </div>
                        @endif
                        <div class="article-share">
                            <span>Bagikan tulisan</span>
                            <a class="share-button share-whatsapp" href="https://wa.me/?text={{ urlencode($revision->title.' '.url()->current()) }}" target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.5a8.5 8.5 0 0 0-7.3 12.9L3.5 20.5l4.3-1.1A8.5 8.5 0 1 0 12 3.5Z" /><path d="M9.1 8.4c.2-.3.4-.3.7-.3h.5c.2 0 .4.1.5.4l.7 1.7c.1.2.1.4-.1.6l-.5.6c.5 1 1.3 1.7 2.3 2.2l.6-.6c.2-.2.4-.2.6-.1l1.7.8c.3.1.4.3.3.6-.2.9-.9 1.5-1.8 1.5-1.1 0-2.9-.9-4.2-2.1-1.2-1.2-2.1-2.9-2.1-4.1 0-.5.2-.9.6-1.2Z" /></svg><span class="share-label">WhatsApp</span></a>
                            <a class="share-button share-facebook" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.4 21v-7h2.4l.4-2.8h-2.8V9.4c0-.8.3-1.4 1.4-1.4h1.5V5.5c-.3 0-1.2-.1-2.2-.1-2.2 0-3.7 1.3-3.7 3.8v2H8v2.8h2.4v7h3Z" /></svg><span class="share-label">Facebook</span></a>
                            <button class="share-button share-instagram" type="button" data-copy-url="{{ url()->current() }}" aria-label="Salin tautan untuk dibagikan ke Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="4" /><circle cx="12" cy="12" r="3.5" /><circle cx="17.4" cy="6.7" r=".8" class="social-dot" /></svg><span class="share-label">Instagram</span></button>
                        </div>
                    </footer>
                </div>
            </div>
        </div>
    </article>

    @if($related->isNotEmpty())
        <section class="article-related section" aria-labelledby="related-heading">
            <div class="wrap">
                <div class="section-head">
                    <div>
                        <span class="page-kicker">Lanjut membaca</span>
                        <h2 id="related-heading">Tulisan lain dari {{ $article->category->name }}</h2>
                    </div>
                    <a href="{{ route('category', $article->category->slug) }}">Lihat semua →</a>
                </div>
                <div class="grid article-related-grid">
                    @foreach($related as $item)
                        @include('partials.card', ['article' => $item])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('head')
    <meta property="og:type" content="article">
    <meta property="og:image" content="{{ $hero ? Storage::disk($hero->disk)->url($hero->path) : asset('images/hero-tagaroa-editorial.png') }}">
@endpush

@push('scripts')
    <script>
        (() => {
            const article = document.querySelector('.article-body');
            const progress = document.querySelector('.article-reading-progress span');
            const root = document.documentElement;
            if (!article) return;

            const updateProgress = () => {
                const start = article.getBoundingClientRect().top + window.scrollY - 160;
                const distance = Math.max(1, article.offsetHeight - window.innerHeight + 220);
                const value = Math.min(100, Math.max(0, ((window.scrollY - start) / distance) * 100));
                if (progress) progress.style.width = `${value}%`;
            };
            window.addEventListener('scroll', updateProgress, { passive: true });
            window.addEventListener('resize', updateProgress);
            updateProgress();

            document.querySelectorAll('[data-font-size]').forEach((button) => {
                button.addEventListener('click', () => {
                    const action = button.dataset.fontSize;
                    const current = Number(root.dataset.articleScale || 100);
                    const next = action === 'increase' ? Math.min(120, current + 8) : action === 'decrease' ? Math.max(92, current - 8) : 100;
                    root.dataset.articleScale = next;
                    article.style.setProperty('--article-scale', `${next / 100}`);
                });
            });

            document.querySelectorAll('[data-copy-url]').forEach((button) => {
                button.addEventListener('click', async () => {
                    try {
                        await navigator.clipboard.writeText(button.dataset.copyUrl);
                        const label = button.querySelector('.share-label') || button;
                        const original = label.textContent;
                        label.textContent = 'Tautan tersalin';
                        window.setTimeout(() => label.textContent = original, 1800);
                    } catch (error) {
                        window.prompt('Salin tautan ini:', button.dataset.copyUrl);
                    }
                });
            });
        })();
    </script>
@endpush
