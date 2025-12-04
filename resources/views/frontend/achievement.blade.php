@extends('layouts.frontend')

@section('content')

<h2 class="text-3xl font-bold mb-6">Prestasi Sekolah</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($achievements as $a)
        <div class="bg-white shadow rounded-xl overflow-hidden hover:shadow-lg transition">

            @if($a->image)
            <div class="w-full h-64 overflow-hidden">
                <img src="/uploads/achievement/{{ $a->image }}"
                     class="w-full h-full object-cover"
                     alt="{{ $a->title }}">
            </div>
            @endif
            
            <div class="p-4">
                <h3 class="font-bold text-xl mb-1">{{ $a->title }}</h3>
                <p class="text-gray-600">{{ Str::limit($a->description, 120) }}</p>
            </div>

        </div>
    @endforeach
</div>

@endsection
