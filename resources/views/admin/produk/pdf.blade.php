<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Produk</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h2, p { text-align: center; margin: 3px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 5px; vertical-align: top; }
        th { background: #e9ecef; }
        img { width: 55px; }
        .kanan { text-align: right; }
    </style>
</head>
<body>
    <h2>PT. Medikon Prima Laboratories</h2>
    <p>Laporan Data Produk</p>
    <p>Dicetak tanggal {{ $tanggal }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Kode</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Kemasan</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produks as $produk)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if ($produk->gambar && file_exists(public_path($produk->gambar)))
                        <img src="{{ public_path($produk->gambar) }}">
                    @endif
                </td>
                <td>{{ $produk->kode_produk }}</td>
                <td>{{ $produk->nama_produk }}</td>
                <td>{{ $produk->kategori }}</td>
                <td>{{ $produk->kemasan }}</td>
                <td class="kanan">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center">Belum ada data produk.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>