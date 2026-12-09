<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ProdukModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Katalog extends BaseController
{
    public function index()
    {
        $keyword  = trim((string) $this->request->getGet('q'));
        $kategori = trim((string) $this->request->getGet('kategori'));
        $model    = new ProdukModel();

        return view('katalog/index', [
            'title'    => 'Toko Online',
            'produk'   => $model->catalog($keyword, $kategori)->paginate(8),
            'pager'    => $model->pager,
            'kategori' => (new KategoriModel())->orderBy('nama')->findAll(),
            'keyword'  => $keyword,
            'aktif'    => $kategori,
        ]);
    }

    public function detail(string $slug)
    {
        $produk = (new ProdukModel())->catalog()->where('produk.slug', $slug)->first();
        if ($produk === null) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return view('katalog/detail', ['title' => $produk['nama'], 'p' => $produk]);
    }
}
