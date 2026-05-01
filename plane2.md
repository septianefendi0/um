menggunakan CodeIgniter 4, backend untuk tampilan detail produk seperti gambar biasanya terdiri dari:

Database (tabel)

Model

Controller

Route

Response ke View / API

Saya buatkan skema yang cocok dengan struktur CI4.

1. Skema Database
Tabel categories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    slug VARCHAR(100),
    created_at DATETIME,
    updated_at DATETIME
);
Tabel products
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(150),
    slug VARCHAR(150),
    short_description TEXT,
    description TEXT,
    price INT,
    discount_price INT,
    stock INT,
    image VARCHAR(255),
    is_new BOOLEAN DEFAULT 0,
    created_at DATETIME,
    updated_at DATETIME
);
Tabel product_images (opsional jika multi gambar)
CREATE TABLE product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    image_url VARCHAR(255),
    is_primary BOOLEAN DEFAULT 0
);
Tabel related_products
CREATE TABLE related_products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    related_product_id INT
);
2. Model (CI4)
ProductModel.php
<?php

namespace App\Models;
use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'discount_price',
        'stock',
        'image',
        'is_new'
    ];

    public function getProductBySlug($slug)
    {
        return $this->where('slug', $slug)->first();
    }

    public function getRelatedProducts($productId)
    {
        return $this->db->table('related_products')
            ->select('products.*')
            ->join('products', 'products.id = related_products.related_product_id')
            ->where('related_products.product_id', $productId)
            ->get()
            ->getResult();
    }
}
3. Controller
ProductController.php
<?php

namespace App\Controllers;

use App\Models\ProductModel;

class ProductController extends BaseController
{
    public function detail($slug)
    {
        $productModel = new ProductModel();

        $product = $productModel->getProductBySlug($slug);

        if (!$product) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }

        $related = $productModel->getRelatedProducts($product['id']);

        $data = [
            'product' => $product,
            'relatedProducts' => $related
        ];

        return view('product/detail', $data);
    }
}
4. Routes

Tambahkan di app/Config/Routes.php

$routes->get('product/(:segment)', 'ProductController::detail/$1');

Contoh URL:

/product/sepatu-running-murah
5. Struktur Folder CI4
app
 ├── Controllers
 │    └── ProductController.php
 │
 ├── Models
 │    └── ProductModel.php
 │
 ├── Views
 │    └── product
 │         └── detail.php
6. Data yang Dikirim ke View

Di detail.php kamu bisa panggil:

<?= $product['name'] ?>
<?= $product['price'] ?>
<?= $product['discount_price'] ?>
<?= $product['description'] ?>

Loop produk terkait:

<?php foreach($relatedProducts as $item): ?>

<?= $item->name ?>
<?= $item->price ?>

<?php endforeach; ?>
7. Tombol di Halaman

Untuk tombol pada gambar:

Tambah ke Keranjang
POST /cart/add
Checkout via Chat
https://wa.me/628xxxx?text=Saya ingin membeli Sepatu Running Murah

💡 Kalau kamu mau, saya juga bisa buatkan:

Struktur database e-commerce CI4 lengkap (15+ tabel)

CRUD Admin Produk (CodeIgniter 4)

Fitur Keranjang + Checkout WhatsApp

Sistem Marketplace button seperti di gambar

Bisa sekalian saya buatkan mini e-commerce CodeIgniter 4 yang siap pakai.

Berikut saya buatkan arsitektur backend e-commerce lengkap untuk CodeIgniter 4 yang mencakup:

Struktur database (15+ tabel)

CRUD Admin Produk

Keranjang Belanja

Checkout WhatsApp

Tombol Marketplace seperti pada gambar

Ini adalah struktur yang realistis dipakai di production.

1. Struktur Database E-Commerce (17 Tabel)
1️⃣ users
CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
password VARCHAR(255),
role ENUM('admin','customer'),
created_at DATETIME,
updated_at DATETIME
);
2️⃣ categories
CREATE TABLE categories (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
slug VARCHAR(100),
created_at DATETIME
);
3️⃣ brands
CREATE TABLE brands (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
slug VARCHAR(100)
);
4️⃣ products
CREATE TABLE products (
id INT AUTO_INCREMENT PRIMARY KEY,
category_id INT,
brand_id INT,
name VARCHAR(150),
slug VARCHAR(150),
short_description TEXT,
description TEXT,
price INT,
discount_price INT,
stock INT,
weight INT,
is_new BOOLEAN DEFAULT 0,
created_at DATETIME,
updated_at DATETIME
);
5️⃣ product_images
CREATE TABLE product_images (
id INT AUTO_INCREMENT PRIMARY KEY,
product_id INT,
image VARCHAR(255),
is_primary BOOLEAN DEFAULT 0
);
6️⃣ product_variants
CREATE TABLE product_variants (
id INT AUTO_INCREMENT PRIMARY KEY,
product_id INT,
size VARCHAR(10),
color VARCHAR(50),
stock INT
);
7️⃣ product_tags
CREATE TABLE product_tags (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100)
);
8️⃣ product_tag_relations
CREATE TABLE product_tag_relations (
product_id INT,
tag_id INT
);
9️⃣ related_products
CREATE TABLE related_products (
id INT AUTO_INCREMENT PRIMARY KEY,
product_id INT,
related_product_id INT
);

Digunakan untuk "Produk Terkait" di halaman detail.

2. Tabel Keranjang Belanja
10️⃣ carts
CREATE TABLE carts (
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
created_at DATETIME
);
11️⃣ cart_items
CREATE TABLE cart_items (
id INT AUTO_INCREMENT PRIMARY KEY,
cart_id INT,
product_id INT,
qty INT,
price INT
);
3. Tabel Order
12️⃣ orders
CREATE TABLE orders (
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
total INT,
status ENUM('pending','paid','cancel'),
created_at DATETIME
);
13️⃣ order_items
CREATE TABLE order_items (
id INT AUTO_INCREMENT PRIMARY KEY,
order_id INT,
product_id INT,
qty INT,
price INT
);
4. Tabel Marketplace

Digunakan untuk tombol:

Tokopedia

Shopee

Lazada

14️⃣ marketplaces
CREATE TABLE marketplaces (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(50),
icon VARCHAR(100)
);
15️⃣ product_marketplaces
CREATE TABLE product_marketplaces (
id INT AUTO_INCREMENT PRIMARY KEY,
product_id INT,
marketplace_id INT,
url VARCHAR(255)
);

Contoh data:

product	marketplace	url
Sepatu	Shopee	shopee.link/xxxx
5. Tabel Diskon
16️⃣ discounts
CREATE TABLE discounts (
id INT AUTO_INCREMENT PRIMARY KEY,
product_id INT,
type ENUM('percent','price'),
value INT,
start_date DATETIME,
end_date DATETIME
);
6. Tabel Review
17️⃣ reviews
CREATE TABLE reviews (
id INT AUTO_INCREMENT PRIMARY KEY,
product_id INT,
user_id INT,
rating INT,
comment TEXT,
created_at DATETIME
);
7. CRUD Admin Produk (CI4)

Controller:

app/Controllers/Admin/ProductController.php
Method
index()      -> list produk
create()     -> form tambah
store()      -> simpan
edit()       -> form edit
update()     -> update produk
delete()     -> hapus

Contoh fungsi store()

public function store()
{
$model = new ProductModel();

$data = [
'name' => $this->request->getPost('name'),
'slug' => url_title($this->request->getPost('name')),
'price' => $this->request->getPost('price'),
'discount_price' => $this->request->getPost('discount_price'),
'description' => $this->request->getPost('description'),
];

$model->insert($data);

return redirect()->to('/admin/products');
}
8. Fitur Keranjang (Cart)

Controller:

CartController
Tambah ke keranjang
public function add()
{
$cartModel = new CartModel();
$itemModel = new CartItemModel();

$cart = $cartModel->where('user_id', session()->get('user_id'))->first();

$itemModel->insert([
'cart_id' => $cart['id'],
'product_id' => $this->request->getPost('product_id'),
'qty' => 1,
'price' => $this->request->getPost('price')
]);
}
9. Checkout WhatsApp

Format link:

https://wa.me/628123456789

Pesan otomatis:

Halo saya ingin membeli:

Sepatu Running Murah
Qty : 1
Harga : Rp 250.000

Contoh CI4:

$message = "Halo saya ingin membeli:%0A";
$message .= $product['name']."%0A";
$message .= "Qty: 1";

$url = "https://wa.me/628123456789?text=".$message;
10. Tombol Marketplace

Query marketplace:

SELECT marketplaces.name, product_marketplaces.url
FROM product_marketplaces
JOIN marketplaces
ON marketplaces.id = product_marketplaces.marketplace_id
WHERE product_id = 1

Output frontend:

[Beli di Shopee]
[Beli di Tokopedia]
[Beli di Lazada]
11. Struktur Folder CI4 (Best Practice)
app
 ├── Controllers
 │   ├── ProductController
 │   ├── CartController
 │   └── Admin
 │       └── ProductController
 │
 ├── Models
 │   ├── ProductModel
 │   ├── CategoryModel
 │   ├── CartModel
 │   └── OrderModel
 │
 ├── Views
 │   ├── product
 │   │    └── detail.php
 │   ├── cart
 │   │    └── index.php
 │   └── admin
 │        └── products