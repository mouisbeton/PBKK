<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Product Management</h1>
        <a class="btn btn-primary" href="<?= site_url('admin/products/create') ?>"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
    </div>
    <?= $this->include('partials/admin_nav') ?>
    <form class="row g-2 mb-3" method="get" action="<?= site_url('admin/products') ?>">
        <div class="col-md-5"><input class="form-control" name="q" placeholder="Cari nama produk" value="<?= esc($filters['q']) ?>"></div>
        <div class="col-md-3">
            <select class="form-select" name="category">
                <option value="">Semua kategori</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id_category'] ?>" <?= $filters['category'] === (int) $c['id_category'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-2">
            <select class="form-select" name="stock">
                <?php foreach (['' => 'Semua stok', 'low' => 'Stok rendah', 'out' => 'Stok habis'] as $v => $l): ?>
                    <option value="<?= $v ?>" <?= $filters['stock'] === $v ? 'selected' : '' ?>><?= $l ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-outline-secondary">Terapkan</button></div>
    </form>
    <div class="card">
        <table class="table align-middle mb-0">
            <thead><tr><th style="width:72px">Gambar</th><th>Produk</th><th>Kategori</th><th>Harga</th><th>Status</th><th style="width:190px">Stok</th><th style="width:130px">Aksi</th></tr></thead>
            <tbody>
            <?php if ($products === []): ?><tr><td colspan="7" class="text-secondary text-center py-4">Produk tidak ditemukan.</td></tr><?php endif ?>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><div class="rounded overflow-hidden" style="width:56px;height:56px"><?= product_visual($p + ['category_slug' => null], 'h-100') ?></div></td>
                    <td><div class="fw-semibold"><?= esc($p['name']) ?></div><div class="small text-secondary"><?= $p['image_count'] ?> gambar</div></td>
                    <td><?= esc($p['category_name']) ?></td>
                    <td><?= rupiah($p['price']) ?></td>
                    <td><span class="badge <?= $p['status'] === 'tersedia' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= $p['status'] === 'tersedia' ? 'Tersedia' : 'Tidak tersedia' ?></span></td>
                    <td>
                        <form class="d-flex gap-1" method="post" action="<?= site_url('admin/products/stock/' . $p['id_product']) ?>">
                            <?= csrf_field() ?>
                            <input class="form-control form-control-sm<?= (int) $p['stock'] === 0 ? ' border-danger' : ((int) $p['stock'] < 5 ? ' border-warning' : '') ?>" type="number" min="0" name="stock" value="<?= $p['stock'] ?>" style="width:80px" aria-label="Stok <?= esc($p['name']) ?>">
                            <button class="btn btn-sm btn-outline-secondary">Simpan</button>
                        </form>
                    </td>
                    <td>
                        <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/products/edit/' . $p['id_product']) ?>">Edit</a>
                        <form class="d-inline" method="post" action="<?= site_url('admin/products/delete/' . $p['id_product']) ?>" onsubmit="return confirm('Hapus <?= esc($p['name'], 'js') ?> beserta gambarnya?')">
                            <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-3">
        <span class="small text-secondary"><?= $pager->getTotal() ?> produk</span>
        <?= $pager->links('default', 'bootstrap') ?>
    </div>
</div>
<?= $this->endSection() ?>
