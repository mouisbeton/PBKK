<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use App\Models\ProdukModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Kategori extends BaseController
{
    private KategoriModel $model;

    public function __construct()
    {
        $this->model = new KategoriModel();
    }

    public function index()
    {
        return view('admin/kategori/index', ['title' => 'Kategori', 'kategori' => $this->model->withCount()]);
    }

    public function create()
    {
        return view('admin/kategori/form', ['title' => 'Tambah Kategori', 'k' => null]);
    }

    public function store()
    {
        $data = $this->payload();
        if (! $this->model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/kategori')->with('success', 'Kategori ' . $data['nama'] . ' berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('admin/kategori/form', ['title' => 'Edit Kategori', 'k' => $this->findOrFail($id)]);
    }

    public function update(int $id)
    {
        $this->findOrFail($id);
        $data = $this->payload() + ['id' => $id];
        if (! $this->model->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/kategori')->with('success', 'Kategori ' . $data['nama'] . ' berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $k = $this->findOrFail($id);
        if ((new ProdukModel())->where('kategori_id', $id)->countAllResults() > 0) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori ' . $k['nama'] . ' masih memiliki produk sehingga tidak dapat dihapus.');
        }
        $this->model->delete($id);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori ' . $k['nama'] . ' berhasil dihapus.');
    }

    private function payload(): array
    {
        $nama = trim((string) $this->request->getPost('nama'));

        return ['nama' => $nama, 'slug' => url_title($nama, '-', true)];
    }

    private function findOrFail(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
    }
}
