@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-bold mb-4">Data Prestasi</h2>

<a href="{{ route('admin.achievement.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
    + Tambah Prestasi
</a>

<table class="w-full bg-white shadow rounded">
    <thead>
        <tr class="bg-slate-200">
            <th class="p-3">Foto</th>
            <th class="p-3">Judul</th>
            <th class="p-3">Deskripsi</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($achievements as $a)
        <tr class="border-b">
            <td class="p-3">
                @if($a->image)
                <img src="/uploads/achievement/{{ $a->image }}" width="60">
                @endif
            </td>
            <td class="p-3">{{ $a->title }}</td>
            <td class="p-3">{{ Str::limit($a->description, 40) }}</td>

            <td class="p-3">
                <a href="{{ route('admin.achievement.edit', $a->id) }}" class="text-green-600">Edit</a>

                <form action="{{ route('admin.achievement.destroy', $a->id) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Hapus?')" class="text-red-600 ml-3">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
