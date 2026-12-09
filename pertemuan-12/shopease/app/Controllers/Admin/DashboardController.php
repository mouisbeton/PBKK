<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = db_connect();

        return view('admin/dashboard', [
            'title'   => 'Dashboard Administrator',
            'roles'   => $db->table('users')->select('role, COUNT(*) AS jumlah')->groupBy('role')->orderBy('role')->get()->getResultArray(),
            'stats'   => [
                'Pelanggan'        => $db->table('users')->where('role', 'customer')->countAllResults(),
                'Karyawan Aktif'   => $db->table('employees')->where('status', 'aktif')->where('deleted_at', null)->countAllResults(),
                'Pesanan'          => $db->table('orders')->countAllResults(),
                'Pesan Kontak'     => $db->table('contact_messages')->countAllResults(),
            ],
            'productStats' => (new ProductModel())->stats(),
            'lowStock'     => (new ProductModel())->lowStock(),
            'users'   => $db->table('users')->select('name, email, role, created_at')->orderBy('id_user', 'DESC')->limit(5)->get()->getResultArray(),
        ]);
    }
}
