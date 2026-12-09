<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-3">Pesanan Saya</h1>
<table class="table align-middle">
    <thead><tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php if ($pesanan === []): ?><tr><td colspan="5" class="text-secondary">Belum ada pesanan.</td></tr><?php endif ?>
    <?php foreach ($pesanan as $o): ?>
        <tr>
            <td><?= esc($o['kode']) ?></td><td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td><td><?= rupiah($o['total']) ?></td><td><?= status_badge($o['status']) ?></td>
            <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= site_url('pesanan/' . $o['kode']) ?>">Detail</a></td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
<?= $this->endSection() ?>
