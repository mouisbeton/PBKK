<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id_product';
    protected $returnType    = 'array';
    protected $allowedFields = ['id_category', 'name', 'slug', 'description', 'price', 'stock', 'status'];
    protected $useTimestamps = true;

    /** Produk beserta kategori dan gambar utama (jika ada). */
    public function withCategory(): self
    {
        return $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug, product_images.image AS primary_image')
            ->join('categories', 'categories.id_category = products.id_category')
            ->join('product_images', 'product_images.id_product = products.id_product AND product_images.is_primary = 1', 'left');
    }

    /** Katalog publik: hanya produk berstatus tersedia, dengan pencarian dan filter kategori. */
    public function catalog(?string $keyword = null, ?string $categorySlug = null, string $sort = 'name'): self
    {
        $this->withCategory()->where('products.status', 'tersedia');
        if ($keyword !== null && $keyword !== '') {
            $this->like('products.name', $keyword);
        }
        if ($categorySlug !== null && $categorySlug !== '') {
            $this->where('categories.slug', $categorySlug);
        }

        return match ($sort) {
            'price_asc'  => $this->orderBy('products.price', 'ASC'),
            'price_desc' => $this->orderBy('products.price', 'DESC'),
            default      => $this->orderBy('products.name', 'ASC'),
        };
    }

    public function latest(int $limit = 4): array
    {
        return $this->withCategory()->where('products.status', 'tersedia')
            ->orderBy('products.created_at', 'DESC')->findAll($limit);
    }

    /**
     * Produk terlaris berdasarkan jumlah terjual pada pesanan yang tidak dibatalkan.
     * Kolom gambar memakai MAX() agar query tetap valid pada mode ONLY_FULL_GROUP_BY (MySQL 8).
     */
    public function bestSellers(int $limit = 4): array
    {
        return $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->select('MAX(product_images.image) AS primary_image, SUM(order_items.quantity) AS sold')
            ->join('categories', 'categories.id_category = products.id_category')
            ->join('product_images', 'product_images.id_product = products.id_product AND product_images.is_primary = 1', 'left')
            ->join('order_items', 'order_items.id_product = products.id_product')
            ->join('orders', 'orders.id_order = order_items.id_order')
            ->where('orders.status !=', 'dibatalkan')
            ->where('products.status', 'tersedia')
            ->groupBy('products.id_product')
            ->orderBy('sold', 'DESC')->orderBy('products.name', 'ASC')
            ->findAll($limit);
    }
}
