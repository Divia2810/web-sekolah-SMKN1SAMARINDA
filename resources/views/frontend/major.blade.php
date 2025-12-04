@extends('layouts.frontend')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-6">Jurusan</h2>

    @php
        $colors = [
            'bg-red-400',
            'bg-blue-400',
            'bg-green-400',
            'bg-orange-400',
            'bg-purple-400',
            'bg-pink-400',
            'bg-indigo-400'
        ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($majors as $i => $major)
        <div class="shadow rounded p-4 text-center {{ $colors[$i % count($colors)] }}">
            
            @if($major->image)
            <img src="/uploads/major/{{ $major->image }}" 
                 class="w-full h-40 object-cover mb-3 rounded mx-auto">
            @endif

            <h3 class="font-bold text-xl mb-2">{{ $major->name }}</h3>
            <p class="text-gray-700">{{ $major->description }}</p>
        </div>
        @endforeach
    </div>

</div>
@endsection