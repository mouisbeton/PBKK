<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <h5 class="text-gray-800 mb-1"><?= esc($mahasiswa['nama']) ?></h5>
                <div class="text-gray-600">NIM <?= esc($mahasiswa['nim']) ?> &middot; <?= esc($mahasiswa['prodi']) ?> &middot; Angkatan <?= esc($mahasiswa['angkatan']) ?></div>
            </div>
            <div class="col-md-4 text-md-right">
                <div class="text-xs font-weight-bold text-primary text-uppercase">IPK</div>
                <div class="h3 font-weight-bold text-gray-800 mb-0"><?= number_format($ipk['ipk'], 2) ?></div>
                <div class="small text-gray-600"><?= $ipk['sks'] ?> SKS dinilai</div>
            </div>
        </div>
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-body p-0">
        <table class="table table-bordered mb-0">
            <thead class="thead-light"><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai</th><th>Bobot</th><th>Mutu (SKS x Bobot)</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <?php $bobot = $row['nilai'] !== null ? $points[$row['nilai']] : null; ?>
                <tr>
                    <td><?= esc($row['kode']) ?></td><td><?= esc($row['nama']) ?></td><td><?= $row['sks'] ?></td>
                    <td><?= $row['nilai'] ?? '<span class="text-muted">Belum dinilai</span>' ?></td>
                    <td><?= $bobot !== null ? number_format($bobot, 1) : '-' ?></td>
                    <td><?= $bobot !== null ? number_format($bobot * $row['sks'], 1) : '-' ?></td>
                </tr>
            <?php endforeach ?>
            </tbody>
            <tfoot><tr class="font-weight-bold"><td colspan="2">Total yang dinilai</td><td><?= $ipk['sks'] ?></td><td colspan="2"></td><td><?= number_format($ipk['mutu'], 1) ?></td></tr></tfoot>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
