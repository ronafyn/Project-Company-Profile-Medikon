@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Artikel & Berita</h1>

    <div class="row g-4">
        @forelse($artikels as $a)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    @if($a->image)
                        <img src="{{ asset($a->image) }}" class="card-img-top" alt="{{ $a->title }}" style="height:200px;object-fit:cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $a->title }}</h5>
                        <p class="text-muted small">{{ $a->created_at->translatedFormat('d F Y') }}</p>
                        <p class="card-text">{{ \Illuminate\Support\Str::limit(strip_tags($a->content), 100) }}</p>
                    </div>
                    <div class="card-footer bg-transparent border-0">
                        <a href="{{ route('artikel.detail', $a) }}" class="btn btn-primary btn-sm">Baca selengkapnya</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada artikel.</p>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $artikels->links() }}
    </div>
</div>
@endsection