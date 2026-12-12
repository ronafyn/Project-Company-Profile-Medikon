@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<div class="text-center py-5">
    <h1 class="text-brand fw-bold">PT. Medikon Prima Laboratories</h1>
    <p class="lead text-muted">Your Partner in Health.</p>
    <a href="{{ route('produk') }}" class="btn bg-brand text-white me-2">Lihat Produk</a>
    <a href="{{ route('tentang') }}" class="btn btn-outline-secondary">Tentang</a>
</div>

<div class="row g-4 mt-2">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 text-center">
            <div class="card-body">
                <h5 class="text-brand fw-bold">Mutu Terjaga</h5>
                <p class="text-muted small mb-0">Setiap produk dibuat dengan pengawasan kualitas yang ketat.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 text-center">
            <div class="card-body">
                <h5 class="text-brand fw-bold">Produk Beragam</h5>
                <p class="text-muted small mb-0">Dari obat bebas hingga suplemen untuk berbagai kebutuhan.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 text-center">
            <div class="card-body">
                <h5 class="text-brand fw-bold">Terjangkau</h5>
                <p class="text-muted small mb-0">Harga bersahabat agar mudah dijangkau masyarakat.</p>
            </div>
        </div>
    </div>
    </div>

@if($artikelTerbaru->count())
<div class="mt-5">
    <h2 class="h4 fw-bold text-brand text-center mb-4">Artikel Terbaru</h2>

    <div class="row g-4 justify-content-center">
        @foreach($artikelTerbaru as $a)
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center">
                    @if($a->image)
                        <img src="{{ asset($a->image) }}" class="card-img-top" alt="{{ $a->judul }}" style="height:180px;object-fit:cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="text-brand fw-bold">{{ $a->judul }}</h5>
                        <a href="{{ route('artikel.detail', $a) }}" class="text-muted small stretched-link">Baca selengkapnya</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('artikel') }}" class="btn btn-outline-secondary btn-sm">Lihat semua</a>
    </div>
</div>
@endif



@endsection

