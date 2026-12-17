<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelMerchImage extends Model
{
    protected $table            = 'merch_product_images';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['product_id', 'image_path', 'is_primary', 'sort_order', 'created_at'];

    public function getByProduct(int $productId): array
    {
        return $this->where('product_id', $productId)
            ->orderBy('is_primary', 'DESC')
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
