<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $isEdit = $dosen !== null; $val = static fn ($field) => old($field, $dosen[$field] ?? ''); ?>
<div class="card shadow mb-4" style="max-width:640px">
    <div class="card-body">
        <form method="post" action="<?= site_url($isEdit ? 'admin/dosen/' . $dosen['id'] : 'admin/dosen') ?>">
            <?= csrf_field() ?>
            <div class="form-group"><label for="nidn">NIDN</label><input class="form-control" id="nidn" name="nidn" maxlength="10" value="<?= esc($val('nidn')) ?>"></div>
            <div class="form-group"><label for="nama">Nama dan Gelar</label><input class="form-control" id="nama" name="nama" value="<?= esc($val('nama')) ?>"></div>
            <div class="form-group"><label for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="<?= esc($val('email')) ?>"></div>
            <div class="form-group">
                <label for="password"><?= $isEdit ? 'Password Baru (kosongkan jika tidak diubah)' : 'Password Awal Akun' ?></label>
                <input class="form-control" id="password" name="password" type="password" autocomplete="new-password">
                <small class="form-text text-muted">Dosen login dengan NIDN dan password ini. Minimal 8 karakter.</small>
            </div>
            <button class="btn btn-primary">Simpan</button>
            <a class="btn btn-secondary" href="<?= site_url('admin/dosen') ?>">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
