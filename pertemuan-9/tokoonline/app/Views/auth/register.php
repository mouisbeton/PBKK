<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-6 col-lg-5">
    <div class="card"><div class="card-body p-4">
        <h1 class="h4 mb-3">Daftar Akun Customer</h1>
        <form method="post" action="<?= site_url('register') ?>">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label" for="nama">Nama</label><input class="form-control" id="nama" name="nama" value="<?= esc(old('nama')) ?>"></div>
            <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="<?= esc(old('email')) ?>"></div>
            <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" name="password" type="password"></div>
            <div class="mb-3"><label class="form-label" for="password_confirm">Konfirmasi Password</label><input class="form-control" id="password_confirm" name="password_confirm" type="password"></div>
            <button class="btn btn-primary w-100">Daftar</button>
        </form>
    </div></div>
</div></div>
<?= $this->endSection() ?>
