<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['name'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'name' => 'required|min_length[3]|max_length[80]|is_unique[categories.name,id,{id}]',
    ];

    public function withVenueCount(): array
    {
        return $this->select('categories.*, COUNT(venues.id) AS venue_count')
            ->join('venues', 'venues.category_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.name')
            ->findAll();
    }
}
