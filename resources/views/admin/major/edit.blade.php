@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h2 class="text-xl font-bold mb-4">Edit Major</h2>

    <form action="{{ route('admin.major.update', $major->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <label>Name</label>
        <input type="text" name="name" value="{{ $major->name }}" class="w-full border mb-3 p-2">

        <label>Description</label>
        <textarea name="description" class="w-full border mb-3 p-2">{{ $major->description }}</textarea>

        <label>Image</label>
        <input type="file" name="image" class="w-full mb-3">

        @if($major->image)
            <img src="/uploads/major/{{ $major->image }}" width="120" class="mb-3">
        @endif

        <button class="px-4 py-2 bg-blue-500 text-white rounded">Update</button>
    </form>
</div>
@endsection
