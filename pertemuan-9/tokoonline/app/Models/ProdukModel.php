<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table         = 'produk';
    protected $returnType    = 'array';
    protected $allowedFields = ['kategori_id', 'nama', 'slug', 'deskripsi', 'harga', 'stok', 'gambar'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'id'          => 'permit_empty|is_natural_no_zero',
        'kategori_id' => ['label' => 'Kategori', 'rules' => 'required|is_not_unique[kategori.id]'],
        'nama'        => ['label' => 'Nama produk', 'rules' => 'required|min_length[3]|max_length[120]'],
        'slug'        => ['label' => 'Slug', 'rules' => 'required|is_unique[produk.slug,id,{id}]'],
        'harga'       => ['label' => 'Harga', 'rules' => 'required|is_natural_no_zero'],
        'stok'        => ['label' => 'Stok', 'rules' => 'required|is_natural'],
    ];

    protected $validationMessages = [
        'slug'        => ['is_unique' => 'Produk dengan nama tersebut sudah ada.'],
        'kategori_id' => ['is_not_unique' => 'Kategori tidak ditemukan.'],
    ];

    /** Produk beserta nama dan slug kategori, dengan pencarian dan filter opsional. */
    public function catalog(?string $keyword = null, ?string $kategori = null): self
    {
        $this->select('produk.*, kategori.nama AS kategori_nama, kategori.slug AS kategori_slug')
            ->join('kategori', 'kategori.id = produk.kategori_id');
        if ($keyword !== null && $keyword !== '') {
            $this->like('produk.nama', $keyword);
        }
        if ($kategori !== null && $kategori !== '') {
            $this->where('kategori.slug', $kategori);
        }

        return $this->orderBy('produk.nama');
    }
}
