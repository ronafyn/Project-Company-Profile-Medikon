@extends('layouts.app')
@section('title', 'Kontak')

@php
    $alamat  = 'Jl. Raya Serang Km 12. Bitung jaya, cikupa. Tangerang - Banten. 15710 ';
    $email   = 'marketing@medikon.id';
    $telepon = '+62 21 5963504';
@endphp

@section('content')
<style>
    .contact-icon { width:64px; height:64px; border-radius:50%; background:#fff; color:#c0658a; display:flex; align-items:center; justify-content:center; margin:0 auto 1.1rem; box-shadow:0 4px 12px rgba(192,101,138,.18); }
    .contact-icon svg { width:28px; height:28px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }
    .contact-card .btn { margin-top:auto; }
    .cta-box { background:linear-gradient(135deg,#8c3f5f,#c0658a); color:#fff; border-radius:1.5rem; padding:2.5rem 1.5rem; }
</style>

<div class="page-header text-center">
    <h2 class="fw-bold text-brand mb-1">Hubungi Kami</h2>
    <p class="text-muted mb-0">Kami siap membantu pertanyaan Anda seputar produk dan kerja sama</p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card soft-card contact-card h-100 text-center p-4 d-flex flex-column">
            <div class="contact-icon">
                <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <h5 class="fw-bold text-brand">Alamat</h5>
            <p class="text-muted small mb-3">{{ $alamat }}</p>
            <a href="https://www.google.com/maps/search/{{ urlencode($alamat) }}" target="_blank" rel="noopener" class="btn btn-outline-brand btn-sm">Lihat di Peta</a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card soft-card contact-card h-100 text-center p-4 d-flex flex-column">
            <div class="contact-icon">
                <svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
            </div>
            <h5 class="fw-bold text-brand">Email</h5>
            <p class="text-muted small mb-3">{{ $email }}</p>
            <a href="mailto:{{ $email }}" class="btn btn-outline-brand btn-sm">Kirim Email</a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card soft-card contact-card h-100 text-center p-4 d-flex flex-column">
            <div class="contact-icon">
                <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </div>
            <h5 class="fw-bold text-brand">Telepon</h5>
            <p class="text-muted small mb-3">{{ $telepon }}</p>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $telepon) }}" class="btn btn-outline-brand btn-sm">Telepon Sekarang</a>
        </div>
    </div>
</div>

<div class="cta-box text-center mt-5">
    <h4 class="fw-bold mb-2">Tertarik dengan produk kami?</h4>
    <p class="mb-3 opacity-75">Lihat daftar lengkap produk, lalu hubungi kami untuk informasi dan kerja sama.</p>
    <a href="{{ route('produk') }}" class="btn btn-light rounded-pill fw-semibold px-4">Lihat Produk</a>
</div>
@endsection