<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'ShopEase') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>.product-thumb{height:170px}.product-photo{height:360px}</style>
</head>
<body class="d-flex flex-column min-vh-100">
<?= $this->include('partials/navbar') ?>
<main class="flex-grow-1">
    <?php if (session()->getFlashdata('success') || session()->getFlashdata('error') || session()->getFlashdata('errors')): ?>
        <div class="container pt-3"><?= $this->include('partials/flash') ?></div>
    <?php endif ?>
    <?= $this->renderSection('content') ?>
</main>
<footer class="border-top py-4 mt-5">
    <div class="container d-flex flex-wrap justify-content-between small text-secondary">
        <span>&copy; <?= date('Y') ?> ShopEase Online Store</span>
        <span>
            <a class="text-secondary me-3" href="<?= site_url('about') ?>">Tentang</a>
            <a class="text-secondary me-3" href="<?= site_url('contact') ?>">Kontak</a>
            Dibangun dengan CodeIgniter <?= \CodeIgniter\CodeIgniter::CI_VERSION ?>
        </span>
    </div>
</footer>
</body>
</html>
