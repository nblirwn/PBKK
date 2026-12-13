<?php

namespace App\Models;

use CodeIgniter\Model;

class AddressModel extends Model
{
    protected $table         = 'addresses';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $updatedField  = '';

    protected $allowedFields = ['user_id', 'label', 'receiver', 'phone', 'address', 'city', 'postal_code'];

    protected $validationRules = [
        'label'       => 'required|max_length[50]',
        'receiver'    => 'required|max_length[100]',
        'phone'       => 'required|max_length[20]',
        'address'     => 'required|max_length[500]',
        'city'        => 'required|max_length[100]',
        'postal_code' => 'required|numeric|max_length[10]',
    ];

    public function forUser(int $userId): array
    {
        return $this->where('user_id', $userId)->orderBy('id', 'DESC')->findAll();
    }
}
