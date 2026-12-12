@extends('layouts.admin')
@section('title', 'Ubah Artikel')
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('admin.artikel.update', $article) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.artikel._form')
        <div class="mt-4">
            <button class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div></div>
@endsection