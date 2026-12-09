<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h1 class="h3 mb-3">Dashboard Operator</h1>
    <?= $this->include('partials/admin_nav') ?>
    <?= $this->include('partials/product_stats') ?>
    <h2 class="h5">Pesanan Aktif</h2>
    <p class="text-secondary">Pesanan yang perlu disiapkan atau sedang dikirim.</p>
    <div class="card">
        <table class="table mb-0">
            <thead><tr><th>No. Pesanan</th><th>Penerima</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead>
            <tbody>
            <?php if ($orders === []): ?><tr><td colspan="5" class="text-secondary">Tidak ada pesanan aktif.</td></tr><?php endif ?>
            <?php foreach ($orders as $o): ?>
                <tr><td><?= esc($o['order_number']) ?></td><td><?= esc($o['recipient_name']) ?></td><td><?= rupiah($o['total']) ?></td>
                    <td><span class="badge text-bg-info"><?= esc(str_replace('_', ' ', $o['status'])) ?></span></td><td><?= date('d/m/Y', strtotime($o['created_at'])) ?></td></tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
