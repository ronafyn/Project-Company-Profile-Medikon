@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Profil Perusahaan</h1>
    <a href="{{ route('admin.profil.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr><th>Logo</th><th>Nama</th><th>Email</th><th>Telepon</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
            @forelse($profils as $profil)
                <tr>
                    <td>@if($p->logo)<img src="{{ asset($p->logo) }}" width="50" class="rounded">@endif</td>
                    <td>{{ $p->nama_perusahaan }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->telepon }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.profil.edit', $p) }}" class="btn btn-warning btn-sm">Ubah</a>
                        <form action="{{ route('admin.profil.destroy', $p) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus profil ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $profils->links() }}
@endsection