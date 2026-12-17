<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelMerchProduct extends Model
{
    protected $table            = 'merch_products';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'category_id', 'sku', 'nama', 'slug', 'harga', 'harga_coret',
        'deskripsi', 'size_chart', 'is_featured', 'is_active', 'created_by'
    ];

    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';

    /**
     * Ambil daftar produk beserta kategori, gambar utama, dan total stok varian.
     */
    public function getProductsWithMeta(?string $categorySlug = null, bool $onlyActive = true, bool $onlyFeatured = false): array
    {
        $builder = $this->db->table($this->table . ' p');
        $builder->select("
            p.*,
            c.nama AS category_nama,
            c.slug AS category_slug,
            (SELECT img.image_path FROM merch_product_images img WHERE img.product_id = p.id ORDER BY img.is_primary DESC, img.sort_order ASC, img.id ASC LIMIT 1) AS primary_image,
            (SELECT COALESCE(SUM(v.stok), 0) FROM merch_product_variants v WHERE v.product_id = p.id AND v.deleted_at IS NULL AND v.is_active = 1) AS total_stok
        ", false);
        $builder->join('merch_categories c', 'c.id = p.category_id', 'left');
        $builder->where('p.deleted_at IS NULL');

        if ($onlyActive) {
            $builder->where('p.is_active', 1);
        }
        if ($onlyFeatured) {
            $builder->where('p.is_featured', 1);
        }
        if (!empty($categorySlug)) {
            $builder->where('c.slug', $categorySlug);
        }

        $builder->orderBy('p.is_featured', 'DESC');
        $builder->orderBy('p.id', 'DESC');

        return $builder->get()->getResultArray();
    }

    public function getBySlug(string $slug): ?array
    {
        $builder = $this->db->table($this->table . ' p');
        $builder->select('p.*, c.nama AS category_nama, c.slug AS category_slug');
        $builder->join('merch_categories c', 'c.id = p.category_id', 'left');
        $builder->where('p.slug', $slug);
        $builder->where('p.deleted_at IS NULL');
        $builder->where('p.is_active', 1);

        $row = $builder->get()->getRowArray();
        return $row ?: null;
    }

    public function makeUniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = url_title($nama, '-', true);
        if ($base === '') {
            $base = 'merch-item';
        }
        $slug = $base;
        $i = 1;
        while (true) {
            $builder = $this->db->table($this->table)->where('slug', $slug);
            if ($ignoreId !== null) {
                $builder->where('id !=', $ignoreId);
            }
            if ($builder->countAllResults() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i;
            $i++;
        }
    }
}
