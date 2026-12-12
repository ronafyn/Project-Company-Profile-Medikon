@extends('layouts.app')
@section('title', 'Tentang')

@section('content')
<style>
    .card-pink { background:#fbeaf1; border:0; border-radius:1rem; box-shadow:0 4px 16px rgba(192,101,138,.10); }
    .card-pink-accent { border-left:6px solid #c0658a; }
</style>

<div class="page-header text-center">
    <h2 class="fw-bold text-brand mb-1">Tentang</h2>
    <p class="text-muted mb-0">Mengenal PT. Medikon Prima Laboratories</p>
</div>

<div class="card card-pink card-pink-accent mb-4">
    <div class="card-body p-4">
        <h5 class="text-brand fw-bold">Profil Perusahaan</h5>
        <p class="mb-0">PT. Medikon Prima Laboratories adalah perusahaan yang bergerak di bidang industri farmasi. Kami memproduksi obat dan suplemen kesehatan dengan mengutamakan mutu, keamanan, dan khasiat produk, agar masyarakat mendapatkan pilihan pengobatan yang dapat dipercaya.</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card card-pink h-100">
            <div class="card-body p-4">
                <h5 class="text-brand fw-bold">Visi</h5>
                <p class="mb-0"> Tes menjadi perusahaan farmasi yang terpercaya dan berkontribusi nyata bagi kesehatan masyarakat Indonesia.</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-pink h-100">
            <div class="card-body p-4">
                <h5 class="text-brand fw-bold">Misi</h5>
                <ul class="mb-0">
                    <li>Memproduksi obat yang bermutu dan aman digunakan.</li>
                    <li>Menjaga standar kualitas di setiap tahap produksi.</li>
                    <li>Menyediakan produk kesehatan yang terjangkau.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<h5 class="text-brand fw-bold mb-3">Nilai Perusahaan</h5>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card card-pink h-100 text-center">
            <div class="card-body p-4">
                <h6 class="fw-bold">Kualitas</h6>
                <p class="small text-muted mb-0">Mutu produk adalah prioritas utama kami.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-pink h-100 text-center">
            <div class="card-body p-4">
                <h6 class="fw-bold">Integritas</h6>
                <p class="small text-muted mb-0">Jujur dan bertanggung jawab dalam setiap proses.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-pink h-100 text-center">
            <div class="card-body p-4">
                <h6 class="fw-bold">Inovasi</h6>
                <p class="small text-muted mb-0">Terus berkembang untuk menghadirkan solusi kesehatan.</p>
            </div>
        </div>
    </div>
</div>
@endsection