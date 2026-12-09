<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'SIAKAD') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>"><i class="bi bi-mortarboard"></i> SIAKAD Kampus</a>
        <div class="navbar-nav ms-auto flex-row gap-3">
            <a class="nav-link" href="<?= site_url('/') ?>">Beranda</a>
            <a class="nav-link" href="<?= site_url('matakuliah') ?>">Mata Kuliah</a>
            <?php if (session('isLoggedIn')): ?>
                <a class="btn btn-primary btn-sm align-self-center" href="<?= site_url(home_for_role(session('role'))) ?>">Dashboard</a>
            <?php else: ?>
                <a class="btn btn-primary btn-sm align-self-center" href="<?= site_url('login') ?>">Login</a>
            <?php endif ?>
        </div>
    </div>
</nav>
<main class="container py-4 flex-grow-1">
    <?= $this->include('partials/flash') ?>
    <?= $this->renderSection('content') ?>
</main>
<footer class="border-top bg-white py-3 text-center text-muted small">SIAKAD Kampus, dibangun dengan CodeIgniter <?= \CodeIgniter\CodeIgniter::CI_VERSION ?></footer>
</body>
</html>
