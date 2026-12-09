<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="btn-group mb-3">
    <a class="btn btn-sm btn-outline-secondary<?= $status === '' ? ' active' : '' ?>" href="<?= site_url('admin/pesanan') ?>">Semua</a>
    <?php foreach (\App\Models\PesananModel::STATUS as $s): ?>
        <a class="btn btn-sm btn-outline-secondary<?= $status === $s ? ' active' : '' ?>" href="<?= site_url('admin/pesanan?status=' . $s) ?>"><?= ucfirst($s) ?></a>
    <?php endforeach ?>
</div>
<div class="card">
    <table class="table align-middle mb-0">
        <thead><tr><th>Kode</th><th>Customer</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php if ($pesanan === []): ?><tr><td colspan="6" class="text-secondary">Belum ada pesanan.</td></tr><?php endif ?>
        <?php foreach ($pesanan as $o): ?>
            <tr>
                <td><?= esc($o['kode']) ?></td><td><?= esc($o['customer']) ?></td><td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td><td><?= rupiah($o['total']) ?></td><td><?= status_badge($o['status']) ?></td>
                <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/pesanan/' . $o['id']) ?>">Detail</a></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
