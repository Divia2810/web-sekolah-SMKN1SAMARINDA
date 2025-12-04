@extends('layouts.admin')
@section('title','Tambah PPDB')

@section('content')

<h2 class="text-2xl font-semibold mb-4">Tambah PPDB</h2>

<form action="{{ route('admin.ppdb.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label class="block mb-2 font-semibold">Judul</label>
    <input type="text" name="title"
           class="w-full border rounded-lg p-2 mb-4">

    <label class="block mb-2 font-semibold">Jadwal</label>
    <textarea name="schedule"
              class="w-full border rounded-lg p-2 mb-4"
              placeholder="Contoh: 10 - 20 Juni 2024"></textarea>

    <label class="block mb-2 font-semibold">Link Pendaftaran (opsional)</label>
    <input type="text" name="link"
           class="w-full border rounded-lg p-2 mb-4"
           placeholder="https://kaltim.siap-ppdb.com">

    <label class="block mb-2 font-semibold">Deskripsi</label>
    <textarea name="description"
              class="w-full border rounded-lg p-2 mb-4"></textarea>

    <label class="block mb-2 font-semibold">Gambar</label>
    <input type="file" name="image"
           class="mb-4">

    <button class="bg-blue-600 text-white px-6 py-2 rounded-lg">
        Simpan
    </button>
</form>

@endsection
