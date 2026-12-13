<?php

namespace App\Controllers;

use App\Models\AddressModel;

class Address extends BaseController
{
    public function index(): string
    {
        return view('frontend/address/index', [
            'addresses' => (new AddressModel())->forUser(session('user_id')),
        ]);
    }

    public function create(): string
    {
        return view('frontend/address/form', ['address' => null]);
    }

    public function edit(int $id)
    {
        $addresses = new AddressModel();
        $address   = $addresses->find($id);

        if ($address === null || (int) $address['user_id'] !== (int) session('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('frontend/address/form', ['address' => $address]);
    }

    public function store()
    {
        if (! $this->validate((new AddressModel())->validationRules)) {
            return redirect()->back()->withInput()->with('errors', service('validation')->getErrors());
        }

        $addresses = new AddressModel();
        $addresses->insert(array_merge($this->request->getPost(['label', 'receiver', 'phone', 'address', 'city', 'postal_code']), [
            'user_id' => session('user_id'),
        ]));

        return redirect()->to(url_to('address.index'))->with('success', 'Alamat tersimpan.');
    }

    public function update(int $id)
    {
        $addresses = new AddressModel();
        $address   = $addresses->find($id);

        if ($address === null || (int) $address['user_id'] !== (int) session('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if (! $this->validate((new AddressModel())->validationRules)) {
            return redirect()->back()->withInput()->with('errors', service('validation')->getErrors());
        }

        $addresses->update($id, $this->request->getPost(['label', 'receiver', 'phone', 'address', 'city', 'postal_code']));

        return redirect()->to(url_to('address.index'))->with('success', 'Alamat diperbarui.');
    }

    public function delete(int $id)
    {
        $addresses = new AddressModel();
        $address   = $addresses->find($id);

        
        if ($address === null || (int) $address['user_id'] !== (int) session('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $addresses->delete($id);

        return redirect()->to(url_to('address.index'))->with('success', 'Alamat dihapus.');
    }
}
