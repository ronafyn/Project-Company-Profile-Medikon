<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CompanyProfileController extends Controller
{
    public function index()
    {
        $profils = CompanyProfile::latest()->paginate(10);
        return view('admin.profil.index', compact('profils'));
    }

    public function create()
    {
        return view('admin.profil.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->uploadLogo($request->file('logo'));
        }

        CompanyProfile::create($data);

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function edit(CompanyProfile $profil)
    {
        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request, CompanyProfile $profil)
    {
        $data = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('logo')) {
            $this->hapusLogo($profil->logo);
            $data['logo'] = $this->uploadLogo($request->file('logo'));
        } else {
            unset($data['logo']);
        }

        $profil->update($data);

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil perusahaan berhasil diubah.');
    }

    public function destroy(CompanyProfile $profil)
    {
        $this->hapusLogo($profil->logo);
        $profil->delete();

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil perusahaan berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'nama_perusahaan' => 'required|string|max:255',
            'tagline'         => 'nullable|string|max:255',
            'deskripsi'       => 'required|string',
            'visi'            => 'required|string',
            'misi'            => 'required|string',
            'alamat'          => 'required|string|max:255',
            'telepon'         => 'required|string|max:50',
            'email'           => 'required|email|max:255',
            'logo'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'required'  => ':attribute wajib diisi.',
            'email'     => 'Format email tidak valid.',
            'image'     => 'File harus berupa gambar.',
            'mimes'     => 'Logo harus berformat jpg, jpeg, png, atau webp.',
            'logo.max'  => 'Ukuran logo maksimal 2 MB.',
        ];
    }

    private function uploadLogo($file): string
    {
        $nama = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/profil'), $nama);

        return 'uploads/profil/' . $nama;
    }

    private function hapusLogo(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/profil/')) {
            File::delete(public_path($path));
        }
    }
}