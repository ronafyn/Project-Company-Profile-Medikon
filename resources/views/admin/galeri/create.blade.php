@extends('layouts.admin')
@section('title', 'Tambah Foto')
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.galeri._form')
        <div class="mt-4">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div></div>
@endsection