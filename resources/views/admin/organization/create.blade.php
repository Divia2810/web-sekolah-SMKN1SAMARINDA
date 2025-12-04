@extends('layouts.admin')

@section('title', 'Tambah Struktur Organisasi')

@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">Tambah Struktur Organisasi</h2>

    <form action="{{ route('admin.organization.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Judul</label>
        <input type="text" name="title" class="w-full border p-2 rounded mb-3">

        <label>Gambar Struktur</label>
        <input type="file" name="image" class="w-full border p-2 rounded mb-3">

        <label>Deskripsi</label>
        <textarea name="description" class="w-full border p-2 rounded mb-3"></textarea>

        <button class="bg-blue-600 px-4 py-2 text-white rounded">Simpan</button>
    </form>
</div>
@endsection
