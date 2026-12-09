<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Data contoh SIAKAD. Seluruh nama adalah data fiktif.
 * Akun awal: admin/admin12345, dosen memakai NIDN dengan password dosen12345,
 * mahasiswa memakai NIM dengan password mhs12345.
 */
class SiakadSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $users = $this->db->table('users');

        $users->insert([
            'username' => 'admin', 'password' => password_hash('admin12345', PASSWORD_DEFAULT),
            'role' => 'admin', 'nama' => 'Admin Akademik', 'created_at' => $now, 'updated_at' => $now,
        ]);

        $dosen = [
            ['0012078801', 'Hendra Wijaya, M.Kom.', 'hendra.wijaya@kampus.ac.id'],
            ['0021038502', 'Rina Kusumawati, M.T.', 'rina.kusumawati@kampus.ac.id'],
            ['0005119003', 'Agus Salim, Ph.D.', 'agus.salim@kampus.ac.id'],
        ];
        $dosenIds = [];
        foreach ($dosen as [$nidn, $nama, $email]) {
            $users->insert([
                'username' => $nidn, 'password' => password_hash('dosen12345', PASSWORD_DEFAULT),
                'role' => 'dosen', 'nama' => $nama, 'created_at' => $now, 'updated_at' => $now,
            ]);
            $this->db->table('dosen')->insert([
                'user_id' => $this->db->insertID(), 'nidn' => $nidn, 'nama' => $nama,
                'email' => $email, 'created_at' => $now, 'updated_at' => $now,
            ]);
            $dosenIds[] = $this->db->insertID();
        }

        $matakuliah = [
            ['IF1201', 'Struktur Data', 4, 2, 0],
            ['IF2301', 'Basis Data', 3, 3, 1],
            ['IF2302', 'Pemrograman Web', 3, 3, 0],
            ['IF3401', 'Jaringan Komputer', 3, 4, 2],
            ['IF3402', 'Interaksi Manusia dan Komputer', 3, 4, 1],
            ['IF3501', 'Pemrograman Berbasis Kerangka Kerja', 4, 5, 2],
        ];
        $mkIds = [];
        foreach ($matakuliah as [$kode, $nama, $sks, $semester, $dosenIndex]) {
            $this->db->table('matakuliah')->insert([
                'kode' => $kode, 'nama' => $nama, 'sks' => $sks, 'semester' => $semester,
                'dosen_id' => $dosenIds[$dosenIndex], 'created_at' => $now, 'updated_at' => $now,
            ]);
            $mkIds[$kode] = $this->db->insertID();
        }

        $mahasiswa = [
            ['5025231011', 'Bima Pratama', 'Teknik Informatika', 2023, 'bima.pratama@mail.com'],
            ['5025231024', 'Citra Ayuningtyas', 'Teknik Informatika', 2023, 'citra.ayu@mail.com'],
            ['5026231037', 'Dimas Saputra', 'Sistem Informasi', 2023, 'dimas.saputra@mail.com'],
            ['5027241008', 'Eka Larasati', 'Teknologi Informasi', 2024, 'eka.larasati@mail.com'],
        ];
        $mhsIds = [];
        foreach ($mahasiswa as [$nim, $nama, $prodi, $angkatan, $email]) {
            $users->insert([
                'username' => $nim, 'password' => password_hash('mhs12345', PASSWORD_DEFAULT),
                'role' => 'mahasiswa', 'nama' => $nama, 'created_at' => $now, 'updated_at' => $now,
            ]);
            $this->db->table('mahasiswa')->insert([
                'user_id' => $this->db->insertID(), 'nim' => $nim, 'nama' => $nama, 'prodi' => $prodi,
                'angkatan' => $angkatan, 'email' => $email, 'created_at' => $now, 'updated_at' => $now,
            ]);
            $mhsIds[$nim] = $this->db->insertID();
        }

        // KRS awal. Nilai null berarti belum dinilai dosen.
        $krs = [
            ['5025231011', 'IF1201', 'A'], ['5025231011', 'IF2301', 'AB'], ['5025231011', 'IF2302', 'B'],
            ['5025231024', 'IF1201', 'AB'], ['5025231024', 'IF2302', 'A'], ['5025231024', 'IF3501', null],
            ['5026231037', 'IF2301', 'B'], ['5026231037', 'IF3402', null],
        ];
        foreach ($krs as [$nim, $kode, $nilai]) {
            $this->db->table('krs')->insert([
                'mahasiswa_id' => $mhsIds[$nim], 'matakuliah_id' => $mkIds[$kode], 'nilai' => $nilai,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }
}
