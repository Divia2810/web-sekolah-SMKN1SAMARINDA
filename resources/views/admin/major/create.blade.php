@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h2 class="text-xl font-bold mb-4">Add Major</h2>

    <form action="{{ route('admin.major.store') }}" 
      method="POST" 
      enctype="multipart/form-data">
        @csrf

        <label>Name</label>
        <input type="text" name="name" class="w-full border mb-3 p-2">

        <label>Description</label>
        <textarea name="description" class="w-full border mb-3 p-2"></textarea>

        <label>Image</label>
        <input type="file" name="image" class="form-control">


        <button class="px-4 py-2 bg-blue-500 text-white rounded">Save</button>
    </form>
</div>
@endsection
