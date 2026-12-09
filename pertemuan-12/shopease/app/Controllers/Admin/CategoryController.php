<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CategoryController extends BaseController
{
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        return view('admin/categories/index', ['title' => 'Kategori Produk', 'categories' => $this->categoryModel->withTotalProducts()]);
    }

    public function create()
    {
        return view('admin/categories/form', ['title' => 'Tambah Kategori', 'category' => null]);
    }

    public function store()
    {
        $data = $this->payload();
        if (! $this->categoryModel->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->categoryModel->errors());
        }

        return redirect()->to('/admin/categories')->with('success', 'Kategori ' . $data['name'] . ' berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin/categories/form', ['title' => 'Edit Kategori', 'category' => $this->findOrFail((int) $id)]);
    }

    public function update($id)
    {
        $category = $this->findOrFail((int) $id);
        $data     = $this->payload() + ['id_category' => $category['id_category']];
        if (! $this->categoryModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->categoryModel->errors());
        }

        return redirect()->to('/admin/categories')->with('success', 'Kategori ' . $data['name'] . ' berhasil diperbarui.');
    }

    public function delete($id)
    {
        $category = $this->findOrFail((int) $id);
        $used     = (new ProductModel())->where('id_category', $category['id_category'])->countAllResults();
        if ($used > 0) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Kategori ' . $category['name'] . ' masih digunakan oleh ' . $used . ' produk sehingga tidak dapat dihapus.');
        }
        $this->categoryModel->delete($category['id_category']);

        return redirect()->to('/admin/categories')->with('success', 'Kategori ' . $category['name'] . ' berhasil dihapus.');
    }

    private function payload(): array
    {
        $name = trim((string) $this->request->getPost('name'));

        return ['name' => $name, 'slug' => url_title($name, '-', true), 'description' => trim((string) $this->request->getPost('description'))];
    }

    private function findOrFail(int $id): array
    {
        return $this->categoryModel->find($id) ?? throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
    }
}
