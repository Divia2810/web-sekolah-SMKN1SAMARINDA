@extends('layouts.admin')

@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold mb-4">Profile</h1>

    <div class="mb-4 flex justify-between items-center">
        <p class="text-sm text-gray-500">
            Halaman ini untuk mengatur konten halaman <strong>Profil / Tentang Kami</strong> di frontend.
        </p>

        @if($profiles->count() == 0)
            <a href="{{ route('admin.profiles.create') }}"
               class="px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">
                + Tambah Profile
            </a>
        @else
            <a href="{{ route('admin.profiles.create') }}"
               class="px-4 py-2 bg-gray-300 text-gray-700 text-sm rounded-md cursor-not-allowed"
               onclick="return false;">
                + Tambah Profile (maksimal 1)
            </a>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow p-4">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b">
                    <th class="py-2 text-left">#</th>
                    <th class="py-2 text-left">Judul</th>
                    <th class="py-2 text-left">Gambar</th>
                    <th class="py-2 text-left">Video</th>
                    <th class="py-2 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($profiles as $profile)
                    <tr class="border-b">
                        <td class="py-2">{{ $loop->iteration }}</td>
                        <td class="py-2">{{ $profile->title }}</td>
                        <td class="py-2">
                            @if($profile->image)
                                <img src="{{ asset('uploads/profile/'.$profile->image) }}"
                                     alt="Profile Image"
                                     class="h-12 rounded object-cover">
                            @else
                                <span class="text-gray-400 text-xs">-</span>
                            @endif
                        </td>
                        <td class="py-2">
                            @if($profile->video)
                                <span class="text-xs text-green-600">Ada</span>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="py-2 text-right space-x-2">
                            <a href="{{ route('admin.profiles.edit', $profile->id) }}"
                               class="px-3 py-1 text-xs bg-yellow-400 text-white rounded hover:bg-yellow-500">
                                Edit
                            </a>

                            <form action="{{ route('admin.profiles.destroy', $profile->id) }}"
                                  method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('Yakin ingin menghapus profile ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1 text-xs bg-red-500 text-white rounded hover:bg-red-600">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-4 text-center text-gray-400 text-sm">
                            Belum ada data profile. Klik tombol <strong>Tambah Profile</strong> untuk membuat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
