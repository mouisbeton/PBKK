<?php

if (! function_exists('rupiah')) {
    function rupiah(int|float|string $value): string
    {
        return 'Rp' . number_format((float) $value, 0, ',', '.');
    }
}

if (! function_exists('category_icon')) {
    /** Ikon Bootstrap Icons untuk setiap kategori. */
    function category_icon(?string $slug): string
    {
        return [
            'fashion' => 'bi-bag', 'elektronik' => 'bi-headphones',
            'olahraga' => 'bi-bicycle', 'rumah-tangga' => 'bi-house-door',
        ][$slug] ?? 'bi-box-seam';
    }
}

if (! function_exists('product_visual')) {
    /** Gambar utama produk, atau ikon kategori bila produk belum memiliki gambar. */
    function product_visual(array $product, string $class = 'product-thumb'): string
    {
        if (! empty($product['primary_image'])) {
            return '<img src="' . base_url('uploads/products/' . $product['primary_image']) . '" class="' . $class
                . ' w-100 object-fit-cover" alt="' . esc($product['name']) . '">';
        }

        return '<div class="' . $class . ' w-100 d-flex align-items-center justify-content-center bg-body-tertiary text-secondary">'
            . '<i class="bi ' . category_icon($product['category_slug'] ?? null) . '" style="font-size:3rem"></i></div>';
    }
}
