@extends('layouts.admin')

@section('title', 'Tambah Berita')
@section('content')

<h2 class="text-3xl font-bold mb-6">Tambah Berita</h2>

<form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow">
    @csrf

    <label class="block mb-3">
        <span class="font-medium">Judul</span>
        <input type="text" name="title" class="w-full border px-3 py-2 rounded" required>
    </label>

    <label class="block mb-3">
        <span class="font-medium">Isi Berita</span>
        <textarea name="content" rows="6"
                  class="w-full border px-3 py-2 rounded" required></textarea>
    </label>

    <label class="block mb-3">
        <span class="font-medium">Gambar (opsional)</span>
        <input type="file" name="image" class="w-full">
    </label>

    <button class="bg-blue-600 text-white px-4 py-2 rounded mt-4">
        Simpan
    </button>
</form>

@endsection
