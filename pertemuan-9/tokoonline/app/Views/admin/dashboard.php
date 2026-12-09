<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <?php foreach ([['Produk', $stats['produk']], ['Kategori', $stats['kategori']], ['Pesanan Menunggu', $stats['menunggu']], ['Penjualan Selesai', rupiah($stats['penjualan'])]] as [$label, $value]): ?>
        <div class="col-md-3"><div class="card card-body"><div class="small text-secondary"><?= $label ?></div><div class="fs-4 fw-bold"><?= $value ?></div></div></div>
    <?php endforeach ?>
</div>
<div class="row g-3">
    <div class="col-lg-7"><div class="card">
        <div class="card-header bg-white fw-semibold">Pesanan Terbaru</div>
        <table class="table mb-0">
            <tbody>
            <?php if ($terbaru === []): ?><tr><td class="text-secondary">Belum ada pesanan.</td></tr><?php endif ?>
            <?php foreach ($terbaru as $o): ?>
                <tr><td><a href="<?= site_url('admin/pesanan/' . $o['id']) ?>"><?= esc($o['kode']) ?></a></td><td><?= rupiah($o['total']) ?></td><td><?= status_badge($o['status']) ?></td></tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div></div>
    <div class="col-lg-5"><div class="card">
        <div class="card-header bg-white fw-semibold">Stok Menipis (kurang dari 5)</div>
        <ul class="list-group list-group-flush">
            <?php if ($stokMenipis === []): ?><li class="list-group-item text-secondary">Semua stok aman.</li><?php endif ?>
            <?php foreach ($stokMenipis as $p): ?>
                <li class="list-group-item d-flex justify-content-between"><?= esc($p['nama']) ?><span class="badge text-bg-danger"><?= $p['stok'] ?></span></li>
            <?php endforeach ?>
        </ul>
    </div></div>
</div>
<?= $this->endSection() ?>
