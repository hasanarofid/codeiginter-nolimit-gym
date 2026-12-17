<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelMerchOrderItem extends Model
{
    protected $table            = 'merch_order_items';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = [
        'order_id', 'product_id', 'variant_id', 'product_name',
        'variant_name', 'price', 'qty', 'subtotal'
    ];

    public function getByOrderId(int $orderId): array
    {
        return $this->where('order_id', $orderId)->findAll();
    }
}
