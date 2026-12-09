<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<form method="post" action="<?= site_url($k ? 'admin/kategori/' . $k['id'] : 'admin/kategori') ?>" class="card card-body" style="max-width:520px">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label" for="nama">Nama Kategori</label><input class="form-control" id="nama" name="nama" value="<?= esc((string) old('nama', $k['nama'] ?? '')) ?>"><div class="form-text">Slug URL dibuat otomatis dari nama.</div></div>
    <div><button class="btn btn-primary">Simpan</button> <a class="btn btn-secondary" href="<?= site_url('admin/kategori') ?>">Batal</a></div>
</form>
<?= $this->endSection() ?>
