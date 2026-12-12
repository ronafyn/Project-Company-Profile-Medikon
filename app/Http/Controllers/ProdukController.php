<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class ProdukController extends Controller
{
   private const KATEGORI = [
    'obat-terapeutik'  => ['nama' => 'Obat Terapeutik',  'deskripsi' => 'Obat untuk mengatasi keluhan dan penyakit tertentu sesuai khasiatnya.'],
    'obat-tradisional' => ['nama' => 'Obat Tradisional', 'deskripsi' => 'Jamu dan produk herbal dari bahan alami.'],
    'suplemen'         => ['nama' => 'Suplemen',         'deskripsi' => 'Suplemen untuk menjaga dan melengkapi kebutuhan tubuh.'],
    'kosmetik'         => ['nama' => 'Kosmetik',         'deskripsi' => 'Produk perawatan kulit dan wajah.'],
];

    public function index()
    {
        $kategori = collect(self::KATEGORI)->map(function ($k, $slug) {
            $k['slug']   = $slug;
            $k['jumlah'] = Produk::where('kategori', $k['nama'])->count();
            $k['gambar'] = Produk::where('kategori', $k['nama'])->orderBy('id')->value('gambar');
            return $k;
        });

        return view('produk.index', compact('kategori'));
    }

   public function kategori($slug)
{
    if ($slug === 'semua') {
        $kategori = [
            'nama'      => 'Semua Produk',
            'deskripsi' => 'Seluruh produk PT. Medikon Prima Laboratories dari semua kategori.',
        ];
        $produks = Produk::orderBy('id')->get();
    } else {
        abort_unless(isset(self::KATEGORI[$slug]), 404);

        $kategori = self::KATEGORI[$slug];
        $produks  = Produk::where('kategori', $kategori['nama'])->orderBy('id')->get();
    }

    return view('produk.kategori', compact('kategori', 'produks'));
}
}