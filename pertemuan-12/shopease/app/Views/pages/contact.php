<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <h1 class="h2">Hubungi Kami</h1>
            <p class="text-secondary">Ada pertanyaan tentang produk atau pesanan? Kirim pesan melalui formulir ini.</p>
            <ul class="list-unstyled text-secondary">
                <li class="mb-2"><i class="bi bi-envelope"></i> halo@shopease.test</li>
                <li class="mb-2"><i class="bi bi-telephone"></i> 031 555 0123</li>
                <li><i class="bi bi-geo-alt"></i> Jl. Raya Kampus No. 1, Surabaya</li>
            </ul>
        </div>
        <div class="col-lg-8">
            <form method="post" action="<?= site_url('contact') ?>" class="card card-body">
                <?= csrf_field() ?>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label" for="name">Nama</label><input class="form-control" id="name" name="name" value="<?= esc(old('name')) ?>"></div>
                    <div class="col-md-6 mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="<?= esc(old('email')) ?>"></div>
                </div>
                <div class="mb-3"><label class="form-label" for="subject">Subjek</label><input class="form-control" id="subject" name="subject" value="<?= esc(old('subject')) ?>"></div>
                <div class="mb-3"><label class="form-label" for="message">Pesan</label><textarea class="form-control" id="message" name="message" rows="4"><?= esc(old('message')) ?></textarea></div>
                <div><button class="btn btn-primary">Kirim Pesan</button></div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
