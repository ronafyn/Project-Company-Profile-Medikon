@extends('layouts.admin')

@section('content')
<h1 class="h4 mb-3">Ubah Profil Perusahaan</h1>

<form action="{{ route('admin.profil.update', $profil) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.profil._form')
    <div class="mt-3">
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('admin.profil.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection