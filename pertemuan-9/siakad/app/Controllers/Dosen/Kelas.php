<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\KrsModel;
use App\Models\MatakuliahModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Dosen hanya dapat melihat dan menilai mata kuliah yang diampunya. */
class Kelas extends BaseController
{
    public function index()
    {
        $kelas = (new MatakuliahModel())->withDosen()->where('matakuliah.dosen_id', session('profile_id'))->findAll();

        return view('dosen/kelas', ['title' => 'Kelas Saya', 'kelas' => $kelas]);
    }

    public function nilai(int $id)
    {
        $mk = $this->ownedCourse($id);

        return view('dosen/nilai', [
            'title'   => 'Input Nilai ' . $mk['nama'],
            'mk'      => $mk,
            'peserta' => (new KrsModel())->participants($id),
            'grades'  => array_keys(grade_points()),
        ]);
    }

    public function simpanNilai(int $id)
    {
        $this->ownedCourse($id);
        $krs    = new KrsModel();
        $nilai  = (array) $this->request->getPost('nilai');
        $valid  = array_keys(grade_points());
        $ids    = array_column($krs->participants($id), 'id');
        $update = [];

        foreach ($nilai as $krsId => $grade) {
            // Hanya peserta mata kuliah ini yang boleh diubah, dan nilai harus ada pada skala.
            if (! in_array((int) $krsId, array_map('intval', $ids), true)) {
                continue;
            }
            if ($grade !== '' && ! in_array($grade, $valid, true)) {
                return redirect()->back()->with('error', 'Nilai ' . esc((string) $grade) . ' tidak valid.');
            }
            $update[] = ['id' => (int) $krsId, 'nilai' => $grade === '' ? null : $grade];
        }

        if ($update !== []) {
            $krs->updateBatch($update, 'id');
        }

        return redirect()->to('/dosen/kelas/' . $id)->with('success', 'Nilai berhasil disimpan.');
    }

    private function ownedCourse(int $id): array
    {
        $mk = (new MatakuliahModel())->withDosen()->where('matakuliah.id', $id)->first();
        if ($mk === null || (int) $mk['dosen_id'] !== (int) session('profile_id')) {
            throw PageNotFoundException::forPageNotFound('Kelas tidak ditemukan.');
        }

        return $mk;
    }
}
