<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= site_url('catalog') ?>">Katalog</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('category/' . $p['category_slug']) ?>"><?= esc($p['category_name']) ?></a></li>
        <li class="breadcrumb-item active"><?= esc($p['name']) ?></li>
    </ol></nav>
    <div class="row g-4">
        <div class="col-md-5"><div class="border rounded overflow-hidden"><?= product_visual($p, 'product-photo') ?></div></div>
        <div class="col-md-7">
            <h1 class="h3"><?= esc($p['name']) ?></h1>
            <div class="fs-3 fw-bold mb-2"><?= rupiah($p['price']) ?></div>
            <p class="text-secondary"><?= esc($p['description']) ?></p>
            <?php if ($p['status'] === 'tersedia' && $p['stock'] > 0): ?>
                <p><span class="badge text-bg-success">Tersedia</span> Stok <?= $p['stock'] ?></p>
            <?php else: ?>
                <p><span class="badge text-bg-secondary">Tidak tersedia</span></p>
            <?php endif ?>
            <button class="btn btn-primary" disabled><i class="bi bi-cart-plus"></i> Tambah ke Keranjang</button>
            <div class="form-text">Keranjang belanja dibuat pada tahap pengembangan berikutnya.</div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
