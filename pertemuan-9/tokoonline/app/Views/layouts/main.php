<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Toko Online') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>.product-thumb{height:180px}.product-photo{height:340px}</style>
</head>
<body class="d-flex flex-column min-vh-100">
<?php $jumlahKeranjang = array_sum(session('cart') ?? []); ?>
<nav class="navbar navbar-expand bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>"><i class="bi bi-bag"></i> Toko Online</a>
        <div class="navbar-nav ms-auto align-items-center gap-2">
            <a class="nav-link" href="<?= site_url('keranjang') ?>"><i class="bi bi-cart3"></i> Keranjang <span class="badge text-bg-primary"><?= $jumlahKeranjang ?></span></a>
            <?php if (session('isLoggedIn')): ?>
                <?php if (session('role') === 'customer'): ?>
                    <a class="nav-link" href="<?= site_url('pesanan') ?>">Pesanan Saya</a>
                <?php else: ?>
                    <a class="nav-link" href="<?= site_url('admin') ?>">Admin</a>
                <?php endif ?>
                <span class="text-secondary small"><?= esc(session('nama')) ?></span>
                <form action="<?= site_url('logout') ?>" method="post" class="mb-0"><?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary">Logout</button></form>
            <?php else: ?>
                <a class="nav-link" href="<?= site_url('login') ?>">Login</a>
                <a class="btn btn-sm btn-primary" href="<?= site_url('register') ?>">Daftar</a>
            <?php endif ?>
        </div>
    </div>
</nav>
<main class="container py-4 flex-grow-1">
    <?= $this->include('partials/flash') ?>
    <?= $this->renderSection('content') ?>
</main>
<footer class="border-top py-3 text-center text-secondary small">Toko Online, dibangun dengan CodeIgniter <?= \CodeIgniter\CodeIgniter::CI_VERSION ?></footer>
</body>
</html>
