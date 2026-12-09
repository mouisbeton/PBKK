<?php

namespace App\Controllers;

use App\Models\UserModel;

/** Profil singkat pengguna yang sedang login. */
class AccountController extends BaseController
{
    public function index()
    {
        $user   = (new UserModel())->find(session('user_id'));
        $orders = db_connect()->table('orders')->where('id_user', session('user_id'))
            ->select('COUNT(*) AS jumlah, COALESCE(SUM(CASE WHEN status != \'dibatalkan\' THEN total END), 0) AS belanja')
            ->get()->getRowArray();

        return view('account/index', ['title' => 'Akun Saya', 'user' => $user, 'orders' => $orders]);
    }
}
