@extends('layouts.frontend')

@section('content')

@if ($data)

<h1 class="text-4xl font-extrabold mb-6 text-center tracking-wide">
    VISI & MISI SEKOLAH
</h1>

<div class="w-full mb-10">
    <img src="{{ asset('storage/gallery/lapangan.png') }}"
         class="w-full h-56 md:h-72 object-cover rounded-lg shadow"
         alt="Gapura SMKN 15 Samarinda">
</div>

<h2 class="text-3xl font-bold text-center mb-4">VISI</h2>

<div class="w-full flex justify-center mb-10">
    <div class="w-11/12 md:w-3/4 bg-[#271d62] text-white p-6 rounded-xl shadow-md">
        <p class="leading-relaxed text-lg">
            {!! $data->visi !!}
        </p>
    </div>
</div>

<h2 class="text-3xl font-bold text-center mb-4">MISI</h2>

<div class="w-full flex justify-center mb-10">
    <div class="w-11/12 md:w-3/4 bg-[#D4811F] text-white p-6 rounded-xl shadow-md">
        <p class="leading-relaxed text-lg">
            {!! nl2br(e($data->misi)) !!}
        </p>
    </div>
</div>


@else

    <p class="text-gray-500">Belum ada data visi & misi.</p>

@endif

@endsection
