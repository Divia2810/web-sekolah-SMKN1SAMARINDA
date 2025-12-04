@extends('layouts.admin')

@section('content')

<h2 class="text-2xl font-bold mb-6">Edit Fasilitas</h2>

<form action="{{ route('admin.facility.update', $data->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')

    <label>Nama</label>
    <input type="text" name="name" value="{{ $data->name }}" class="w-full border p-2 mb-4">

    <label>Deskripsi</label>
    <textarea name="description" class="w-full border p-2 mb-4">{{ $data->description }}</textarea>

    <label>Gambar</label>
    <input type="file" name="image" class="mb-4">

    @if($data->image)
    <img src="/uploads/facility/{{ $data->image }}" width="120" class="mb-4">
    @endif

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
</form>

@endsection
