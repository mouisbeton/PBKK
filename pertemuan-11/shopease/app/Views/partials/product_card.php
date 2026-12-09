<div class="card h-100">
    <a href="<?= site_url('product/' . $p['slug']) ?>"><?= product_visual($p, 'card-img-top product-thumb') ?></a>
    <div class="card-body d-flex flex-column">
        <div class="small text-secondary"><?= esc($p['category_name']) ?></div>
        <a class="fw-semibold text-reset text-decoration-none" href="<?= site_url('product/' . $p['slug']) ?>"><?= esc($p['name']) ?></a>
        <div class="mt-auto pt-2 fw-bold"><?= rupiah($p['price']) ?></div>
        <?php if (isset($p['sold'])): ?>
            <div class="small text-secondary"><?= $p['sold'] ?> terjual</div>
        <?php endif ?>
    </div>
</div>
