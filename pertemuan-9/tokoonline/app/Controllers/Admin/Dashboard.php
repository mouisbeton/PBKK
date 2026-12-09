<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use App\Models\PesananModel;
use App\Models\ProdukModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $pesanan = new PesananModel();

        return view('admin/dashboard', [
            'title'    => 'Dashboard Admin',
            'stats'    => [
                'produk'    => (new ProdukModel())->countAllResults(),
                'kategori'  => (new KategoriModel())->countAllResults(),
                'menunggu'  => $pesanan->where('status', 'menunggu')->countAllResults(),
                'penjualan' => (int) ($pesanan->selectSum('total')->where('status', 'selesai')->first()['total'] ?? 0),
            ],
            'stokMenipis' => (new ProdukModel())->where('stok <', 5)->orderBy('stok')->findAll(),
            'terbaru'     => $pesanan->orderBy('id', 'DESC')->findAll(5),
        ]);
    }
}
