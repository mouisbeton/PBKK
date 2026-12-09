<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use App\Models\ProdukModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** CRUD produk dengan upload gambar. */
class Produk extends BaseController
{
    private const GAMBAR_RULES = 'is_image[gambar]|mime_in[gambar,image/jpeg,image/png,image/webp]|max_size[gambar,2048]';
    private const GAMBAR_DIR   = 'uploads/produk';

    private ProdukModel $model;

    public function __construct()
    {
        $this->model = new ProdukModel();
    }

    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));

        return view('admin/produk/index', [
            'title'   => 'Produk',
            'produk'  => $this->model->catalog($keyword)->paginate(10),
            'pager'   => $this->model->pager,
            'keyword' => $keyword,
        ]);
    }

    public function create()
    {
        return view('admin/produk/form', ['title' => 'Tambah Produk', 'p' => null, 'kategori' => $this->kategori()]);
    }

    public function store()
    {
        $data   = $this->payload();
        $errors = $this->errors($data);
        if ($errors !== []) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }
        $data['gambar'] = $this->moveGambar();
        $this->model->insert($data);

        return redirect()->to('/admin/produk')->with('success', 'Produk ' . $data['nama'] . ' berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('admin/produk/form', ['title' => 'Edit Produk', 'p' => $this->findOrFail($id), 'kategori' => $this->kategori()]);
    }

    public function update(int $id)
    {
        $lama   = $this->findOrFail($id);
        $data   = $this->payload() + ['id' => $id];
        $errors = $this->errors($data);
        if ($errors !== []) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }
        $baru = $this->moveGambar();
        if ($baru !== null) {
            $data['gambar'] = $baru;
        }
        $this->model->save($data);
        if ($baru !== null) {
            $this->deleteGambar($lama['gambar']);
        }

        return redirect()->to('/admin/produk')->with('success', 'Produk ' . $data['nama'] . ' berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $p = $this->findOrFail($id);
        // Riwayat pesanan tetap aman karena nama dan harga produk sudah disalin ke pesanan_detail.
        $this->model->delete($id);
        $this->deleteGambar($p['gambar']);

        return redirect()->to('/admin/produk')->with('success', 'Produk ' . $p['nama'] . ' berhasil dihapus.');
    }

    private function payload(): array
    {
        $data = array_map(static fn ($v) => trim((string) $v), $this->request->getPost(['kategori_id', 'nama', 'deskripsi', 'harga', 'stok']));
        $data['slug'] = url_title($data['nama'], '-', true);

        return $data;
    }

    private function errors(array $data): array
    {
        $errors = [];
        $file   = $this->request->getFile('gambar');
        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE
            && ! $this->validate(['gambar' => ['label' => 'Gambar', 'rules' => self::GAMBAR_RULES]])) {
            $errors = $this->validator->getErrors();
        }
        if (! $this->model->validate($data)) {
            $errors += $this->model->errors();
        }

        return $errors;
    }

    private function moveGambar(): ?string
    {
        $file = $this->request->getFile('gambar');
        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }
        $name = $file->getRandomName();
        $file->move(FCPATH . self::GAMBAR_DIR, $name);

        return $name;
    }

    private function deleteGambar(?string $name): void
    {
        if ($name !== null && $name !== '' && is_file(FCPATH . self::GAMBAR_DIR . '/' . $name)) {
            unlink(FCPATH . self::GAMBAR_DIR . '/' . $name);
        }
    }

    private function kategori(): array
    {
        return (new KategoriModel())->orderBy('nama')->findAll();
    }

    private function findOrFail(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
    }
}
