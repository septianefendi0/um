<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table = 'carts';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'product_id', 'qty'];
    protected $useTimestamps = true;

    /**
     * Get all cart items for a user, joined with product data.
     */
    public function getCartByUser(int $userId): array
    {
        return $this->select('carts.*, products.name, products.price, products.discount_price, products.slug, products.stock, products.sales_id, product_images.image as primary_image, users.name as sales_name, users.phone as sales_phone')
                    ->join('products', 'products.id = carts.product_id')
                    ->join('product_images', 'product_images.product_id = products.id AND product_images.is_primary = 1', 'left')
                    ->join('users', 'users.id = products.sales_id', 'left')
                    ->where('carts.user_id', $userId)
                    ->findAll();
    }

    /**
     * Get total number of items in cart for a user.
     */
    public function getCartCount(int $userId): int
    {
        return (int) $this->selectSum('qty')
                          ->where('user_id', $userId)
                          ->get()
                          ->getRow()
                          ->qty ?? 0;
    }

    /**
     * Get a specific cart item for a user and product.
     */
    public function getCartItem(int $userId, int $productId): ?array
    {
        return $this->where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->first();
    }
}
