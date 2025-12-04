@extends('layouts.admin')

@section('content')

<h2 class="text-3xl font-bold mb-6">Edit Visi & Misi</h2>

<form action="{{ route('admin.visionmission.update', $data->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label class="font-bold">Visi</label>
    <textarea name="visi" class="w-full p-3 border rounded mb-4" rows="4">{{ $data->visi }}</textarea>

    <label class="font-bold">Misi</label>
    <textarea name="misi" class="w-full p-3 border rounded mb-4" rows="6">{{ $data->misi }}</textarea>

    <button class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
</form>

@endsection
