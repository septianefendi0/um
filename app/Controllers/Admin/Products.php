<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\BrandModel;
use App\Models\ProductImageModel;
use App\Models\ProductVariantModel;
use App\Models\ProductMarketplaceModel;
use App\Models\MarketplaceModel;
use App\Models\UserModel;

class Products extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $brandModel;
    protected $userModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->brandModel = new BrandModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $brandId = session()->get('role') == 'seller' ? session()->get('brand_id') : null;
        $data['products'] = $this->productModel->getProductsWithCategory($brandId);
        return view('admin/products/index', $data);
    }

    public function create()
    {
        $data['categories'] = $this->categoryModel->where('is_active', 1)->findAll();
        
        if (session()->get('role') == 'seller') {
            $brandId = session()->get('brand_id');
            $data['brands'] = $this->brandModel->where('id', $brandId)->findAll();
        } else {
            $data['brands'] = $this->brandModel->findAll();
        }
        
        $data['salesUsers'] = $this->userModel->where('role', 'sales')->findAll();
        
        $marketplaceModel = new MarketplaceModel();
        $data['marketplaces'] = $marketplaceModel->findAll();

        return view('admin/products/create', $data);
    }

    public function store()
    {
        $rules = [
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'weight' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $slug = url_title($this->request->getPost('name'), '-', true);

        $brandId = session()->get('role') == 'seller' ? session()->get('brand_id') : $this->request->getPost('brand_id');

        // Save main product data
        $productId = $this->productModel->insert([
            'category_id' => $this->request->getPost('category_id'),
            'brand_id' => $brandId ?: null,
            'sales_id' => $this->request->getPost('sales_id') ?: null,
            'name' => $this->request->getPost('name'),
            'slug' => $slug,
            'short_description' => $this->request->getPost('short_description'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'discount_price' => $this->request->getPost('discount_price') ?: null,
            'stock' => $this->request->getPost('stock'),
            'weight' => $this->request->getPost('weight'),
            'is_new' => $this->request->getPost('is_new') ? 1 : 0,
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
            'status' => $this->request->getPost('status') ?: 'published'
        ]);

        // Process images
        $imageModel = new ProductImageModel();
        if ($imagefiles = $this->request->getFiles()) {
            if (isset($imagefiles['images'])) {
                $isPrimary = 1;
                foreach ($imagefiles['images'] as $img) {
                    if ($img->isValid() && ! $img->hasMoved()) {
                        $newName = $img->getRandomName();
                        $img->move('uploads/products/', $newName);
                        
                        $imageModel->insert([
                            'product_id' => $productId,
                            'image' => $newName,
                            'is_primary' => $isPrimary
                        ]);
                        $isPrimary = 0;
                    }
                }
            }
        }
        
        // Ensure at least one default if no images uploaded
        $existingImages = $imageModel->where('product_id', $productId)->countAllResults();
        if ($existingImages == 0) {
            $imageModel->insert([
                'product_id' => $productId,
                'image' => 'default.png',
                'is_primary' => 1
            ]);
        }

        // Marketplaces simple handle
        $marketplaces = $this->request->getPost('marketplaces'); 
        if (!empty($marketplaces) && is_array($marketplaces)) {
            $productMarketplaceModel = new ProductMarketplaceModel();
            foreach ($marketplaces as $mpId => $url) {
                if (!empty($url)) {
                    $productMarketplaceModel->insert([
                        'product_id' => $productId,
                        'marketplace_id' => $mpId,
                        'url' => $url
                    ]);
                }
            }
        }

        // Variants simple handle (e.g. format: "Red:10, Blue:5")
        $variantsRaw = $this->request->getPost('variants');
        if (!empty($variantsRaw)) {
            $variantModel = new ProductVariantModel();
            $varLines = explode(',', $variantsRaw);
            foreach ($varLines as $line) {
                $parts = explode(':', trim($line));
                if (count($parts) == 2) {
                    $variantModel->insert([
                        'product_id' => $productId,
                        'color' => trim($parts[0]),
                        'stock' => (int)trim($parts[1])
                    ]);
                }
            }
        }

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['product'] = $this->productModel->find($id);
        $data['categories'] = $this->categoryModel->where('is_active', 1)->findAll();
        $data['brands'] = $this->brandModel->findAll();
        $data['salesUsers'] = $this->userModel->where('role', 'sales')->findAll();
        
        $marketplaceModel = new MarketplaceModel();
        $data['marketplaces'] = $marketplaceModel->findAll();

        if (empty($data['product'])) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan');
        }

        // Ownership check for seller
        if (session()->get('role') == 'seller' && $data['product']['brand_id'] != session()->get('brand_id')) {
            return redirect()->to('/admin/products')->with('error', 'Anda tidak memiliki akses ke produk ini');
        }

        if (session()->get('role') == 'seller') {
            $brandId = session()->get('brand_id');
            $data['brands'] = $this->brandModel->where('id', $brandId)->findAll();
        } else {
            $data['brands'] = $this->brandModel->findAll();
        }

        // Fetch existing variants to display as a comma-separated string
        $variants = $this->productModel->getVariants($id);
        $variantStr = [];
        foreach($variants as $v) {
            $variantStr[] = $v['color'] . ':' . $v['stock'];
        }
        $data['product']['variants_str'] = implode(', ', $variantStr);

        // Fetch existing marketplaces
        $productMarketplaces = $this->productModel->getMarketplaces($id);
        $mpMap = [];
        foreach($productMarketplaces as $pm) {
            $mpMap[$pm['marketplace_id']] = $pm['url'];
        }
        $data['product']['marketplaces_map'] = $mpMap;

        return view('admin/products/edit', $data);
    }

    public function update($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan');
        
        // Ownership check
        if (session()->get('role') == 'seller' && $product['brand_id'] != session()->get('brand_id')) {
            return redirect()->to('/admin/products')->with('error', 'Akses ditolak');
        }

        $slug = url_title($this->request->getPost('name'), '-', true);
        $brandId = session()->get('role') == 'seller' ? session()->get('brand_id') : $this->request->getPost('brand_id');

        $this->productModel->update($id, [
            'category_id' => $this->request->getPost('category_id'),
            'brand_id' => $brandId ?: null,
            'sales_id' => $this->request->getPost('sales_id') ?: null,
            'name' => $this->request->getPost('name'),
            'slug' => $slug,
            'short_description' => $this->request->getPost('short_description'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'discount_price' => $this->request->getPost('discount_price') ?: null,
            'stock' => $this->request->getPost('stock'),
            'weight' => $this->request->getPost('weight'),
            'is_new' => $this->request->getPost('is_new') ? 1 : 0,
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
            'status' => $this->request->getPost('status')
        ]);

        // Process new images
        $imageModel = new ProductImageModel();
        if ($imagefiles = $this->request->getFiles()) {
            if (isset($imagefiles['images'])) {
                foreach ($imagefiles['images'] as $img) {
                    if ($img->isValid() && ! $img->hasMoved()) {
                        $newName = $img->getRandomName();
                        $img->move('uploads/products/', $newName);
                        
                        // Check if product already has primary image
                        $hasPrimary = $imageModel->where('product_id', $id)->where('is_primary', 1)->first();
                        $isPrimary = $hasPrimary ? 0 : 1;

                        $imageModel->insert([
                            'product_id' => $id,
                            'image' => $newName,
                            'is_primary' => $isPrimary
                        ]);
                    }
                }
            }
        }

        // Handle Marketplaces
        $marketplaces = $this->request->getPost('marketplaces'); 
        $productMarketplaceModel = new ProductMarketplaceModel();
        // Clear old ones first for simplicity
        $productMarketplaceModel->where('product_id', $id)->delete();
        if (!empty($marketplaces) && is_array($marketplaces)) {
            foreach ($marketplaces as $mpId => $url) {
                if (!empty($url)) {
                    $productMarketplaceModel->insert([
                        'product_id' => $id,
                        'marketplace_id' => $mpId,
                        'url' => $url
                    ]);
                }
            }
        }

        // Handle Variants
        $variantsRaw = $this->request->getPost('variants');
        $variantModel = new ProductVariantModel();
        // Clear old ones first
        $variantModel->where('product_id', $id)->delete();
        if (!empty($variantsRaw)) {
            $varLines = explode(',', $variantsRaw);
            foreach ($varLines as $line) {
                $parts = explode(':', trim($line));
                if (count($parts) == 2) {
                    $variantModel->insert([
                        'product_id' => $id,
                        'color' => trim($parts[0]),
                        'stock' => (int)trim($parts[1])
                    ]);
                }
            }
        }

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui');
    }

    public function delete($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan');

        // Ownership check
        if (session()->get('role') == 'seller' && $product['brand_id'] != session()->get('brand_id')) {
            return redirect()->to('/admin/products')->with('error', 'Akses ditolak');
        }

        $this->productModel->delete($id);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus');
    }

    public function export_format()
    {
        $filename = 'format_import_produk.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; "); 
        
        $file = fopen('php://output', 'w');
        
        $marketplaceModel = new \App\Models\MarketplaceModel();
        $mps = $marketplaceModel->findAll();
        
        $header = ['name', 'category_id', 'brand_id', 'sales_id', 'short_description', 'description', 'price', 'discount_price', 'stock', 'weight', 'is_new', 'is_featured', 'status'];
        foreach($mps as $mp) {
            $header[] = 'mp_' . strtolower(str_replace(' ', '_', $mp['name']));
        }
        fputcsv($file, $header);
        
        // Example row
        $example = ['Nama Produk Contoh', '1', '', '', 'Ini desc singkat', 'Ini desc panjang', '150000', '140000', '50', '200', '1', '0', 'published'];
        foreach($mps as $mp) {
            $example[] = 'https://' . strtolower(str_replace(' ', '', $mp['name'])) . '.com/contoh_toko/produk_1';
        }
        fputcsv($file, $example);
        
        fclose($file);
        exit;
    }

    public function export()
    {
        $filename = 'data_produk_'.date('Ymd').'.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; "); 
        
        $products = $this->productModel->findAll();
        $file = fopen('php://output', 'w');
        
        $marketplaceModel = new \App\Models\MarketplaceModel();
        $mps = $marketplaceModel->findAll();

        $header = ['id', 'category_id', 'brand_id', 'sales_id', 'name', 'slug', 'short_description', 'description', 'price', 'discount_price', 'stock', 'weight', 'is_new', 'is_featured', 'status', 'created_at', 'updated_at'];
        foreach($mps as $mp) {
            $header[] = 'mp_' . strtolower(str_replace(' ', '_', $mp['name']));
        }
        fputcsv($file, $header);
        
        foreach ($products as $p) {
            $row = [
                $p['id'], $p['category_id'], $p['brand_id'], $p['sales_id'], 
                $p['name'], $p['slug'], $p['short_description'], $p['description'], 
                $p['price'], $p['discount_price'], $p['stock'], $p['weight'], 
                $p['is_new'], $p['is_featured'], $p['status'], 
                $p['created_at'], $p['updated_at']
            ];
            
            $prodMps = $this->productModel->getMarketplaces($p['id']);
            $mpMap = [];
            foreach($prodMps as $pm) {
                $mpMap[$pm['marketplace_id']] = $pm['url'];
            }
            
            foreach($mps as $mp) {
                $row[] = isset($mpMap[$mp['id']]) ? $mpMap[$mp['id']] : '';
            }
            
            fputcsv($file, $row);
        }
        
        fclose($file);
        exit;
    }

    public function import()
    {
        $file = $this->request->getFile('file_csv');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($file->getClientExtension() == 'csv') {
                $filepath = $file->getTempName();
                $handle = fopen($filepath, "r");
                $header = fgetcsv($handle, 1000, ","); // skip header
                
                $marketplaceModel = new \App\Models\MarketplaceModel();
                $mps = $marketplaceModel->findAll();
                
                $count = 0;
                while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    if (count($data) >= 13 && !empty(trim($data[0]))) { 
                        $slug = url_title($data[0], '-', true);
                        $catId = (int)$data[1] > 0 ? (int)$data[1] : 1;
                        
                        $insertData = [
                            'name' => $data[0],
                            'slug' => $slug,
                            'category_id' => $catId,
                            'brand_id' => empty($data[2]) ? null : $data[2],
                            'sales_id' => empty($data[3]) ? null : $data[3],
                            'short_description' => $data[4],
                            'description' => $data[5],
                            'price' => (float)$data[6],
                            'discount_price' => empty($data[7]) ? null : (float)$data[7],
                            'stock' => (int)$data[8],
                            'weight' => (int)$data[9],
                            'is_new' => (int)$data[10],
                            'is_featured' => (int)$data[11],
                            'status' => empty($data[12]) ? 'published' : $data[12]
                        ];
                        
                        $productId = $this->productModel->insert($insertData);
                        
                        $imageModel = new ProductImageModel();
                        $imageModel->insert([
                            'product_id' => $productId,
                            'image' => 'default.png',
                            'is_primary' => 1
                        ]);
                        
                        $productMarketplaceModel = new ProductMarketplaceModel();
                        $mpColIndex = 13;
                        foreach($mps as $index => $mp) {
                            $col = $mpColIndex + $index;
                            if(isset($data[$col]) && !empty(trim($data[$col]))) {
                                $productMarketplaceModel->insert([
                                    'product_id' => $productId,
                                    'marketplace_id' => $mp['id'],
                                    'url' => trim($data[$col])
                                ]);
                            }
                        }

                        $count++;
                    }
                }
                fclose($handle);
                return redirect()->to('/admin/products')->with('success', "Berhasil import $count produk dari file CSV.");
            } else {
                return redirect()->to('/admin/products')->with('error', 'Format file harus CSV.');
            }
        }
        return redirect()->to('/admin/products')->with('error', 'File tidak valid atau tidak ditemukan.');
    }
}
