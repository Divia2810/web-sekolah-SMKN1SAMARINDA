@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-bold mb-4">Tambah Prestasi</h2>

<form method="POST" action="{{ route('admin.achievement.store') }}" enctype="multipart/form-data" class="space-y-4">
    @csrf

    <input type="text" name="title" class="w-full p-2 border rounded" placeholder="Judul Prestasi">

    <label>Foto</label>
    <input type="file" name="image" class="w-full p-2 border rounded">

    <textarea name="description" class="w-full p-2 border rounded" placeholder="Deskripsi"></textarea>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
</form>
@endsection
