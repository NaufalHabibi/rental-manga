<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Comic;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComicController extends Controller
{
    public function userIndex()
    {
        $comics = Comic::with('category')->get();
        return view('user.comic.index', compact('comics'));
    }


    public function index()
    {
        $comic = Comic::with('category')->get();
        return view('comic.index', compact('comic'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('comic.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required',
            'category_id' => 'required',
            'stok' => 'required|integer',
            'deskripsi' => 'nullable',
            'cover' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers','public');
        }

        Comic::create($data);
        return redirect()->route('comic.index');
    }

    public function edit(Comic $comic)
    {
        $categories = Category::all();
        return view('comic.edit', compact('comic','categories'));
    }

    
    public function update(Request $request, Comic $comic)
    {
        $data = $request->validate([
            'judul' => 'required',
            'category_id' => 'required',
            'stok' => 'required|integer',
            'deskripsi' => 'nullable',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('cover')) {
            // hapus cover lama
            if ($comic->cover) {
                Storage::disk('public')->delete($comic->cover);
            }

            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $comic->update($data);

        return redirect()->route('comic.index')
            ->with('success', 'Komik berhasil diupdate');
    }


    public function destroy(Comic $comic)
    {
        if ($comic->cover) Storage::disk('public')->delete($comic->cover);
        $comic->delete();
        return back();
    }
}
