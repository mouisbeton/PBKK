<?php

/**
 * Fungsi bantu SIAKAD: bobot nilai huruf, IPK, dan halaman awal per role.
 */

if (! function_exists('grade_points')) {
    /** Bobot nilai huruf sesuai skala 4. */
    function grade_points(): array
    {
        return ['A' => 4.0, 'AB' => 3.5, 'B' => 3.0, 'BC' => 2.5, 'C' => 2.0, 'D' => 1.0, 'E' => 0.0];
    }
}

if (! function_exists('calculate_ipk')) {
    /**
     * Menghitung IPK dari daftar KRS yang memiliki kolom sks dan nilai.
     * Mata kuliah yang belum dinilai tidak ikut dihitung.
     */
    function calculate_ipk(array $rows): array
    {
        $points = grade_points();
        $totalSks = 0;
        $totalMutu = 0.0;

        foreach ($rows as $row) {
            if ($row['nilai'] === null || ! isset($points[$row['nilai']])) {
                continue;
            }
            $totalSks += (int) $row['sks'];
            $totalMutu += $points[$row['nilai']] * (int) $row['sks'];
        }

        return [
            'sks'  => $totalSks,
            'mutu' => $totalMutu,
            'ipk'  => $totalSks > 0 ? round($totalMutu / $totalSks, 2) : 0.0,
        ];
    }
}

if (! function_exists('home_for_role')) {
    function home_for_role(?string $role): string
    {
        return match ($role) {
            'admin'     => '/admin',
            'dosen'     => '/dosen',
            'mahasiswa' => '/mahasiswa/krs',
            default     => '/',
        };
    }
}
