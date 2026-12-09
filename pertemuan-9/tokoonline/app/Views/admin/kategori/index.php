<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-end mb-3"><a class="btn btn-primary" href="<?= site_url('admin/kategori/create') ?>"><i class="bi bi-plus-lg"></i> Tambah Kategori</a></div>
<div class="card" style="max-width:760px">
    <table class="table align-middle mb-0">
        <thead><tr><th>Nama</th><th>Slug</th><th>Jumlah Produk</th><th style="width:150px">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($kategori as $k): ?>
            <tr>
                <td><?= esc($k['nama']) ?></td><td><code><?= esc($k['slug']) ?></code></td><td><?= $k['jumlah_produk'] ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/kategori/' . $k['id'] . '/edit') ?>">Edit</a>
                    <form class="d-inline" method="post" action="<?= site_url('admin/kategori/' . $k['id'] . '/delete') ?>" onsubmit="return confirm('Hapus kategori <?= esc($k['nama'], 'js') ?>?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
