<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::latest('tanggal')->get();
        return view('admin.news-index', compact('news'));
    }

    public function create()
    {
        return view('admin.news-form', ['news' => new News(), 'mode' => 'create']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required','string','max:255'],
            'excerpt' => ['nullable','string','max:255'],
            'body' => ['nullable','string'],
            'tanggal' => ['required','date'],
            'gambar' => ['nullable','image','mimes:jpg,jpeg,png,gif,jfif','max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('news', 'public');
        }

        $validated['slug'] = Str::slug($validated['title']);

        News::create($validated);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news)
    {
        return view('admin.news-form', ['news' => $news, 'mode' => 'edit']);
    }

    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => ['required','string','max:255'],
            'excerpt' => ['nullable','string','max:255'],
            'body' => ['nullable','string'],
            'tanggal' => ['required','date'],
            'gambar' => ['nullable','image','mimes:jpg,jpeg,png,gif,jfif','max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($news->gambar && Storage::disk('public')->exists($news->gambar)) {
                Storage::disk('public')->delete($news->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('news', 'public');
        }

        $validated['slug'] = Str::slug($validated['title']);

        $news->update($validated);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news)
    {
        if ($news->gambar && Storage::disk('public')->exists($news->gambar)) {
            Storage::disk('public')->delete($news->gambar);
        }
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }

    public function show(News $news)
    {
        return view('news.show', compact('news'));
    }
}
