<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= esc($mk['kode']) ?> <?= esc($mk['nama']) ?> (<?= $mk['sks'] ?> SKS)</h6>
    </div>
    <form method="post" action="<?= site_url('dosen/kelas/' . $mk['id']) ?>">
        <?= csrf_field() ?>
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead class="thead-light"><tr><th>NIM</th><th>Nama</th><th>Program Studi</th><th style="width:180px">Nilai</th></tr></thead>
                <tbody>
                <?php if ($peserta === []): ?>
                    <tr><td colspan="4" class="text-center text-muted">Belum ada mahasiswa yang mengambil mata kuliah ini.</td></tr>
                <?php endif ?>
                <?php foreach ($peserta as $p): ?>
                    <tr>
                        <td><?= esc($p['nim']) ?></td><td><?= esc($p['nama']) ?></td><td><?= esc($p['prodi']) ?></td>
                        <td>
                            <select class="form-control form-control-sm" name="nilai[<?= $p['id'] ?>]">
                                <option value="">Belum dinilai</option>
                                <?php foreach ($grades as $g): ?>
                                    <option <?= $p['nilai'] === $g ? 'selected' : '' ?>><?= $g ?></option>
                                <?php endforeach ?>
                            </select>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            <button class="btn btn-primary"<?= $peserta === [] ? ' disabled' : '' ?>><i class="fas fa-save"></i> Simpan Nilai</button>
            <a class="btn btn-secondary" href="<?= site_url('dosen') ?>">Kembali</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
