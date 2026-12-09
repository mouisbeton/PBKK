<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="card">
            <div class="card-body p-4">
                <h3 class="mb-1">Login SIAKAD</h3>
                <p class="text-secondary small">Admin memakai username, dosen memakai NIDN, dan mahasiswa memakai NIM.</p>
                <form action="<?= site_url('login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="username">Username / NIM / NIDN</label>
                        <input class="form-control" id="username" name="username" value="<?= esc(old('username')) ?>" autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control" id="password" type="password" name="password">
                    </div>
                    <button class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
