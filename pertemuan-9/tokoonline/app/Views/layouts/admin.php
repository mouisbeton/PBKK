<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Admin') ?> | Toko Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex min-vh-100">
    <nav class="bg-white border-end p-3" style="width:220px">
        <div class="fw-bold mb-3"><i class="bi bi-bag"></i> Admin Toko</div>
        <?php $current = trim(uri_string(), '/'); ?>
        <div class="nav nav-pills flex-column gap-1">
            <?php foreach ([['admin', 'bi-speedometer2', 'Dashboard'], ['admin/produk', 'bi-box-seam', 'Produk'], ['admin/kategori', 'bi-tags', 'Kategori'], ['admin/pesanan', 'bi-receipt', 'Pesanan']] as [$path, $icon, $label]): ?>
                <?php $active = $current === $path || ($path !== 'admin' && str_starts_with($current, $path)); ?>
                <a class="nav-link<?= $active ? ' active' : ' text-body' ?>" href="<?= site_url($path) ?>"><i class="bi <?= $icon ?>"></i> <?= $label ?></a>
            <?php endforeach ?>
            <hr>
            <a class="nav-link text-body" href="<?= site_url('/') ?>"><i class="bi bi-shop"></i> Lihat Toko</a>
        </div>
    </nav>
    <div class="flex-grow-1">
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
            <h1 class="h5 mb-0"><?= esc($title ?? '') ?></h1>
            <form action="<?= site_url('logout') ?>" method="post" class="mb-0 d-flex align-items-center gap-2">
                <span class="small text-secondary"><?= esc(session('nama')) ?></span>
                <?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary">Logout</button>
            </form>
        </header>
        <main class="p-4">
            <?= $this->include('partials/flash') ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>
</body>
</html>
