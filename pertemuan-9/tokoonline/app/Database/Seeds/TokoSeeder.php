<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Data contoh Toko Online. Nama pengguna adalah data fiktif.
 * Akun awal: admin@tokoonline.test / admin12345 dan rani@mail.com / customer123.
 */
class TokoSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $this->db->table('users')->insertBatch([
            ['nama' => 'Admin Toko', 'email' => 'admin@tokoonline.test', 'password' => password_hash('admin12345', PASSWORD_DEFAULT), 'role' => 'admin', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Rani Puspitasari', 'email' => 'rani@mail.com', 'password' => password_hash('customer123', PASSWORD_DEFAULT), 'role' => 'customer', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $kategori = ['Alat Tulis' => 'alat-tulis', 'Buku' => 'buku', 'Tas' => 'tas', 'Aksesoris Komputer' => 'aksesoris-komputer'];
        $ids = [];
        foreach ($kategori as $nama => $slug) {
            $this->db->table('kategori')->insert(['nama' => $nama, 'slug' => $slug, 'created_at' => $now, 'updated_at' => $now]);
            $ids[$slug] = $this->db->insertID();
        }

        $produk = [
            ['alat-tulis', 'Pulpen Gel 0.5 mm (isi 3)', 'Pulpen gel tinta hitam, biru, dan merah dengan grip karet.', 18000, 40],
            ['alat-tulis', 'Buku Tulis A5 Bergaris', 'Buku tulis 80 lembar kertas 70 gsm.', 9500, 100],
            ['alat-tulis', 'Stabilo Highlighter Set', 'Lima warna stabilo untuk menandai catatan.', 32000, 25],
            ['buku', 'Belajar CodeIgniter 4', 'Panduan membangun aplikasi web dengan pola MVC.', 125000, 12],
            ['buku', 'Dasar Basis Data', 'Konsep ERD, normalisasi, dan SQL untuk pemula.', 98000, 8],
            ['tas', 'Ransel Laptop 15 inci', 'Ransel dengan kompartemen laptop dan bahan tahan air.', 245000, 6],
            ['tas', 'Pouch Alat Tulis Kanvas', 'Pouch kanvas dengan dua ritsleting.', 35000, 30],
            ['aksesoris-komputer', 'Mouse Wireless Silent', 'Mouse 2.4 GHz dengan klik senyap.', 89000, 15],
            ['aksesoris-komputer', 'Flashdisk 64 GB USB 3.2', 'Flashdisk berkecepatan tinggi untuk tugas kuliah.', 79000, 3],
        ];
        foreach ($produk as [$kat, $nama, $desk, $harga, $stok]) {
            $this->db->table('produk')->insert([
                'kategori_id' => $ids[$kat], 'nama' => $nama, 'slug' => url_title($nama, '-', true), 'deskripsi' => $desk,
                'harga' => $harga, 'stok' => $stok, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }
}
