<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /** Menampilkan halaman registrasi. */
    public function register()
    {
        if (session('isLoggedIn')) {
            return redirect()->to('/');
        }

        return view('auth/register', ['title' => 'Registrasi - ShopEase']);
    }

    /** Menyimpan akun customer baru. */
    public function store()
    {
        $rules = [
            'name' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => ['required' => 'Nama wajib diisi.', 'min_length' => 'Nama minimal 3 karakter.'],
            ],
            'email' => [
                'rules'  => 'required|valid_email|is_unique[users.email]',
                'errors' => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.', 'is_unique' => 'Email sudah terdaftar.'],
            ],
            'password' => [
                'rules'  => 'required|min_length[8]',
                'errors' => ['required' => 'Password wajib diisi.', 'min_length' => 'Password minimal 8 karakter.'],
            ],
            'password_confirm' => [
                'rules'  => 'required|matches[password]',
                'errors' => ['required' => 'Konfirmasi password wajib diisi.', 'matches' => 'Konfirmasi password tidak sama.'],
            ],
            'phone' => [
                'rules'  => 'permit_empty|regex_match[/^[0-9+]{9,15}$/]',
                'errors' => ['regex_match' => 'Nomor telepon hanya berisi 9 sampai 15 angka.'],
            ],
        ];

        if (! $this->validate($rules)) {
            return view('auth/register', ['title' => 'Registrasi - ShopEase', 'validation' => $this->validator]);
        }

        // Registrasi publik selalu menghasilkan role customer.
        $this->userModel->insert([
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'customer',
            'phone'    => $this->request->getPost('phone') ?: null,
            'address'  => $this->request->getPost('address') ?: null,
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    /** Menampilkan halaman login. */
    public function login()
    {
        if (session('isLoggedIn')) {
            return redirect()->to('/');
        }

        return view('auth/login', ['title' => 'Login - ShopEase']);
    }

    /** Memproses login. */
    public function authenticate()
    {
        $rules = [
            'email'    => ['rules' => 'required|valid_email', 'errors' => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.']],
            'password' => ['rules' => 'required', 'errors' => ['required' => 'Password wajib diisi.']],
        ];
        if (! $this->validate($rules)) {
            return view('auth/login', ['title' => 'Login - ShopEase', 'validation' => $this->validator]);
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $user     = $this->userModel->where('email', $email)->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        // Regenerasi session ID setelah autentikasi berhasil
        session()->regenerate(true);
        session()->set([
            'isLoggedIn' => true,
            'user_id'    => $user['id_user'],
            'name'       => $user['name'],
            'email'      => $user['email'],
            'role'       => $user['role'],
        ]);

        // Redirect sesuai role
        return match ($user['role']) {
            'admin'    => redirect()->to('/admin'),
            'operator' => redirect()->to('/operator'),
            default    => redirect()->to('/')->with('success', 'Selamat datang, ' . $user['name'] . '.'),
        };
    }

    /**
     * Mengakhiri session. Data login dihapus dan session ID diganti.
     * session()->destroy() tidak dipakai karena flash message logout ikut hilang.
     */
    public function logout()
    {
        session()->remove(['isLoggedIn', 'user_id', 'name', 'email', 'role']);
        session()->regenerate(true);

        return redirect()->to('/login')->with('success', 'Anda berhasil logout.');
    }
}
