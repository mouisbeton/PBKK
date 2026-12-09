<?php

use App\Http\Controllers\HelloController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// 1. Halaman statis: Route::view langsung menampilkan view tanpa controller.
Route::view('/', 'home')->name('home');

// 2. Closure route seperti contoh pada materi: mengembalikan string biasa.
Route::get('/helo', function () {
    return 'Hello World';
})->name('helo');

// 3. Route ke controller action.
Route::get('/hello', [HelloController::class, 'index'])->name('hello');

// 4. Route dengan parameter opsional, misalnya /sapa/Bima.
Route::get('/sapa/{nama?}', [HelloController::class, 'sapa'])
    ->where('nama', '[A-Za-z ]+')
    ->name('sapa');

// 5. Alur lengkap MVC: route -> controller -> model -> view.
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
