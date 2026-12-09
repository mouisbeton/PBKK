<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Mata Kuliah Diambil</h6>
        <span class="font-weight-bold <?= $totalSks > $maxSks ? 'text-danger' : 'text-gray-800' ?>">Total <?= $totalSks ?> / <?= $maxSks ?> SKS</span>
    </div>
    <div class="card-body p-0">
        <table class="table table-bordered mb-0">
            <thead class="thead-light"><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Dosen</th><th>Status</th><th style="width:110px">Aksi</th></tr></thead>
            <tbody>
            <?php if ($diambil === []): ?>
                <tr><td colspan="6" class="text-center text-muted">KRS masih kosong.</td></tr>
            <?php endif ?>
            <?php foreach ($diambil as $row): ?>
                <tr>
                    <td><?= esc($row['kode']) ?></td><td><?= esc($row['nama']) ?></td><td><?= $row['sks'] ?></td><td><?= esc($row['dosen_nama']) ?></td>
                    <td><?= $row['nilai'] === null ? '<span class="badge badge-secondary">Belum dinilai</span>' : '<span class="badge badge-success">Sudah dinilai</span>' ?></td>
                    <td>
                        <?php if ($row['nilai'] === null): ?>
                            <form method="post" action="<?= site_url('mahasiswa/krs/' . $row['id'] . '/delete') ?>" onsubmit="return confirm('Batalkan <?= esc($row['nama'], 'js') ?>?')">
                                <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Batalkan</button>
                            </form>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Mata Kuliah Tersedia</h6></div>
    <div class="card-body p-0">
        <table class="table table-bordered mb-0">
            <thead class="thead-light"><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Semester</th><th>Dosen</th><th style="width:110px">Aksi</th></tr></thead>
            <tbody>
            <?php if ($tersedia === []): ?>
                <tr><td colspan="6" class="text-center text-muted">Semua mata kuliah sudah diambil.</td></tr>
            <?php endif ?>
            <?php foreach ($tersedia as $mk): ?>
                <tr>
                    <td><?= esc($mk['kode']) ?></td><td><?= esc($mk['nama']) ?></td><td><?= $mk['sks'] ?></td><td><?= $mk['semester'] ?></td><td><?= esc($mk['dosen_nama']) ?></td>
                    <td>
                        <form method="post" action="<?= site_url('mahasiswa/krs') ?>">
                            <?= csrf_field() ?><input type="hidden" name="matakuliah_id" value="<?= $mk['id'] ?>">
                            <button class="btn btn-sm btn-primary">Ambil</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
