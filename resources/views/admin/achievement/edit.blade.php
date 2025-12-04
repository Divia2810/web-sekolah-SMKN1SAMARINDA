@extends('layouts.admin')

@section('content')

<h2 class="text-2xl font-bold mb-4">Edit Prestasi</h2>

<form method="POST" action="{{ route('admin.achievement.update', $achievement->id) }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PUT')

    <label class="font-semibold">Judul Prestasi</label>
    <input type="text" name="title" value="{{ $achievement->title }}" class="w-full p-2 border rounded">

    <label class="font-semibold">Deskripsi</label>
    <textarea name="description" class="w-full p-2 border rounded">{{ $achievement->description }}</textarea>

    <label class="font-semibold block">Foto Saat Ini</label>
    @if($achievement->image)
        <img src="{{ asset('uploads/achievement/'.$achievement->image) }}" width="120" class="rounded mb-2">
    @else
        <p class="text-gray-500">Tidak ada gambar</p>
    @endif

    <label class="font-semibold">Ubah Foto (optional)</label>
    <input type="file" name="image" class="w-full p-2 border rounded">

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
</form>

@endsection
