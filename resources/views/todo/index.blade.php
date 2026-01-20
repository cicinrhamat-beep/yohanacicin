
@extends('app')

@section('title', 'Daftar Kegiatan Harian')

@section('content')
    <h3>Daftar Kegiatan Harian</h3>

    <ul>
        @foreach ($kegiatan as $item)
            <li>
                {{ $item['kegiatan'] }} — Jam {{ $item['waktu'] }}
            </li>
        @endforeach
    </ul>
@endsection
