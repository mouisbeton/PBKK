<?php $path = trim(uri_string(), '/'); ?>
<nav class="navbar navbar-expand bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>"><i class="bi bi-bag-heart"></i> ShopEase</a>
        <div class="navbar-nav ms-auto gap-1">
            <?php foreach (['' => 'Beranda', 'catalog' => 'Katalog', 'about' => 'Tentang', 'contact' => 'Kontak'] as $url => $label): ?>
                <?php $active = $path === $url || ($url === 'catalog' && (str_starts_with($path, 'category/') || str_starts_with($path, 'product/'))); ?>
                <a class="nav-link<?= $active ? ' active fw-semibold' : '' ?>" href="<?= site_url($url) ?>"><?= $label ?></a>
            <?php endforeach ?>
        </div>
    </div>
</nav>
