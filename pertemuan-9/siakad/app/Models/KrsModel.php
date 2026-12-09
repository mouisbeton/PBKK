<?php

namespace App\Models;

use CodeIgniter\Model;

class KrsModel extends Model
{
    protected $table         = 'krs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['mahasiswa_id', 'matakuliah_id', 'nilai'];
    protected $useTimestamps = true;

    public const MAX_SKS = 24;

    /** KRS seorang mahasiswa beserta detail mata kuliah dan dosen. */
    public function forStudent(int $mahasiswaId): array
    {
        return $this->select('krs.*, matakuliah.kode, matakuliah.nama, matakuliah.sks, matakuliah.semester, dosen.nama AS dosen_nama')
            ->join('matakuliah', 'matakuliah.id = krs.matakuliah_id')
            ->join('dosen', 'dosen.id = matakuliah.dosen_id')
            ->where('krs.mahasiswa_id', $mahasiswaId)
            ->orderBy('matakuliah.semester')
            ->orderBy('matakuliah.kode')
            ->findAll();
    }

    /** Peserta sebuah mata kuliah, dipakai dosen saat menginput nilai. */
    public function participants(int $matakuliahId): array
    {
        return $this->select('krs.id, krs.nilai, mahasiswa.nim, mahasiswa.nama, mahasiswa.prodi')
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->where('krs.matakuliah_id', $matakuliahId)
            ->orderBy('mahasiswa.nim')
            ->findAll();
    }

    public function totalSks(int $mahasiswaId): int
    {
        $row = $this->selectSum('matakuliah.sks', 'total')
            ->join('matakuliah', 'matakuliah.id = krs.matakuliah_id')
            ->where('krs.mahasiswa_id', $mahasiswaId)
            ->first();

        return (int) ($row['total'] ?? 0);
    }
}
