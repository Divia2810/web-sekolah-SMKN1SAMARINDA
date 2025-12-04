@extends('layouts.admin')

@section('title', 'Edit Berita')
@section('content')

<h2 class="text-3xl font-bold mb-6">Edit Berita</h2>

<form action="{{ route('admin.news.update', $news->id) }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow">

    @csrf
    @method('PUT')

    <label class="block mb-3">
        <span class="font-medium">Judul</span>
        <input type="text" name="title" value="{{ $news->title }}"
               class="w-full border px-3 py-2 rounded" required>
    </label>

    <label class="block mb-3">
        <span class="font-medium">Isi Berita</span>
        <textarea name="content" rows="6"
                  class="w-full border px-3 py-2 rounded" required>{{ $news->content }}</textarea>
    </label>

    <label class="block mb-3">
        <span class="font-medium">Gambar</span><br>

        @if ($news->image)
            <img src="{{ asset('uploads/news/'.$news->image) }}" class="h-20 mb-3 rounded">
        @endif

        <input type="file" name="image">
    </label>

    <button class="bg-blue-600 text-white px-4 py-2 rounded mt-4">
        Update
    </button>

</form>

@endsection
