@extends('layouts.app')

@section('content')
<div class="mx-auto" style="max-width:800px;">
    <a href="{{ route('artikel') }}" class="btn btn-outline-secondary btn-sm mb-3">&larr; Kembali</a>

    <span class="badge bg-secondary mb-2">{{ $article->category }}</span>
    <h1 class="h3 fw-bold text-brand">{{ $article->title }}</h1>
    <p class="text-muted small">
        {{ $article->author }} &middot; {{ optional($article->published_at)->translatedFormat('d F Y') }}
    </p>

    @if($article->image)
        <img src="{{ asset($article->image) }}" class="img-fluid rounded mb-4" alt="{{ $article->title }}">
    @endif

    <div>{!! nl2br(e($article->content)) !!}</div>
</div>
@endsection