<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<h2 class="mb-3">Daftar Mata Kuliah</h2>
<div class="table-responsive bg-white border rounded">
    <table class="table table-hover mb-0 align-middle">
        <thead class="table-light"><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Semester</th><th>Dosen Pengampu</th></tr></thead>
        <tbody>
        <?php foreach ($matakuliah as $mk): ?>
            <tr>
                <td><a href="<?= site_url('matakuliah/' . $mk['kode']) ?>"><?= esc($mk['kode']) ?></a></td>
                <td><?= esc($mk['nama']) ?></td>
                <td><?= $mk['sks'] ?></td>
                <td><?= $mk['semester'] ?></td>
                <td><?= esc($mk['dosen_nama']) ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
