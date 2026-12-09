<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Struktur database SIAKAD: users, dosen, mahasiswa, matakuliah, dan krs.
 */
class CreateSiakadTables extends Migration
{
    public function up()
    {
        $timestamps = [
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ];

        $this->forge->addField([
            'id'       => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'username' => ['type' => 'VARCHAR', 'constraint' => 30],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'     => ['type' => 'ENUM', 'constraint' => ['admin', 'dosen', 'mahasiswa']],
            'nama'     => ['type' => 'VARCHAR', 'constraint' => 100],
        ] + $timestamps);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('users');

        $this->forge->addField([
            'id'      => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id' => ['type' => 'INT', 'unsigned' => true],
            'nidn'    => ['type' => 'VARCHAR', 'constraint' => 20],
            'nama'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'   => ['type' => 'VARCHAR', 'constraint' => 100],
        ] + $timestamps);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('nidn');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('dosen');

        $this->forge->addField([
            'id'       => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'  => ['type' => 'INT', 'unsigned' => true],
            'nim'      => ['type' => 'VARCHAR', 'constraint' => 20],
            'nama'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'prodi'    => ['type' => 'VARCHAR', 'constraint' => 60],
            'angkatan' => ['type' => 'YEAR'],
            'email'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'foto'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
        ] + $timestamps);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('nim');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('mahasiswa');

        $this->forge->addField([
            'id'       => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kode'     => ['type' => 'VARCHAR', 'constraint' => 10],
            'nama'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'sks'      => ['type' => 'TINYINT', 'unsigned' => true],
            'semester' => ['type' => 'TINYINT', 'unsigned' => true],
            'dosen_id' => ['type' => 'INT', 'unsigned' => true],
        ] + $timestamps);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('kode');
        $this->forge->addForeignKey('dosen_id', 'dosen', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('matakuliah');

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'mahasiswa_id'  => ['type' => 'INT', 'unsigned' => true],
            'matakuliah_id' => ['type' => 'INT', 'unsigned' => true],
            'nilai'         => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true],
        ] + $timestamps);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['mahasiswa_id', 'matakuliah_id']);
        $this->forge->addForeignKey('mahasiswa_id', 'mahasiswa', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('matakuliah_id', 'matakuliah', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('krs');
    }

    public function down()
    {
        foreach (['krs', 'matakuliah', 'mahasiswa', 'dosen', 'users'] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
