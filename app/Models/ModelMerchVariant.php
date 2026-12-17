<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelMerchVariant extends Model
{
    protected $table            = 'merch_product_variants';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = ['product_id', 'variant_name', 'stok', 'price_override', 'sort_order', 'is_active'];

    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';

    public function getByProduct(int $productId, bool $onlyActive = false): array
    {
        $builder = $this->where('product_id', $productId);
        if ($onlyActive) {
            $builder->where('is_active', 1);
        }
        return $builder->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll();
    }
}
