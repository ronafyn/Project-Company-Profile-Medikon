@php $v = fn($f) => old($f, isset($profil) ? $profil->$f : ''); @endphp

<div class="row g-3">
    @foreach ([
        'nama_perusahaan' => ['Nama Perusahaan', 'col-md-6'],
        'tagline'         => ['Tagline', 'col-md-6'],
        'email'           => ['Email', 'col-md-6'],
        'telepon'         => ['Telepon', 'col-md-6'],
        'alamat'          => ['Alamat', 'col-12'],
    ] as $f => [$label, $col])
        <div class="{{ $col }}">
            <label class="form-label">{{ $label }}</label>
            <input type="text" name="{{ $f }}" value="{{ $v($f) }}" class="form-control @error($f) is-invalid @enderror">
            @error($f) <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    @endforeach

    @foreach (['deskripsi' => 'Deskripsi', 'visi' => 'Visi', 'misi' => 'Misi'] as $f => $label)
        <div class="col-12">
            <label class="form-label">{{ $label }}</label>
            <textarea name="{{ $f }}" rows="4" class="form-control @error($f) is-invalid @enderror">{{ $v($f) }}</textarea>
            @error($f) <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    @endforeach

    <div class="col-12">
        <label class="form-label">Logo @isset($profil) <small class="text-muted">(kosongkan jika tidak diganti)</small> @endisset</label>
        @if(isset($profil) && $profil->logo)
            <div class="mb-2"><img src="{{ asset($profil->logo) }}" width="100" class="rounded"></div>
        @endif
        <input type="file" name="logo" accept="image/*" class="form-control @error('logo') is-invalid @enderror">
        @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>