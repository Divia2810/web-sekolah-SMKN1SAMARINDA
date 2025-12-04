@extends('layouts.frontend')

@section('content')

<h2 class="text-3xl font-bold mb-8">Daftar E-Book</h2>

@if(request()->has('read'))
    @php
        $file = request()->get('read');
        $currentBook = $ebooks->firstWhere('file', $file);
    @endphp

    @if($currentBook)
        <div class="mb-10">
            <h3 class="text-2xl font-bold mb-3 flex items-center gap-2">
                📘 {{ $currentBook->title }}
            </h3>

            <iframe src="{{ asset('uploads/ebook/' . $currentBook->file) }}"
                    class="w-full h-[700px] rounded-lg shadow-lg border"
                    allowfullscreen>
            </iframe>
        </div>
    @endif
@endif


<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

    @foreach($ebooks as $ebook)

        @php
            $baseName = pathinfo($ebook->file, PATHINFO_FILENAME);

            $coverJpg = 'uploads/ebook/' . $baseName . '_cover.jpg';
            $coverPng = 'uploads/ebook/' . $baseName . '_cover.png';

            if (file_exists(public_path($coverJpg))) {
                $cover = asset($coverJpg);
            } elseif (file_exists(public_path($coverPng))) {
                $cover = asset($coverPng);
            } else {
                $cover = 'https://via.placeholder.com/300x400?text=No+Cover';
            }
        @endphp

        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">

            <img src="{{ $cover }}" class="w-full h-56 object-cover" alt="Cover Buku">

            <div class="p-4">

                <h3 class="text-lg font-semibold text-gray-900 mb-3">
                    {{ $ebook->title }}
                </h3>

                <a href="{{ url('/ebook?read=' . $ebook->file) }}"
                   class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg mb-2">
                    📖 Baca Sekarang
                </a>

                <a href="{{ asset('uploads/ebook/' . $ebook->file) }}" 
                   download
                   class="block w-full text-center bg-gray-200 hover:bg-gray-300 text-gray-800 py-2 rounded-lg">
                    ⬇ Download PDF
                </a>
            </div>

        </div>

    @endforeach
</div>

@endsection
