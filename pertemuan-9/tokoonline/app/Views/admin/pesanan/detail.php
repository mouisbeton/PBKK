<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="row g-3">
    <div class="col-lg-8"><div class="card">
        <div class="card-header bg-white d-flex justify-content-between"><span class="fw-semibold"><?= esc($pesanan['kode']) ?></span><?= status_badge($pesanan['status']) ?></div>
        <table class="table mb-0">
            <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-end">Subtotal</th></tr></thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr><td><?= esc($item['nama_produk']) ?></td><td><?= rupiah($item['harga']) ?></td><td><?= $item['qty'] ?></td><td class="text-end"><?= rupiah($item['subtotal']) ?></td></tr>
            <?php endforeach ?>
            </tbody>
            <tfoot><tr class="fw-bold"><td colspan="3">Total</td><td class="text-end"><?= rupiah($pesanan['total']) ?></td></tr></tfoot>
        </table>
    </div></div>
    <div class="col-lg-4">
        <div class="card card-body small mb-3">
            <div class="fw-semibold"><?= esc($pesanan['customer']) ?></div><div class="text-secondary"><?= esc($pesanan['email']) ?></div>
            <hr><div>Penerima: <?= esc($pesanan['nama_penerima']) ?> (<?= esc($pesanan['telepon']) ?>)</div><div class="text-secondary"><?= esc($pesanan['alamat']) ?></div>
        </div>
        <?php if (! in_array($pesanan['status'], ['selesai', 'dibatalkan'], true)): ?>
            <form method="post" action="<?= site_url('admin/pesanan/' . $pesanan['id'] . '/status') ?>" class="card card-body">
                <?= csrf_field() ?>
                <label class="form-label" for="status">Ubah Status</label>
                <select class="form-select mb-2" id="status" name="status">
                    <?php foreach (\App\Models\PesananModel::STATUS as $s): ?><option value="<?= $s ?>" <?= $pesanan['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach ?>
                </select>
                <button class="btn btn-primary">Simpan Status</button>
                <div class="form-text">Status dibatalkan akan mengembalikan stok produk.</div>
            </form>
        <?php endif ?>
    </div>
</div>
<?= $this->endSection() ?>
