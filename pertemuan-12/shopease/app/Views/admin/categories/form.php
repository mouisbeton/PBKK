<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4" style="max-width:720px">
    <h1 class="h3 mb-3"><?= esc($title) ?></h1>
    <?= $this->include('partials/admin_nav') ?>
    <form method="post" action="<?= site_url($category ? 'admin/categories/update/' . $category['id_category'] : 'admin/categories/store') ?>" class="card card-body">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="name">Nama Kategori</label><input class="form-control" id="name" name="name" value="<?= esc((string) old('name', $category['name'] ?? '')) ?>"><div class="form-text">Slug URL dibuat otomatis dari nama.</div></div>
        <div class="mb-3"><label class="form-label" for="description">Deskripsi</label><textarea class="form-control" id="description" name="description" rows="2"><?= esc((string) old('description', $category['description'] ?? '')) ?></textarea></div>
        <div><button class="btn btn-primary">Simpan Kategori</button> <a class="btn btn-secondary" href="<?= site_url('admin/categories') ?>">Batal</a></div>
    </form>
</div>
<?= $this->endSection() ?>
