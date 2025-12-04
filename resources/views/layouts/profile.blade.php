@extends('layouts.frontend')

@section('content')
<h2 class="text-3xl font-bold mb-6">Profil Sekolah</h2>

<div class="p-6 bg-white rounded-xl shadow">
    @if($profile)
        {!! $profile->deskripsi !!}
    @else
        <p>Belum ada data profil sekolah.</p>
    @endif
</div>
@endsection
