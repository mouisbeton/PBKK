<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="row">
    <?php if ($kelas === []): ?>
        <div class="col"><div class="alert alert-info">Belum ada mata kuliah yang diampu.</div></div>
    <?php endif ?>
    <?php foreach ($kelas as $mk): ?>
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?= esc($mk['kode']) ?> &middot; Semester <?= $mk['semester'] ?></div>
                    <h5 class="text-gray-800"><?= esc($mk['nama']) ?></h5>
                    <p class="mb-3 text-gray-600"><?= $mk['sks'] ?> SKS, <?= $mk['peserta'] ?> peserta</p>
                    <a class="btn btn-sm btn-primary" href="<?= site_url('dosen/kelas/' . $mk['id']) ?>"><i class="fas fa-edit"></i> Input Nilai</a>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
