@extends('layouts.frontend')

@section('content')

<h2 class="text-3xl font-bold mb-8">Informasi PPDB</h2>

<div class="max-w-6xl mx-auto bg-white shadow-lg rounded-xl overflow-hidden">

    @if($ppdb->image)
        <img src="{{ asset('uploads/ppdb/' . $ppdb->image) }}"
             class="w-full max-h-[480px] object-cover rounded-t-xl">
    @endif

    <div class="p-8">

        <h3 class="text-3xl font-extrabold text-gray-800 mb-4">
            {{ $ppdb->title }}
        </h3>

        <div class="bg-blue-50 border border-blue-200 p-5 rounded-lg mb-6">
            <h4 class="text-lg font-semibold text-blue-700 mb-2 flex items-center gap-2">
                📅 Jadwal PPDB
            </h4>

            <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                {{ $ppdb->schedule }}
            </div>
        </div>

        <p class="text-gray-800 leading-relaxed mb-6">
            {!! nl2br(e($ppdb->description)) !!}
        </p>

        @if($ppdb->link)
        <div class="text-center mt-6">
            <a href="{{ $ppdb->link }}"
               target="_blank"
               class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg text-lg font-semibold shadow transition">
                Daftar PPDB Online
            </a>
        </div>
        @endif

    </div>
</div>

@endsection
