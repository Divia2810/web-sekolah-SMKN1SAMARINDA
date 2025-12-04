<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;   
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
{
    $news = News::latest()->get();
    return view('admin.news.index', compact('news'));
}

public function create()
{
    return view('admin.news.create');
}

public function store(Request $r)
{
    $r->validate([
        'title' => 'required',
        'content' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);

    $filename = null;

    if ($r->hasFile('image')) {
        $filename = time() . '.' . $r->image->extension();
        $r->image->move(public_path('uploads/news'), $filename);
    }

    News::create([
        'title'   => $r->title,
        'content' => $r->content,
        'image'   => $filename
    ]);

    return redirect()->route('admin.news.index')
        ->with('success', 'Berita berhasil ditambahkan!');
}


public function edit($id)
{
    $news = News::findOrFail($id);
    return view('admin.news.edit', compact('news'));
}

public function update(Request $r, $id)
{
    $news = News::findOrFail($id);

    $filename = $news->image;
    if ($r->hasFile('image')) {
        $filename = time().'.'.$r->image->extension();
        $r->image->move(public_path('uploads/news'), $filename);
    }

    $news->update([
        'title' => $r->title,
        'content' => $r->content,
        'image' => $filename
    ]);

    return redirect()->route('admin.news.index');
}

public function destroy($id)
{
    News::findOrFail($id)->delete();
    return back();
}

}
