<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;

class HalamanController extends Controller
{
    public function beranda()
    {
        $artikelTerbaru = Article::latest()->take(3)->get();
        $profil = CompanyProfile::first();

        return view('beranda', compact('artikelTerbaru', 'profil'));
    }

    public function tentang()
    {
        $profil = CompanyProfile::first();

        return view('tentang', compact('profil'));
    }

    public function artikel()
    {
        $artikels = Article::latest()->paginate(6);

        return view('artikel', compact('artikels'));
    }

    public function artikelDetail(Article $article)
    {
        return view('artikel-detail', compact('article'));
    }

    public function galeri()
    {
        $galeris = Gallery::latest()->get();

        return view('galeri', compact('galeris'));
    }
}