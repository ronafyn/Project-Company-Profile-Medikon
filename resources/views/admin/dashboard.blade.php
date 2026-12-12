@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Selamat Datang, {{ session('admin_name') }}!</h4>
        <p class="text-muted mb-0">
            Berikut ringkasan data website PT. Medikon Prima Laboratories.
        </p>
    </div>

    <div class="row g-4">
        @foreach ($stats as $label => $total)
            <div class="col-6 col-lg-3">
                <div class="card h-100 border-0">
                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted small fw-semibold">
                                {{ $label }}
                            </span>

                            @php
                                $icon = match (strtolower($label)) {
                                    'produk' => 'bi-capsule',
                                    'artikel' => 'bi-newspaper',
                                    'galeri' => 'bi-images',
                                    default => 'bi-bar-chart-line',
                                };
                            @endphp

                            <div class="rounded-3 d-flex align-items-center justify-content-center"
                                 style="width:44px;height:44px;background:#fbeaf1;color:#a24d72;">
                                <i class="bi {{ $icon }} fs-4"></i>
                            </div>
                        </div>

                        <div class="display-5 fw-bold" style="color:#a24d72;">
                            {{ $total }}
                        </div>

                        <div class="small text-muted mt-2">
                            Total {{ strtolower($label) }} tersimpan
                        </div>

                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card border-0 mt-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-2" style="color:#a24d72;">
                <i class="bi bi-heart-pulse-fill me-2"></i>
                Medikon Prima Laboratories
            </h5>

            <p class="text-muted mb-0">
                Selamat bekerja! Kelola produk, artikel, dan galeri website
                melalui menu di sebelah kiri.
            </p>
        </div>
    </div>

@endsection