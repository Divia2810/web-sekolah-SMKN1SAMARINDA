@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-bold mb-4">Daftar Jurusan</h2>

<a href="{{ route('admin.major.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">+ Tambah Jurusan</a>

<table class="w-full mt-4 bg-white shadow rounded">
    <thead>
        <tr class="bg-gray-200">
            <th class="p-3">Nama Jurusan</th>
            <th class="p-3">Gambar</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($majors as $major)
        <tr class="border-b">
            <td class="p-3">{{ $major->name }}</td>
            <td class="p-3">
                @if ($major->image)
                    <img src="/uploads/major/{{ $major->image }}" width="100">
                @endif
            </td>
            <td class="p-3">
                <a href="{{ route('admin.major.edit', $major->id) }}" class="text-blue-600">Edit</a>
                <form action="{{ route('admin.major.destroy', $major->id) }}" method="POST" class="inline">
        @csrf
        @method('DELETE')
    <button class="text-red-600" onclick="return confirm('Hapus?')">Hapus</button>
</form>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
