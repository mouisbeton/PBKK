<?php

namespace App\Models;

use CodeIgniter\Model;

class DosenModel extends Model
{
    protected $table         = 'dosen';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'nidn', 'nama', 'email'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'id'    => 'permit_empty|is_natural_no_zero',
        'nidn'  => ['label' => 'NIDN', 'rules' => 'required|numeric|exact_length[10]|is_unique[dosen.nidn,id,{id}]'],
        'nama'  => ['label' => 'Nama', 'rules' => 'required|min_length[3]|max_length[100]'],
        'email' => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[100]'],
    ];

    protected $validationMessages = [
        'nidn' => [
            'exact_length' => 'NIDN harus terdiri dari 10 digit.',
            'is_unique'    => 'NIDN sudah terdaftar.',
        ],
    ];

    /** Daftar dosen beserta jumlah mata kuliah yang diampu. */
    public function withCourseCount(): array
    {
        return $this->select('dosen.*, COUNT(matakuliah.id) AS jumlah_mk')
            ->join('matakuliah', 'matakuliah.dosen_id = dosen.id', 'left')
            ->groupBy('dosen.id')
            ->orderBy('dosen.nama')
            ->findAll();
    }
}
