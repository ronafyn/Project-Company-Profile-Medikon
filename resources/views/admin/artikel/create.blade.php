@extends('layouts.admin')
@section('title', 'Tambah Artikel')
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.artikel._form')
        <div class="mt-4">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div></div>
@endsection