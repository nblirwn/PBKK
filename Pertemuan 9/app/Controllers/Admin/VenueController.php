<?php

namespace App\Controllers\Admin;

use App\Models\VenueModel;
use App\Controllers\BaseController;

class VenueController extends BaseController
{
    private const PHOTO_DIRECTORY = ROOTPATH . 'public/uploads/venues/';

    public function index(): string
    {
        $keyword    = $this->request->getGet('q');
        $categoryId = $this->request->getGet('category');

        $venues = model(VenueModel::class)->search($keyword, $categoryId !== null ? (int) $categoryId : null);

        return view('admin/venues/index', [
            'title'      => 'Data Lapangan',
            'venues'     => $venues->paginate(10),
            'pager'      => $venues->pager,
            'keyword'    => $keyword,
            'categoryId' => (int) $categoryId,
            'categories' => model(\App\Models\CategoryModel::class)->withVenueCount(),
        ]);
    }

    public function new(): string
    {
        return view('admin/venues/form', [
            'title'      => 'Tambah Lapangan',
            'venue'      => null,
            'categories' => model(\App\Models\CategoryModel::class)->withVenueCount(),
        ]);
    }

    public function create()
    {
        return $this->save(null);
    }

    public function edit(int $id)
    {
        $venue = model(VenueModel::class)->find($id);

        if ($venue === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Venue not found.');
        }

        return view('admin/venues/form', [
            'title'      => 'Ubah Lapangan',
            'venue'      => $venue,
            'categories' => model(\App\Models\CategoryModel::class)->withVenueCount(),
        ]);
    }

    public function update(int $id)
    {
        return $this->save($id);
    }

    public function delete(int $id)
    {
        $venue = model(VenueModel::class)->find($id);

        if ($venue === null) {
            return redirect()->to('admin/venues')->with('error', 'Venue not found.');
        }

        $hasBooking = model(\App\Models\BookingModel::class)->where('venue_id', $id)->countAllResults();

        if ($hasBooking > 0) {
            return redirect()->to('admin/venues')->with('error', 'This venue has booking history and cannot be deleted.');
        }

        model(VenueModel::class)->delete($id);
        $this->deletePhoto($venue['photo']);

        return redirect()->to('admin/venues')->with('success', 'Venue deleted.');
    }

    private function save(?int $id)
    {
        $post = [
            'name'           => trim((string) $this->request->getPost('name')),
            'slug'           => trim((string) ($this->request->getPost('slug') ?: url_title($this->request->getPost('name'), '-', true))),
            'category_id'    => (int) $this->request->getPost('category_id'),
            'price_per_hour' => (int) $this->request->getPost('price_per_hour'),
            'open_time'      => (string) $this->request->getPost('open_time'),
            'close_time'     => (string) $this->request->getPost('close_time'),
            'description'    => trim((string) $this->request->getPost('description')),
        ];

        $file = $this->request->getFile('photo');
        $isNew = $id === null;

        $photoRules = [
            'rules'  => 'max_size[photo,2048]|is_image[photo]|mime_in[photo,image/jpeg,image/png,image/webp]|ext_in[photo,jpg,jpeg,png,webp]',
            'errors' => [
                'max_size' => 'The photo must not exceed 2 MB.',
                'is_image' => 'The uploaded file must be an image.',
                'mime_in'  => 'The photo must be a JPG, PNG, or WEBP file.',
                'ext_in'   => 'The photo must be a JPG, PNG, or WEBP file.',
            ],
        ];

        $validation = service('validation');
        $fullRules = (clone model(VenueModel::class));

        if ($isNew) {
            $photoRules['rules'] = 'uploaded[photo]|' . $photoRules['rules'];
        }

        $rules = $fullRules->getValidationRules();
        $rules['photo'] = $photoRules;

        if (! $validation->setRules($rules)->run(array_merge($post, ['photo' => $file]))) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $photoName = $this->storePhoto($file);

        if ($photoName !== null) {
            $post['photo'] = $photoName;
        }

        $model = model(VenueModel::class);

        if ($id === null) {
            $model->insert($post);
            $id = (int) $model->getInsertID();
        } else {
            if (! $model->update($id, $post)) {
                $this->deletePhoto($photoName);

                return redirect()->back()->withInput()->with('errors', $model->errors());
            }
        }

        if ($photoName !== null) {
            $old = model(VenueModel::class)->find($id);
            if ($old !== null && $old['photo'] !== $photoName) {
                $this->deletePhoto($old['photo']);
            }
        }

        return redirect()->to('admin/venues')->with('success', 'Venue saved.');
    }

    private function storePhoto(?\CodeIgniter\HTTP\Files\UploadedFile $file): ?string
    {
        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        if (! is_dir(self::PHOTO_DIRECTORY)) {
            mkdir(self::PHOTO_DIRECTORY, 0777, true);
        }

        $name = $file->getRandomName();
        $file->move(self::PHOTO_DIRECTORY, $name);

        return $name;
    }

    private function deletePhoto(?string $name): void
    {
        if ($name !== null && $name !== '' && is_file(self::PHOTO_DIRECTORY . $name)) {
            @unlink(self::PHOTO_DIRECTORY . $name);
        }
    }
}
