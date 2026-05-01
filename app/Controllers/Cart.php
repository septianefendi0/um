<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\ProductModel;

class Cart extends BaseController
{
    protected $cartModel;
    protected $productModel;

    public function __construct()
    {
        $this->cartModel = new CartModel();
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        $categoryModel = new \App\Models\CategoryModel();
        $cartItems = [];
        $cartCount = 0;

        if (session()->get('isLoggedIn')) {
            $userId = session()->get('id');
            $cartItems = $this->cartModel->getCartByUser($userId);
            $cartCount = $this->cartModel->getCartCount($userId);
        } else {
            $guestCart = session()->get('guest_cart') ?? [];
            if (!empty($guestCart)) {
                foreach ($guestCart as $productId => $qty) {
                    $product = $this->productModel
                        ->select('products.*, product_images.image as primary_image, users.name as sales_name, users.phone as sales_phone')
                        ->join('product_images', 'product_images.product_id = products.id AND product_images.is_primary = 1', 'left')
                        ->join('users', 'users.id = products.sales_id', 'left')
                        ->where('products.id', $productId)
                        ->first();
                    
                    if ($product) {
                        $cartItems[] = [
                            'id' => $productId, // Treat product ID as cart ID for guest
                            'product_id' => $productId,
                            'qty' => $qty,
                            'name' => $product['name'],
                            'price' => $product['price'],
                            'discount_price' => $product['discount_price'],
                            'slug' => $product['slug'],
                            'stock' => $product['stock'],
                            'primary_image' => $product['primary_image'],
                            'sales_id' => $product['sales_id'],
                            'sales_name' => $product['sales_name'],
                            'sales_phone' => $product['sales_phone']
                        ];
                        $cartCount += $qty;
                    }
                }
            }
        }

        $data = [
            'cartItems' => $cartItems,
            'cartCount' => $cartCount,
            'categories'=> $categoryModel->where('is_active', 1)->findAll()
        ];

        return view('cart/index', $data);
    }

    public function updateQty($cartId)
    {
        $action = $this->request->getPost('action'); // 'plus' or 'minus'
        
        if (session()->get('isLoggedIn')) {
            $userId = session()->get('id');
            $item = $this->cartModel->find($cartId);
            
            if (!$item || $item['user_id'] != $userId) {
                return redirect()->back()->with('error', 'Item keranjang tidak valid.');
            }

            $newQty = $item['qty'];
            if ($action === 'plus') {
                $newQty++;
            } elseif ($action === 'minus' && $newQty > 1) {
                $newQty--;
            }

            $this->cartModel->update($cartId, ['qty' => $newQty]);
        } else {
            $guestCart = session()->get('guest_cart') ?? [];
            if (isset($guestCart[$cartId])) {
                if ($action === 'plus') {
                    $guestCart[$cartId]++;
                } elseif ($action === 'minus' && $guestCart[$cartId] > 1) {
                    $guestCart[$cartId]--;
                }
                session()->set('guest_cart', $guestCart);
            }
        }

        return redirect()->back();
    }

    public function add()
    {
        $productId = $this->request->getPost('product_id');
        $qty = (int) $this->request->getPost('qty') ?: 1;

        if (session()->get('isLoggedIn')) {
            $userId = session()->get('id');
            $existingItem = $this->cartModel->getCartItem($userId, $productId);

            if ($existingItem) {
                $this->cartModel->update($existingItem['id'], [
                    'qty' => $existingItem['qty'] + $qty
                ]);
            } else {
                $this->cartModel->insert([
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'qty' => $qty
                ]);
            }
        } else {
            $guestCart = session()->get('guest_cart') ?? [];
            if (isset($guestCart[$productId])) {
                $guestCart[$productId] += $qty;
            } else {
                $guestCart[$productId] = $qty;
            }
            session()->set('guest_cart', $guestCart);
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function remove($cartId)
    {
        if (session()->get('isLoggedIn')) {
            $this->cartModel->delete($cartId);
        } else {
            $guestCart = session()->get('guest_cart') ?? [];
            if (isset($guestCart[$cartId])) {
                unset($guestCart[$cartId]);
                session()->set('guest_cart', $guestCart);
            }
        }

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
