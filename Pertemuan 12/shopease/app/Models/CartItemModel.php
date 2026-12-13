<?php

namespace App\Models;

use CodeIgniter\Model;

class CartItemModel extends Model
{
    protected $table         = 'cart_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $updatedField  = '';

    protected $allowedFields = ['user_id', 'product_id', 'qty'];

    
    public function forUser(int $userId): array
    {
        return $this->select('cart_items.id, cart_items.qty, cart_items.product_id,
                products.name, products.slug, products.price, products.stock, categories.name AS category')
            ->join('products', 'products.id = cart_items.product_id')
            ->join('categories', 'categories.id = products.category_id')
            ->where('cart_items.user_id', $userId)
            ->orderBy('cart_items.created_at', 'ASC')
            ->findAll();
    }

    public function addItem(int $userId, int $productId, int $qty): void
    {
        $existing = $this->where(['user_id' => $userId, 'product_id' => $productId])->first();

        if ($existing !== null) {
            $this->update($existing['id'], ['qty' => $existing['qty'] + $qty]);

            return;
        }

        $this->insert(['user_id' => $userId, 'product_id' => $productId, 'qty' => $qty]);
    }

    public function updateQty(int $userId, int $itemId, int $qty): void
    {
        $this->where(['user_id' => $userId, 'id' => $itemId])->set(['qty' => $qty])->update();
    }

    public function removeItem(int $userId, int $itemId): void
    {
        $this->where(['user_id' => $userId, 'id' => $itemId])->delete();
    }

    public function clear(int $userId): void
    {
        $this->where('user_id', $userId)->delete();
    }
}
