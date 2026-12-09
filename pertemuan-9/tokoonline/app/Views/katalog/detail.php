<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Katalog</a></li>
    <li class="breadcrumb-item"><a href="<?= site_url('/?kategori=' . $p['kategori_slug']) ?>"><?= esc($p['kategori_nama']) ?></a></li>
    <li class="breadcrumb-item active"><?= esc($p['nama']) ?></li>
</ol></nav>
<div class="row g-4">
    <div class="col-md-5"><div class="border rounded overflow-hidden"><?= product_image($p['gambar'], $p['nama'], 'w-100 product-photo') ?></div></div>
    <div class="col-md-7">
        <h1 class="h3"><?= esc($p['nama']) ?></h1>
        <div class="fs-4 fw-bold mb-2"><?= rupiah($p['harga']) ?></div>
        <p class="text-secondary"><?= esc($p['deskripsi']) ?></p>
        <p>Stok tersedia: <strong><?= $p['stok'] ?></strong></p>
        <?php if ($p['stok'] > 0): ?>
            <form method="post" action="<?= site_url('keranjang') ?>" class="d-flex gap-2" style="max-width:320px">
                <?= csrf_field() ?>
                <input type="hidden" name="produk_id" value="<?= $p['id'] ?>">
                <input class="form-control" type="number" name="qty" value="1" min="1" max="<?= $p['stok'] ?>" style="width:90px">
                <button class="btn btn-primary"><i class="bi bi-cart-plus"></i> Tambah ke Keranjang</button>
            </form>
        <?php else: ?>
            <div class="alert alert-secondary">Stok habis.</div>
        <?php endif ?>
    </div>
</div>
<?= $this->endSection() ?>
