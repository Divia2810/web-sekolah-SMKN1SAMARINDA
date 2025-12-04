@extends('layouts.admin')

@section('content')

<div class="w-full px-6 py-6">

    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-6 border">

        <h2 class="text-2xl font-semibold text-gray-800 mb-4">
            ✏️ Edit Pesan Kontak
        </h2>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.contacts.update', $contact->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-semibold text-gray-700">Nama</label>
                <input type="text" name="nama" value="{{ $contact->nama }}"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <div>
                <label class="block font-semibold text-gray-700">Email</label>
                <input type="email" name="email" value="{{ $contact->email }}"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <div>
                <label class="block font-semibold text-gray-700">Pesan</label>
                <textarea name="pesan" rows="5"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >{{ $contact->pesan }}</textarea>
            </div>

            <div class="flex justify-between mt-6">

                <a href="{{ route('admin.contacts.index') }}"
                    class="px-5 py-2 bg-gray-300 hover:bg-gray-400 rounded-lg font-semibold">
                    Kembali
                </a>

                <button type="submit"
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
