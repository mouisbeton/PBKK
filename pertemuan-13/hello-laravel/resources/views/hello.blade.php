@extends('layouts.app')

@section('title', $pesan)

@section('content')
    <h1 class="display-5 fw-bold">{{ $pesan }}</h1>
    <p class="lead text-secondary">View ini menerima data dari <code>HelloController@index</code>.</p>
    <ul class="list-group" style="max-width:520px">
        <li class="list-group-item d-flex justify-content-between"><span>Pesan</span><strong>{{ $pesan }}</strong></li>
        <li class="list-group-item d-flex justify-content-between"><span>Versi Laravel</span><strong>{{ $versi }}</strong></li>
        <li class="list-group-item d-flex justify-content-between"><span>Waktu server</span><strong>{{ $waktu->format('d/m/Y H:i') }} WIB</strong></li>
    </ul>
@endsection
