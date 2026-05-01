<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\CartModel;

class Product extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $cartModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->cartModel     = new CartModel();
    }

    /**
     * Catalog Page — list all products with optional filters
     */
    public function index()
    {
        $categorySlug = $this->request->getGet('category');
        $search       = $this->request->getGet('q');
        $sort         = $this->request->getGet('sort') ?? 'newest';

        $builder = $this->productModel
            ->select('products.*, categories.name as category_name, categories.slug as category_slug, product_images.image as primary_image, brands.name as brand_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('brands', 'brands.id = products.brand_id', 'left')
            ->join('product_images', 'product_images.product_id = products.id AND product_images.is_primary = 1', 'left')
            ->where('products.status', 'published');

        if ($categorySlug) {
            $builder->where('categories.slug', $categorySlug);
        }

        if ($search) {
            $builder->groupStart()
                ->like('products.name', $search)
                ->orLike('products.description', $search)
                ->groupEnd();
        }

        switch ($sort) {
            case 'price_low':
                $builder->orderBy('products.price', 'ASC');
                break;
            case 'price_high':
                $builder->orderBy('products.price', 'DESC');
                break;
            case 'popular':
                $builder->orderBy('products.is_featured', 'DESC');
                break;
            default:
                $builder->orderBy('products.created_at', 'DESC');
        }

        $data['products']      = $builder->findAll();
        $data['categories']    = $this->categoryModel->where('is_active', 1)->findAll();
        $data['categorySlug']  = $categorySlug;
        $data['search']        = $search;
        $data['sort']          = $sort;
        $cartCount = 0;
        if (session()->get('isLoggedIn')) {
            $cartCount = $this->cartModel->getCartCount((int) session()->get('id'));
        } else {
            $guestCart = session()->get('guest_cart') ?? [];
            foreach ($guestCart as $qty) {
                $cartCount += $qty;
            }
        }
        
        $data['cartCount']     = $cartCount;
        return view('product/catalog', $data);
    }

    /**
     * Product Detail Page — by slug
     */
    public function detail(string $slug)
    {
        $product = $this->productModel
            ->select('products.*, categories.name as category_name, categories.slug as category_slug, brands.name as brand_name, users.phone as sales_phone, users.name as sales_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('brands', 'brands.id = products.brand_id', 'left')
            ->join('users', 'users.id = products.sales_id', 'left')
            ->where('products.slug', $slug)
            ->where('products.status', 'published')
            ->first();

        if (!$product) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Produk tidak ditemukan");
        }

        // Get relational data using the helper methods we created in ProductModel
        $product['images'] = $this->productModel->getImages($product['id']);
        $product['variants'] = $this->productModel->getVariants($product['id']);
        $product['marketplaces'] = $this->productModel->getMarketplaces($product['id']);

        // Related products — same category, exclude current
        $related = $this->productModel
            ->select('products.*, categories.name as category_name, product_images.image as primary_image')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('product_images', 'product_images.product_id = products.id AND product_images.is_primary = 1', 'left')
            ->where('products.category_id', $product['category_id'])
            ->where('products.id !=', $product['id'])
            ->where('products.status', 'published')
            ->limit(4)
            ->findAll();
        // Cart data fetching
        $cartCount = 0;
        $cartItems = [];
        $productCartQty = 0;
        if (session()->get('isLoggedIn')) {
            $userId = (int) session()->get('id');
            $cartCount = $this->cartModel->getCartCount($userId);
            $cartItems = $this->cartModel->getCartByUser($userId);
            
            $item = $this->cartModel->getCartItem($userId, $product['id']);
            if ($item) {
                $productCartQty = $item['qty'];
            }
        } else {
            $guestCart = session()->get('guest_cart') ?? [];
            if (!empty($guestCart)) {
                foreach ($guestCart as $productId => $qty) {
                    $cartCount += $qty;
                    if ($productId == $product['id']) {
                        $productCartQty = $qty;
                    }
                    
                    // Fetch basic product info for the checkout modal summary
                    $p = $this->productModel->select('products.*')->where('id', $productId)->first();
                    if ($p) {
                         $cartItems[] = [
                            'id' => $productId,
                            'product_id' => $productId,
                            'qty' => $qty,
                            'name' => $p['name'],
                            'price' => $p['price'],
                            'discount_price' => $p['discount_price']
                        ];
                    }
                }
            }
        }

        $data = [
            'product'   => $product,
            'related'   => $related,
            'cartCount' => $cartCount,
            'cartItems' => $cartItems,
            'productCartQty' => $productCartQty,
        ];

        return view('product/detail', $data);
    }
}
