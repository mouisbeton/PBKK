<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row g-4">
        <aside class="col-lg-3">
            <div class="list-group mb-3">
                <a class="list-group-item list-group-item-action<?= $active === '' ? ' active' : '' ?>" href="<?= site_url('catalog') ?>">Semua Kategori</a>
                <?php foreach ($categories as $c): ?>
                    <a class="list-group-item list-group-item-action d-flex justify-content-between<?= $active === $c['slug'] ? ' active' : '' ?>" href="<?= site_url('category/' . $c['slug']) ?>">
                        <?= esc($c['name']) ?><span><?= $c['product_count'] ?></span>
                    </a>
                <?php endforeach ?>
            </div>
        </aside>
        <section class="col-lg-9">
            <form class="row g-2 mb-3" method="get">
                <div class="col-md-7"><input class="form-control" name="q" placeholder="Cari produk" value="<?= esc($keyword) ?>"></div>
                <div class="col-md-3">
                    <select class="form-select" name="sort">
                        <?php foreach (['' => 'Nama A-Z', 'price_asc' => 'Harga termurah', 'price_desc' => 'Harga termahal'] as $value => $label): ?>
                            <option value="<?= $value ?>" <?= $sort === $value ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-2 d-grid"><button class="btn btn-outline-secondary">Terapkan</button></div>
            </form>
            <p class="small text-secondary"><?= $pager->getTotal() ?> produk ditemukan</p>
            <div class="row row-cols-2 row-cols-md-4 g-3">
                <?php if ($products === []): ?><div class="col-12 text-secondary">Produk tidak ditemukan.</div><?php endif ?>
                <?php foreach ($products as $p): ?><div class="col"><?= view('partials/product_card', ['p' => $p]) ?></div><?php endforeach ?>
            </div>
            <div class="mt-3"><?= $pager->links('default', 'bootstrap') ?></div>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
