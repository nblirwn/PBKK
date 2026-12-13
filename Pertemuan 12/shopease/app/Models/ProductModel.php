<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $updatedField  = '';

    protected $allowedFields = ['category_id', 'slug', 'name', 'price', 'stock', 'sold', 'description', 'photo', 'status', 'featured'];

    protected $validationRules = [
        'name'        => 'required|max_length[150]',
        'price'       => 'required|is_natural_no_zero',
        'stock'       => 'required|is_natural',
        'category_id' => 'required|is_not_unique[categories.id,id,{id}]',
    ];

    
    public function catalog(array $filters = [], string $sort = 'terbaru', int $perPage = 8): array
    {
        $builder = $this->select('products.*, categories.name AS category, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'aktif');

        if (! empty($filters['category_id'])) {
            $builder->where('products.category_id', (int) $filters['category_id']);
        }

        if (! empty($filters['q'])) {
            $builder->like('products.name', $filters['q']);
        }

        match ($sort) {
            'termurah' => $builder->orderBy('products.price', 'ASC'),
            'termahal' => $builder->orderBy('products.price', 'DESC'),
            'nama'     => $builder->orderBy('products.name', 'ASC'),
            default    => $builder->orderBy('products.created_at', 'DESC'),
        };

        return [
            'products' => $builder->paginate($perPage, 'catalog'),
            'pager'    => $this->pager,
        ];
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->select('products.*, categories.name AS category, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.slug', $slug)
            ->first();
    }

    public function featured(int $limit = 4): array
    {
        return $this->select('products.*, categories.name AS category')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'aktif')
            ->where('products.featured', 1)
            ->orderBy('products.sold', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    public function latest(int $limit = 8): array
    {
        return $this->select('products.*, categories.name AS category')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'aktif')
            ->orderBy('products.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    public function bestSellers(int $limit = 4): array
    {
        return $this->select('products.*, categories.name AS category')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'aktif')
            ->orderBy('products.sold', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    
    public function related(int $categoryId, int $exceptId, int $limit = 4): array
    {
        return $this->select('products.*, categories.name AS category')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.category_id', $categoryId)
            ->where('products.id !=', $exceptId)
            ->where('products.status', 'aktif')
            ->orderBy('products.sold', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    
    public function reduceStock(int $id, int $qty): bool
    {
        return $this->builder()
            ->where('id', $id)
            ->where('stock >=', $qty)
            ->set('stock', 'stock - ' . (int) $qty, false)
            ->update();
    }

    public function restoreStock(int $id, int $qty): bool
    {
        return $this->builder()
            ->where('id', $id)
            ->set('stock', 'stock + ' . (int) $qty, false)
            ->update();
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
