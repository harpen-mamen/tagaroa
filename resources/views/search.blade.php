@extends('layouts.public')

@section('title', $term ? 'Hasil pencarian: '.$term : 'Cari tulisan')
@section('meta_description', 'Cari berita, opini, feature, foto cerita, video pendek, dan produk editorial Tagaroa.')

@section('content')
<section class="page-heading"><div class="wrap"><div class="page-kicker">Pustaka Tagaroa</div><h1>Cari tulisan</h1><p>Temukan berita, gagasan, profil, liputan mendalam, dan karya visual dari redaksi Tagaroa.</p></div></section>

<section class="section">
    <div class="wrap">
        <form class="search-form" method="GET" action="{{ route('search') }}" role="search">
            <label class="sr-only" for="search-q">Kata kunci</label>
            <input id="search-q" name="q" value="{{ $term }}" placeholder="Contoh: beasiswa, Nusa Utara, opini..." autocomplete="off">
            <label class="sr-only" for="search-category">Rubrik</label>
            <select id="search-category" name="category">
                <option value="">Semua rubrik</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">Cari</button>
        </form>

        @if($term)
            <div class="section-head"><h2>Hasil untuk “{{ $term }}”</h2><span class="result-count">{{ $articles->total() }} tulisan</span></div>
            <div class="grid">
                @forelse($articles as $article)
                    @include('partials.card')
                @empty
                    <div class="empty">Belum ada tulisan yang cocok. Coba kata kunci lain atau pilih rubrik berbeda.</div>
                @endforelse
            </div>
            {{ $articles->links() }}
        @else
            <div class="empty search-empty">Masukkan kata kunci untuk mulai mencari di arsip Tagaroa.</div>
        @endif
    </div>
</section>
@endsection
