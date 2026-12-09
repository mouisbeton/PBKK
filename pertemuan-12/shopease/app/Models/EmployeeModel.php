<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Latihan Pertemuan 12: Model untuk menyimpan data karyawan.
 * Aturan validasi ditulis di model, timestamp diisi otomatis,
 * dan penghapusan memakai soft delete sehingga data masih bisa dipulihkan.
 */
class EmployeeModel extends Model
{
    protected $table          = 'employees';
    protected $primaryKey     = 'id_employee';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = ['nip', 'name', 'email', 'phone', 'position', 'hire_date', 'salary', 'status'];

    public const POSITIONS = ['Administrator', 'Operator Gudang', 'Customer Service', 'Kurir'];

    protected $validationRules = [
        'id_employee' => 'permit_empty|is_natural_no_zero',
        'nip'       => ['label' => 'NIP', 'rules' => 'required|regex_match[/^EMP-\d{4}-\d{3}$/]|is_unique[employees.nip,id_employee,{id_employee}]'],
        'name'      => ['label' => 'Nama', 'rules' => 'required|min_length[3]|max_length[100]'],
        'email'     => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[100]|is_unique[employees.email,id_employee,{id_employee}]'],
        'phone'     => ['label' => 'Telepon', 'rules' => 'permit_empty|regex_match[/^[0-9+]{9,15}$/]'],
        'position'  => ['label' => 'Jabatan', 'rules' => 'required|in_list[Administrator,Operator Gudang,Customer Service,Kurir]'],
        'hire_date' => ['label' => 'Tanggal masuk', 'rules' => 'required|valid_date[Y-m-d]'],
        'salary'    => ['label' => 'Gaji', 'rules' => 'required|decimal|greater_than[0]'],
        'status'    => ['label' => 'Status', 'rules' => 'required|in_list[aktif,nonaktif]'],
    ];

    protected $validationMessages = [
        'nip'   => ['regex_match' => 'Format NIP harus EMP-TAHUN-NOMOR, misalnya EMP-2025-006.', 'is_unique' => 'NIP sudah terdaftar.'],
        'email' => ['is_unique' => 'Email karyawan sudah terdaftar.'],
        'phone' => ['regex_match' => 'Telepon hanya berisi 9 sampai 15 angka.'],
    ];

    /** Pencarian nama atau NIP, dengan filter jabatan dan status. */
    public function search(string $keyword = '', string $position = '', string $status = ''): self
    {
        if ($keyword !== '') {
            $this->groupStart()->like('name', $keyword)->orLike('nip', $keyword)->groupEnd();
        }
        if (in_array($position, self::POSITIONS, true)) {
            $this->where('position', $position);
        }
        if (in_array($status, ['aktif', 'nonaktif'], true)) {
            $this->where('status', $status);
        }

        return $this->orderBy('nip');
    }
}
