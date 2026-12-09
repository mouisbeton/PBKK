<div class="row g-3 mb-4">
    <?php foreach ([['Total Produk', $productStats['total'], 'text-body'], ['Kategori', $productStats['kategori'], 'text-body'],
                    ['Tersedia', $productStats['tersedia'], 'text-success'], ['Tidak Tersedia', $productStats['tidak_tersedia'], 'text-secondary'],
                    ['Stok Rendah (1-4)', $productStats['stok_rendah'], 'text-warning'], ['Stok Habis', $productStats['stok_habis'], 'text-danger']] as [$label, $value, $color]): ?>
        <div class="col-6 col-md-4 col-xl-2"><div class="card card-body"><div class="small text-secondary"><?= $label ?></div><div class="fs-4 fw-bold <?= $color ?>"><?= $value ?></div></div></div>
    <?php endforeach ?>
</div>
<?php if ($lowStock !== []): ?>
    <div class="card mb-4">
        <div class="card-header bg-white d-flex justify-content-between"><span class="fw-semibold">Perlu Restock</span><a href="<?= site_url('admin/products?stock=low') ?>">Lihat semua</a></div>
        <ul class="list-group list-group-flush">
            <?php foreach ($lowStock as $p): ?>
                <li class="list-group-item d-flex justify-content-between"><?= esc($p['name']) ?>
                    <span class="badge <?= (int) $p['stock'] === 0 ? 'text-bg-danger' : 'text-bg-warning' ?>"><?= (int) $p['stock'] === 0 ? 'Habis' : 'Sisa ' . $p['stock'] ?></span></li>
            <?php endforeach ?>
        </ul>
    </div>
<?php endif ?>
