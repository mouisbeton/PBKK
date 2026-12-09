<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = db_connect();

        return view('admin/dashboard', [
            'title'   => 'Dashboard Administrator',
            'roles'   => $db->table('users')->select('role, COUNT(*) AS jumlah')->groupBy('role')->orderBy('role')->get()->getResultArray(),
            'stats'   => [
                'Produk'           => $db->table('products')->countAllResults(),
                'Kategori'         => $db->table('categories')->countAllResults(),
                'Pesanan'          => $db->table('orders')->countAllResults(),
                'Pesan Kontak'     => $db->table('contact_messages')->countAllResults(),
            ],
            'users'   => $db->table('users')->select('name, email, role, created_at')->orderBy('id_user', 'DESC')->limit(5)->get()->getResultArray(),
        ]);
    }
}
