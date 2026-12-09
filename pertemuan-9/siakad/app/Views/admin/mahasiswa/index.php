<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center">
        <form class="form-inline" method="get" action="<?= site_url('admin/mahasiswa') ?>">
            <input class="form-control form-control-sm mr-2" name="q" placeholder="Cari NIM atau nama" value="<?= esc($keyword) ?>">
            <button class="btn btn-sm btn-secondary"><i class="fas fa-search"></i> Cari</button>
        </form>
        <a class="btn btn-sm btn-primary" href="<?= site_url('admin/mahasiswa/create') ?>"><i class="fas fa-plus"></i> Tambah Mahasiswa</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead class="thead-light"><tr><th style="width:70px">Foto</th><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Angkatan</th><th>Email</th><th style="width:150px">Aksi</th></tr></thead>
            <tbody>
            <?php if ($mahasiswa === []): ?>
                <tr><td colspan="7" class="text-center text-muted">Data tidak ditemukan.</td></tr>
            <?php endif ?>
            <?php foreach ($mahasiswa as $m): ?>
                <tr>
                    <td class="text-center">
                        <?php if ($m['foto']): ?>
                            <img src="<?= base_url('uploads/mahasiswa/' . $m['foto']) ?>" alt="Foto <?= esc($m['nama']) ?>" class="rounded" style="width:44px;height:44px;object-fit:cover">
                        <?php else: ?>
                            <span class="d-inline-flex align-items-center justify-content-center rounded bg-gray-200 text-gray-600" style="width:44px;height:44px"><i class="fas fa-user"></i></span>
                        <?php endif ?>
                    </td>
                    <td><?= esc($m['nim']) ?></td>
                    <td><?= esc($m['nama']) ?></td>
                    <td><?= esc($m['prodi']) ?></td>
                    <td><?= esc($m['angkatan']) ?></td>
                    <td><?= esc($m['email']) ?></td>
                    <td>
                        <a class="btn btn-sm btn-warning" href="<?= site_url('admin/mahasiswa/' . $m['id'] . '/edit') ?>">Edit</a>
                        <form class="d-inline" method="post" action="<?= site_url('admin/mahasiswa/' . $m['id'] . '/delete') ?>" onsubmit="return confirm('Hapus <?= esc($m['nama'], 'js') ?> beserta KRS-nya?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <span class="small text-muted">Total <?= $pager->getTotal() ?> mahasiswa</span>
        <?= $pager->links('default', 'bootstrap') ?>
    </div>
</div>
<?= $this->endSection() ?>
