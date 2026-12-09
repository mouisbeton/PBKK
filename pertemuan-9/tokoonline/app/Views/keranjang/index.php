<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-3">Keranjang Belanja</h1>
<?php if ($items === []): ?>
    <div class="alert alert-light border">Keranjang masih kosong. <a href="<?= site_url('/') ?>">Lihat katalog</a></div>
<?php else: ?>
<form method="post" action="<?= site_url('keranjang/ubah') ?>">
    <?= csrf_field() ?>
    <table class="table align-middle">
        <thead><tr><th>Produk</th><th>Harga</th><th style="width:120px">Jumlah</th><th class="text-end">Subtotal</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= esc($item['nama']) ?><div class="small text-secondary">Stok <?= $item['stok'] ?></div></td>
                <td><?= rupiah($item['harga']) ?></td>
                <td><input class="form-control form-control-sm" type="number" min="0" name="qty[<?= $item['id'] ?>]" value="<?= $item['qty'] ?>"></td>
                <td class="text-end"><?= rupiah($item['subtotal']) ?></td>
                <td class="text-end"><button class="btn btn-sm btn-outline-danger" formaction="<?= site_url('keranjang/' . $item['id'] . '/hapus') ?>">Hapus</button></td>
            </tr>
        <?php endforeach ?>
        </tbody>
        <tfoot><tr class="fw-bold"><td colspan="3">Total</td><td class="text-end"><?= rupiah($total) ?></td><td></td></tr></tfoot>
    </table>
    <div class="d-flex justify-content-between">
        <button class="btn btn-outline-secondary">Perbarui Jumlah</button>
        <a class="btn btn-primary" href="<?= site_url('checkout') ?>">Lanjut ke Checkout</a>
    </div>
</form>
<?php endif ?>
<?= $this->endSection() ?>
