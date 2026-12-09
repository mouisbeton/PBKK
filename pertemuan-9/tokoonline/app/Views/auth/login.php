<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-5 col-lg-4">
    <div class="card"><div class="card-body p-4">
        <h1 class="h4 mb-3">Login</h1>
        <form method="post" action="<?= site_url('login') ?>">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="<?= esc(old('email')) ?>" autofocus></div>
            <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" name="password" type="password"></div>
            <button class="btn btn-primary w-100">Login</button>
        </form>
        <p class="small text-secondary mt-3 mb-0">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar</a></p>
    </div></div>
</div></div>
<?= $this->endSection() ?>
