@extends('layouts.public')

@section('title', 'Berita Dunia')
@section('meta_description', 'Agregasi metadata berita dunia dari sumber eksternal dengan tautan ke laporan asli.')

@section('content')
<section class="page-heading"><div class="wrap"><div class="page-kicker"><a href="{{ route('home') }}">Beranda</a> / World Desk</div><div class="page-heading-row"><div><h1>Berita Dunia</h1><p>Berita internasional dari sumber eksternal, ditampilkan sebagai metadata dan tautan ke laporan asli.</p></div><div class="page-heading-meta"><span>WORLD DESK</span><strong>Terbaru</strong></div></div></div></section>
<section class="section world-page-section"><div class="wrap"><div class="section-head"><h2>Terbaru dari dunia</h2><span class="result-count">Metadata link-only</span></div>
    @php($worldLead = $worldNews->getCollection()->first())
    @php($worldCards = $worldNews->getCollection()->skip(1))
    @if($worldLead)
        <div class="world-feature-layout">
            <article class="world-feature-card">
                <a class="world-feature-image" href="{{ $worldLead->canonical_url }}" target="_blank" rel="noopener noreferrer"><img src="{{ $worldLead->image_url ?: asset('images/hero-tagaroa-editorial.png') }}" alt="{{ $worldLead->image_url ? 'Foto dari '.$worldLead->source_domain : 'Ilustrasi Berita Dunia Tagaroa' }}" fetchpriority="high" onerror="this.onerror=null;this.src='{{ asset('images/hero-tagaroa-editorial.png') }}'"></a>
                <div class="world-feature-copy"><span class="product-label">{{ $worldLead->source_domain ?: $worldLead->source?->name }}</span><h2><a href="{{ $worldLead->canonical_url }}" target="_blank" rel="noopener noreferrer">{{ $worldLead->title }}</a></h2><p>Berita terbaru dari sumber internasional. Baca laporan lengkap melalui situs asal.</p><div class="meta">{{ optional($worldLead->published_at?->timezone('Asia/Makassar'))->translatedFormat('d F Y, H.i') ?: 'Baru ditemukan' }} WITA · Foto: {{ $worldLead->image_url ? ($worldLead->source_domain ?: 'sumber asli') : 'Tagaroa' }}</div><a class="text-link" href="{{ $worldLead->canonical_url }}" target="_blank" rel="noopener noreferrer">Baca di sumber asli <span aria-hidden="true">↗</span></a></div>
            </article>
            <aside class="world-side-list" aria-label="Berita dunia pilihan">
                @foreach($worldCards->take(2) as $item)
                    <a class="world-side-card" href="{{ $item->canonical_url }}" target="_blank" rel="noopener noreferrer"><span class="world-side-image"><img src="{{ $item->image_url ?: asset('images/hero-tagaroa-editorial.png') }}" alt="{{ $item->image_url ? 'Foto dari '.$item->source_domain : 'Ilustrasi Berita Dunia Tagaroa' }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/hero-tagaroa-editorial.png') }}'"></span><span><span class="product-label">{{ $item->source_domain ?: $item->source?->name }}</span><strong>{{ $item->title }}</strong><span class="meta">{{ optional($item->published_at?->timezone('Asia/Makassar'))->translatedFormat('d M Y') ?: 'Baru ditemukan' }} · Foto: {{ $item->image_url ? ($item->source_domain ?: 'sumber asli') : 'Tagaroa' }}</span></span></a>
                @endforeach
            </aside>
        </div>
        @if($worldCards->count() > 2)
            <div class="world-card-grid">
                @foreach($worldCards->skip(2) as $item)
                    <article class="world-item world-item-page"><a class="world-item-image" href="{{ $item->canonical_url }}" target="_blank" rel="noopener noreferrer"><img src="{{ $item->image_url ?: asset('images/hero-tagaroa-editorial.png') }}" alt="{{ $item->image_url ? 'Foto dari '.$item->source_domain : 'Ilustrasi Berita Dunia Tagaroa' }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/hero-tagaroa-editorial.png') }}'"></a><span class="product-label">{{ $item->source_domain ?: $item->source?->name }}</span><h2><a href="{{ $item->canonical_url }}" target="_blank" rel="noopener noreferrer">{{ $item->title }}</a></h2><div class="meta">{{ optional($item->published_at?->timezone('Asia/Makassar'))->translatedFormat('d M Y, H.i') ?: 'Baru ditemukan' }} WITA · Foto: {{ $item->image_url ? ($item->source_domain ?: 'sumber asli') : 'Tagaroa' }}</div><a class="text-link" href="{{ $item->canonical_url }}" target="_blank" rel="noopener noreferrer">Baca di sumber asli <span aria-hidden="true">↗</span></a></article>
                @endforeach
            </div>
        @endif
    @else
        <div class="empty">Belum ada berita dunia. Jalankan sinkronisasi sumber eksternal.</div>
    @endif
    {{ $worldNews->links() }}
</div></section>
@endsection
