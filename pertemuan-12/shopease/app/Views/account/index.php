<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5" style="max-width:760px">
    <h1 class="h3 mb-3">Akun Saya</h1>
    <div class="card mb-3"><div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Nama</dt><dd class="col-sm-9"><?= esc($user['name']) ?></dd>
            <dt class="col-sm-3">Email</dt><dd class="col-sm-9"><?= esc($user['email']) ?></dd>
            <dt class="col-sm-3">Role</dt><dd class="col-sm-9 text-capitalize"><?= esc($user['role']) ?></dd>
            <dt class="col-sm-3">Telepon</dt><dd class="col-sm-9"><?= esc($user['phone'] ?? '-') ?></dd>
            <dt class="col-sm-3">Terdaftar</dt><dd class="col-sm-9"><?= date('d/m/Y H:i', strtotime($user['created_at'])) ?></dd>
        </dl>
    </div></div>
    <div class="row g-3">
        <div class="col-sm-6"><div class="card card-body"><div class="small text-secondary">Jumlah Pesanan</div><div class="fs-4 fw-bold"><?= $orders['jumlah'] ?></div></div></div>
        <div class="col-sm-6"><div class="card card-body"><div class="small text-secondary">Total Belanja</div><div class="fs-4 fw-bold"><?= rupiah($orders['belanja']) ?></div></div></div>
    </div>
</div>
<?= $this->endSection() ?>
