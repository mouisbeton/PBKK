<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'SIAKAD') ?> | SIAKAD</title>
    <!-- Template SB Admin 2 (Start Bootstrap) -->
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">
<div id="wrapper">
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url(home_for_role(session('role'))) ?>">
            <div class="sidebar-brand-icon"><i class="fas fa-graduation-cap"></i></div>
            <div class="sidebar-brand-text mx-3">SIAKAD</div>
        </a>
        <hr class="sidebar-divider my-0">
        <?php
        $menu = match (session('role')) {
            'admin' => [
                ['admin', 'fa-tachometer-alt', 'Dashboard'],
                ['admin/mahasiswa', 'fa-user-graduate', 'Mahasiswa'],
                ['admin/dosen', 'fa-chalkboard-teacher', 'Dosen'],
                ['admin/matakuliah', 'fa-book', 'Mata Kuliah'],
            ],
            'dosen'     => [['dosen', 'fa-chalkboard', 'Kelas Saya']],
            'mahasiswa' => [['mahasiswa/krs', 'fa-clipboard-list', 'KRS'], ['mahasiswa/khs', 'fa-file-alt', 'KHS']],
            default     => [],
        };
        $current = trim(uri_string(), '/');
        ?>
        <?php foreach ($menu as [$path, $icon, $label]): ?>
            <?php $active = $current === $path || ($path !== 'admin' && str_starts_with($current, $path . '/')); ?>
            <li class="nav-item<?= $active ? ' active' : '' ?>">
                <a class="nav-link" href="<?= site_url($path) ?>"><i class="fas fa-fw <?= $icon ?>"></i> <span><?= $label ?></span></a>
            </li>
        <?php endforeach ?>
        <hr class="sidebar-divider d-none d-md-block">
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/') ?>"><i class="fas fa-fw fa-globe"></i> <span>Halaman Publik</span></a>
        </li>
    </ul>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <span class="text-gray-800 font-weight-bold"><?= esc($title ?? '') ?></span>
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item mr-3 text-gray-600 small">
                        <?= esc(session('nama')) ?> <span class="badge badge-secondary text-uppercase"><?= esc(session('role')) ?></span>
                    </li>
                    <li class="nav-item">
                        <form action="<?= site_url('logout') ?>" method="post" class="mb-0">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-sign-out-alt"></i> Logout</button>
                        </form>
                    </li>
                </ul>
            </nav>
            <div class="container-fluid">
                <?= $this->include('partials/flash') ?>
                <?= $this->renderSection('content') ?>
            </div>
        </div>
        <footer class="sticky-footer bg-white">
            <div class="container my-auto text-center small">SIAKAD Kampus &middot; Template SB Admin 2</div>
        </footer>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
</body>
</html>
