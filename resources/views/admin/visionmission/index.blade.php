@extends('layouts.admin')

@section('content')

<h2 class="text-3xl font-bold mb-6">Visi & Misi Sekolah</h2>

@if ($data)
<div class="p-6 bg-white rounded shadow">
    
    <h3 class="text-xl font-bold mb-3">Visi</h3>
    <p>{!! $data->visi !!}</p>

    <h3 class="text-xl font-bold mt-6 mb-3">Misi</h3>
    <p>{!! $data->misi !!}</p>

    <a href="{{ route('admin.visionmission.edit', $data->id) }}"
       class="mt-6 inline-block bg-blue-600 text-white px-4 py-2 rounded">
       Edit
    </a>

</div>
@else
<p class="text-gray-600">Belum ada data.</p>

<a href="{{ route('admin.visionmission.create') }}"
   class="bg-green-600 text-white px-4 py-2 rounded inline-block mt-4">
   Tambah Data
</a>

@endif

@endsection
