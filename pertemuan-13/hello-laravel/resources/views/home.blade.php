@extends('layouts.app')

@section('title', 'Hello World')

@section('content')
    <h1 class="display-4 fw-bold">Hello World!</h1>
    <p class="lead text-secondary">Halaman pertama saya dengan Laravel {{ app()->version() }}. Halaman ini dikirim oleh <code>Route::view('/', 'home')</code> tanpa controller.</p>
    <div class="card mt-4">
        <div class="card-header bg-white fw-semibold">Daftar route pada latihan ini</div>
        <table class="table mb-0">
            <thead><tr><th>URL</th><th>Jenis route</th><th>Hasil</th></tr></thead>
            <tbody>
                <tr><td><a href="{{ route('home') }}">/</a></td><td><code>Route::view</code></td><td>View Blade statis</td></tr>
                <tr><td><a href="{{ route('helo') }}">/helo</a></td><td>Closure</td><td>Teks "Hello World"</td></tr>
                <tr><td><a href="{{ route('hello') }}">/hello</a></td><td>Controller action</td><td>View Blade dengan data dari controller</td></tr>
                <tr><td><a href="{{ route('sapa', 'Bima') }}">/sapa/{nama?}</a></td><td>Controller dengan parameter</td><td>Sapaan sesuai nama di URL</td></tr>
                <tr><td><a href="{{ route('products.index') }}">/products</a></td><td>Controller, model, dan view</td><td>Data produk dari database</td></tr>
            </tbody>
        </table>
    </div>
@endsection
