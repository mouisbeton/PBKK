<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="row">
    <?php foreach ([['mahasiswa', 'Mahasiswa', 'primary', 'fa-user-graduate'], ['dosen', 'Dosen', 'success', 'fa-chalkboard-teacher'], ['matakuliah', 'Mata Kuliah', 'info', 'fa-book'], ['krs', 'Pengambilan KRS', 'warning', 'fa-clipboard-list']] as [$key, $label, $color, $icon]): ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-<?= $color ?> shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-<?= $color ?> text-uppercase mb-1"><?= $label ?></div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $stats[$key] ?></div>
                        </div>
                        <div class="col-auto"><i class="fas <?= $icon ?> fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</div>
<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Mahasiswa per Program Studi</h6></div>
            <ul class="list-group list-group-flush">
                <?php foreach ($perProdi as $row): ?>
                    <li class="list-group-item d-flex justify-content-between"><?= esc($row['prodi']) ?><span class="badge badge-primary badge-pill"><?= $row['jumlah'] ?></span></li>
                <?php endforeach ?>
            </ul>
        </div>
    </div>
    <div class="col-lg-8 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Peserta Mata Kuliah</h6></div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>Dosen</th><th class="text-right">Peserta</th></tr></thead>
                    <tbody>
                    <?php foreach ($matakuliah as $mk): ?>
                        <tr><td><?= esc($mk['kode']) ?></td><td><?= esc($mk['nama']) ?></td><td><?= esc($mk['dosen_nama']) ?></td><td class="text-right"><?= $mk['peserta'] ?></td></tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
