<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function register()
    {
        return view('auth/register', ['title' => 'Daftar Akun']);
    }

    public function store()
    {
        $rules = [
            'nama'     => ['label' => 'Nama', 'rules' => 'required|min_length[3]|max_length[100]'],
            'email'    => ['label' => 'Email', 'rules' => 'required|valid_email|is_unique[users.email]', 'errors' => ['is_unique' => 'Email sudah terdaftar.']],
            'password' => ['label' => 'Password', 'rules' => 'required|min_length[8]'],
            'password_confirm' => ['label' => 'Konfirmasi password', 'rules' => 'required|matches[password]', 'errors' => ['matches' => 'Konfirmasi password tidak sama.']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Registrasi publik selalu membuat akun customer.
        (new UserModel())->insert([
            'nama'     => trim((string) $this->request->getPost('nama')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'customer',
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function login()
    {
        return view('auth/login', ['title' => 'Login']);
    }

    public function attempt()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $user  = (new UserModel())->where('email', $email)->first();
        if ($user === null || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        $target = session('redirect_after_login');
        session()->regenerate(true);
        session()->remove('redirect_after_login');
        session()->set(['isLoggedIn' => true, 'user_id' => (int) $user['id'], 'nama' => $user['nama'], 'role' => $user['role']]);

        if ($user['role'] === 'admin') {
            return redirect()->to('/admin');
        }

        return redirect()->to($target ?? '/')->with('success', 'Selamat datang, ' . $user['nama'] . '.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/')->with('success', 'Anda berhasil logout.');
    }
}
