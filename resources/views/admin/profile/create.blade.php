@extends('layouts.admin')

@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold mb-4">Tambah Profile</h1>

    <div class="bg-white rounded-lg shadow p-6 max-w-3xl">
        <form action="{{ route('admin.profiles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">Judul</label>
                <input type="text" name="title" value="{{ old('title') }}"
                       class="w-full border rounded px-3 py-2 text-sm @error('title') border-red-500 @enderror">
                @error('title')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">Konten (Tentang Kami)</label>
                <textarea name="content" rows="6"
                          class="w-full border rounded px-3 py-2 text-sm @error('content') border-red-500 @enderror">{{ old('content') }}</textarea>
                @error('content')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">
                    Link Video YouTube (opsional)
                </label>
                <input type="text" name="video" value="{{ old('video') }}"
                       placeholder="contoh: https://www.youtube.com/embed/BkETd682xoU"
                       class="w-full border rounded px-3 py-2 text-sm @error('video') border-red-500 @enderror">
                @error('video')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold mb-1">Gambar Header (opsional)</label>
                <input type="file" name="image"
                       class="w-full text-sm @error('image') border-red-500 @enderror">
                @error('image')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-2">
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                    Simpan
                </button>
                <a href="{{ route('admin.profiles.index') }}"
                   class="px-4 py-2 bg-gray-300 text-sm rounded hover:bg-gray-400">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
