<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    public function catalog()
    {
        return $this->renderCatalog(trim((string) $this->request->getGet('category')));
    }

    /** Route category/(:segment), misalnya /category/elektronik. */
    public function category(string $slug)
    {
        if ((new CategoryModel())->where('slug', $slug)->first() === null) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return $this->renderCatalog($slug);
    }

    /** Route product/(:segment), misalnya /product/headphone-bluetooth. */
    public function detail(string $slug)
    {
        $product = (new ProductModel())->withCategory()->where('products.slug', $slug)->first();
        if ($product === null) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return view('products/detail', ['title' => $product['name'], 'p' => $product]);
    }

    private function renderCatalog(string $categorySlug)
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $sort    = (string) $this->request->getGet('sort');
        $model   = new ProductModel();

        return view('products/catalog', [
            'title'      => 'Katalog Produk',
            'products'   => $model->catalog($keyword, $categorySlug, $sort)->paginate(8),
            'pager'      => $model->pager,
            'categories' => (new CategoryModel())->withProductCount(),
            'active'     => $categorySlug,
            'keyword'    => $keyword,
            'sort'       => $sort,
        ]);
    }
}
