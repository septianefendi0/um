<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'category_id', 'brand_id', 'sales_id', 'name', 'slug', 'short_description', 'description', 
        'price', 'discount_price', 'stock', 'weight', 'is_new', 'is_featured', 
        'status', 'created_at', 'updated_at'
    ];
    protected $useTimestamps = true;

    // Helper to get product images
    public function getImages(int $productId): array
    {
        return db_connect()->table('product_images')->where('product_id', $productId)->get()->getResultArray();
    }

    // Helper to get variants
    public function getVariants(int $productId): array
    {
        return db_connect()->table('product_variants')->where('product_id', $productId)->get()->getResultArray();
    }

    // Helper to get marketplaces
    public function getMarketplaces(int $productId): array
    {
        return db_connect()->table('product_marketplaces')
            ->select('product_marketplaces.*, marketplaces.name, marketplaces.icon')
            ->join('marketplaces', 'marketplaces.id = product_marketplaces.marketplace_id')
            ->where('product_id', $productId)
            ->get()->getResultArray();
    }

    // Helper to get related products
    public function getRelatedProducts(int $productId): array
    {
        return db_connect()->table('related_products')
            ->select('products.*')
            ->join('products', 'products.id = related_products.related_product_id')
            ->where('related_products.product_id', $productId)
            ->get()->getResultArray();
    }

    public function getProductsWithCategory($brandId = null)
    {
        $builder = $this->select('products.*, categories.name as category_name, brands.name as brand_name')
                        ->join('categories', 'categories.id = products.category_id', 'left')
                        ->join('brands', 'brands.id = products.brand_id', 'left');
        
        if ($brandId !== null) {
            $builder->where('products.brand_id', $brandId);
        }

        return $builder->findAll();
    }

    public function isOwner($productId, $brandId)
    {
        return $this->where('id', $productId)->where('brand_id', $brandId)->countAllResults() > 0;
    }
}
