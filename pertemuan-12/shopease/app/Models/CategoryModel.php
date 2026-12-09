<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id_category';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'slug', 'description'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'id_category' => 'permit_empty|is_natural_no_zero',
        'name'        => ['label' => 'Nama kategori', 'rules' => 'required|min_length[3]|max_length[100]'],
        'slug'        => ['label' => 'Slug', 'rules' => 'required|is_unique[categories.slug,id_category,{id_category}]'],
        'description' => ['label' => 'Deskripsi', 'rules' => 'permit_empty|max_length[500]'],
    ];

    protected $validationMessages = [
        'slug' => ['is_unique' => 'Kategori dengan nama tersebut sudah ada.'],
    ];

    /** Kategori beserta jumlah produk yang tersedia (untuk halaman publik). */
    public function withProductCount(): array
    {
        return $this->select('categories.*, COUNT(products.id_product) AS product_count')
            ->join('products', "products.id_category = categories.id_category AND products.status = 'tersedia'", 'left')
            ->groupBy('categories.id_category')
            ->orderBy('categories.name')
            ->findAll();
    }

    /** Kategori beserta jumlah seluruh produk (untuk halaman admin). */
    public function withTotalProducts(): array
    {
        return $this->select('categories.*, COUNT(products.id_product) AS product_count')
            ->join('products', 'products.id_category = categories.id_category', 'left')
            ->groupBy('categories.id_category')
            ->orderBy('categories.name')
            ->findAll();
    }
}
