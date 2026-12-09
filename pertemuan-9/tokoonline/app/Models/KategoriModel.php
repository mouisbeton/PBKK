<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table         = 'kategori';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama', 'slug'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'id'   => 'permit_empty|is_natural_no_zero',
        'nama' => ['label' => 'Nama kategori', 'rules' => 'required|min_length[3]|max_length[60]'],
        'slug' => ['label' => 'Slug', 'rules' => 'required|is_unique[kategori.slug,id,{id}]'],
    ];

    protected $validationMessages = ['slug' => ['is_unique' => 'Kategori dengan nama tersebut sudah ada.']];

    /** Kategori beserta jumlah produk. */
    public function withCount(): array
    {
        return $this->select('kategori.*, COUNT(produk.id) AS jumlah_produk')
            ->join('produk', 'produk.kategori_id = kategori.id', 'left')
            ->groupBy('kategori.id')->orderBy('kategori.nama')->findAll();
    }
}
