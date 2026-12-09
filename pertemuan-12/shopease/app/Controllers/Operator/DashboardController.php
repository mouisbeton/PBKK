<?php

namespace App\Controllers\Operator;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class DashboardController extends BaseController
{
    public function index()
    {
        // Operator fokus pada pesanan yang perlu disiapkan dan dikirim.
        $orders = db_connect()->table('orders')
            ->whereIn('status', ['menunggu_pembayaran', 'diproses', 'dikirim'])
            ->orderBy('created_at')->get()->getResultArray();

        return view('operator/dashboard', [
            'title'        => 'Dashboard Operator',
            'orders'       => $orders,
            'productStats' => (new ProductModel())->stats(),
            'lowStock'     => (new ProductModel())->lowStock(),
        ]);
    }
}
