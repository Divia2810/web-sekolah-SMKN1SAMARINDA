@extends('layouts.admin')

@section('content')
<h2>Gallery Admin</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Judul</th>
        <th>Gambar</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $item)
    <tr>
        <td>{{ $item->judul }}</td>
        <td>
           <img src="{{ asset('storage/' . $item->gambar) }}" width="120" class="rounded">
        </td>
        <td>
            <form action="{{ route('admin.gallery.destroy', $item->id) }}" method="POST">
             @csrf
             @method('DELETE')
            <button type="submit" class="text-red-600"
            onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>

        </td>
    </tr>
    @endforeach
</table>

<a href="{{ route('admin.gallery.create') }}">Tambah Foto</a>

@endsection
