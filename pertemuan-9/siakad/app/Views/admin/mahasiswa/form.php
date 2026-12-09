<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $isEdit = $mhs !== null; $val = static fn ($field) => old($field, $mhs[$field] ?? ''); ?>
<div class="card shadow mb-4" style="max-width:760px">
    <div class="card-body">
        <form method="post" enctype="multipart/form-data" action="<?= site_url($isEdit ? 'admin/mahasiswa/' . $mhs['id'] : 'admin/mahasiswa') ?>">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-4"><label for="nim">NIM</label><input class="form-control" id="nim" name="nim" maxlength="10" value="<?= esc($val('nim')) ?>"></div>
                <div class="form-group col-md-8"><label for="nama">Nama Lengkap</label><input class="form-control" id="nama" name="nama" value="<?= esc($val('nama')) ?>"></div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="prodi">Program Studi</label>
                    <select class="form-control" id="prodi" name="prodi">
                        <option value="">Pilih program studi</option>
                        <?php foreach (\App\Models\MahasiswaModel::PRODI as $prodi): ?>
                            <option <?= $val('prodi') === $prodi ? 'selected' : '' ?>><?= $prodi ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="form-group col-md-6"><label for="angkatan">Angkatan</label><input class="form-control" id="angkatan" name="angkatan" type="number" value="<?= esc($val('angkatan')) ?>"></div>
            </div>
            <div class="form-group"><label for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="<?= esc($val('email')) ?>"></div>
            <div class="form-group">
                <label for="password"><?= $isEdit ? 'Password Baru (kosongkan jika tidak diubah)' : 'Password Awal Akun' ?></label>
                <input class="form-control" id="password" name="password" type="password" autocomplete="new-password">
                <small class="form-text text-muted">Mahasiswa login dengan NIM dan password ini. Minimal 8 karakter.</small>
            </div>
            <div class="form-group">
                <label for="foto">Foto (JPG, PNG, atau WEBP, maksimal 1 MB)</label>
                <?php if ($isEdit && $mhs['foto']): ?>
                    <div class="mb-2"><img src="<?= base_url('uploads/mahasiswa/' . $mhs['foto']) ?>" alt="Foto saat ini" class="rounded" style="width:90px;height:90px;object-fit:cover"></div>
                <?php endif ?>
                <input class="form-control-file" id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp">
            </div>
            <button class="btn btn-primary">Simpan</button>
            <a class="btn btn-secondary" href="<?= site_url('admin/mahasiswa') ?>">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
