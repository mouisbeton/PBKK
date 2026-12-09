<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Product Management: CRUD produk, galeri gambar, dan inventory. */
class ProductController extends BaseController
{
    private const IMAGE_RULES = 'is_image[images]|mime_in[images,image/jpeg,image/png,image/webp]|max_size[images,2048]';
    private const MAX_IMAGES  = 5;
    private const UPLOAD_DIR  = 'uploads/products/';

    protected ProductModel $productModel;
    protected CategoryModel $categoryModel;
    protected ProductImageModel $imageModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->imageModel    = new ProductImageModel();
    }

    public function index()
    {
        $filters = [
            'q'        => trim((string) $this->request->getGet('q')),
            'category' => (int) $this->request->getGet('category'),
            'stock'    => (string) $this->request->getGet('stock'),
        ];

        return view('admin/products/index', [
            'title'      => 'Product Management',
            'products'   => $this->productModel->adminList($filters['q'], $filters['category'], $filters['stock'])->paginate(10),
            'pager'      => $this->productModel->pager,
            'categories' => $this->categoryModel->orderBy('name')->findAll(),
            'filters'    => $filters,
        ]);
    }

    public function create()
    {
        return view('admin/products/create', ['title' => 'Tambah Produk', 'categories' => $this->categoryModel->orderBy('name')->findAll()]);
    }

    public function store()
    {
        $errors = $this->validateProduct(0);
        if ($errors !== []) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $data = $this->payload();
        $id   = $this->productModel->insert($data + ['slug' => url_title($data['name'], '-', true) . '-' . time()]);
        $this->productModel->update($id, ['slug' => url_title($data['name'], '-', true) . '-' . $id]);
        $saved = $this->saveImages((int) $id);

        return redirect()->to('/admin/products')
            ->with('success', 'Produk ' . $data['name'] . ' berhasil ditambahkan' . ($saved ? " dengan {$saved} gambar." : '.'));
    }

    public function edit($id)
    {
        $product = $this->findOrFail((int) $id);

        return view('admin/products/edit', [
            'title'      => 'Edit Produk',
            'product'    => $product,
            'categories' => $this->categoryModel->orderBy('name')->findAll(),
            'images'     => $this->imageModel->forProduct((int) $id),
        ]);
    }

    public function update($id)
    {
        $product = $this->findOrFail((int) $id);
        $errors  = $this->validateProduct((int) $id);
        if ($errors !== []) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $data = $this->payload();
        $this->productModel->update($product['id_product'], $data + ['slug' => url_title($data['name'], '-', true) . '-' . $product['id_product']]);
        $saved = $this->saveImages((int) $product['id_product']);

        return redirect()->to('/admin/products/edit/' . $product['id_product'])
            ->with('success', 'Produk berhasil diperbarui' . ($saved ? " dan {$saved} gambar ditambahkan." : '.'));
    }

    public function delete($id)
    {
        $product = $this->findOrFail((int) $id);
        foreach ($this->imageModel->where('id_product', $product['id_product'])->findAll() as $image) {
            $this->deleteFile($image['image']);
        }
        // Baris product_images ikut terhapus (ON DELETE CASCADE), riwayat order_items tetap tersimpan.
        $this->productModel->delete($product['id_product']);

        return redirect()->to('/admin/products')->with('success', 'Produk ' . $product['name'] . ' berhasil dihapus.');
    }

    /** Tugas 3 (Inventory): ubah stok langsung dari tabel produk. */
    public function updateStock($id)
    {
        $product = $this->findOrFail((int) $id);
        if (! $this->validate(['stock' => ['label' => 'Stok', 'rules' => 'required|is_natural|less_than_equal_to[100000]']])) {
            return redirect()->back()->with('error', 'Stok ' . $product['name'] . ': ' . $this->validator->getError('stock'));
        }
        $stock = (int) $this->request->getPost('stock');
        $this->productModel->update($product['id_product'], ['stock' => $stock]);

        return redirect()->back()->with('success', 'Stok ' . $product['name'] . ' diubah dari ' . $product['stock'] . ' menjadi ' . $stock . '.');
    }

    /** Tugas 2 (Gallery): menentukan gambar utama. */
    public function setPrimaryImage($imageId)
    {
        $image = $this->imageModel->find((int) $imageId) ?? throw PageNotFoundException::forPageNotFound();
        $db    = db_connect();
        $db->transStart();
        $this->imageModel->where('id_product', $image['id_product'])->set('is_primary', 0)->update();
        $this->imageModel->update($image['id_image'], ['is_primary' => 1]);
        $db->transComplete();

        return redirect()->to('/admin/products/edit/' . $image['id_product'])->with('success', 'Gambar utama diperbarui.');
    }

    /** Tugas 2 (Gallery): menghapus gambar tertentu. */
    public function deleteImage($imageId)
    {
        $image = $this->imageModel->find((int) $imageId) ?? throw PageNotFoundException::forPageNotFound();
        $this->imageModel->delete($image['id_image']);
        $this->deleteFile($image['image']);

        // Jika gambar utama dihapus, gambar tertua yang tersisa dijadikan gambar utama.
        if ((int) $image['is_primary'] === 1) {
            $next = $this->imageModel->where('id_product', $image['id_product'])->orderBy('id_image')->first();
            if ($next) {
                $this->imageModel->update($next['id_image'], ['is_primary' => 1]);
            }
        }

        return redirect()->to('/admin/products/edit/' . $image['id_product'])->with('success', 'Gambar dihapus.');
    }

    private function payload(): array
    {
        return [
            'id_category' => (int) $this->request->getPost('id_category'),
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
            'price'       => $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'status'      => $this->request->getPost('status'),
        ];
    }

    /** Validasi data produk dan file gambar. Mengembalikan daftar error (kosong jika valid). */
    private function validateProduct(int $productId): array
    {
        $rules = [
            'id_category' => ['label' => 'Kategori', 'rules' => 'required|is_natural_no_zero|is_not_unique[categories.id_category]',
                              'errors' => ['required' => 'Kategori wajib dipilih.', 'is_natural_no_zero' => 'Kategori wajib dipilih.', 'is_not_unique' => 'Kategori tidak ditemukan.']],
            'name'        => ['label' => 'Nama produk', 'rules' => 'required|min_length[3]|max_length[150]'],
            'description' => ['label' => 'Deskripsi', 'rules' => 'permit_empty|max_length[2000]'],
            'price'       => ['label' => 'Harga', 'rules' => 'required|decimal|greater_than[0]'],
            'stock'       => ['label' => 'Stok', 'rules' => 'required|is_natural'],
            'status'      => ['label' => 'Status', 'rules' => 'required|in_list[tersedia,tidak_tersedia]'],
        ];

        $files = $this->uploadedFiles();
        if ($files !== []) {
            $rules['images'] = ['label' => 'Gambar', 'rules' => self::IMAGE_RULES];
        }

        $errors = $this->validate($rules) ? [] : $this->validator->getErrors();

        $existing = $productId > 0 ? $this->imageModel->where('id_product', $productId)->countAllResults() : 0;
        if ($existing + count($files) > self::MAX_IMAGES) {
            $errors['images_count'] = 'Maksimal ' . self::MAX_IMAGES . ' gambar per produk. Saat ini sudah ada ' . $existing . ' gambar.';
        }

        return $errors;
    }

    /** File yang benar-benar dipilih pada input images[] (input kosong diabaikan). */
    private function uploadedFiles(): array
    {
        $files = $this->request->getFileMultiple('images') ?? [];

        return array_values(array_filter($files, static fn ($f) => $f->getError() !== UPLOAD_ERR_NO_FILE));
    }

    private function saveImages(int $productId): int
    {
        $hasPrimary = $this->imageModel->where(['id_product' => $productId, 'is_primary' => 1])->countAllResults() > 0;
        $saved      = 0;
        foreach ($this->uploadedFiles() as $file) {
            if (! $file->isValid() || $file->hasMoved()) {
                continue;
            }
            $filename = $file->getRandomName();
            $file->move(FCPATH . self::UPLOAD_DIR, $filename);
            $this->imageModel->insert([
                'id_product' => $productId,
                'image'      => $filename,
                'is_primary' => $hasPrimary ? 0 : 1,
            ]);
            $hasPrimary = true;
            $saved++;
        }

        return $saved;
    }

    private function deleteFile(string $filename): void
    {
        $path = FCPATH . self::UPLOAD_DIR . basename($filename);
        if (is_file($path)) {
            unlink($path);
        }
    }

    private function findOrFail(int $id): array
    {
        return $this->productModel->find($id) ?? throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
    }
}
