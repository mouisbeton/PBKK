<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index()
    {
        $products = new ProductModel();

        return view('home/index', [
            'title'       => 'ShopEase Online Store',
            'categories'  => (new CategoryModel())->withProductCount(),
            'latest'      => $products->latest(4),
            'bestSellers' => (new ProductModel())->bestSellers(4),
        ]);
    }

    public function about()
    {
        return view('pages/about', ['title' => 'Tentang ShopEase']);
    }
}
