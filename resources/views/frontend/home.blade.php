@extends('layouts.frontend')
@section('content')

<div class="w-full mb-8">
    <img src="{{ asset('storage/gallery/gapura.png') }}"
         class="w-full h-48 md:h-72 object-cover rounded-lg shadow-md"
         alt="Gapura SMKN 15 Samarinda">
</div>

<h2 class="text-3xl font-bold mb-4">Selamat Datang di SMKN 15 Samarinda</h2>

<p class="text-lg text-gray-600 mb-6">
    Website resmi sekolah sebagai pusat informasi kegiatan, pengumuman, dan profil sekolah.
</p>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition cursor-pointer">
        <h3 class="text-xl font-semibold mb-2 text-blue-600">Informasi Sekolah</h3>
        <p class="text-gray-600">Berita, agenda kegiatan, dan pengumuman resmi terbaru dari SMKN 15 Samarinda.</p>
    </div>

    <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition cursor-pointer">
        <h3 class="text-xl font-semibold mb-2 text-green-600">Program Keahlian</h3>
        <p class="text-gray-600">Informasi lengkap mengenai kompetensi keahlian yang tersedia di SMKN 15 Samarinda..</p>
    </div>

    <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition cursor-pointer">
        <h3 class="text-xl font-semibold mb-2 text-purple-600">Layanan Digital</h3>
        <p class="text-gray-600">Akses berbagai layanan sekolah seperti fasilitas, program, ekstrakurikuler, galeri, prestasi, organisasi, dan informasi pendukung lainnya.</p>
    </div>

</div>

@endsection
