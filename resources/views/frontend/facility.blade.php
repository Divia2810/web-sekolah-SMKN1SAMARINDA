@extends('layouts.frontend')

@section('content')

<h2 class="text-3xl font-bold mb-6">Fasilitas Sekolah</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

@foreach($facilities as $f)
    <div class="shadow rounded-lg bg-white p-4">
        @if($f->image)
        <img src="/uploads/facility/{{ $f->image }}"
             class="w-full h-40 object-cover rounded mb-3">
        @endif

        <h3 class="font-bold text-xl mb-2 text-center">{{ $f->name }}</h3>
        <p class="text-gray-700">{{ $f->description }}</p>
    </div>
@endforeach

</div>

@endsection
