@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-bold mb-4">Tambah E-Book</h2>

<form method="POST" action="{{ route('admin.ebook.store') }}" enctype="multipart/form-data" class="space-y-4">
    @csrf

    <input type="text" name="title" placeholder="Judul E-Book" class="w-full p-2 border rounded">

    <label>File PDF</label>
    <input type="file" name="file" class="w-full p-2 border rounded">

    <label>Cover (optional)</label>
    <input type="file" name="cover" class="w-full p-2 border rounded">

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
</form>
@endsection
