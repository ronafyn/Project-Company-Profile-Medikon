<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ArtikelController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->paginate(10);
        return view('admin.artikel.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), $this->messages());
        $data['slug']   = Str::slug($data['title']) . '-' . Str::lower(Str::random(5));
        $data['image']  = $this->upload($request->file('image'));

        Article::create($data);
        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article)
    {
        return view('admin.artikel.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $data = $request->validate($this->rules(false), $this->messages());

        if ($request->hasFile('image')) {
            $this->hapus($article->image);
            $data['image'] = $this->upload($request->file('image'));
        } else {
            unset($data['image']);
        }

        $article->update($data);
        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diubah.');
    }

    public function destroy(Article $article)
    {
        $this->hapus($article->image);
        $article->delete();
        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }

    private function rules(bool $baru): array
    {
        return [
            'title'        => 'required|string|max:255',
            'category'     => 'required|string|max:50',
            'author'       => 'required|string|max:100',
            'excerpt'      => 'required|string|max:300',
            'content'      => 'required|string',
            'status'       => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'image'        => [$baru ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'required'  => ':attribute wajib diisi.',
            'image'     => 'File harus berupa gambar.',
            'mimes'     => 'Gambar harus berformat jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'in'        => 'Status tidak valid.',
        ];
    }

    private function upload($file): string
    {
        $nama = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/artikel'), $nama);
        return 'uploads/artikel/' . $nama;
    }

    private function hapus(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/artikel/')) {
            File::delete(public_path($path));
        }
    }
}