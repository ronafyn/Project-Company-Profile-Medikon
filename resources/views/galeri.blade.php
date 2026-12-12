@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Galeri</h1>

    <div class="row g-3">
        @forelse($galeris as $g)
            <div class="col-6 col-md-4">
                <div class="card shadow-sm h-100">
                    <img src="{{ asset($g->image) }}" class="card-img-top" alt="{{ $g->title ?? 'Galeri' }}" style="height:220px;object-fit:cover;">
                    @if(!empty($g->title))
                        <div class="card-body py-2">
                            <p class="card-text small mb-0">{{ $g->title }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada foto.</p>
        @endforelse
    </div>
</div>
@endsection