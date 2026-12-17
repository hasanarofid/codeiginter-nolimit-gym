<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelMerchCategory extends Model
{
    protected $table            = 'merch_categories';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = ['nama', 'slug', 'sort_order', 'is_active'];

    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';

    public function getActiveCategories(): array
    {
        return $this->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('nama', 'ASC')
            ->findAll();
    }
}
