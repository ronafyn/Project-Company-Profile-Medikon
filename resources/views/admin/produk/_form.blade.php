
@php
    $v = fn($f) => old($f, isset($produk) ? $produk->$f : '');
@endphp

<style>
    .product-form .form-label {
        color: #5d4050;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .product-form .form-control,
    .product-form .form-select {
        border: 1px solid #ead7e0;
        border-radius: 10px;
        padding: 11px 13px;
        background-color: #fff;
    }

    .product-form .form-control:focus,
    .product-form .form-select:focus {
        border-color: #c0658a;
        box-shadow: 0 0 0 .2rem rgba(192, 101, 138, .12);
    }

    .product-form textarea {
        resize: vertical;
    }

    .product-form .upload-area {
        background: #fffafc;
        border: 1px dashed #d99ab4;
        border-radius: 12px;
        padding: 18px;
    }
</style>

<div class="product-form">
    <div class="row g-4">

        <div class="col-md-4">
            <label class="form-label">Kode Produk</label>
            <input type="text" name="kode_produk"
                   value="{{ $v('kode_produk') }}"
                   placeholder="Contoh: MPL001"
                   class="form-control @error('kode_produk') is-invalid @enderror">
            @error('kode_produk')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-8">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama_produk"
                   value="{{ $v('nama_produk') }}"
                   placeholder="Masukkan nama produk"
                   class="form-control @error('nama_produk') is-invalid @enderror">
            @error('nama_produk')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Kategori</label>
            <select name="kategori"
                    class="form-select @error('kategori') is-invalid @enderror">
                <option value="">-- Pilih kategori --</option>
                @foreach (['Obat Terapeutik', 'Obat Tradisional', 'Suplemen', 'Kosmetik'] as $opt)
                    <option value="{{ $opt }}" @selected($v('kategori') === $opt)>
                        {{ $opt }}
                    </option>
                @endforeach
            </select>
            @error('kategori')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Kemasan</label>
            <input type="text" name="kemasan"
                   value="{{ $v('kemasan') }}"
                   placeholder="Contoh: Botol 60 ml"
                   class="form-control @error('kemasan') is-invalid @enderror">
            @error('kemasan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Harga (Rp)</label>
            <input type="number" name="harga"
                   value="{{ $v('harga') }}"
                   min="0"
                   placeholder="Masukkan harga"
                   class="form-control @error('harga') is-invalid @enderror">
            @error('harga')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label class="form-label">Deskripsi Produk</label>
            <textarea name="deskripsi" rows="4"
                      placeholder="Tuliskan deskripsi produk..."
                      class="form-control @error('deskripsi') is-invalid @enderror">{{ $v('deskripsi') }}</textarea>
            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label class="form-label">Gambar Produk</label>

            <div class="upload-area">
                @isset($produk)
                    @if($produk->gambar)
                        <div class="mb-3">
                            <p class="small text-muted mb-2">Gambar saat ini:</p>
                            <img src="{{ asset($produk->gambar) }}"
                                 width="130" height="130"
                                 class="rounded-3"
                                 style="object-fit:cover;">
                        </div>
                    @endif

                    <p class="small text-muted">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </p>
                @endisset

                <input type="file" name="gambar"
                       accept="image/jpeg,image/png,image/webp"
                       class="form-control @error('gambar') is-invalid @enderror">

                <small class="text-muted d-block mt-2">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>

                @error('gambar')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>

    </div>
</div>
