<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h1 class="h3 mb-3">Dashboard Administrator</h1>
    <?= $this->include('partials/admin_nav') ?>
    <h2 class="h5 mb-3">Ringkasan Produk</h2>
    <?= $this->include('partials/product_stats') ?>
    <h2 class="h5 mb-3">Ringkasan Toko</h2>
    <div class="row g-3 mb-4">
        <?php foreach ($stats as $label => $value): ?>
            <div class="col-6 col-md-3"><div class="card card-body"><div class="small text-secondary"><?= $label ?></div><div class="fs-4 fw-bold"><?= $value ?></div></div></div>
        <?php endforeach ?>
    </div>
    <div class="row g-3">
        <div class="col-md-4"><div class="card">
            <div class="card-header bg-white fw-semibold">Pengguna per Role</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($roles as $r): ?>
                    <li class="list-group-item d-flex justify-content-between text-capitalize"><?= esc($r['role']) ?><span class="badge text-bg-primary"><?= $r['jumlah'] ?></span></li>
                <?php endforeach ?>
            </ul>
        </div></div>
        <div class="col-md-8"><div class="card">
            <div class="card-header bg-white fw-semibold">Pengguna Terbaru</div>
            <table class="table mb-0">
                <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Terdaftar</th></tr></thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                    <tr><td><?= esc($u['name']) ?></td><td><?= esc($u['email']) ?></td><td class="text-capitalize"><?= esc($u['role']) ?></td><td><?= date('d/m/Y H:i', strtotime($u['created_at'])) ?></td></tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div></div>
    </div>
</div>
<?= $this->endSection() ?>
