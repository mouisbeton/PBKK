<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\KrsModel;
use App\Models\MatakuliahModel;

/** Kartu Rencana Studi: mahasiswa memilih mata kuliah dengan batas 24 SKS. */
class Krs extends BaseController
{
    public function index()
    {
        $krs   = new KrsModel();
        $diambil = $krs->forStudent((int) session('profile_id'));
        $ids   = array_column($diambil, 'matakuliah_id');
        $tersedia = (new MatakuliahModel())->withDosen();
        if ($ids !== []) {
            $tersedia->whereNotIn('matakuliah.id', $ids);
        }

        return view('mahasiswa/krs', [
            'title'    => 'Kartu Rencana Studi',
            'diambil'  => $diambil,
            'tersedia' => $tersedia->findAll(),
            'totalSks' => array_sum(array_column($diambil, 'sks')),
            'maxSks'   => KrsModel::MAX_SKS,
        ]);
    }

    public function ambil()
    {
        $mahasiswaId = (int) session('profile_id');
        $mk = (new MatakuliahModel())->find((int) $this->request->getPost('matakuliah_id'));
        if ($mk === null) {
            return redirect()->to('/mahasiswa/krs')->with('error', 'Mata kuliah tidak ditemukan.');
        }

        $krs = new KrsModel();
        if ($krs->where(['mahasiswa_id' => $mahasiswaId, 'matakuliah_id' => $mk['id']])->countAllResults() > 0) {
            return redirect()->to('/mahasiswa/krs')->with('error', $mk['nama'] . ' sudah ada di KRS.');
        }
        if ($krs->totalSks($mahasiswaId) + (int) $mk['sks'] > KrsModel::MAX_SKS) {
            return redirect()->to('/mahasiswa/krs')
                ->with('error', 'Total SKS melebihi batas ' . KrsModel::MAX_SKS . ' SKS. ' . $mk['nama'] . ' tidak dapat diambil.');
        }

        $krs->insert(['mahasiswa_id' => $mahasiswaId, 'matakuliah_id' => $mk['id']]);

        return redirect()->to('/mahasiswa/krs')->with('success', $mk['nama'] . ' berhasil ditambahkan ke KRS.');
    }

    public function batal(int $id)
    {
        $krs = new KrsModel();
        $row = $krs->where(['id' => $id, 'mahasiswa_id' => (int) session('profile_id')])->first();
        if ($row === null) {
            return redirect()->to('/mahasiswa/krs')->with('error', 'Data KRS tidak ditemukan.');
        }
        if ($row['nilai'] !== null) {
            return redirect()->to('/mahasiswa/krs')->with('error', 'Mata kuliah yang sudah dinilai tidak dapat dibatalkan.');
        }
        $krs->delete($id);

        return redirect()->to('/mahasiswa/krs')->with('success', 'Mata kuliah dibatalkan dari KRS.');
    }
}
