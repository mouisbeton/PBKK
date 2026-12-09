<?php

namespace App\Models;

use CodeIgniter\Model;

class MatakuliahModel extends Model
{
    protected $table         = 'matakuliah';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['kode', 'nama', 'sks', 'semester', 'dosen_id'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'id'       => 'permit_empty|is_natural_no_zero',
        'kode'     => ['label' => 'Kode', 'rules' => 'required|alpha_numeric|max_length[10]|is_unique[matakuliah.kode,id,{id}]'],
        'nama'     => ['label' => 'Nama mata kuliah', 'rules' => 'required|min_length[3]|max_length[100]'],
        'sks'      => ['label' => 'SKS', 'rules' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[6]'],
        'semester' => ['label' => 'Semester', 'rules' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[8]'],
        'dosen_id' => ['label' => 'Dosen pengampu', 'rules' => 'required|is_not_unique[dosen.id]'],
    ];

    protected $validationMessages = [
        'kode'     => ['is_unique' => 'Kode mata kuliah sudah digunakan.'],
        'dosen_id' => ['is_not_unique' => 'Dosen pengampu tidak ditemukan.'],
    ];

    /** Mata kuliah beserta nama dosen dan jumlah peserta. */
    public function withDosen(): self
    {
        return $this->select('matakuliah.*, dosen.nama AS dosen_nama, COUNT(krs.id) AS peserta')
            ->join('dosen', 'dosen.id = matakuliah.dosen_id')
            ->join('krs', 'krs.matakuliah_id = matakuliah.id', 'left')
            ->groupBy('matakuliah.id')
            ->orderBy('matakuliah.semester')
            ->orderBy('matakuliah.kode');
    }
}
