<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session('isLoggedIn')) {
            return redirect()->to(home_for_role(session('role')));
        }

        return view('auth/login', ['title' => 'Login SIAKAD']);
    }

    public function attempt()
    {
        if (! $this->validate([
            'username' => ['label' => 'Username', 'rules' => 'required'],
            'password' => ['label' => 'Password', 'rules' => 'required'],
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = (new UserModel())->where('username', trim((string) $this->request->getPost('username')))->first();
        if ($user === null || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        // ID profil dosen/mahasiswa disimpan agar setiap query dibatasi pada data miliknya sendiri.
        $profile = match ($user['role']) {
            'dosen'     => (new DosenModel())->where('user_id', $user['id'])->first(),
            'mahasiswa' => (new MahasiswaModel())->where('user_id', $user['id'])->first(),
            default     => null,
        };

        session()->regenerate(true);
        session()->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $user['id'],
            'profile_id' => $profile ? (int) $profile['id'] : null,
            'nama'       => $user['nama'],
            'role'       => $user['role'],
        ]);

        return redirect()->to(home_for_role($user['role']))->with('success', 'Selamat datang, ' . $user['nama'] . '.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda berhasil logout.');
    }
}
