@extends('layouts.admin')
@section('title','PPDB')

@section('content')

<h2 class="text-2xl font-semibold mb-4">Informasi PPDB</h2>

<a href="{{ route('admin.ppdb.create') }}"
   class="bg-blue-600 text-white px-4 py-2 rounded-lg mb-6 inline-block">
    + Tambah PPDB
</a>

@if($ppdb)
<div class="bg-white p-6 rounded-xl shadow">

    @if($ppdb->image)
    <img src="{{ asset('uploads/ppdb/' . $ppdb->image) }}"
         class="w-full h-64 object-cover rounded-lg mb-4">
    @endif

    <h3 class="text-2xl font-bold">{{ $ppdb->title }}</h3>

    <p class="text-gray-600 mt-2 whitespace-pre-line">{{ $ppdb->schedule }}</p>

    <p class="mt-4">{{ $ppdb->description }}</p>

    <a href="{{ route('admin.ppdb.edit', $ppdb->id) }}"
       class="mt-4 inline-block bg-yellow-500 text-white px-4 py-2 rounded-lg">
        Edit
    </a>

</div>
@else
<p class="text-gray-500">Belum ada informasi PPDB.</p>
@endif

@endsection
