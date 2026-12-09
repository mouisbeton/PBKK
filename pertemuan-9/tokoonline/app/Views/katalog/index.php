<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <aside class="col-lg-3">
        <form method="get" action="<?= site_url('/') ?>" class="mb-3">
            <?php if ($aktif !== ''): ?><input type="hidden" name="kategori" value="<?= esc($aktif) ?>"><?php endif ?>
            <div class="input-group">
                <input class="form-control" name="q" placeholder="Cari produk" value="<?= esc($keyword) ?>">
                <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
            </div>
        </form>
        <div class="list-group">
            <a class="list-group-item list-group-item-action<?= $aktif === '' ? ' active' : '' ?>" href="<?= site_url('/') ?>">Semua Kategori</a>
            <?php foreach ($kategori as $k): ?>
                <a class="list-group-item list-group-item-action<?= $aktif === $k['slug'] ? ' active' : '' ?>" href="<?= site_url('/?kategori=' . $k['slug']) ?>"><?= esc($k['nama']) ?></a>
            <?php endforeach ?>
        </div>
    </aside>
    <section class="col-lg-9">
        <?php if ($keyword !== ''): ?>
            <p class="text-secondary">Hasil pencarian untuk "<?= esc($keyword) ?>": <?= $pager->getTotal() ?> produk.</p>
        <?php endif ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3">
            <?php if ($produk === []): ?>
                <div class="col-12"><div class="alert alert-light border">Produk tidak ditemukan.</div></div>
            <?php endif ?>
            <?php foreach ($produk as $p): ?>
                <div class="col">
                    <div class="card h-100">
                        <a href="<?= site_url('produk/' . $p['slug']) ?>"><?= product_image($p['gambar'], $p['nama'], 'card-img-top product-thumb') ?></a>
                        <div class="card-body d-flex flex-column">
                            <div class="small text-secondary"><?= esc($p['kategori_nama']) ?></div>
                            <a class="text-reset text-decoration-none fw-semibold" href="<?= site_url('produk/' . $p['slug']) ?>"><?= esc($p['nama']) ?></a>
                            <div class="mt-auto pt-2 fw-bold"><?= rupiah($p['harga']) ?></div>
                            <div class="small <?= $p['stok'] < 5 ? 'text-danger' : 'text-secondary' ?>">Stok <?= $p['stok'] ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
        <div class="mt-3"><?= $pager->links('default', 'bootstrap') ?></div>
    </section>
</div>
<?= $this->endSection() ?>
