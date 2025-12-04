@extends('layouts.admin')

@section('content')

<h2 class="text-2xl font-bold mb-4">Tambah Ekstrakurikuler</h2>

<form method="POST" action="{{ route('admin.extracurricular.store') }}" enctype="multipart/form-data" class="space-y-4">
    @csrf

    <label>Nama Ekstrakurikuler</label>
    <input type="text" name="nama" class="w-full p-3 border rounded" placeholder="Contoh: Pramuka, Paskibra">

    <label>Deskripsi</label>
    <textarea name="deskripsi" class="w-full p-3 border rounded h-32" placeholder="Tulis deskripsi..."></textarea>

    <label>Foto Ekskul</label>
    <input type="file" name="gambar" class="w-full p-2 border rounded">

    <button class="bg-blue-600 text-white px-5 py-2 rounded-lg">Simpan</button>
</form>

@endsection
