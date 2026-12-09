<?php

namespace App\Controllers;

use App\Models\PesananModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Riwayat pesanan milik customer yang sedang login. */
class Pesanan extends BaseController
{
    public function index()
    {
        $pesanan = (new PesananModel())->where('user_id', session('user_id'))->orderBy('id', 'DESC')->findAll();

        return view('pesanan/index', ['title' => 'Pesanan Saya', 'pesanan' => $pesanan]);
    }

    public function detail(string $kode)
    {
        $model   = new PesananModel();
        $pesanan = $model->where(['kode' => $kode, 'user_id' => session('user_id')])->first();
        if ($pesanan === null) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        return view('pesanan/detail', ['title' => 'Pesanan ' . $kode, 'pesanan' => $pesanan, 'items' => $model->items((int) $pesanan['id'])]);
    }
}
