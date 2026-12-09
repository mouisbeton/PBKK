<?php

if (! function_exists('rupiah')) {
    function rupiah(int|float|string $value): string
    {
        return 'Rp' . number_format((float) $value, 0, ',', '.');
    }
}

if (! function_exists('status_badge')) {
    /** Warna badge Bootstrap untuk setiap status pesanan. */
    function status_badge(string $status): string
    {
        $color = [
            'menunggu' => 'warning', 'diproses' => 'info', 'dikirim' => 'primary',
            'selesai' => 'success', 'dibatalkan' => 'secondary',
        ][$status] ?? 'light';

        return '<span class="badge text-bg-' . $color . '">' . ucfirst(esc($status)) . '</span>';
    }
}

if (! function_exists('product_image')) {
    /** Gambar produk, atau kotak placeholder bila produk belum memiliki gambar. */
    function product_image(?string $file, string $alt, string $class = 'card-img-top'): string
    {
        if ($file !== null && $file !== '') {
            return '<img src="' . base_url('uploads/produk/' . $file) . '" class="' . $class . ' object-fit-cover" alt="' . esc($alt) . '">';
        }

        return '<div class="' . $class . ' d-flex align-items-center justify-content-center bg-body-secondary text-secondary"><i class="bi bi-image fs-1"></i></div>';
    }
}
