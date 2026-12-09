<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4" style="max-width:900px">
    <h1 class="h3 mb-3">Edit Produk</h1>
    <?= $this->include('partials/admin_nav') ?>
    <div class="card mb-3">
        <div class="card-header bg-white fw-semibold">Galeri Gambar (<?= count($images) ?>/5)</div>
        <div class="card-body">
            <?php if ($images === []): ?><p class="text-secondary mb-0">Produk belum memiliki gambar.</p><?php endif ?>
            <div class="d-flex flex-wrap gap-3">
                <?php foreach ($images as $img): ?>
                    <div class="text-center" style="width:150px">
                        <img src="<?= base_url('uploads/products/' . $img['image']) ?>" alt="Gambar <?= esc($product['name']) ?>" class="rounded border w-100 object-fit-cover<?= $img['is_primary'] ? ' border-primary border-3' : '' ?>" style="height:150px">
                        <?php if ($img['is_primary']): ?>
                            <div class="small fw-semibold text-primary mt-1">Gambar utama</div>
                        <?php else: ?>
                            <form method="post" action="<?= site_url('admin/products/images/primary/' . $img['id_image']) ?>" class="mt-1"><?= csrf_field() ?><button class="btn btn-sm btn-outline-primary w-100">Jadikan utama</button></form>
                        <?php endif ?>
                        <form method="post" action="<?= site_url('admin/products/images/delete/' . $img['id_image']) ?>" class="mt-1" onsubmit="return confirm('Hapus gambar ini?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger w-100">Hapus</button></form>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </div>
    <form method="post" action="<?= site_url('admin/products/update/' . $product['id_product']) ?>" enctype="multipart/form-data" class="card card-body">
        <?= view('admin/products/_form', ['product' => $product, 'categories' => $categories]) ?>
        <div><button class="btn btn-primary">Update Produk</button> <a class="btn btn-secondary" href="<?= site_url('admin/products') ?>">Kembali</a></div>
    </form>
</div>
<?= $this->endSection() ?>
