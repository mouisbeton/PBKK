<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\MatakuliahModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Halaman publik SIAKAD yang dapat dibuka tanpa login. */
class Home extends BaseController
{
    public function index()
    {
        return view('home/index', [
            'title'      => 'SIAKAD Kampus',
            'stats'      => [
                'mahasiswa'  => (new MahasiswaModel())->countAllResults(),
                'dosen'      => (new DosenModel())->countAllResults(),
                'matakuliah' => (new MatakuliahModel())->countAllResults(),
            ],
        ]);
    }

    public function matakuliah()
    {
        return view('home/matakuliah', [
            'title'      => 'Daftar Mata Kuliah',
            'matakuliah' => (new MatakuliahModel())->withDosen()->findAll(),
        ]);
    }

    /** Contoh route dengan placeholder (:segment), misalnya /matakuliah/IF2302. */
    public function detail(string $kode)
    {
        $mk = (new MatakuliahModel())->withDosen()->where('matakuliah.kode', strtoupper($kode))->first();
        if ($mk === null) {
            throw PageNotFoundException::forPageNotFound('Mata kuliah tidak ditemukan.');
        }

        return view('home/detail', ['title' => $mk['nama'], 'mk' => $mk]);
    }
}
