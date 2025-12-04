@extends('layouts.admin')

@section('title', 'Tambah Foto Baru')

@section('content')

<h2 class="text-2xl font-bold mb-4">Tambah Foto Baru</h2>

<form action="{{ route('admin.gallery.store') }}" 
      method="POST" 
      enctype="multipart/form-data"
      class="space-y-4 bg-white p-6 rounded shadow">

    @csrf

    <div>
        <label class="block font-semibold mb-1">Judul (Opsional)</label>
        <input type="text" 
               name="judul" 
               class="w-full p-2 border rounded">
    </div>

    <div>
        <label class="block font-semibold mb-1">Gambar</label>
        <input type="file" 
               name="gambar" 
               class="w-full p-2 border rounded">
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">
        Simpan
    </button>
</form>

@endsection
