<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HelloController extends Controller
{
    /** Controller action: mengirim data ke view Blade. */
    public function index(): View
    {
        return view('hello', [
            'pesan' => 'Hello World',
            'waktu' => now(),
            'versi' => app()->version(),
        ]);
    }

    /** Parameter dari URL diteruskan ke view. Blade {{ }} meng-escape nilai sehingga aman dari XSS. */
    public function sapa(?string $nama = null): View
    {
        return view('sapa', ['nama' => $nama ?? 'Pengunjung']);
    }
}
