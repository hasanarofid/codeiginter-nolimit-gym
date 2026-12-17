<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelMerchOrder extends Model
{
    protected $table            = 'merch_orders';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'order_code', 'custid', 'customer_name', 'customer_phone', 'customer_email',
        'delivery_type', 'kdcab_pickup', 'shipping_address', 'notes', 'total_nominal',
        'payment_method', 'payment_status', 'order_status', 'snap_token',
        'midtrans_transaction_id', 'paid_at'
    ];

    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';

    public function generateOrderCode(): string
    {
        $prefix = 'MERCH-' . date('Ymd') . '-';
        $row = $this->db->table($this->table)
            ->select('order_code')
            ->like('order_code', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $next = 1;
        if ($row && !empty($row['order_code'])) {
            $lastNum = (int) substr($row['order_code'], strlen($prefix));
            $next = $lastNum + 1;
        }

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function getOrdersWithCabang(?string $orderStatus = null): array
    {
        $builder = $this->db->table($this->table . ' o');
        $builder->select('o.*, cb.nama AS cabang_nama');
        $builder->join('cabang cb', 'cb.id = o.kdcab_pickup', 'left');
        $builder->where('o.deleted_at IS NULL');
        if (!empty($orderStatus)) {
            $builder->where('o.order_status', $orderStatus);
        }
        $builder->orderBy('o.id', 'DESC');
        return $builder->get()->getResultArray();
    }

    public function getByOrderCode(string $orderCode): ?array
    {
        $builder = $this->db->table($this->table . ' o');
        $builder->select('o.*, cb.nama AS cabang_nama, cb.alamat AS cabang_alamat');
        $builder->join('cabang cb', 'cb.id = o.kdcab_pickup', 'left');
        $builder->where('o.order_code', $orderCode);
        $builder->where('o.deleted_at IS NULL');
        $row = $builder->get()->getRowArray();
        return $row ?: null;
    }
}
