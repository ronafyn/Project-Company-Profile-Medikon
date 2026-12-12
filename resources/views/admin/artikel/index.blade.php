@extends('layouts.admin')
@section('title', 'Data Artikel')

@section('content')
<a href="{{ route('admin.artikel.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> Tambah Artikel</a>

<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead class="table-light">
        <tr><th>No</th><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Status</th><th class="text-end">Aksi</th></tr>
    </thead>
    <tbody>
    @forelse ($articles as $a)
        <tr>
            <td>{{ $articles->firstItem() + $loop->index }}</td>
            <td><img src="{{ asset($a->image) }}" width="60" class="rounded"></td>
            <td>{{ $a->title }}</td>
            <td>{{ $a->category }}</td>
            <td><span class="badge bg-{{ $a->status === 'published' ? 'success' : 'secondary' }}">{{ $a->status }}</span></td>
            <td class="text-end">
                <a href="{{ route('admin.artikel.edit', $a) }}" class="btn btn-sm btn-warning">Ubah</a>
                <form action="{{ route('admin.artikel.destroy', $a) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus artikel ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada artikel.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
<div class="mt-3">{{ $articles->links() }}</div>
@endsection