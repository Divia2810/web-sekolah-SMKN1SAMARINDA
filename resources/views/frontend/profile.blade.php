@extends('layouts.frontend')

@section('content')

<div class="w-full mb-8">
    <img src="{{ asset('storage/gallery/gapura.png') }}"
         class="w-full h-48 md:h-72 object-cover rounded-lg shadow-md"
         alt="Gapura SMKN 15 Samarinda">
</div>

<div class="w-full bg-slate-100 py-16">
    <div class="max-w-6xl mx-auto px-4">

        <div class="mb-10">
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900 mb-2">
                TENTANG KAMI
            </h1>
            <div class="w-24 h-1 bg-blue-600 mb-8"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

            <div class="md:col-span-2">
                <div class="bg-orange-400 p-8 md:p-10 rounded-xl shadow text-white leading-relaxed">

                    <p class="text-xl font-semibold mb-4">
                        {{ $profile->title ?? 'Profil Singkat Sekolah' }}
                    </p>

                    <div class="text-base space-y-3">
                        @if(isset($profile) && $profile->content)
                            {!! nl2br(e($profile->content)) !!}
                        @else
                            <p>Belum ada konten profil.</p>
                        @endif
                    </div>

                </div>
            </div>

            <div class="space-y-6">


                    @php
    function convertToEmbed($url) {
        preg_match('/(youtu\.be\/|v=)([A-Za-z0-9_\-]+)/', $url, $m);
        return isset($m[2]) ? 'https://www.youtube.com/embed/' . $m[2] : null;
    }

    $embedUrl = convertToEmbed($profile->video);
@endphp

<div class="bg-blue-600 p-6 rounded-xl text-white shadow-lg">
    <h3 class="text-lg font-bold mb-3">Video Profil Sekolah</h3>

    @if($embedUrl)
        <iframe 
            src="{{ $embedUrl }}"
            class="w-full h-56 rounded-lg shadow-md"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen>
        </iframe>
    @else
        <p class="text-yellow-200 text-sm">Video tidak valid atau belum diset.</p>
    @endif
</div>

                <div class="bg-green-700 text-white p-6 rounded-xl shadow">
                    <p class="font-semibold mb-3">Informasi</p>

                    <ul class="text-sm space-y-2">
                        <li><a href="/visionmission" class="hover:underline">• Visi & Misi</a></li>
                        <li><a href="/organization" class="hover:underline">• Struktur Organisasi</a></li>
                        <li><a href="/major" class="hover:underline">• Jurusan</a></li>
                        <li><a href="/facility" class="hover:underline">• Fasilitas</a></li>
                        <li><a href="/extracurricular" class="hover:underline">• Ekstrakurikuler</a></li>
                        <li><a href="/gallery" class="hover:underline">• Galeri</a></li>
                        <li><a href="/news" class="hover:underline">• Berita</a></li>
                        <li><a href="/achievement" class="hover:underline">• Prestasi</a></li>
                        <li><a href="/contact" class="hover:underline">• Kontak</a></li>
                    </ul>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
