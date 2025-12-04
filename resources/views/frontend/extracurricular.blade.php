@extends('layouts.frontend')

@section('content')

@if(isset($eskul) && $eskul instanceof \Illuminate\Support\Collection)

    <h2 class="text-3xl font-bold mb-6">Ekstrakurikuler Sekolah</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($eskul as $e)
            <div class="bg-white rounded-xl shadow p-4 hover:shadow-lg transition">

                @if ($e->gambar)
                    <img src="{{ asset('uploads/extracurricular/' . $e->gambar) }}" 
                         class="w-full h-48 object-cover rounded mb-3">
                @else
                    <div class="w-full h-48 bg-gray-200 rounded mb-3 flex items-center justify-center text-gray-500">
                        Tidak ada foto
                    </div>
                @endif

                <h3 class="font-bold text-xl mb-2">{{ $e->nama }}</h3>

                <p class="text-gray-700 mb-3">
                    {{ Str::limit($e->deskripsi, 120) }}
                </p>

                <a href="{{ url('/extracurricular/' . $e->id) }}" 
                   class="text-blue-600 font-semibold">
                    Lihat Detail →
                </a>
            </div>
        @endforeach
    </div>

@else

    <h2 class="text-3xl font-bold mb-4">{{ $eskul->nama }}</h2>

    @if($eskul->gambar)
        <img src="{{ asset('uploads/extracurricular/' . $eskul->gambar) }}" 
             class="w-full rounded-xl mb-4">
    @endif

    <p class="text-lg text-gray-700 mb-6">
        {{ $eskul->deskripsi }}
    </p>

    <a href="{{ url('/extracurricular') }}" class="text-blue-600 font-semibold">
        ← Kembali
    </a>

@endif

@endsection
