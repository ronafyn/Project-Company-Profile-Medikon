@extends('layouts.admin')

@section('title', 'Data Produk')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color:#3d2a33;">Data Produk</h2>
        <p class="text-muted mb-0">
            Kelola produk PT. Medikon Prima Laboratories.
        </p>
    </div>

    <a href="{{ route('admin.produk.create') }}"
       class="btn btn-admin px-4 py-2">
        <i class="bi bi-plus-circle me-1"></i> Tambah Produk
    </a>
    <a href="{{ route('admin.produk.pdf') }}" target="_blank" class="btn btn-danger">Cetak PDF</a>
</div>

<div class="card border-0">
    <div class="card-body p-3 p-md-4">

        <div class="d-flex align-items-center mb-3">
            <h5 class="fw-bold mb-0" style="color:#a24d72;">
                <i class="bi bi-box-seam me-2"></i>Daftar Produk
            </h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr style="background:#fbeaf1;">
                        <th class="py-3">No</th>
                        <th class="py-3">Gambar</th>
                        <th class="py-3">Kode Produk</th>
                        <th class="py-3">Nama Produk</th>
                        <th class="py-3">Kategori</th>
                        <th class="py-3">Kemasan</th>
                        <th class="py-3">Harga</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($produks as $produk)
                    <tr>
                        <td>
                            {{ $loop->iteration + ($produks->currentPage() - 1) * $produks->perPage() }}
                        </td>

                        <td>
                            @if($produk->gambar)
                                <img src="{{ asset($produk->gambar) }}"
                                     width="55" height="55"
                                     class="rounded-3"
                                     style="object-fit:cover;">
                            @else
                                <div class="rounded-3 d-flex align-items-center justify-content-center"
                                     style="width:55px;height:55px;background:#fbeaf1;color:#a24d72;">
                                    <i class="bi bi-image fs-4"></i>
                                </div>
                            @endif
                        </td>

                        <td class="fw-semibold">{{ $produk->kode_produk }}</td>
                        <td>{{ $produk->nama_produk }}</td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2"
                                  style="background:#fbeaf1;color:#a24d72;">
                                {{ $produk->kategori }}
                            </span>
                        </td>
                        <td>{{ $produk->kemasan }}</td>
                        <td class="fw-semibold">
                            Rp {{ number_format($produk->harga, 0, ',', '.') }}
                        </td>

                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.produk.edit', $produk->id) }}"
                                   class="btn btn-sm"
                                   style="background:#fff2df;color:#a56a19;"
                                   title="Edit Produk">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('admin.produk.destroy', $produk->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm"
                                            style="background:#fde8eb;color:#bd455c;"
                                            title="Hapus Produk">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Belum ada produk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $produks->links() }}
        </div>

    </div>
</div>

@endsection