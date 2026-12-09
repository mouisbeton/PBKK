<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pesanan extends BaseController
{
    public function index()
    {
        $status = (string) $this->request->getGet('status');
        $model  = (new PesananModel())->select('pesanan.*, users.nama AS customer')->join('users', 'users.id = pesanan.user_id');
        if (in_array($status, PesananModel::STATUS, true)) {
            $model->where('pesanan.status', $status);
        }

        return view('admin/pesanan/index', ['title' => 'Pesanan', 'pesanan' => $model->orderBy('pesanan.id', 'DESC')->findAll(), 'status' => $status]);
    }

    public function detail(int $id)
    {
        $model   = new PesananModel();
        $pesanan = $model->select('pesanan.*, users.nama AS customer, users.email')->join('users', 'users.id = pesanan.user_id')->where('pesanan.id', $id)->first()
            ?? throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');

        return view('admin/pesanan/detail', ['title' => 'Pesanan ' . $pesanan['kode'], 'pesanan' => $pesanan, 'items' => $model->items($id)]);
    }

    public function status(int $id)
    {
        $model   = new PesananModel();
        $pesanan = $model->find($id) ?? throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        $baru    = (string) $this->request->getPost('status');

        if (! in_array($baru, PesananModel::STATUS, true)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }
        if (in_array($pesanan['status'], ['selesai', 'dibatalkan'], true)) {
            return redirect()->back()->with('error', 'Pesanan yang sudah ' . $pesanan['status'] . ' tidak dapat diubah lagi.');
        }

        $db = db_connect();
        $db->transStart();
        $model->update($id, ['status' => $baru]);
        if ($baru === 'dibatalkan') {
            // Stok dikembalikan ketika pesanan dibatalkan.
            foreach ($model->items($id) as $item) {
                if ($item['produk_id'] !== null) {
                    $db->query('UPDATE produk SET stok = stok + ? WHERE id = ?', [$item['qty'], $item['produk_id']]);
                }
            }
        }
        $db->transComplete();

        return redirect()->to('/admin/pesanan/' . $id)->with('success', 'Status pesanan diubah menjadi ' . $baru . '.');
    }
}
