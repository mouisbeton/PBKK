<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table         = 'mahasiswa';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'nim', 'nama', 'prodi', 'angkatan', 'email', 'foto'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'id'       => 'permit_empty|is_natural_no_zero',
        'nim'      => ['label' => 'NIM', 'rules' => 'required|numeric|exact_length[10]|is_unique[mahasiswa.nim,id,{id}]'],
        'nama'     => ['label' => 'Nama', 'rules' => 'required|min_length[3]|max_length[100]'],
        'prodi'    => ['label' => 'Program studi', 'rules' => 'required|in_list[Teknik Informatika,Sistem Informasi,Teknologi Informasi]'],
        'angkatan' => ['label' => 'Angkatan', 'rules' => 'required|integer|greater_than_equal_to[2018]|less_than_equal_to[2026]'],
        'email'    => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[100]'],
    ];

    protected $validationMessages = [
        'nim' => [
            'exact_length' => 'NIM harus terdiri dari 10 digit.',
            'is_unique'    => 'NIM sudah terdaftar.',
        ],
    ];

    public const PRODI = ['Teknik Informatika', 'Sistem Informasi', 'Teknologi Informasi'];

    /** Pencarian berdasarkan NIM atau nama, dipakai bersama paginate(). */
    public function search(?string $keyword): self
    {
        if ($keyword !== null && $keyword !== '') {
            $this->groupStart()->like('nim', $keyword)->orLike('nama', $keyword)->groupEnd();
        }

        return $this->orderBy('nim');
    }
}
