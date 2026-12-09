<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <form class="d-flex gap-2" method="get"><input class="form-control" name="q" placeholder="Cari produk" value="<?= esc($keyword) ?>"><button class="btn btn-outline-secondary">Cari</button></form>
    <a class="btn btn-primary" href="<?= site_url('admin/produk/create') ?>"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
</div>
<div class="card">
    <table class="table align-middle mb-0">
        <thead><tr><th style="width:80px">Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th style="width:150px">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($produk as $p): ?>
            <tr>
                <td><div style="width:56px;height:56px" class="rounded overflow-hidden"><?= product_image($p['gambar'], $p['nama'], 'w-100 h-100') ?></div></td>
                <td><?= esc($p['nama']) ?></td><td><?= esc($p['kategori_nama']) ?></td><td><?= rupiah($p['harga']) ?></td>
                <td class="<?= $p['stok'] < 5 ? 'text-danger fw-semibold' : '' ?>"><?= $p['stok'] ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/produk/' . $p['id'] . '/edit') ?>">Edit</a>
                    <form class="d-inline" method="post" action="<?= site_url('admin/produk/' . $p['id'] . '/delete') ?>" onsubmit="return confirm('Hapus <?= esc($p['nama'], 'js') ?>?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<div class="mt-3"><?= $pager->links('default', 'bootstrap') ?></div>
<?= $this->endSection() ?>
