<?php

namespace App\Controllers;

use App\Models\ProdukModel;

/** Keranjang disimpan di session dengan format [produk_id => qty]. */
class Keranjang extends BaseController
{
    public function index()
    {
        $items = $this->items();

        return view('keranjang/index', [
            'title' => 'Keranjang Belanja',
            'items' => $items,
            'total' => array_sum(array_column($items, 'subtotal')),
        ]);
    }

    public function tambah()
    {
        $produk = (new ProdukModel())->find((int) $this->request->getPost('produk_id'));
        $qty    = max(1, (int) $this->request->getPost('qty'));
        if ($produk === null) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        $cart  = session('cart') ?? [];
        $total = ($cart[$produk['id']] ?? 0) + $qty;
        if ($total > (int) $produk['stok']) {
            return redirect()->back()->with('error', 'Stok ' . $produk['nama'] . ' hanya tersisa ' . $produk['stok'] . '.');
        }
        $cart[$produk['id']] = $total;
        session()->set('cart', $cart);

        return redirect()->to('/keranjang')->with('success', $produk['nama'] . ' ditambahkan ke keranjang.');
    }

    public function ubah()
    {
        $cart   = session('cart') ?? [];
        $model  = new ProdukModel();
        foreach ((array) $this->request->getPost('qty') as $id => $qty) {
            $id = (int) $id;
            if (! isset($cart[$id])) {
                continue;
            }
            $qty    = (int) $qty;
            $produk = $model->find($id);
            if ($qty < 1 || $produk === null) {
                unset($cart[$id]);
                continue;
            }
            if ($qty > (int) $produk['stok']) {
                session()->set('cart', $cart);

                return redirect()->to('/keranjang')->with('error', 'Stok ' . $produk['nama'] . ' hanya tersisa ' . $produk['stok'] . '.');
            }
            $cart[$id] = $qty;
        }
        session()->set('cart', $cart);

        return redirect()->to('/keranjang')->with('success', 'Keranjang diperbarui.');
    }

    public function hapus(int $id)
    {
        $cart = session('cart') ?? [];
        unset($cart[$id]);
        session()->set('cart', $cart);

        return redirect()->to('/keranjang')->with('success', 'Produk dihapus dari keranjang.');
    }

    /** Isi keranjang dengan harga terbaru dari database. */
    private function items(): array
    {
        $cart = session('cart') ?? [];
        if ($cart === []) {
            return [];
        }
        $items = [];
        foreach ((new ProdukModel())->whereIn('id', array_keys($cart))->findAll() as $p) {
            $qty     = $cart[$p['id']];
            $items[] = $p + ['qty' => $qty, 'subtotal' => $qty * (int) $p['harga']];
        }

        return $items;
    }
}
