<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\MatakuliahModel;
use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;

/** CRUD dosen beserta akun login dosen. */
class Dosen extends BaseController
{
    private DosenModel $model;

    public function __construct()
    {
        $this->model = new DosenModel();
    }

    public function index()
    {
        return view('admin/dosen/index', ['title' => 'Data Dosen', 'dosen' => $this->model->withCourseCount()]);
    }

    public function create()
    {
        return view('admin/dosen/form', ['title' => 'Tambah Dosen', 'dosen' => null]);
    }

    public function store()
    {
        $data   = $this->payload();
        $errors = $this->validationErrors($data, 'required|min_length[8]');
        if ($errors !== []) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $db = db_connect();
        try {
            $db->transException(true)->transStart();
            $data['user_id'] = (new UserModel())->insert([
                'username' => $data['nidn'],
                'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
                'role'     => 'dosen',
                'nama'     => $data['nama'],
            ]);
            $this->model->insert($data);
            $db->transComplete();
        } catch (DatabaseException $e) {
            return redirect()->back()->withInput()->with('error', 'Data gagal disimpan. Pastikan NIDN belum dipakai akun lain.');
        }

        return redirect()->to('/admin/dosen')->with('success', 'Dosen ' . $data['nama'] . ' berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('admin/dosen/form', ['title' => 'Edit Dosen', 'dosen' => $this->findOrFail($id)]);
    }

    public function update(int $id)
    {
        $dosen  = $this->findOrFail($id);
        $data   = $this->payload() + ['id' => $id];
        $errors = $this->validationErrors($data, 'permit_empty|min_length[8]');
        if ($errors !== []) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $account = ['username' => $data['nidn'], 'nama' => $data['nama']];
        if ((string) $this->request->getPost('password') !== '') {
            $account['password'] = password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $db = db_connect();
        try {
            $db->transException(true)->transStart();
            $this->model->save($data);
            (new UserModel())->update($dosen['user_id'], $account);
            $db->transComplete();
        } catch (DatabaseException $e) {
            return redirect()->back()->withInput()->with('error', 'Perubahan gagal disimpan.');
        }

        return redirect()->to('/admin/dosen')->with('success', 'Data ' . $data['nama'] . ' berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $dosen = $this->findOrFail($id);
        if ((new MatakuliahModel())->where('dosen_id', $id)->countAllResults() > 0) {
            return redirect()->to('/admin/dosen')
                ->with('error', $dosen['nama'] . ' masih mengampu mata kuliah. Pindahkan mata kuliahnya terlebih dahulu.');
        }
        (new UserModel())->delete($dosen['user_id']);

        return redirect()->to('/admin/dosen')->with('success', 'Dosen ' . $dosen['nama'] . ' berhasil dihapus.');
    }

    private function payload(): array
    {
        return array_map(static fn ($v) => trim((string) $v), $this->request->getPost(['nidn', 'nama', 'email']));
    }

    private function validationErrors(array $data, string $passwordRules): array
    {
        $errors = [];
        if (! $this->validate(['password' => ['label' => 'Password', 'rules' => $passwordRules]])) {
            $errors = $this->validator->getErrors();
        }
        if (! $this->model->validate($data)) {
            $errors += $this->model->errors();
        }

        return $errors;
    }

    private function findOrFail(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound('Dosen tidak ditemukan.');
    }
}
