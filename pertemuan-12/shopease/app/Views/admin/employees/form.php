<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $val = static fn ($f) => (string) old($f, $employee[$f] ?? ''); ?>
<div class="container py-4" style="max-width:820px">
    <h1 class="h3 mb-3"><?= esc($title) ?></h1>
    <?= $this->include('partials/admin_nav') ?>
    <form method="post" action="<?= site_url($employee ? 'admin/employees/update/' . $employee['id_employee'] : 'admin/employees/store') ?>" class="card card-body">
        <?= csrf_field() ?>
        <div class="row">
            <div class="col-md-4 mb-3"><label class="form-label" for="nip">NIP</label><input class="form-control" id="nip" name="nip" placeholder="EMP-2025-006" value="<?= esc($val('nip')) ?>"></div>
            <div class="col-md-8 mb-3"><label class="form-label" for="name">Nama Lengkap</label><input class="form-control" id="name" name="name" value="<?= esc($val('name')) ?>"></div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="<?= esc($val('email')) ?>"></div>
            <div class="col-md-6 mb-3"><label class="form-label" for="phone">Telepon</label><input class="form-control" id="phone" name="phone" value="<?= esc($val('phone')) ?>"></div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3"><label class="form-label" for="position">Jabatan</label>
                <select class="form-select" id="position" name="position"><option value="">Pilih jabatan</option>
                    <?php foreach (\App\Models\EmployeeModel::POSITIONS as $pos): ?><option <?= $val('position') === $pos ? 'selected' : '' ?>><?= $pos ?></option><?php endforeach ?>
                </select>
            </div>
            <div class="col-md-4 mb-3"><label class="form-label" for="hire_date">Tanggal Masuk</label><input class="form-control" id="hire_date" name="hire_date" type="date" value="<?= esc($val('hire_date')) ?>"></div>
            <div class="col-md-4 mb-3"><label class="form-label" for="salary">Gaji (Rp)</label><input class="form-control" id="salary" name="salary" type="number" min="1" step="any" value="<?= esc($val('salary') === '' ? '' : (string) (float) $val('salary')) ?>"></div>
        </div>
        <div class="mb-3"><label class="form-label" for="status">Status</label>
            <select class="form-select" id="status" name="status" style="max-width:220px">
                <?php foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $v => $l): ?><option value="<?= $v ?>" <?= ($val('status') ?: 'aktif') === $v ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?>
            </select>
        </div>
        <div><button class="btn btn-primary">Simpan</button> <a class="btn btn-secondary" href="<?= site_url('admin/employees') ?>">Batal</a></div>
    </form>
</div>
<?= $this->endSection() ?>
