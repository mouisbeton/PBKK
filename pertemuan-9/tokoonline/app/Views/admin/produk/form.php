<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $isEdit = $p !== null; $val = static fn ($f) => (string) old($f, $p[$f] ?? ''); ?>
<form method="post" enctype="multipart/form-data" action="<?= site_url($isEdit ? 'admin/produk/' . $p['id'] : 'admin/produk') ?>" class="card card-body" style="max-width:720px">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label" for="nama">Nama Produk</label><input class="form-control" id="nama" name="nama" value="<?= esc($val('nama')) ?>"></div>
    <div class="mb-3">
        <label class="form-label" for="kategori_id">Kategori</label>
        <select class="form-select" id="kategori_id" name="kategori_id">
            <option value="">Pilih kategori</option>
            <?php foreach ($kategori as $k): ?><option value="<?= $k['id'] ?>" <?= $val('kategori_id') === (string) $k['id'] ? 'selected' : '' ?>><?= esc($k['nama']) ?></option><?php endforeach ?>
        </select>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label" for="harga">Harga (Rp)</label><input class="form-control" id="harga" name="harga" type="number" min="1" value="<?= esc($val('harga')) ?>"></div>
        <div class="col-md-6 mb-3"><label class="form-label" for="stok">Stok</label><input class="form-control" id="stok" name="stok" type="number" min="0" value="<?= esc($val('stok')) ?>"></div>
    </div>
    <div class="mb-3"><label class="form-label" for="deskripsi">Deskripsi</label><textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?= esc($val('deskripsi')) ?></textarea></div>
    <div class="mb-3">
        <label class="form-label" for="gambar">Gambar (JPG, PNG, atau WEBP, maksimal 2 MB)</label>
        <?php if ($isEdit && $p['gambar']): ?><div class="mb-2" style="width:120px;height:120px"><?= product_image($p['gambar'], $p['nama'], 'w-100 h-100 rounded') ?></div><?php endif ?>
        <input class="form-control" id="gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp">
    </div>
    <div><button class="btn btn-primary">Simpan</button> <a class="btn btn-secondary" href="<?= site_url('admin/produk') ?>">Batal</a></div>
</form>
<?= $this->endSection() ?>
