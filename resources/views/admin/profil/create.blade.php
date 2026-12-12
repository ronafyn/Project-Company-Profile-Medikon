@extends('layouts.admin')

@section('content')
<h1 class="h4 mb-3">Tambah Profil Perusahaan</h1>

<form action="{{ route('admin.profil.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.profil._form')
    <div class="mt-3">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.profil.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection