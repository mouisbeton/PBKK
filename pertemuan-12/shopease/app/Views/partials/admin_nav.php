<?php
$path  = trim(uri_string(), '/');
$items = [[session('role') === 'admin' ? 'admin' : 'operator', 'bi-speedometer2', 'Dashboard'],
          ['admin/products', 'bi-box-seam', 'Produk'], ['admin/categories', 'bi-tags', 'Kategori']];
if (session('role') === 'admin') {
    $items[] = ['admin/employees', 'bi-person-badge', 'Karyawan'];
}
?>
<ul class="nav nav-pills mb-4 gap-1">
    <?php foreach ($items as [$url, $icon, $label]): ?>
        <?php $active = $path === $url || ($url !== 'admin' && $url !== 'operator' && str_starts_with($path, $url)); ?>
        <li class="nav-item"><a class="nav-link<?= $active ? ' active' : ' text-body' ?>" href="<?= site_url($url) ?>"><i class="bi <?= $icon ?>"></i> <?= $label ?></a></li>
    <?php endforeach ?>
</ul>
