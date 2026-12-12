<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'Profil Perusahaan' => CompanyProfile::count(),
            'Produk'            => Produk::count(),
            'Artikel'           => Article::count(),
            'Galeri'            => Gallery::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}