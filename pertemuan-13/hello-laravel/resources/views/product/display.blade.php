@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
    <b>View display product siap</b>
    <h1 class="h3 mt-2">Daftar Produk</h1>
    <p class="text-secondary">Data diambil oleh <code>ProductController@index</code> melalui model <code>Product</code> dari database.</p>
    <div class="card" style="max-width:720px">
        <table class="table mb-0">
            <thead><tr><th>Nama</th><th class="text-end">Harga</th><th class="text-end">Stok</th></tr></thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td class="text-end">Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="text-end">{{ $product->stock }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-secondary">Belum ada produk. Jalankan <code>php artisan db:seed</code>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
