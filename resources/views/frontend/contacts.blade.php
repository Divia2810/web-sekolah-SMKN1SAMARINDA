@extends('layouts.frontend')
@section('content')

<section class="py-16 bg-slate-100" id="contact">
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-3xl font-bold text-center text-slate-800 mb-10">
            Kontak & Lokasi Sekolah
        </h2>

        <div class="grid md:grid-cols-2 gap-10">

            <div>
                <h3 class="text-xl font-bold text-slate-800 mb-4">Informasi Sekolah</h3>

                <p class="text-slate-600 mb-2"><b>Alamat:</b> Jl. H. M. Rifaddin, Samarinda</p>
                <p class="text-slate-600 mb-2"><b>Email:</b> info@smkn15samarinda.sch.id</p>
                <p class="text-slate-600 mb-6"><b>Telepon:</b> (0541) 123456</p>

                <iframe 
                    class="w-full h-64 rounded-xl shadow"
                    loading="lazy"
                    allowfullscreen
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15951.076527717071!2d117.11258744999999!3d-0.5054207000000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2df672fa6e0e2dfd%3A0xc991b5a9b2c0bb7!2sSMK%20Negeri%2015%20Samarinda!5e0!3m2!1sid!2sid!4v1700000000000">
                </iframe>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow">
                <h3 class="text-xl font-bold text-slate-800 mb-4">Kirim Pesan</h3>

                <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                    @csrf

                    <input type="text" name="nama" placeholder="Nama Lengkap"
                           class="w-full p-3 rounded-xl border border-slate-300 focus:ring focus:ring-blue-300">

                    <input type="email" name="email" placeholder="Email"
                           class="w-full p-3 rounded-xl border border-slate-300 focus:ring focus:ring-blue-300">

                    <textarea rows="4" name="pesan" placeholder="Pesan Anda"
                              class="w-full p-3 rounded-xl border border-slate-300 focus:ring focus:ring-blue-300"></textarea>

                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl w-full">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
