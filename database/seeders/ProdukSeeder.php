<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        Produk::truncate();
        File::ensureDirectoryExists(public_path('images/produk'));

        $data = [
            ['PRD-001', 'Ambeven', 'Obat Tradisional', 'Blister 10 kapsul', 34000, 'Membantu mengobati gejala ambeien / wasir.'],
            ['PRD-002', 'Glucosamine 500 mg', 'Suplemen', 'Blister 10 kapsul',25000 , 'Membantu memelihara kesehatan fungsi persendian.'],
            ['PRD-003', 'Zoralin Cream', 'Obat Terapeutik', 'Tube 10 gram',27000, 'Mengatasi dan meredakan infeksi jamur'],
            ['PRD-004', 'Mucotussan Syrup', 'Obat Tradisional', 'Botol 100 ml', 68000, 'Meredakan batuk berdahak dan batuk kering.'],
            ['PRD-005', 'Prostakur', 'Obat Tradisional', 'Strip 6 kapsul', 45000, 'Membantu memelihara kesehatan prostat.'],
            ['PRD-006', 'Starvit', 'Obat Tradisional', 'Sachet 10 gram', 4000, 'Minuman herbal temulawak untuk membantu menjaga stamina.'],
            ['PRD-007', 'Vital Ear Oil', 'Obat Terapeutik', 'Botol 10 ml', 32000, 'Membantu merawat kesehatan dan mencengah masalah telinga.'],
            ['PRD-008', 'White-neng', 'Kosmetik', 'Tube 10 gram', 59000, 'Membantu mengurangi kusam pada kulit wajah dan menyamarkan noda-noda hitam.'],
            ['PRD-009', 'Verile Acne Gel', 'Kosmetik', 'Tube 10 gram', 25000, 'Membantu merawat bagian kulit yang berjerawat'],
            ['PRD-010', 'Verile Acne Blemish Cream', 'Kosmetik', 'Tube 10 gram', 28000, 'Membantu menyamarkan bekas jerawat yang kemerahan.'],
            ['PRD-011', 'Amlodipine', 'Obat Terapeutik','Strip 10 Tablet', 30000, 'Membantu menurunkan dan menjaga tekanan darah'],
            ['PRD-012', 'Astaxanthin Natural','Suplemen' ,'Strip 6 kapsul', 58000, 'Membantu merawat kesehatan kulit'],
            ['PRD-013', 'Zoralin tablet','Obat Terapeutik', 'Strip 10 tablet', 33000, 'Mengatasi infeksi jamur berat yang menyerang organ dalam tubuh'],
            ['PRD-014', 'Cindala Gel','Kosmetik',' Tube 10 gram', 36000, 'Mengatasi jerawat yang meradang'],
            ['PRD-015', 'Polacel syrup', 'Obat Terapeutik','Botol 100 ml', 38000 , 'Meredakan gejala alergi berat yang disertai peradangan pada saluran pernafasan'],
            ['PRD-016', 'Bio formula', 'Suplemen', 'Strip 4 kapsul', 9000, 'Membantu menjaga daya tahan tubuh dan memenuhi nutrisi setiap hari'],
            ['PRD-017', 'Fenofibrate','Obat Terapeutik', 'Blister 10 kapsul', 29000, 'Membantu menurunkan kadar lemak darah dan kolestrol pada jantung'],
            ['PRD-018', 'Azovir Cream','Obat Terapeutik','Tube 5 gram', 27000, 'Mengatasi luka yang disebabkan oleh infeksi virus herpes'],
            ['PRD-019', 'Citicoline 500 mg','Suplemen','Strip 10 tablet', 93000, 'Membantu mengurangi penurunan kognitif pada pasien pasca stroke'],
            ['PRD-020', 'Echinacea MPL 500 mg', 'Suplemen', 'Strip 6 Tablet', 25000 , 'Membantu memelihara daya tahan tubuh'],
        ];

        foreach ($data as [$kode, $nama, $kategori, $kemasan, $harga, $deskripsi]) {
    $path = null;

    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        if (File::exists(public_path("images/produk/{$kode}.{$ext}"))) {
            $path = "images/produk/{$kode}.{$ext}";
            break;
        }
    }

    if (!$path) {
        $path = 'images/produk/' . $kode . '.svg';

        $ikon = match ($kategori) {
            'Obat Tradisional' => '<ellipse cx="300" cy="150" rx="24" ry="52" fill="#c0658a" transform="rotate(35 300 150)"/>',
            'Kosmetik'         => '<polygon points="300,98 313,137 352,150 313,163 300,202 287,163 248,150 287,137" fill="#c0658a"/>',
            'Suplemen'         => '<rect x="262" y="132" width="76" height="36" rx="18" fill="#c0658a" transform="rotate(-30 300 150)"/>',
            default            => '<rect x="288" y="118" width="24" height="64" rx="6" fill="#c0658a"/><rect x="268" y="138" width="64" height="24" rx="6" fill="#c0658a"/>',
        };

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400" viewBox="0 0 600 400">'
            . '<rect width="600" height="400" fill="#f4d6e2"/>'
            . '<circle cx="300" cy="150" r="64" fill="#c0658a" opacity="0.25"/>'
            . $ikon
            . '<text x="300" y="276" font-family="Arial, sans-serif" font-size="30" font-weight="bold" fill="#8c3f5f" text-anchor="middle">' . e($nama) . '</text>'
            . '<text x="300" y="316" font-family="Arial, sans-serif" font-size="20" fill="#c0658a" text-anchor="middle">' . e($kategori) . '</text>'
            . '</svg>';

        File::put(public_path($path), $svg);
    }

    Produk::create([
        'kode_produk' => $kode,
        'nama_produk' => $nama,
        'kategori'    => $kategori,
        'kemasan'     => $kemasan,
        'harga'       => $harga,
        'deskripsi'   => $deskripsi,
        'gambar'      => $path,
    ]);
}
    }
}