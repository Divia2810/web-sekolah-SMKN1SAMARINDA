@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">

    @php
        $cardClass = "p-6 rounded-xl shadow-lg bg-blue-600 text-white";
        $subText = "text-sm opacity-80";
    @endphp

    <div class="{{ $cardClass }}">
        <h3 class="text-lg font-semibold">Total Berita</h3>
        <p class="text-4xl font-bold mt-2">{{ $newsCount }}</p>
        <span class="{{ $subText }}">+ Informasi terbaru sekolah</span>
    </div>

    <div class="{{ $cardClass }}">
        <h3 class="text-lg font-semibold">Program Keahlian</h3>
        <p class="text-4xl font-bold mt-2">{{ $majorCount }}</p>
        <span class="{{ $subText }}">+ Keahlian unggulan</span>
    </div>

    <div class="{{ $cardClass }}">
        <h3 class="text-lg font-semibold">Ekstrakurikuler</h3>
        <p class="text-4xl font-bold mt-2">{{ $eskulCount }}</p>
        <span class="{{ $subText }}">+ Kegiatan siswa</span>
    </div>

    <div class="{{ $cardClass }}">
        <h3 class="text-lg font-semibold">Galeri Foto</h3>
        <p class="text-4xl font-bold mt-2">{{ $galleryCount }}</p>
        <span class="{{ $subText }}">+ Dokumentasi kegiatan</span>
    </div>

    <div class="{{ $cardClass }}">
        <h3 class="text-lg font-semibold">Fasilitas Sekolah</h3>
        <p class="text-4xl font-bold mt-2">{{ $facilityCount }}</p>
        <span class="{{ $subText }}">+ Sarana & prasarana</span>
    </div>

    <div class="{{ $cardClass }}">
        <h3 class="text-lg font-semibold">E-Book</h3>
        <p class="text-4xl font-bold mt-2">{{ $ebookCount }}</p>
        <span class="{{ $subText }}">+ Perpustakaan digital</span>
    </div>

    <div class="{{ $cardClass }}">
        <h3 class="text-lg font-semibold">PPDB</h3>
        <p class="text-4xl font-bold mt-2">{{ $ppdbCount }}</p>
        <span class="{{ $subText }}">+ PPDB Info</span>
    </div>

    <div class="{{ $cardClass }}">
        <h3 class="text-lg font-semibold">Profil</h3>
        <p class="text-4xl font-bold mt-2">{{ $profileCount }}</p>
        <span class="{{ $subText }}">+ Data profil sekolah</span>
    </div>

    <div class="{{ $cardClass }}">
        <h3 class="text-lg font-semibold">Prestasi</h3>
        <p class="text-4xl font-bold mt-2">{{ $achievementCount }}</p>
        <span class="{{ $subText }}">+ Capaian siswa/guru</span>
    </div>

    <div class="{{ $cardClass }}">
        <h3 class="text-lg font-semibold">Organisasi</h3>
        <p class="text-4xl font-bold mt-2">{{ $organizationCount }}</p>
        <span class="{{ $subText }}">+ Struktur kelembagaan</span>
    </div>

    <div class="{{ $cardClass }}">
        <h3 class="text-lg font-semibold">Kontak & Lokasi</h3>
        <p class="text-4xl font-bold mt-2">{{ $contactCount }}</p>
        <span class="{{ $subText }}">+ Informasi sekolah</span>
    </div>

    <div class="{{ $cardClass }}">
        <h3 class="text-lg font-semibold">Visi & Misi</h3>
        <p class="text-4xl font-bold mt-2">{{ $visionCount }}</p>
        <span class="{{ $subText }}">+ Arah & tujuan sekolah</span>
    </div>

    <div class="{{ $cardClass }}">
        <h3 class="text-lg font-semibold">Total Pengguna</h3>
        <p class="text-4xl font-bold mt-2">{{ $userCount }}</p>
        <span class="{{ $subText }}">+ Admin & user sistem</span>
    </div>

</div>

@endsection
