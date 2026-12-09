<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4" style="max-width:900px">
    <h1 class="h3 mb-3">Tambah Produk</h1>
    <?= $this->include('partials/admin_nav') ?>
    <form method="post" action="<?= site_url('admin/products/store') ?>" enctype="multipart/form-data" class="card card-body">
        <?= view('admin/products/_form', ['product' => null, 'categories' => $categories]) ?>
        <div><button class="btn btn-primary">Simpan Produk</button> <a class="btn btn-secondary" href="<?= site_url('admin/products') ?>">Batal</a></div>
    </form>
</div>
<?= $this->endSection() ?>
