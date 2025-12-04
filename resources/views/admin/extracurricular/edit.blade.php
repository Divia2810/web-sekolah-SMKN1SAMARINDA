@extends('layouts.admin')

@section('title', 'Edit Ekstrakurikuler')

@section('content')

<h2 class="text-2xl font-bold mb-4">Edit Ekstrakurikuler</h2>

<form action="{{ route('admin.extracurricular.update', $eskul->id) }}" 
      method="POST" 
      enctype="multipart/form-data" 
      class="bg-white p-6 rounded shadow max-w-xl">

    @csrf
    @method('PUT')

    <label class="font-semibold">Nama Ekskul</label>
    <input type="text" name="name" value="{{ $eskul->nama }}" 
           class="w-full p-2 border rounded mb-4">

    <label class="font-semibold">Deskripsi</label>
    <textarea name="description" class="w-full p-2 border rounded mb-4" rows="4">
        {{ $eskul->deskripsi }}
    </textarea>

    <label class="font-semibold">Foto Ekskul</label>

    @if($eskul->gambar)
        <img src="{{ asset('uploads/extracurricular/'.$eskul->gambar) }}"
             width="120" class="rounded mb-3">
    @endif

    <input type="file" name="image" class="w-full p-2 border rounded mb-4">

    <button class="bg-blue-600 text-white px-4 py-2 rounded">
        Update Ekskul
    </button>

</form>

@endsection
