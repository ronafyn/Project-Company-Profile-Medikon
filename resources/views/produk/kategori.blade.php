@extends('layouts.app')
@section('title', $kategori['nama'])

@section('content')
<a href="{{ route('produk') }}" class="text-brand text-decoration-none small">&larr; Kembali ke semua kategori</a>

<div class="page-header text-center mt-3">
    <h2 class="fw-bold text-brand mb-1">{{ $kategori['nama'] }}</h2>
    <p class="text-muted mb-0">{{ $kategori['deskripsi'] }}</p>
</div>

<div class="row g-4">
    @forelse ($produks as $p)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card produk-card h-100">
            <div class="produk-img-wrap">
                <img src="{{ asset($p->gambar) }}" class="produk-img" alt="{{ $p->nama_produk }}">
            </div>
            <div class="card-body">
                <span class="badge-kategori small">{{ $p->kategori }}</span>
                <h5 class="card-title fw-bold mt-3">{{ $p->nama_produk }}</h5>
                <p class="card-text text-muted small">{{ $p->deskripsi }}</p>
            </div>
            <div class="card-footer bg-white border-0 pb-3 d-flex justify-content-between align-items-center">
                <small class="text-muted">{{ $p->kode_produk }} &middot; {{ $p->kemasan }}</small>
                <span class="harga">Rp {{ number_format($p->harga, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
    @empty
    <p class="text-center text-muted">Belum ada produk di kategori ini.</p>
    @endforelse
</div>

<p class="text-center small text-muted mt-4 mb-0">Menampilkan {{ $produks->count() }} produk</p>
@endsection