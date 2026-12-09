<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5" style="max-width:900px">
    <h1 class="h2">Tentang ShopEase</h1>
    <p class="lead text-secondary">ShopEase adalah toko online yang membantu pelanggan menemukan produk kebutuhan harian dengan informasi harga dan stok yang jelas.</p>
    <div class="row g-3 my-3">
        <?php foreach ([
            ['bi-search', 'Katalog Terpusat', 'Seluruh produk dan stok tersaji dalam satu katalog yang mudah dicari.'],
            ['bi-shield-check', 'Transaksi Tercatat', 'Pesanan, pembayaran, dan pengiriman tercatat sehingga mudah dipantau.'],
            ['bi-truck', 'Pengiriman Terlacak', 'Status pesanan dan nomor resi dapat dilihat oleh pelanggan.'],
        ] as [$icon, $head, $text]): ?>
            <div class="col-md-4"><div class="card h-100"><div class="card-body">
                <i class="bi <?= $icon ?> fs-3 text-primary"></i><h2 class="h6 mt-2"><?= $head ?></h2><p class="small text-secondary mb-0"><?= $text ?></p>
            </div></div></div>
        <?php endforeach ?>
    </div>
    <h2 class="h5 mt-4">Cara Berbelanja</h2>
    <ol class="text-secondary">
        <li>Pilih produk dari katalog atau kategori.</li>
        <li>Masukkan produk ke keranjang dan lakukan checkout.</li>
        <li>Unggah bukti pembayaran, lalu pantau status pengiriman.</li>
    </ol>
</div>
<?= $this->endSection() ?>
