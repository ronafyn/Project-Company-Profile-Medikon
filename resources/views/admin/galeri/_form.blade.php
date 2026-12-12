@php $v = fn($f, $d = '') => old($f, isset($gallery) ? $gallery->$f : $d); @endphp

<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Judul</label>
        <input type="text" name="title" value="{{ $v('title') }}" class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Kategori</label>
        <input type="text" name="category" value="{{ $v('category') }}" class="form-control @error('category') is-invalid @enderror">
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Lokasi</label>
        <input type="text" name="location" value="{{ $v('location') }}" class="form-control @error('location') is-invalid @enderror">
        @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">Tanggal Foto</label>
        <input type="date" name="taken_at"
               value="{{ old('taken_at', isset($gallery) ? optional($gallery->taken_at)->format('Y-m-d') : '') }}"
               class="form-control @error('taken_at') is-invalid @enderror">
        @error('taken_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">Urutan</label>
        <input type="number" name="sort_order" value="{{ $v('sort_order', 0) }}" class="form-control @error('sort_order') is-invalid @enderror">
        @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Deskripsi (maks. 300 karakter)</label>
        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ $v('description') }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8">
        <label class="form-label">Foto @isset($gallery) <small class="text-muted">(kosongkan jika tidak diganti)</small> @endisset</label>
        @isset($gallery) <div class="mb-2"><img src="{{ asset($gallery->image) }}" width="120" class="rounded"></div> @endisset
        <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check">
            <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input"
                   @checked(old('is_active', isset($gallery) ? $gallery->is_active : true))>
            <label for="is_active" class="form-check-label">Tampilkan di website</label>
        </div>
    </div>
</div>