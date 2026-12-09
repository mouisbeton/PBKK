<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
    protected $table         = 'pesanan';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'kode', 'nama_penerima', 'telepon', 'alamat', 'total', 'status'];
    protected $useTimestamps = true;

    public const STATUS = ['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];

    public function items(int $pesananId): array
    {
        return db_connect()->table('pesanan_detail')->where('pesanan_id', $pesananId)->get()->getResultArray();
    }
}
