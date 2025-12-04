@extends('layouts.frontend')
@section('content')

<h2 class="text-3xl font-bold mb-6">Galeri Foto</h2>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    @foreach ($data as $g)
        <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-3">
            <img src="{{ asset('storage/' . $g->gambar) }}"
                 class="rounded-lg w-full h-48 object-cover mb-3">

            <h3 class="font-semibold text-lg">{{ $g->judul ?? 'Tanpa Judul' }}</h3>
        </div>
    @endforeach
</div>

@endsection
