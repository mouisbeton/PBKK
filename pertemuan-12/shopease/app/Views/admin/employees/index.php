<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Data Karyawan</h1>
        <a class="btn btn-primary" href="<?= site_url('admin/employees/create') ?>"><i class="bi bi-plus-lg"></i> Tambah Karyawan</a>
    </div>
    <?= $this->include('partials/admin_nav') ?>
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item"><a class="nav-link<?= $filters['archived'] ? '' : ' active' ?>" href="<?= site_url('admin/employees') ?>">Aktif dan Nonaktif</a></li>
        <li class="nav-item"><a class="nav-link<?= $filters['archived'] ? ' active' : '' ?>" href="<?= site_url('admin/employees?archived=1') ?>">Arsip (<?= $archived ?>)</a></li>
    </ul>
    <form class="row g-2 mb-3" method="get" action="<?= site_url('admin/employees') ?>">
        <?php if ($filters['archived']): ?><input type="hidden" name="archived" value="1"><?php endif ?>
        <div class="col-md-5"><input class="form-control" name="q" placeholder="Cari nama atau NIP" value="<?= esc($filters['q']) ?>"></div>
        <div class="col-md-3">
            <select class="form-select" name="position"><option value="">Semua jabatan</option>
                <?php foreach (\App\Models\EmployeeModel::POSITIONS as $pos): ?><option <?= $filters['position'] === $pos ? 'selected' : '' ?>><?= $pos ?></option><?php endforeach ?>
            </select>
        </div>
        <div class="col-md-2">
            <select class="form-select" name="status"><option value="">Semua status</option>
                <?php foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $v => $l): ?><option value="<?= $v ?>" <?= $filters['status'] === $v ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?>
            </select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-outline-secondary">Terapkan</button></div>
    </form>
    <div class="card">
        <table class="table align-middle mb-0">
            <thead><tr><th>NIP</th><th>Nama</th><th>Jabatan</th><th>Kontak</th><th>Tanggal Masuk</th><th>Gaji</th><th>Status</th><th style="width:140px">Aksi</th></tr></thead>
            <tbody>
            <?php if ($employees === []): ?><tr><td colspan="8" class="text-secondary text-center py-4">Data karyawan tidak ditemukan.</td></tr><?php endif ?>
            <?php foreach ($employees as $e): ?>
                <tr>
                    <td class="text-nowrap"><code><?= esc($e['nip']) ?></code></td><td class="fw-semibold"><?= esc($e['name']) ?></td><td><?= esc($e['position']) ?></td>
                    <td class="small"><?= esc($e['email']) ?><br><span class="text-secondary"><?= esc($e['phone']) ?></span></td>
                    <td><?= date('d/m/Y', strtotime($e['hire_date'])) ?></td><td><?= rupiah($e['salary']) ?></td>
                    <td><span class="badge <?= $e['status'] === 'aktif' ? 'text-bg-success' : 'text-bg-secondary' ?> text-capitalize"><?= esc($e['status']) ?></span></td>
                    <td>
                        <?php if ($filters['archived']): ?>
                            <form method="post" action="<?= site_url('admin/employees/restore/' . $e['id_employee']) ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-success">Pulihkan</button></form>
                        <?php else: ?>
                            <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/employees/edit/' . $e['id_employee']) ?>">Edit</a>
                            <form class="d-inline" method="post" action="<?= site_url('admin/employees/delete/' . $e['id_employee']) ?>" onsubmit="return confirm('Pindahkan <?= esc($e['name'], 'js') ?> ke arsip?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <div class="mt-3"><?= $pager->links('default', 'bootstrap') ?></div>
</div>
<?= $this->endSection() ?>
