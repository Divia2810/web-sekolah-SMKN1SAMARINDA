@extends('layouts.admin')

@section('content')

<h2 class="text-3xl font-bold mb-6">Tambah Visi & Misi</h2>

<form action="{{ route('admin.visionmission.store') }}" method="POST">
    @csrf

    <label class="font-bold">Visi</label>
    <textarea name="visi" class="w-full p-3 border rounded mb-4" rows="4"></textarea>

    <label class="font-bold">Misi</label>
    <textarea name="misi" class="w-full p-3 border rounded mb-4" rows="6"></textarea>

    <button class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
</form>

@endsection
