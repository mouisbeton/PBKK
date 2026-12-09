@extends('layouts.app')

@section('title', 'Halo, ' . $nama)

@section('content')
    <h1 class="display-5 fw-bold">Halo, {{ $nama }}!</h1>
    <p class="lead text-secondary">Nama diambil dari parameter URL <code>/sapa/{nama?}</code>. Jika parameter kosong, nama bawaan adalah "Pengunjung".</p>
    <form class="d-flex gap-2" style="max-width:420px" onsubmit="location.href='{{ url('sapa') }}/' + encodeURIComponent(this.nama.value); return false;">
        <input class="form-control" name="nama" placeholder="Ketik nama lain" required pattern="[A-Za-z ]+">
        <button class="btn btn-primary">Sapa</button>
    </form>
@endsection
