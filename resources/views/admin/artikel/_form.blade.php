@php $v = fn($f) => old($f, isset($article) ? $article->$f : ''); @endphp

<div class="row g-3">
    <div class="col-12">
        <label class="form-label">Judul</label>
        <input type="text" name="title" value="{{ $v('title') }}" class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Kategori</label>
        <input type="text" name="category" value="{{ $v('category') }}" class="form-control @error('category') is-invalid @enderror">
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Penulis</label>
        <input type="text" name="author" value="{{ $v('author') }}" class="form-control @error('author') is-invalid @enderror">
        @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Tanggal Terbit</label>
        <input type="date" name="published_at"
               value="{{ old('published_at', isset($article) ? optional($article->published_at)->format('Y-m-d') : '') }}"
               class="form-control @error('published_at') is-invalid @enderror">
        @error('published_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Ringkasan (maks. 300 karakter)</label>
        <textarea name="excerpt" rows="2" class="form-control @error('excerpt') is-invalid @enderror">{{ $v('excerpt') }}</textarea>
        @error('excerpt') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Isi Artikel</label>
        <textarea name="content" rows="8" class="form-control @error('content') is-invalid @enderror">{{ $v('content') }}</textarea>
        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (['draft' => 'Draft', 'published' => 'Published'] as $val => $label)
                <option value="{{ $val }}" @selected($v('status') === $val)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8">
        <label class="form-label">Gambar @isset($article) <small class="text-muted">(kosongkan jika tidak diganti)</small> @endisset</label>
        @isset($article) <div class="mb-2"><img src="{{ asset($article->image) }}" width="120" class="rounded"></div> @endisset
        <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>