<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Kategori Produk</h1>
        <a class="btn btn-primary" href="<?= site_url('admin/categories/create') ?>"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
    </div>
    <?= $this->include('partials/admin_nav') ?>
    <div class="card">
        <table class="table align-middle mb-0">
            <thead><tr><th>Nama</th><th>Slug</th><th>Deskripsi</th><th>Jumlah Produk</th><th style="width:140px">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($categories as $c): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($c['name']) ?></td><td><code><?= esc($c['slug']) ?></code></td><td class="text-secondary"><?= esc($c['description']) ?></td><td><?= $c['product_count'] ?></td>
                    <td>
                        <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/categories/edit/' . $c['id_category']) ?>">Edit</a>
                        <form class="d-inline" method="post" action="<?= site_url('admin/categories/delete/' . $c['id_category']) ?>" onsubmit="return confirm('Hapus kategori <?= esc($c['name'], 'js') ?>?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
