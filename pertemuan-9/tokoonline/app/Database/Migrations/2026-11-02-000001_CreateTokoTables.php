<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Struktur database Toko Online: users, kategori, produk, pesanan, dan pesanan_detail. */
class CreateTokoTables extends Migration
{
    public function up()
    {
        $timestamps = [
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ];

        $this->forge->addField([
            'id'       => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'     => ['type' => 'ENUM', 'constraint' => ['admin', 'customer'], 'default' => 'customer'],
        ] + $timestamps);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users');

        $this->forge->addField([
            'id'   => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama' => ['type' => 'VARCHAR', 'constraint' => 60],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 80],
        ] + $timestamps);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('kategori');

        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kategori_id' => ['type' => 'INT', 'unsigned' => true],
            'nama'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'slug'        => ['type' => 'VARCHAR', 'constraint' => 140],
            'deskripsi'   => ['type' => 'TEXT', 'null' => true],
            'harga'       => ['type' => 'INT', 'unsigned' => true],
            'stok'        => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'gambar'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
        ] + $timestamps);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('slug');
        $this->forge->addForeignKey('kategori_id', 'kategori', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('produk');

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'       => ['type' => 'INT', 'unsigned' => true],
            'kode'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'nama_penerima' => ['type' => 'VARCHAR', 'constraint' => 100],
            'telepon'       => ['type' => 'VARCHAR', 'constraint' => 20],
            'alamat'        => ['type' => 'TEXT'],
            'total'         => ['type' => 'INT', 'unsigned' => true],
            'status'        => ['type' => 'ENUM', 'constraint' => ['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan'], 'default' => 'menunggu'],
        ] + $timestamps);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('kode');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('pesanan');

        // Nama dan harga produk disalin saat checkout agar riwayat tidak berubah ketika produk diedit.
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'pesanan_id'  => ['type' => 'INT', 'unsigned' => true],
            'produk_id'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'nama_produk' => ['type' => 'VARCHAR', 'constraint' => 120],
            'harga'       => ['type' => 'INT', 'unsigned' => true],
            'qty'         => ['type' => 'INT', 'unsigned' => true],
            'subtotal'    => ['type' => 'INT', 'unsigned' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('pesanan_id', 'pesanan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('produk_id', 'produk', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('pesanan_detail');
    }

    public function down()
    {
        foreach (['pesanan_detail', 'pesanan', 'produk', 'kategori', 'users'] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
