<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<div class="p-5 mb-4 bg-white border rounded-3">
    <h1 class="fw-bold">Sistem Informasi Akademik</h1>
    <p class="col-md-8 fs-5 text-secondary">Kelola data mahasiswa, dosen, dan mata kuliah, isi Kartu Rencana Studi, input nilai, serta lihat Kartu Hasil Studi dalam satu aplikasi.</p>
    <a href="<?= site_url('login') ?>" class="btn btn-primary">Masuk ke SIAKAD</a>
    <a href="<?= site_url('matakuliah') ?>" class="btn btn-outline-secondary">Lihat Mata Kuliah</a>
</div>
<div class="row g-3 mb-4">
    <?php foreach ([['mahasiswa', 'Mahasiswa', 'bi-people'], ['dosen', 'Dosen', 'bi-person-workspace'], ['matakuliah', 'Mata Kuliah', 'bi-journal-text']] as [$key, $label, $icon]): ?>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-secondary"><i class="bi <?= $icon ?>"></i> <?= $label ?></div>
                    <div class="fs-2 fw-bold"><?= $stats[$key] ?></div>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</div>
<div class="row g-3">
    <?php foreach ([
        ['Admin', 'Mengelola data mahasiswa beserta foto, dosen, dan mata kuliah.'],
        ['Dosen', 'Melihat kelas yang diampu dan menginput nilai mahasiswa.'],
        ['Mahasiswa', 'Mengisi KRS dengan batas 24 SKS dan melihat KHS serta IPK.'],
    ] as [$role, $desc]): ?>
        <div class="col-md-4">
            <div class="card h-100"><div class="card-body"><h5 class="card-title"><?= $role ?></h5><p class="card-text text-secondary mb-0"><?= $desc ?></p></div></div>
        </div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
