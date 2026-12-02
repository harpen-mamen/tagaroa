@extends('layouts.public')

@section('title', $section['name'].' — '.$category->name)

@section('content')
<section class="page-heading" style="--accent:{{ $category->accent_color }}"><div class="wrap"><div class="page-kicker"><a href="{{ route('home') }}">Beranda</a><span aria-hidden="true"> / </span><a href="{{ route('category', $category->slug) }}">{{ $category->name }}</a><span aria-hidden="true"> / </span>{{ $section['name'] }}</div><h1>{{ $section['name'] }}</h1><p>{{ $section['description'] }}</p></div></section>

<section class="section">
    <div class="wrap">
        <div class="section-head" style="--accent:{{ $category->accent_color }}"><h2>Tulisan terbit</h2></div>
        <div class="grid">
            @forelse($articles as $article)
                @include('partials.card')
            @empty
                <div class="empty">Belum ada tulisan {{ $section['name'] }} yang terbit. Kunjungi kembali setelah redaksi menerbitkan karya pertama.</div>
            @endforelse
        </div>
        {{ $articles->links() }}
    </div>
</section>
@endsection
