<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-3">Checkout</h1>
<div class="row g-4">
    <div class="col-md-7">
        <form method="post" action="<?= site_url('checkout') ?>" class="card card-body">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label" for="nama_penerima">Nama Penerima</label><input class="form-control" id="nama_penerima" name="nama_penerima" value="<?= esc(old('nama_penerima', session('nama'))) ?>"></div>
            <div class="mb-3"><label class="form-label" for="telepon">Telepon</label><input class="form-control" id="telepon" name="telepon" value="<?= esc(old('telepon')) ?>"></div>
            <div class="mb-3"><label class="form-label" for="alamat">Alamat Pengiriman</label><textarea class="form-control" id="alamat" name="alamat" rows="3"><?= esc(old('alamat')) ?></textarea></div>
            <button class="btn btn-primary">Buat Pesanan</button>
        </form>
    </div>
    <div class="col-md-5">
        <div class="card"><div class="card-body">
            <h2 class="h6">Ringkasan</h2>
            <?php foreach ($items as $item): ?>
                <div class="d-flex justify-content-between small"><span><?= esc($item['nama']) ?> x <?= $item['qty'] ?></span><span><?= rupiah($item['subtotal']) ?></span></div>
            <?php endforeach ?>
            <hr><div class="d-flex justify-content-between fw-bold"><span>Total</span><span><?= rupiah($total) ?></span></div>
        </div></div>
    </div>
</div>
<?= $this->endSection() ?>
