<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::latest()->paginate(10);
        return view('admin.produk.index', compact('produks'));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());
        $data['gambar'] = $this->uploadGambar($request->file('gambar'));

        Produk::create($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        return view('admin.produk.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate($this->rules($produk), $this->messages(), $this->attributes());

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($produk->gambar);           // buang gambar lama
            $data['gambar'] = $this->uploadGambar($request->file('gambar'));
        } else {
            unset($data['gambar']);                        // gambar tidak diganti
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil diubah.');
    }

    public function destroy(Produk $produk)
    {
        $this->hapusGambar($produk->gambar);
        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function cetakPdf()
    {
        $produks = Produk::orderBy('nama_produk')->get();

        $pdf = Pdf::loadView('admin.produk.pdf', [
            'produks' => $produks,
            'tanggal' => now()->format('d-m-Y'),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-produk.pdf');
    }

    // ---------- helper ----------

    private function rules(?Produk $produk = null): array
    {
        return [
            'kode_produk' => ['required', 'string', 'max:50',
                Rule::unique('produks', 'kode_produk')->ignore($produk?->id)],
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required|string|max:255',
            'deskripsi'   => 'required|string',
            'kemasan'     => 'required|string|max:255',
            'harga'       => 'required|integer|min:0',
            // wajib saat tambah, boleh kosong saat ubah
            'gambar'      => [$produk ? 'nullable' : 'required',
                'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'required'    => ':attribute wajib diisi.',
            'unique'      => ':attribute sudah dipakai.',
            'integer'     => ':attribute harus berupa angka.',
            'image'       => 'File harus berupa gambar.',
            'mimes'       => 'Gambar harus berformat jpg, jpeg, png, atau webp.',
            'gambar.max'  => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    private function attributes(): array
    {
        return [
            'kode_produk' => 'Kode produk',
            'nama_produk' => 'Nama produk',
            'kategori'    => 'Kategori',
            'deskripsi'   => 'Deskripsi',
            'kemasan'     => 'Kemasan',
            'harga'       => 'Harga',
            'gambar'      => 'Gambar',
        ];
    }

    private function uploadGambar($file): string
    {
        $nama = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/produk'), $nama);

        return 'uploads/produk/' . $nama;
    }

    private function hapusGambar(?string $path): void
    {
        // hanya hapus file yang memang hasil upload lewat admin
        if ($path && str_starts_with($path, 'uploads/produk/')) {
            File::delete(public_path($path));
        }
    }
}