@extends('layouts.admin')
@section('title', 'Edit PPDB')

@section('content')

<h2 class="text-2xl font-bold mb-4">Edit PPDB</h2>

<form action="{{ route('admin.ppdb.update', $ppdb->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf @method('PUT')

    <div>
        <label class="font-semibold">Judul</label>
        <input type="text" name="title" value="{{ $ppdb->title }}" class="w-full p-2 border rounded" required>
    </div>

    <div>
        <label class="font-semibold">Jadwal</label>
        <input type="text" name="schedule" value="{{ $ppdb->schedule }}" class="w-full p-2 border rounded">
    </div>

    <div>
        <label class="font-semibold">Link Pendaftaran</label>
        <input type="text" name="link" value="{{ $ppdb->link }}" class="w-full p-2 border rounded">
    </div>

    <div>
        <label class="font-semibold">Deskripsi</label>
        <textarea name="description" class="w-full p-2 border rounded" rows="4">{{ $ppdb->description }}</textarea>
    </div>

    <div>
        <label class="font-semibold">Gambar Baru</label>
        <input type="file" name="image" class="w-full p-2 border rounded">

        @if($ppdb->image)
        <img src="{{ asset('uploads/ppdb/' . $ppdb->image) }}"
             class="w-40 mt-2 rounded shadow">
        @endif
    </div>

    <button class="bg-green-600 text-white px-4 py-2 rounded">Update</button>

</form>

@endsection
