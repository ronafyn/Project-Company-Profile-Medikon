@extends('layouts.app')
@section('title', 'Produk')

@section('content')
<div class="page-header text-center">
    <h2 class="fw-bold text-brand mb-1">Produk Kami</h2>
    <p class="text-muted mb-0">Pilih kategori produk PT. Medikon Prima Laboratories.</p>
</div>

<div class="row g-4">
    @foreach ($kategori as $k)
    <div class="col-12 col-md-6 col-lg-3">
        <a href="{{ route('produk.kategori', $k['slug']) }}" class="text-decoration-none">
            <div class="card produk-card h-100">
                <div class="produk-img-wrap">
                    @if ($k['gambar'])
                        <img src="{{ asset($k['gambar']) }}" class="produk-img" alt="{{ $k['nama'] }}">
                    @endif
                </div>
                <div class="card-body">
                    <span class="badge-kategori small">{{ $k['jumlah'] }} produk</span>
                    <h5 class="card-title fw-bold mt-3 text-dark">{{ $k['nama'] }}</h5>
                    <p class="card-text text-muted small">{{ $k['deskripsi'] }}</p>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>

<p class="text-center mt-4 mb-0">
    <a href="{{ route('produk.kategori', 'semua') }}" class="text-brand text-decoration-none">Lihat semua produk &rarr;</a>
</p>
@endsection