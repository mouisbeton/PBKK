<?php

namespace App\Controllers;

use App\Models\PesananModel;
use App\Models\ProdukModel;
use RuntimeException;
use Throwable;

class Checkout extends BaseController
{
    public function index()
    {
        $cart = session('cart') ?? [];
        if ($cart === []) {
            return redirect()->to('/keranjang')->with('error', 'Keranjang masih kosong.');
        }
        $items = [];
        foreach ((new ProdukModel())->whereIn('id', array_keys($cart))->findAll() as $p) {
            $items[] = $p + ['qty' => $cart[$p['id']], 'subtotal' => $cart[$p['id']] * (int) $p['harga']];
        }

        return view('checkout/index', ['title' => 'Checkout', 'items' => $items, 'total' => array_sum(array_column($items, 'subtotal'))]);
    }

    public function proses()
    {
        $cart = session('cart') ?? [];
        if ($cart === []) {
            return redirect()->to('/keranjang')->with('error', 'Keranjang masih kosong.');
        }
        $rules = [
            'nama_penerima' => ['label' => 'Nama penerima', 'rules' => 'required|min_length[3]|max_length[100]'],
            'telepon'       => ['label' => 'Telepon', 'rules' => 'required|regex_match[/^[0-9+]{9,15}$/]', 'errors' => ['regex_match' => 'Telepon hanya berisi 9 sampai 15 angka.']],
            'alamat'        => ['label' => 'Alamat', 'rules' => 'required|min_length[10]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db     = db_connect();
        $produk = new ProdukModel();
        $kode   = 'INV-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        try {
            $db->transBegin();
            $details = [];
            foreach ($produk->whereIn('id', array_keys($cart))->findAll() as $p) {
                $qty = (int) $cart[$p['id']];
                // Stok dikurangi hanya jika masih cukup, sehingga stok tidak pernah negatif.
                $db->query('UPDATE produk SET stok = stok - ? WHERE id = ? AND stok >= ?', [$qty, $p['id'], $qty]);
                if ($db->affectedRows() !== 1) {
                    throw new RuntimeException('Stok ' . $p['nama'] . ' tidak mencukupi.');
                }
                $details[] = ['produk_id' => $p['id'], 'nama_produk' => $p['nama'], 'harga' => $p['harga'], 'qty' => $qty, 'subtotal' => $qty * (int) $p['harga']];
            }
            if (count($details) !== count($cart)) {
                throw new RuntimeException('Sebagian produk di keranjang sudah tidak tersedia.');
            }

            $pesananId = (new PesananModel())->insert([
                'user_id'       => session('user_id'),
                'kode'          => $kode,
                'nama_penerima' => trim((string) $this->request->getPost('nama_penerima')),
                'telepon'       => trim((string) $this->request->getPost('telepon')),
                'alamat'        => trim((string) $this->request->getPost('alamat')),
                'total'         => array_sum(array_column($details, 'subtotal')),
                'status'        => 'menunggu',
            ]);
            foreach ($details as $i => $d) {
                $details[$i]['pesanan_id'] = $pesananId;
            }
            $db->table('pesanan_detail')->insertBatch($details);
            $db->transCommit();
        } catch (Throwable $e) {
            $db->transRollback();

            return redirect()->to('/keranjang')->with('error', $e instanceof RuntimeException ? $e->getMessage() : 'Checkout gagal diproses.');
        }

        session()->remove('cart');

        return redirect()->to('/pesanan/' . $kode)->with('success', 'Pesanan ' . $kode . ' berhasil dibuat.');
    }
}
