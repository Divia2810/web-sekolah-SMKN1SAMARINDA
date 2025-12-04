@extends('layouts.frontend')

@section('content')

@if(isset($detail))

<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow">

    @if ($detail->image)
        <img src="{{ asset('uploads/news/' . $detail->image) }}"
             class="w-full rounded-lg mb-6">
    @endif

    <h1 class="text-3xl font-bold mb-4">{{ $detail->title }}</h1>

    <p class="text-gray-500 mb-4">
        {{ $detail->created_at->format('d M Y') }}
    </p>

    <div class="prose prose-lg">
        {!! nl2br(e($detail->content)) !!}
    </div>

    <a href="{{ route('news.front') }}" 
       class="inline-block mt-6 px-4 py-2 bg-blue-600 text-white rounded">
        ← Kembali
    </a>

</div>

@else

<h2 class="text-3xl font-bold mb-6">Berita Sekolah</h2>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

@foreach ($news as $n)
    <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-4">

        @if ($n->image)
            <div class="w-full h-48 overflow-hidden rounded-lg mb-4">
                <img src="{{ asset('uploads/news/' . $n->image) }}"
                     class="w-full h-full object-cover"
                     alt="{{ $n->title }}">
            </div>
        @endif

        <h2 class="text-lg font-semibold mb-2 line-clamp-2">
            {{ $n->title }}
        </h2>

        <p class="text-slate-600 mb-3 line-clamp-3">
            {{ Str::limit(strip_tags($n->content), 120) }}
        </p>

        <a href="{{ url('/news/' . $n->id) }}"
           class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">
            Baca Selengkapnya
        </a>

    </div>
@endforeach

</div>

@endif

@endsection
