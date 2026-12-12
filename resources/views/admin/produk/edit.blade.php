
@extends('layouts.admin')

@section('title', 'Ubah Produk')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold mb-1" style="color:#3d2a33;">
        Edit Produk
    </h2>
    <p class="text-muted mb-0">
        Perbarui informasi produk PT. Medikon Prima Laboratories.
    </p>
</div>

<div class="card border-0">
    <div class="card-body p-4">

        <div class="mb-4 pb-3 border-bottom">
            <h5 class="fw-bold mb-1" style="color:#a24d72;">
                <i class="bi bi-pencil-square me-2"></i>
                Perbarui Informasi Produk
            </h5>

            <p class="text-muted small mb-0">
                Silakan ubah data produk yang diperlukan.
            </p>
        </div>

        <form action="{{ route('admin.produk.update', $produk) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            @include('admin.produk._form')

            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-admin px-4">
                    <i class="bi bi-check-circle me-1"></i>
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.produk.index') }}"
                   class="btn btn-outline-secondary px-4">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
