<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;
use App\Models\MatakuliahModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $mahasiswa = new MahasiswaModel();

        return view('admin/dashboard', [
            'title'   => 'Dashboard',
            'stats'   => [
                'mahasiswa'  => $mahasiswa->countAllResults(),
                'dosen'      => (new DosenModel())->countAllResults(),
                'matakuliah' => (new MatakuliahModel())->countAllResults(),
                'krs'        => (new KrsModel())->countAllResults(),
            ],
            'perProdi'   => $mahasiswa->select('prodi, COUNT(*) AS jumlah')->groupBy('prodi')->orderBy('prodi')->findAll(),
            'matakuliah' => (new MatakuliahModel())->withDosen()->findAll(),
        ]);
    }
}
