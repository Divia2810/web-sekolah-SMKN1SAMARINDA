@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-bold mb-4">Edit E-Book</h2>

<form method="POST" action="{{ route('admin.ebook.update', $ebook->id) }}" enctype="multipart/form-data" class="space-y-4">
    @csrf @method('PUT')

    <input type="text" name="title" value="{{ $ebook->title }}" class="w-full p-2 border rounded">

    <label>File PDF Baru (opsional)</label>
    <input type="file" name="file" class="w-full p-2 border rounded">

    <label>Cover Baru (opsional)</label>
    <input type="file" name="cover" class="w-full p-2 border rounded">

    <button class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
