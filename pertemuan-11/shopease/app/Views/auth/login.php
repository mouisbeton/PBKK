<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $invalid = static fn ($f) => isset($validation) && $validation->hasError($f) ? ' is-invalid' : ''; ?>
<div class="container py-5">
    <div class="row justify-content-center"><div class="col-md-6 col-lg-4">
        <div class="card shadow-sm"><div class="card-body p-4">
            <h1 class="h4 mb-3">Login ShopEase</h1>
            <form action="<?= site_url('login') ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control<?= $invalid('email') ?>" id="email" name="email" type="email" value="<?= esc(set_value('email')) ?>">
                    <?= view('partials/field_error', ['field' => 'email', 'validation' => $validation ?? null]) ?>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control<?= $invalid('password') ?>" id="password" name="password" type="password">
                    <?= view('partials/field_error', ['field' => 'password', 'validation' => $validation ?? null]) ?>
                </div>
                <button class="btn btn-primary w-100">Login</button>
            </form>
            <p class="small text-center mt-3 mb-0">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar</a></p>
        </div></div>
    </div></div>
</div>
<?= $this->endSection() ?>
