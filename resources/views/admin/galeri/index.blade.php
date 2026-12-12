@extends('layouts.admin')
@section('title', 'Data Galeri')

@section('content')
<a href="{{ route('admin.galeri.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> Tambah Foto</a>

<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead class="table-light">
        <tr><th>No</th><th>Foto</th><th>Judul</th><th>Kategori</th><th>Lokasi</th><th>Status</th><th class="text-end">Aksi</th></tr>
    </thead>
    <tbody>
    @forelse ($galleries as $g)
        <tr>
            <td>{{ $galleries->firstItem() + $loop->index }}</td>
            <td><img src="{{ asset($g->image) }}" width="60" class="rounded"></td>
            <td>{{ $g->title }}</td>
            <td>{{ $g->category }}</td>
            <td>{{ $g->location }}</td>
            <td><span class="badge bg-{{ $g->is_active ? 'success' : 'secondary' }}">{{ $g->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td class="text-end">
                <a href="{{ route('admin.galeri.edit', $g) }}" class="btn btn-sm btn-warning">Ubah</a>
                <form action="{{ route('admin.galeri.destroy', $g) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus foto ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada foto galeri.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
<div class="mt-3">{{ $galleries->links() }}</div>
@endsection