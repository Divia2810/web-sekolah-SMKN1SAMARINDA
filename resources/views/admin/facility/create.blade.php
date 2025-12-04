@extends('layouts.admin')

@section('content')

<h2 class="text-2xl font-bold mb-6">Tambah Fasilitas</h2>

<form action="{{ route('admin.facility.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Nama</label>
    <input type="text" name="name" class="w-full border p-2 mb-4">

    <label>Deskripsi</label>
    <textarea name="description" class="w-full border p-2 mb-4"></textarea>

    <label>Gambar</label>
    <input type="file" name="image" class="mb-4">

    <button class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
</form>

@endsection
