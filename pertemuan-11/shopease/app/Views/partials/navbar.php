<?php $path = trim(uri_string(), '/'); ?>
<nav class="navbar navbar-expand bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>"><i class="bi bi-bag-heart"></i> ShopEase</a>
        <div class="navbar-nav ms-auto align-items-center gap-1">
            <?php foreach (['' => 'Beranda', 'catalog' => 'Katalog', 'about' => 'Tentang', 'contact' => 'Kontak'] as $url => $label): ?>
                <?php $active = $path === $url || ($url === 'catalog' && (str_starts_with($path, 'category/') || str_starts_with($path, 'product/'))); ?>
                <a class="nav-link<?= $active ? ' active fw-semibold' : '' ?>" href="<?= site_url($url) ?>"><?= $label ?></a>
            <?php endforeach ?>
            <span class="vr mx-2"></span>
            <?php if (session('isLoggedIn')): ?>
                <?php $home = ['admin' => 'admin', 'operator' => 'operator'][session('role')] ?? 'account'; ?>
                <a class="nav-link" href="<?= site_url($home) ?>"><i class="bi bi-person-circle"></i> <?= esc(session('name')) ?>
                    <span class="badge text-bg-secondary text-capitalize"><?= esc(session('role')) ?></span></a>
                <form action="<?= site_url('logout') ?>" method="post" class="ms-1 mb-0"><?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary">Logout</button></form>
            <?php else: ?>
                <a class="nav-link<?= $path === 'login' ? ' active fw-semibold' : '' ?>" href="<?= site_url('login') ?>">Login</a>
                <a class="btn btn-sm btn-primary ms-1" href="<?= site_url('register') ?>">Daftar</a>
            <?php endif ?>
        </div>
    </div>
</nav>
