<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-end">
        <a class="btn btn-sm btn-primary" href="<?= site_url('admin/dosen/create') ?>"><i class="fas fa-plus"></i> Tambah Dosen</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead class="thead-light"><tr><th>NIDN</th><th>Nama</th><th>Email</th><th>Mata Kuliah Diampu</th><th style="width:150px">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($dosen as $d): ?>
                <tr>
                    <td><?= esc($d['nidn']) ?></td><td><?= esc($d['nama']) ?></td><td><?= esc($d['email']) ?></td><td><?= $d['jumlah_mk'] ?></td>
                    <td>
                        <a class="btn btn-sm btn-warning" href="<?= site_url('admin/dosen/' . $d['id'] . '/edit') ?>">Edit</a>
                        <form class="d-inline" method="post" action="<?= site_url('admin/dosen/' . $d['id'] . '/delete') ?>" onsubmit="return confirm('Hapus dosen <?= esc($d['nama'], 'js') ?>?')">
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
