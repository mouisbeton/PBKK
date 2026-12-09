<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="bg-body-tertiary border-bottom">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge text-bg-warning mb-2">Promo Akhir Tahun</span>
                <h1 class="display-5 fw-bold">Belanja kebutuhan harian jadi lebih mudah</h1>
                <p class="lead text-secondary">Temukan produk fashion, elektronik, olahraga, dan rumah tangga. Gratis ongkir untuk pembelian di atas Rp300.000.</p>
                <a class="btn btn-primary btn-lg" href="<?= site_url('catalog') ?>">Lihat Katalog</a>
                <a class="btn btn-outline-secondary btn-lg" href="<?= site_url('about') ?>">Tentang Kami</a>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                <i class="bi bi-bag-heart text-primary" style="font-size:11rem"></i>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <h2 class="h4 mb-3">Kategori Produk</h2>
    <div class="row g-3">
        <?php foreach ($categories as $c): ?>
            <div class="col-6 col-md-3">
                <a class="card h-100 text-decoration-none" href="<?= site_url('category/' . $c['slug']) ?>">
                    <div class="card-body text-center">
                        <i class="bi <?= category_icon($c['slug']) ?> fs-1 text-primary"></i>
                        <div class="fw-semibold mt-2 text-body"><?= esc($c['name']) ?></div>
                        <div class="small text-secondary"><?= $c['product_count'] ?> produk</div>
                    </div>
                </a>
            </div>
        <?php endforeach ?>
    </div>
</section>

<section class="container pb-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 class="h4 mb-0">Produk Terbaru</h2><a href="<?= site_url('catalog') ?>">Lihat semua</a>
    </div>
    <div class="row row-cols-2 row-cols-md-4 g-3">
        <?php foreach ($latest as $p): ?><div class="col"><?= view('partials/product_card', ['p' => $p]) ?></div><?php endforeach ?>
    </div>
</section>

<section class="container pb-4">
    <h2 class="h4 mb-3">Produk Terlaris</h2>
    <div class="row row-cols-2 row-cols-md-4 g-3">
        <?php foreach ($bestSellers as $p): ?><div class="col"><?= view('partials/product_card', ['p' => $p]) ?></div><?php endforeach ?>
    </div>
</section>
<?= $this->endSection() ?>
