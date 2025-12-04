@extends('layouts.admin')
@section('title', 'Edit Profil')

@section('content')

<h2 class="text-2xl font-bold mb-6">Edit Profil Sekolah</h2>

<form action="{{ route('admin.profiles.update', $profile->id) }}" 
      method="POST" 
      enctype="multipart/form-data"
      class="space-y-5 bg-white p-6 rounded-xl shadow">

    @csrf
    @method('PUT')

    <div>
        <label class="font-semibold">Judul</label>
        <input type="text" name="title" value="{{ $profile->title }}"
               class="w-full border px-3 py-2 rounded">
    </div>

    <div>
        <label class="font-semibold">Konten</label>
        <textarea name="content" rows="6"
                  class="w-full border px-3 py-2 rounded">{{ $profile->content }}</textarea>
    </div>

    <div>
        <label class="font-semibold">Gambar (opsional)</label>
        <input type="file" name="image" class="block mt-2">

        @if($profile->image)
            <img src="{{ asset('uploads/profile/' . $profile->image) }}" 
                 class="w-40 mt-3 rounded shadow">
        @endif
    </div>

    <div>
        <label class="font-semibold">Link Video YouTube</label>
        <input type="text" name="video" value="{{ $profile->video }}"
               placeholder="https://youtu.be/Fl-1w6OsD5U"
               class="w-full border px-3 py-2 rounded">
        <p class="text-sm text-gray-500 mt-1">*Tempel link YouTube saja, jangan iframe*</p>
    </div>

    <button class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
        Simpan Perubahan
    </button>

</form>

@endsection
