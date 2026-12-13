<?php

namespace App\Models;

use CodeIgniter\Model;

class VenueModel extends Model
{
    protected $table         = 'venues';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['name', 'slug', 'category_id', 'price_per_hour', 'open_time', 'close_time', 'photo', 'description'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'name'           => 'required|min_length[3]|max_length[120]',
        'slug'           => 'required|max_length[140]|is_unique[venues.slug,id,{id}]',
        'category_id'    => 'required|is_natural_no_zero|is_not_unique[categories.id]',
        'price_per_hour' => 'required|is_natural',
        'open_time'      => 'required|regex_match[/^([01]\d|2[0-3]):[0-5]\d$/]',
        'close_time'     => 'required|regex_match[/^([01]\d|2[0-3]):[0-5]\d$/]',
    ];

    public function withCategory(): static
    {
        return $this->select('venues.*, categories.name AS category_name')
            ->join('categories', 'categories.id = venues.category_id', 'left');
    }

    public function search(?string $keyword, ?int $categoryId): static
    {
        $this->withCategory();

        if ($keyword !== null && $keyword !== '') {
            $this->groupStart()
                ->like('venues.name', $keyword)
                ->orLike('venues.description', $keyword)
                ->groupEnd();
        }

        if ($categoryId !== null && $categoryId > 0) {
            $this->where('venues.category_id', $categoryId);
        }

        return $this->orderBy('venues.name');
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->withCategory()->where('venues.slug', $slug)->first();
    }
}
