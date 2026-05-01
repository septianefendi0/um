<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\CartModel;
use App\Models\PromotionModel;

class Home extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $cartModel;
    protected $promotionModel;

    public function __construct()
    {
        $this->productModel    = new ProductModel();
        $this->categoryModel   = new CategoryModel();
        $this->cartModel       = new CartModel();
        $this->promotionModel  = new PromotionModel();
    }

    public function index(): string
    {
        $productsByCategory = [];
        $categories = $this->categoryModel->where('is_active', 1)->findAll();

        foreach ($categories as $cat) {
            $catProducts = $this->productModel
                ->select('products.*, categories.name as category_name, categories.slug as category_slug, product_images.image as primary_image, brands.name as brand_name')
                ->join('categories', 'categories.id = products.category_id', 'left')
                ->join('brands', 'brands.id = products.brand_id', 'left')
                ->join('product_images', 'product_images.product_id = products.id AND product_images.is_primary = 1', 'left')
                ->where('products.status', 'published')
                ->where('products.category_id', $cat['id'])
                ->orderBy('products.created_at', 'DESC')
                ->limit(8)
                ->findAll();
            
            if (!empty($catProducts)) {
                $productsByCategory[] = [
                    'category' => $cat,
                    'products' => $catProducts
                ];
            }
        }

        // Featured products (max 3 for horizontal section)
        $featuredProducts = $this->productModel
            ->select('products.*, categories.name as category_name, product_images.image as primary_image, brands.name as brand_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('brands', 'brands.id = products.brand_id', 'left')
            ->join('product_images', 'product_images.product_id = products.id AND product_images.is_primary = 1', 'left')
            ->where('products.status', 'published')
            ->where('products.is_featured', 1)
            ->orderBy('products.created_at', 'DESC')
            ->limit(3)
            ->findAll();

        // All active categories
        $categories = $this->categoryModel->where('is_active', 1)->findAll();

        // Cart count for logged in user or guest
        $cartCount = 0;
        if (session()->get('isLoggedIn')) {
            $cartCount = $this->cartModel->getCartCount((int) session()->get('id'));
        } else {
            $guestCart = session()->get('guest_cart') ?? [];
            foreach ($guestCart as $qty) {
                $cartCount += $qty;
            }
        }

        // Promotions
        $promotions = $this->promotionModel
            ->where('end_date >=', date('Y-m-d H:i:s'))
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('home', compact('productsByCategory', 'featuredProducts', 'categories', 'cartCount', 'promotions'));
    }

    // Legacy route — redirects to new product detail URL
    public function detail(): string
    {
        return view('product_detail');
    }
}
