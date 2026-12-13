<?php

namespace App\Controllers;

use App\Models\VenueModel;
use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class VenueController extends BaseController
{
    
    public function index(): string
    {
        $keyword    = $this->request->getGet('q');
        $categoryId = $this->request->getGet('category');

        $venues = model(VenueModel::class)->search($keyword, $categoryId !== null ? (int) $categoryId : null);

        return view('venues/index', [
            'title'      => 'Katalog Lapangan',
            'venues'     => $venues->paginate(9),
            'pager'      => $venues->pager,
            'keyword'    => $keyword,
            'categoryId' => (int) $categoryId,
            'categories' => model(\App\Models\CategoryModel::class)->withVenueCount(),
        ]);
    }

    public function show(string $slug): string
    {
        $venue = model(VenueModel::class)->findBySlug($slug);

        if ($venue === null) {
            throw PageNotFoundException::forPageNotFound('No venue found at address "' . $slug . '" was not found.');
        }

        $others = model(VenueModel::class)->withCategory()
            ->where('venues.category_id', $venue['category_id'])
            ->where('venues.id !=', $venue['id'])
            ->limit(3)
            ->findAll();

        return view('venues/show', [
            'title'  => $venue['name'],
            'venue'  => $venue,
            'others' => $others,
        ]);
    }
}
