<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= site_url('matakuliah') ?>">Mata Kuliah</a></li><li class="breadcrumb-item active"><?= esc($mk['kode']) ?></li></ol></nav>
<div class="card">
    <div class="card-body">
        <h2 class="card-title"><?= esc($mk['nama']) ?></h2>
        <dl class="row mb-0">
            <dt class="col-sm-3">Kode</dt><dd class="col-sm-9"><?= esc($mk['kode']) ?></dd>
            <dt class="col-sm-3">SKS</dt><dd class="col-sm-9"><?= $mk['sks'] ?></dd>
            <dt class="col-sm-3">Semester</dt><dd class="col-sm-9"><?= $mk['semester'] ?></dd>
            <dt class="col-sm-3">Dosen Pengampu</dt><dd class="col-sm-9"><?= esc($mk['dosen_nama']) ?></dd>
            <dt class="col-sm-3">Jumlah Peserta</dt><dd class="col-sm-9"><?= $mk['peserta'] ?> mahasiswa</dd>
        </dl>
    </div>
</div>
<?= $this->endSection() ?>
