<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;
use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;

/** CRUD mahasiswa, termasuk upload foto dan akun login mahasiswa. */
class Mahasiswa extends BaseController
{
    private const FOTO_RULES = 'is_image[foto]|mime_in[foto,image/jpeg,image/png,image/webp]|max_size[foto,1024]';
    private const FOTO_DIR   = 'uploads/mahasiswa';

    private MahasiswaModel $model;

    public function __construct()
    {
        $this->model = new MahasiswaModel();
    }

    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));

        return view('admin/mahasiswa/index', [
            'title'     => 'Data Mahasiswa',
            'mahasiswa' => $this->model->search($keyword)->paginate(10),
            'pager'     => $this->model->pager,
            'keyword'   => $keyword,
        ]);
    }

    public function create()
    {
        return view('admin/mahasiswa/form', ['title' => 'Tambah Mahasiswa', 'mhs' => null]);
    }

    public function store()
    {
        $data   = $this->payload();
        $errors = $this->validationErrors($data, 'required|min_length[8]');
        if ($errors !== []) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $data['foto'] = $this->moveFoto();
        $db = db_connect();

        try {
            $db->transException(true)->transStart();
            $data['user_id'] = (new UserModel())->insert([
                'username' => $data['nim'],
                'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
                'role'     => 'mahasiswa',
                'nama'     => $data['nama'],
            ]);
            $this->model->insert($data);
            $db->transComplete();
        } catch (DatabaseException $e) {
            $this->deleteFoto($data['foto']);

            return redirect()->back()->withInput()->with('error', 'Data gagal disimpan. Pastikan NIM belum dipakai akun lain.');
        }

        return redirect()->to('/admin/mahasiswa')->with('success', 'Mahasiswa ' . $data['nama'] . ' berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('admin/mahasiswa/form', ['title' => 'Edit Mahasiswa', 'mhs' => $this->findOrFail($id)]);
    }

    public function update(int $id)
    {
        $mhs  = $this->findOrFail($id);
        $data = $this->payload() + ['id' => $id];
        $errors = $this->validationErrors($data, 'permit_empty|min_length[8]');
        if ($errors !== []) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $newFoto = $this->moveFoto();
        if ($newFoto !== null) {
            $data['foto'] = $newFoto;
        }

        $account = ['username' => $data['nim'], 'nama' => $data['nama']];
        if ((string) $this->request->getPost('password') !== '') {
            $account['password'] = password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $db = db_connect();
        try {
            $db->transException(true)->transStart();
            $this->model->save($data);
            (new UserModel())->update($mhs['user_id'], $account);
            $db->transComplete();
        } catch (DatabaseException $e) {
            $this->deleteFoto($newFoto);

            return redirect()->back()->withInput()->with('error', 'Perubahan gagal disimpan.');
        }

        if ($newFoto !== null) {
            $this->deleteFoto($mhs['foto']);
        }

        return redirect()->to('/admin/mahasiswa')->with('success', 'Data ' . $data['nama'] . ' berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $mhs = $this->findOrFail($id);
        // Menghapus akun juga menghapus data mahasiswa dan KRS melalui ON DELETE CASCADE.
        (new UserModel())->delete($mhs['user_id']);
        $this->deleteFoto($mhs['foto']);

        return redirect()->to('/admin/mahasiswa')->with('success', 'Mahasiswa ' . $mhs['nama'] . ' berhasil dihapus.');
    }

    private function payload(): array
    {
        return array_map(static fn ($v) => trim((string) $v), $this->request->getPost(['nim', 'nama', 'prodi', 'angkatan', 'email']));
    }

    /** Menggabungkan validasi model (data mahasiswa) dengan validasi password dan foto. */
    private function validationErrors(array $data, string $passwordRules): array
    {
        $errors = [];
        $rules  = ['password' => ['label' => 'Password', 'rules' => $passwordRules]];
        $file   = $this->request->getFile('foto');
        // Foto bersifat opsional, sehingga aturan file hanya dipakai ketika ada file yang diunggah.
        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['foto'] = ['label' => 'Foto', 'rules' => self::FOTO_RULES];
        }
        if (! $this->validate($rules)) {
            $errors = $this->validator->getErrors();
        }
        if (! $this->model->validate($data)) {
            $errors += $this->model->errors();
        }

        return $errors;
    }

    private function moveFoto(): ?string
    {
        $file = $this->request->getFile('foto');
        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }
        $name = $file->getRandomName();
        $file->move(FCPATH . self::FOTO_DIR, $name);

        return $name;
    }

    private function deleteFoto(?string $name): void
    {
        if ($name !== null && $name !== '' && is_file(FCPATH . self::FOTO_DIR . '/' . $name)) {
            unlink(FCPATH . self::FOTO_DIR . '/' . $name);
        }
    }

    private function findOrFail(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound('Mahasiswa tidak ditemukan.');
    }
}
