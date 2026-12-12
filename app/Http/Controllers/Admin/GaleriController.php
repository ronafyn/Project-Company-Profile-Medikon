<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class GaleriController extends Controller
{
    public function index()
    {
        $galleries = Gallery::orderBy('sort_order')->latest()->paginate(10);
        return view('admin.galeri.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), $this->messages());
        $data['is_active'] = $request->boolean('is_active');
        $data['image'] = $this->upload($request->file('image'));

        Gallery::create($data);
        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galeri.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate($this->rules(false), $this->messages());
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $this->hapus($gallery->image);
            $data['image'] = $this->upload($request->file('image'));
        } else {
            unset($data['image']);
        }

        $gallery->update($data);
        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diubah.');
    }

    public function destroy(Gallery $gallery)
    {
        $this->hapus($gallery->image);
        $gallery->delete();
        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function rules(bool $baru): array
    {
        return [
            'title'       => 'required|string|max:255',
            'category'    => 'required|string|max:50',
            'description' => 'required|string|max:300',
            'location'    => 'required|string|max:100',
            'taken_at'    => 'nullable|date',
            'sort_order'  => 'required|integer|min:0',
            'image'       => [$baru ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'required'  => ':attribute wajib diisi.',
            'integer'   => ':attribute harus berupa angka.',
            'image'     => 'File harus berupa gambar.',
            'mimes'     => 'Gambar harus berformat jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    private function upload($file): string
    {
        $nama = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/galeri'), $nama);
        return 'uploads/galeri/' . $nama;
    }

    private function hapus(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/galeri/')) {
            File::delete(public_path($path));
        }
    }
}