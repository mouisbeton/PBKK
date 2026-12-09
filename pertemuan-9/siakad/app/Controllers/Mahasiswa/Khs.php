<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;

/** Kartu Hasil Studi beserta perhitungan IPK. */
class Khs extends BaseController
{
    public function index()
    {
        $id   = (int) session('profile_id');
        $rows = (new KrsModel())->forStudent($id);

        return view('mahasiswa/khs', [
            'title'     => 'Kartu Hasil Studi',
            'mahasiswa' => (new MahasiswaModel())->find($id),
            'rows'      => $rows,
            'ipk'       => calculate_ipk($rows),
            'points'    => grade_points(),
        ]);
    }
}
