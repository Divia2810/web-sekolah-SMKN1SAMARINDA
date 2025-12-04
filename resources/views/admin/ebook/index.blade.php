@extends('layouts.admin')

@section('content')

<h2 class="text-2xl font-bold mb-4">Data E-Book</h2>

<a href="{{ route('admin.ebook.create') }}" 
   class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
    + Tambah E-Book
</a>

<table class="w-full bg-white rounded shadow">
    <thead>
        <tr class="bg-slate-200">
            <th class="p-3">Cover</th>
            <th class="p-3">Judul</th>
            <th class="p-3">File PDF</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($ebooks as $e)
        <tr class="border-b">

            <td class="p-3">
                @if($e->cover)
                    <img src="{{ asset('uploads/ebook/'.$e->cover) }}" 
                         width="60" class="rounded shadow">
                @else
                    <span class="text-gray-400 text-xs">Tidak ada cover</span>
                @endif
            </td>

            <td class="p-3">{{ $e->title }}</td>

            <td class="p-3">
                <a href="{{ asset('uploads/ebook/'.$e->file) }}" 
                   class="text-blue-600 underline"
                   target="_blank">
                    Download
                </a>
            </td>

            <td class="p-3">
                <a href="{{ route('admin.ebook.edit', $e->id) }}" 
                   class="text-green-600 mr-3">
                    Edit
                </a>

                <form method="POST" 
                      action="{{ route('admin.ebook.destroy', $e->id) }}" 
                      class="inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Hapus e-book ini?')"
                            class="text-red-600">
                        Hapus
                    </button>
                </form>
            </td>

        </tr>
        @endforeach
    </tbody>
</table>

@endsection
