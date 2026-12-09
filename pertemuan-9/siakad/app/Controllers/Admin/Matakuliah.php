<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KrsModel;
use App\Models\MatakuliahModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Matakuliah extends BaseController
{
    private MatakuliahModel $model;

    public function __construct()
    {
        $this->model = new MatakuliahModel();
    }

    public function index()
    {
        return view('admin/matakuliah/index', ['title' => 'Data Mata Kuliah', 'matakuliah' => $this->model->withDosen()->findAll()]);
    }

    public function create()
    {
        return view('admin/matakuliah/form', ['title' => 'Tambah Mata Kuliah', 'mk' => null, 'dosen' => $this->dosenOptions()]);
    }

    public function store()
    {
        $data = $this->payload();
        if (! $this->model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/matakuliah')->with('success', 'Mata kuliah ' . $data['nama'] . ' berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('admin/matakuliah/form', ['title' => 'Edit Mata Kuliah', 'mk' => $this->findOrFail($id), 'dosen' => $this->dosenOptions()]);
    }

    public function update(int $id)
    {
        $this->findOrFail($id);
        $data = $this->payload() + ['id' => $id];
        if (! $this->model->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/admin/matakuliah')->with('success', 'Mata kuliah ' . $data['nama'] . ' berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $mk = $this->findOrFail($id);
        if ((new KrsModel())->where('matakuliah_id', $id)->countAllResults() > 0) {
            return redirect()->to('/admin/matakuliah')
                ->with('error', $mk['nama'] . ' sudah diambil mahasiswa pada KRS sehingga tidak dapat dihapus.');
        }
        $this->model->delete($id);

        return redirect()->to('/admin/matakuliah')->with('success', 'Mata kuliah ' . $mk['nama'] . ' berhasil dihapus.');
    }

    private function payload(): array
    {
        $data = array_map(static fn ($v) => trim((string) $v), $this->request->getPost(['kode', 'nama', 'sks', 'semester', 'dosen_id']));
        $data['kode'] = strtoupper($data['kode']);

        return $data;
    }

    private function dosenOptions(): array
    {
        return (new DosenModel())->orderBy('nama')->findAll();
    }

    private function findOrFail(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound('Mata kuliah tidak ditemukan.');
    }
}
