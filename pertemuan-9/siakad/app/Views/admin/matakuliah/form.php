<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $isEdit = $mk !== null; $val = static fn ($field) => (string) old($field, $mk[$field] ?? ''); ?>
<div class="card shadow mb-4" style="max-width:640px">
    <div class="card-body">
        <form method="post" action="<?= site_url($isEdit ? 'admin/matakuliah/' . $mk['id'] : 'admin/matakuliah') ?>">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-4"><label for="kode">Kode</label><input class="form-control" id="kode" name="kode" maxlength="10" value="<?= esc($val('kode')) ?>"></div>
                <div class="form-group col-md-8"><label for="nama">Nama Mata Kuliah</label><input class="form-control" id="nama" name="nama" value="<?= esc($val('nama')) ?>"></div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6"><label for="sks">SKS</label><input class="form-control" id="sks" name="sks" type="number" min="1" max="6" value="<?= esc($val('sks')) ?>"></div>
                <div class="form-group col-md-6"><label for="semester">Semester</label><input class="form-control" id="semester" name="semester" type="number" min="1" max="8" value="<?= esc($val('semester')) ?>"></div>
            </div>
            <div class="form-group">
                <label for="dosen_id">Dosen Pengampu</label>
                <select class="form-control" id="dosen_id" name="dosen_id">
                    <option value="">Pilih dosen</option>
                    <?php foreach ($dosen as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= $val('dosen_id') === (string) $d['id'] ? 'selected' : '' ?>><?= esc($d['nama']) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <button class="btn btn-primary">Simpan</button>
            <a class="btn btn-secondary" href="<?= site_url('admin/matakuliah') ?>">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
