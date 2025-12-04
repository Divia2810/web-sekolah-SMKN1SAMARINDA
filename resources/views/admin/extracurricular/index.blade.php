@extends('layouts.admin')

@section('title', 'Data Ekstrakurikuler')

@section('content')

<h2 class="text-2xl font-bold mb-4">Data Ekstrakurikuler</h2>

<a href="{{ route('admin.extracurricular.create') }}" 
   class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
   + Tambah Ekskul
</a>

<table class="w-full bg-white rounded shadow">
    <thead>
        <tr class="bg-slate-200">
            <th class="p-3">Foto</th>
            <th class="p-3">Nama</th>
            <th class="p-3">Deskripsi</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($eskul as $e)
        <tr class="border-b">

            <td class="p-3">
            @if($e->gambar)
            <img src="{{ asset('uploads/extracurricular/'.$e->gambar) }}" width="70" class="rounded">
         @else
            <span class="text-gray-400">Tidak ada foto</span>
         @endif
</td>

<td class="p-3">{{ $e->nama }}</td>
<td class="p-3">{{ Str::limit($e->deskripsi, 70) }}</td>

            <td class="p-3">{{ $e->nama }}</td>
            <td class="p-3">
                {{ \Illuminate\Support\Str::limit($e->deskripsi, 70) }}
            </td>
            <td class="p-3">
                <a href="{{ route('admin.extracurricular.edit', $e->id) }}" 
                   class="text-green-600 font-semibold">Edit</a>

                <form method="POST" 
                      action="{{ route('admin.extracurricular.destroy', $e->id) }}"
                      class="inline">
                    @csrf 
                    @method('DELETE')
                    <button onclick="return confirm('Hapus ekskul ini?')" 
                            class="text-red-600 ml-3 font-semibold">
                        Hapus
                    </button>
                </form>
            </td>

        </tr>
        @endforeach
    </tbody>
</table>

@endsection
