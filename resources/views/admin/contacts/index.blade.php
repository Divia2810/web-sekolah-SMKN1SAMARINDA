@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">Daftar Pesan</h1>

<table class="w-full bg-white rounded shadow">
    <thead>
        <tr class="bg-slate-200">
            <th class="p-3">Nama</th>
            <th class="p-3">Email</th>
            <th class="p-3">Pesan</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($pesan as $p)
        <tr class="border-b">
            <td class="p-3">{{ $p->nama }}</td>
            <td class="p-3">{{ $p->email }}</td>
            <td class="p-3">{{ $p->pesan }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
