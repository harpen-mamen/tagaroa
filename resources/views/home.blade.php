@extends('layouts.public')

@section('title', 'Beranda')
@section('meta_description', 'Berita kampus, opini mahasiswa, profil, liputan Nusa Utara, foto cerita, video pendek, dan produk editorial Tagaroa.')

@section('content')
@php($gallery = ($sections['lensa'] ?? collect())->first() ?: $latest->get(2))
@php($picks = $latest->skip(2)->take(4))
@php($latestList = $latest->skip(6)->take(6))
<section class="editorial-home">
    <div class="wrap">
        <div class="mobile-section-head"><h1>Berita utama</h1><span>Geser untuk lainnya <span aria-hidden="true">↔</span></span></div>
        <div class="mobile-news-carousel" aria-label="Berita utama">
            @foreach($latest->take(5) as $item)
                @php($mobileCover = $item->publishedRevision?->media?->first())
                <a class="mobile-news-slide" href="{{ route('article', $item->slug) }}">
                    @if($mobileCover)
                        <img src="{{ Storage::disk($mobileCover->disk)->url($mobileCover->path) }}" alt="{{ $mobileCover->pivot->alt_text ?: $mobileCover->original_name }}" loading="lazy">
                    @else
                        <img src="/images/hero-tagaroa-editorial.png" alt="Ilustrasi editorial Tagaroa" loading="lazy">
                    @endif
                    <span class="mobile-news-slide-copy"><span class="product-label">{{ $item->category->name ?? 'Berita' }}</span><strong>{{ $item->publishedRevision->title }}</strong><span class="meta">{{ optional($item->first_published_at)->timezone('Asia/Makassar')->translatedFormat('d M Y') }} WITA</span></span>
                </a>
            @endforeach
        </div>
        <div class="editorial-grid">
            <article class="editorial-lead">
                @if($lead)
                    @php($leadCover = $lead->publishedRevision?->media?->first())
                    <a class="lead-image" href="{{ route('article', $lead->slug) }}">
                        @if($leadCover)<img src="{{ Storage::disk($leadCover->disk)->url($leadCover->path) }}" alt="{{ $leadCover->pivot->alt_text ?: $leadCover->original_name }}" fetchpriority="high">@else<img src="/images/hero-tagaroa-editorial.png" alt="Ilustrasi editorial Tagaroa">@endif
                    </a>
                    <div class="lead-copy">
                        <span class="product-label">{{ $lead->publishedRevision?->format?->name ?: 'Feature' }}</span>
                        <h1><a href="{{ route('article', $lead->slug) }}">{{ $lead->publishedRevision->title }}</a></h1>
                        <div class="meta">{{ $lead->category->name }} · {{ optional($lead->first_published_at)->timezone('Asia/Makassar')->translatedFormat('d M Y') }}</div>
                        <p>{{ $lead->publishedRevision->summary }}</p>
                        <a class="text-link" href="{{ route('article', $lead->slug) }}">Baca selengkapnya <span aria-hidden="true">→</span></a>
                    </div>
                @else
                    <div class="lead-copy empty"><span class="product-label">Tagaroa</span><h1>Merawat fakta dari kampus hingga Nusa Utara.</h1><p>Berita dan karya editorial akan tampil setelah diterbitkan redaksi.</p></div>
                @endif
            </article>

            <aside class="editorial-gallery">
                @if($gallery)
                    @php($galleryCover = $gallery->publishedRevision?->media?->first())
                    <a href="{{ route('article', $gallery->slug) }}" class="gallery-image">
                        @if($galleryCover)<img src="{{ Storage::disk($galleryCover->disk)->url($galleryCover->path) }}" alt="{{ $galleryCover->pivot->alt_text ?: $galleryCover->original_name }}">@else<img src="/images/hero-tagaroa-editorial.png" alt="Visual editorial Tagaroa">@endif
                    </a>
                    <div class="gallery-copy"><span class="product-label">Unpack Gallery · Lensa</span><h2><a href="{{ route('article', $gallery->slug) }}">{{ $gallery->publishedRevision->title }}</a></h2><p>{{ $gallery->publishedRevision->summary }}</p><a class="gallery-link" href="{{ route('category', 'lensa') }}">Lihat karya visual <span aria-hidden="true">→</span></a></div>
                @else
                    <div class="gallery-copy"><span class="product-label">Lensa</span><h2>Unpack Gallery</h2><p>Foto cerita, video pendek, dan infografis Tagaroa.</p></div>
                @endif
            </aside>
        </div>

        <section class="editor-picks">
            <div class="editorial-panel-head"><span>Editor's Picks</span><i></i><a href="{{ route('search') }}">Semua tulisan <span aria-hidden="true">→</span></a></div>
            <div class="picks-grid">
                @forelse($picks as $item)
                    @include('partials.card', ['article' => $item])
                @empty
                    <div class="empty">Belum ada pilihan redaksi.</div>
                @endforelse
            </div>
        </section>
    </div>
</section>

<section class="hero home-hero"><div class="wrap home-hero-inner">
    <div class="home-hero-copy">
        @if($lead)
            <div class="eyebrow">Pilihan Redaksi · {{ $lead->category->name }}</div>
            <h1><a href="{{ route('article', $lead->slug) }}">{{ $lead->publishedRevision->title }}</a></h1>
            <p>{{ $lead->publishedRevision->summary }}</p>
        @else
            <div class="eyebrow">Pers Mahasiswa Tagaroa</div>
            <h1>Merawat fakta dari kampus hingga Nusa Utara.</h1>
            <p>Jelajahi rubrik dan subbagian Tagaroa. Liputan akan tampil setelah disetujui dan diterbitkan redaksi.</p>
        @endif
    </div>
    <figure class="home-hero-visual">
        <img src="/images/hero-tagaroa-editorial.png?v={{ filemtime(public_path('images/hero-tagaroa-editorial.png')) }}" alt="Ilustrasi laut kepulauan, buku catatan, kamera, dan mikrofon untuk liputan Tagaroa" width="1774" height="887" fetchpriority="high">
    </figure>
</div></section>

<section class="latest-home-section">
    <div class="wrap">
        <div class="latest-section-head">
            <h2><span aria-hidden="true"></span>Terkini</h2>
            <a href="{{ route('search') }}">Semua berita</a>
        </div>
        <div class="latest-home-layout">
            <div class="latest-home-list">
                @forelse($latestList as $item)
                    @php($latestCover = $item->publishedRevision?->media?->first())
                    <a class="latest-home-item" href="{{ route('article', $item->slug) }}">
                        <span class="latest-home-image">
                            <img src="{{ $latestCover ? Storage::disk($latestCover->disk)->url($latestCover->path) : '/images/hero-tagaroa-editorial.png' }}" alt="{{ $latestCover?->pivot?->alt_text ?: ($latestCover?->original_name ?: 'Ilustrasi editorial Tagaroa') }}" loading="lazy">
                        </span>
                        <span class="latest-home-copy">
                            <span class="product-label">{{ $item->category->name ?? 'Berita' }}</span>
                            <strong>{{ $item->publishedRevision->title }}</strong>
                            <span class="latest-home-meta">Tim Redaksi <i aria-hidden="true">•</i> {{ optional($item->first_published_at)->timezone('Asia/Makassar')->translatedFormat('d M Y, H.i') }} WITA</span>
                        </span>
                    </a>
                @empty
                    <p class="empty">Belum ada berita terbaru.</p>
                @endforelse
            </div>
            <aside class="latest-home-sidebar">
                <section class="latest-about">
                    <h2>Tentang Tagaroa</h2>
                    <a class="latest-about-brand" href="{{ route('home') }}"><span>T</span>AGAROA</a>
                    <p>Pers mahasiswa yang merawat fakta, gagasan, dan cerita dari kampus hingga Nusa Utara.</p>
                    <a class="latest-about-link" href="{{ route('information', 'tentang') }}">Baca selengkapnya</a>
                </section>
                <section class="latest-editors-picks">
                    <h2>Pilihan Redaksi</h2>
                    <ol>
                        @foreach($picks->take(3) as $item)
                            <li><a href="{{ route('article', $item->slug) }}"><span class="latest-pick-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span><small>{{ $item->category->name ?? 'Berita' }}</small><strong>{{ $item->publishedRevision->title }}</strong></span></a></li>
                        @endforeach
                    </ol>
                </section>
            </aside>
        </div>
    </div>
</section>

<section class="section home-latest-legacy"><div class="wrap">
    <div class="section-head"><h2>Terbaru</h2></div>
    <div class="grid">
        @forelse($latest->skip($lead ? 1 : 0)->take(6) as $item)
            @include('partials.card', ['article' => $item])
        @empty
            <div class="empty">Belum ada tulisan terbit. Redaksi sedang menyiapkan liputan.</div>
        @endforelse
    </div>
</div></section>

<section class="section world-strip home-section"><div class="wrap">
    <div class="section-head"><h2>Berita Dunia</h2><a href="{{ route('world') }}">Lihat semua <span aria-hidden="true">→</span></a></div>
    <p class="world-note">Agregasi metadata berita dari sumber eksternal. Baca laporan lengkap melalui situs asal.</p>
    <div class="world-list world-list-home">
        @forelse($worldNews as $item)
            <a href="{{ $item->canonical_url }}" target="_blank" rel="noopener noreferrer" class="world-item"><span class="world-item-image"><img src="{{ $item->image_url ?: asset('images/hero-tagaroa-editorial.png') }}" alt="{{ $item->image_url ? 'Foto dari '.$item->source_domain : 'Ilustrasi Berita Dunia Tagaroa' }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/hero-tagaroa-editorial.png') }}'"></span><span class="product-label">{{ $item->source_domain ?: $item->source?->name }}</span><strong>{{ $item->title }}</strong><span class="meta">{{ optional($item->published_at?->timezone('Asia/Makassar'))->translatedFormat('d M Y, H.i') ?: 'Baru ditemukan' }} WITA · Foto: {{ $item->image_url ? ($item->source_domain ?: 'sumber asli') : 'Tagaroa' }}</span></a>
        @empty
            <div class="empty">Berita dunia akan muncul setelah sinkronisasi sumber eksternal.</div>
        @endforelse
    </div>
</div></section>

@foreach($sections as $slug => $items)
    @php($category = \App\Models\Category::where('slug', $slug)->first())
    <section class="section home-section {{ $loop->even ? 'alt' : '' }}" style="--accent:{{ $category->accent_color }}"><div class="wrap">
        <div class="section-head"><h2>{{ $category->name }}</h2><a href="{{ route('category', $slug) }}">Lihat rubrik →</a></div>
        <p>{{ $category->description }}</p>
        <nav class="section-tabs" aria-label="Subbagian {{ $category->name }}">
            @foreach(config("editorial_sections.$slug", []) as $section)
                <a href="{{ route('category.section', [$slug, $section['slug']]) }}">{{ $section['name'] }}</a>
            @endforeach
        </nav>
        <div class="grid">
            @forelse($items as $item)
                @include('partials.card', ['article' => $item])
            @empty
                <div class="empty">Belum ada konten terbit di rubrik {{ $category->name }}.</div>
            @endforelse
        </div>
    </div></section>
@endforeach

@if($edition)
<section class="section alt"><div class="wrap">
    <div class="eyebrow">Edisi Khusus</div>
    <h2><a href="{{ route('edition', $edition->slug) }}">{{ $edition->title }}</a></h2>
    <p>{{ $edition->description }}</p>
</div></section>
@endif

<section class="section"><div class="wrap">
    <div class="eyebrow">Suara Mahasiswa</div>
    <h2>Punya gagasan yang perlu didengar?</h2>
    <p>Kirim opini atau artikel ilmiah. Semua kiriman melalui pemeriksaan redaksi.</p>
    <a class="btn" href="{{ route('submissions.create') }}">Kirim tulisan</a>
</div></section>
@endsection
