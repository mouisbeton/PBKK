<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Pesanan <?= esc($pesanan['kode']) ?></h1><?= status_badge($pesanan['status']) ?>
</div>
<div class="row g-4">
    <div class="col-md-8">
        <table class="table">
            <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-end">Subtotal</th></tr></thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr><td><?= esc($item['nama_produk']) ?></td><td><?= rupiah($item['harga']) ?></td><td><?= $item['qty'] ?></td><td class="text-end"><?= rupiah($item['subtotal']) ?></td></tr>
            <?php endforeach ?>
            </tbody>
            <tfoot><tr class="fw-bold"><td colspan="3">Total</td><td class="text-end"><?= rupiah($pesanan['total']) ?></td></tr></tfoot>
        </table>
    </div>
    <div class="col-md-4">
        <div class="card card-body small">
            <div class="fw-semibold">Dikirim ke</div>
            <div><?= esc($pesanan['nama_penerima']) ?> (<?= esc($pesanan['telepon']) ?>)</div>
            <div class="text-secondary"><?= esc($pesanan['alamat']) ?></div>
            <div class="mt-2 text-secondary">Dibuat <?= date('d/m/Y H:i', strtotime($pesanan['created_at'])) ?></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
