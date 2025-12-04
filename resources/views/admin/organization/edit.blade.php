@extends('layouts.admin')

@section('title', 'Edit Struktur Organisasi')

@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">Edit Struktur Organisasi</h2>

    <form action="{{ route('admin.organization.update', $organization->id) }}" 
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Judul</label>
        <input type="text" name="title" class="w-full border p-2 rounded mb-3"
               value="{{ $organization->title }}">

        <label>Gambar Struktur (opsional)</label>
        <input type="file" name="image" class="w-full border p-2 rounded mb-3">

        @if ($organization->image)
            <img src="{{ asset('uploads/organization/' . $organization->image) }}" 
                 class="w-24 h-24 rounded object-cover mb-3">
        @endif

        <label>Deskripsi</label>
        <textarea name="description" class="w-full border p-2 rounded mb-3">{{ $organization->description }}</textarea>

        <button class="bg-blue-600 px-4 py-2 text-white rounded">Update</button>
    </form>
</div>
@endsection
