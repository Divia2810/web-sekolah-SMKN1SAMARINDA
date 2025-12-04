@extends('layouts.frontend')

@section('content')

<div class="max-w-3xl mx-auto px-6 py-16">

    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">
        Hubungi Kami
    </h1>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('contact.send') }}" method="POST" class="space-y-6 bg-white p-6 shadow-md rounded-xl">
        @csrf

        <div>
            <label class="block text-gray-700 font-medium mb-1">Nama Lengkap</label>
            <input type="text" name="nama"
                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                   placeholder="Masukkan nama anda" required>
            @error('nama')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Email</label>
            <input type="email" name="email"
                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                   placeholder="contoh@gmail.com" required>
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Pesan</label>
            <textarea name="pesan" rows="5"
                      class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                      placeholder="Tulis pesan anda..." required></textarea>
            @error('pesan')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold transition">
                Kirim Pesan
            </button>
        </div>

    </form>
</div>

@endsection