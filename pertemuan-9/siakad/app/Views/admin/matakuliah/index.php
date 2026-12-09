<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-end">
        <a class="btn btn-sm btn-primary" href="<?= site_url('admin/matakuliah/create') ?>"><i class="fas fa-plus"></i> Tambah Mata Kuliah</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead class="thead-light"><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Semester</th><th>Dosen Pengampu</th><th>Peserta</th><th style="width:150px">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($matakuliah as $mk): ?>
                <tr>
                    <td><?= esc($mk['kode']) ?></td><td><?= esc($mk['nama']) ?></td><td><?= $mk['sks'] ?></td><td><?= $mk['semester'] ?></td><td><?= esc($mk['dosen_nama']) ?></td><td><?= $mk['peserta'] ?></td>
                    <td>
                        <a class="btn btn-sm btn-warning" href="<?= site_url('admin/matakuliah/' . $mk['id'] . '/edit') ?>">Edit</a>
                        <form class="d-inline" method="post" action="<?= site_url('admin/matakuliah/' . $mk['id'] . '/delete') ?>" onsubmit="return confirm('Hapus mata kuliah <?= esc($mk['nama'], 'js') ?>?')">
                            <?= csrf_field() ?><button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
