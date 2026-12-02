@extends('layouts.public')

@section('title', $category->name)
@section('meta_description', $category->description)

@section('content')
<section class="page-heading" style="--accent:{{ $category->accent_color }}"><div class="wrap"><div class="page-kicker"><a href="{{ route('home') }}">Beranda</a><span aria-hidden="true"> / </span>Rubrik Tagaroa</div><h1>{{ $category->name }}</h1><p>{{ $category->description }}</p></div></section>

<section class="section">
    <div class="wrap">
        <div class="section-head" style="--accent:{{ $category->accent_color }}"><h2>Tulisan terbaru</h2></div>
        <div class="grid">
            @forelse($articles as $article)
                @include('partials.card')
            @empty
                <div class="empty">Belum ada tulisan terbit di rubrik {{ $category->name }}. Pilih subrubrik di atas untuk mengenal cakupannya.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
