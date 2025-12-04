@extends('layouts.frontend')

@section('content')

<h2 class="text-3xl font-bold mb-6">Struktur Organisasi</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach($organizations as $o)
        <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-xl transition">

            @if($o->image)
                <div class="w-full h-64 overflow-hidden">
                    <img 
                        src="{{ asset('uploads/organization/'.$o->image) }}" 
                        class="w-full h-full object-cover"
                    >
                </div>
            @endif

            <div class="p-4">
                <h3 class="font-bold text-xl mb-1">
                    {{ $o->title }}
                </h3>

                <p class="text-gray-600">
                    {{ $o->description }}
                </p>
            </div>

        </div>
    @endforeach
</div>

@endsection
