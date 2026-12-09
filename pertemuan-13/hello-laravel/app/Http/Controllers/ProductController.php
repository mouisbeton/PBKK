<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    /** Mengambil data melalui model Product, lalu menampilkannya di view product/display. */
    public function index(): View
    {
        return view('product.display', [
            'products' => Product::orderBy('name')->get(),
        ]);
    }
}
