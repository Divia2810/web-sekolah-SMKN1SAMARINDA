@extends('layouts.admin')

@section('title', 'Struktur Organisasi')

@section('content')

<div class="bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">Daftar Struktur Organisasi</h2>

    <a href="{{ route('admin.organization.create') }}" 
       class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
        + Tambah Struktur
    </a>

    <table class="w-full mt-4 border">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-3 border">Judul</th>
                <th class="p-3 border">Gambar</th>
                <th class="p-3 border">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($organizations as $item)
                <tr>
                    <td class="p-3 border">{{ $item->title }}</td>

                    <td class="p-3 border">
                        @if ($item->image)
                            <img src="{{ asset('uploads/organization/' . $item->image) }}" 
                                 class="w-20 h-20 object-cover rounded">
                        @else
                            <span class="text-gray-500">Tidak ada gambar</span>
                        @endif
                    </td>

                    <td class="p-3 border flex gap-2">
                        <a href="{{ route('admin.organization.edit', $item->id) }}" 
                           class="px-3 py-1 bg-yellow-500 text-white rounded">
                            Edit
                        </a>

                        <form action="{{ route('admin.organization.destroy', $item->id) }}" method="POST" 
                              onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button class="px-3 py-1 bg-red-600 text-white rounded">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>

</div>

@endsection
