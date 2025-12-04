@extends('layouts.admin')

@section('content')

<h2 class="text-2xl font-bold mb-6">Data Fasilitas Sekolah</h2>

<a href="{{ route('admin.facility.create') }}"
   class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
   + Tambah Fasilitas
</a>

<table class="w-full bg-white rounded shadow">
    <thead>
        <tr class="bg-slate-200">
            <th class="p-3">Gambar</th>
            <th class="p-3">Nama</th>
            <th class="p-3">Deskripsi</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($facilities as $f)
        <tr class="border-b">
            <td class="p-3">
                @if($f->image)
                <img src="/uploads/facility/{{ $f->image }}" width="80">
                @endif
            </td>
            <td class="p-3">{{ $f->name }}</td>
            <td class="p-3">{{ $f->description }}</td>
            <td class="p-3">
                <a href="{{ route('admin.facility.edit', $f->id) }}"
                   class="text-blue-600">Edit</a>

                <form action="{{ route('admin.facility.destroy', $f->id) }}"
                      method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button class="text-red-600"
                            onclick="return confirm('Hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
