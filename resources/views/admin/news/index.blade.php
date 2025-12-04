@extends('layouts.admin')

@section('title', 'Berita')
@section('content')

<h2 class="text-3xl font-bold mb-6">Daftar Berita</h2>

<a href="{{ route('admin.news.create') }}"
   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg mb-5 inline-block font-medium shadow">
   + Tambah Berita
</a>

<div class="bg-white p-6 rounded-xl shadow-lg overflow-x-auto">

    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="bg-slate-100 text-slate-700 border-b">
                <th class="py-3 px-3 font-semibold">Judul</th>
                <th class="px-3 font-semibold">Deskripsi</th>
                <th class="px-3 font-semibold">Gambar</th>
                <th class="px-3 font-semibold w-40 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($news as $item)
            <tr class="border-b hover:bg-slate-50 transition">
                <td class="py-3 px-3 font-medium text-slate-800">
                    {{ $item->title }}
                </td>

                <td class="px-3 text-slate-600">
                    {{ Str::limit($item->content, 60) }}
                </td>

                <td class="px-3">
                    @if ($item->image)
                        <img src="{{ asset('uploads/news/'.$item->image) }}"
                             class="h-14 w-20 object-cover rounded border shadow-sm">
                    @else
                        <span class="text-gray-400 italic">Tidak ada</span>
                    @endif
                </td>

                <td class="px-3 py-3 flex gap-2 justify-center">

                    <a href="{{ route('admin.news.edit', $item->id) }}"
                       class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded shadow text-sm">
                        Edit
                    </a>

                    <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST"
                          onsubmit="return confirm('Hapus berita ini?')">
                        @csrf
                        @method('DELETE')
                        <button
                            class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded shadow text-sm">
                            Hapus
                        </button>
                    </form>

                </td>
            </tr>

            @empty
            <tr>
                <td colspan="4" class="py-4 text-center text-gray-500 italic">
                    Belum ada berita.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
