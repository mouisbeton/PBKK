<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $invalid = static fn ($f) => isset($validation) && $validation->hasError($f) ? ' is-invalid' : ''; ?>
<div class="container py-5">
    <div class="row justify-content-center"><div class="col-md-7 col-lg-5">
        <div class="card shadow-sm"><div class="card-body p-4">
            <h1 class="h4 mb-1">Buat Akun ShopEase</h1>
            <p class="text-secondary small">Akun baru terdaftar sebagai customer.</p>
            <form action="<?= site_url('register') ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <input class="form-control<?= $invalid('name') ?>" id="name" name="name" value="<?= esc(set_value('name')) ?>">
                    <?= view('partials/field_error', ['field' => 'name', 'validation' => $validation ?? null]) ?>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control<?= $invalid('email') ?>" id="email" name="email" type="email" value="<?= esc(set_value('email')) ?>">
                    <?= view('partials/field_error', ['field' => 'email', 'validation' => $validation ?? null]) ?>
                </div>
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control<?= $invalid('password') ?>" id="password" name="password" type="password">
                        <?= view('partials/field_error', ['field' => 'password', 'validation' => $validation ?? null]) ?>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="password_confirm">Konfirmasi Password</label>
                        <input class="form-control<?= $invalid('password_confirm') ?>" id="password_confirm" name="password_confirm" type="password">
                        <?= view('partials/field_error', ['field' => 'password_confirm', 'validation' => $validation ?? null]) ?>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="phone">No. Telepon <span class="text-secondary">(opsional)</span></label>
                    <input class="form-control<?= $invalid('phone') ?>" id="phone" name="phone" value="<?= esc(set_value('phone')) ?>">
                    <?= view('partials/field_error', ['field' => 'phone', 'validation' => $validation ?? null]) ?>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="address">Alamat <span class="text-secondary">(opsional)</span></label>
                    <textarea class="form-control" id="address" name="address" rows="2"><?= esc(set_value('address')) ?></textarea>
                </div>
                <button class="btn btn-primary w-100">Daftar</button>
            </form>
            <p class="small text-center mt-3 mb-0">Sudah punya akun? <a href="<?= site_url('login') ?>">Login</a></p>
        </div></div>
    </div></div>
</div>
<?= $this->endSection() ?>
