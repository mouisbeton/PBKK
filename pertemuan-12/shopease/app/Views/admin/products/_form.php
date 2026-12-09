<?php $val = static fn ($f) => (string) old($f, $product[$f] ?? ''); ?>
<?= csrf_field() ?>
<div class="row">
    <div class="col-md-8 mb-3"><label class="form-label" for="name">Nama Produk</label><input class="form-control" id="name" name="name" value="<?= esc($val('name')) ?>"></div>
    <div class="col-md-4 mb-3">
        <label class="form-label" for="id_category">Kategori</label>
        <select class="form-select" id="id_category" name="id_category">
            <option value="">Pilih kategori</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id_category'] ?>" <?= $val('id_category') === (string) $c['id_category'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
            <?php endforeach ?>
        </select>
    </div>
</div>
<div class="mb-3"><label class="form-label" for="description">Deskripsi</label><textarea class="form-control" id="description" name="description" rows="3"><?= esc($val('description')) ?></textarea></div>
<div class="row">
    <div class="col-md-4 mb-3"><label class="form-label" for="price">Harga (Rp)</label><input class="form-control" id="price" name="price" type="number" min="1" step="any" value="<?= esc($val('price') === '' ? '' : (string) (float) $val('price')) ?>"></div>
    <div class="col-md-4 mb-3"><label class="form-label" for="stock">Stok</label><input class="form-control" id="stock" name="stock" type="number" min="0" value="<?= esc($val('stock')) ?>"></div>
    <div class="col-md-4 mb-3">
        <label class="form-label" for="status">Status</label>
        <select class="form-select" id="status" name="status">
            <?php foreach (['tersedia' => 'Tersedia', 'tidak_tersedia' => 'Tidak tersedia'] as $v => $l): ?>
                <option value="<?= $v ?>" <?= ($val('status') ?: 'tersedia') === $v ? 'selected' : '' ?>><?= $l ?></option>
            <?php endforeach ?>
        </select>
    </div>
</div>
<div class="mb-3">
    <label class="form-label" for="images">Tambah Gambar (JPG, PNG, atau WEBP, maksimal 2 MB per file, maksimal 5 gambar per produk)</label>
    <input class="form-control" id="images" name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
    <div id="preview" class="d-flex flex-wrap gap-2 mt-2"></div>
    <div class="form-text">Gambar pertama otomatis menjadi gambar utama jika produk belum memiliki gambar utama.</div>
</div>
<script>
// Tugas 2: preview gambar sebelum diunggah
document.getElementById('images').addEventListener('change', function () {
    const box = document.getElementById('preview');
    box.innerHTML = '';
    for (const file of this.files) {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.alt = file.name;
        img.className = 'rounded border object-fit-cover';
        img.style.width = img.style.height = '96px';
        box.appendChild(img);
    }
});
</script>
