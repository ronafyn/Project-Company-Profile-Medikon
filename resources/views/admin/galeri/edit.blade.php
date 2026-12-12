@extends('layouts.admin')
@section('title', 'Ubah Foto')
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('admin.galeri.update', $gallery) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.artikel._form')
        <div class="mt-4">
            <button class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div></div>
@endsection