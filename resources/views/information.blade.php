@extends('layouts.public')

@section('title', $page['title'])

@section('content')
    <article class="information-page">
        <p class="eyebrow">Tagaroa</p>
        <h1>{{ $page['title'] }}</h1>
        <p class="information-lead">{{ $page['lead'] }}</p>

        @foreach ($page['sections'] as [$heading, $content])
            <section>
                <h2>{{ $heading }}</h2>
                <p>{{ $content }}</p>
            </section>
        @endforeach
    </article>
@endsection
