<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $updatedField  = '';

    protected $allowedFields = ['slug', 'name', 'icon'];

    protected $validationRules = [
        'name' => 'required|max_length[100]',
        'slug' => 'permit_empty|max_length[100]',
    ];

    public function findBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)->first();
    }

    
    public function withProductCounts(): array
    {
        $rows = $this->select('categories.*, COUNT(products.id) AS product_count, COALESCE(SUM(products.stock), 0) AS stock')
            ->join('products', 'products.category_id = categories.id AND products.status = "aktif"', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.name')
            ->findAll();

        return $rows;
    }

    
    public function uniqueSlug(string $name, ?int $exceptId = null): string
    {
        $base = url_title($name, '-', true);
        $slug = $base;
        $i    = 2;

        while ($this->where('slug', $slug)->where('id !=', $exceptId ?? 0)->first() !== null) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
