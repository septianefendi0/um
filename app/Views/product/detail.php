<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($product['name']) ?> - UM MART</title>
    <meta name="description" content="<?= esc($product['short_description'] ?? $product['name']) ?>">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('favicon.ico') ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .product-detail-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 30px;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .main-img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 8px;
            background: #f4f4f4;
            margin-bottom: 15px;
        }
        .thumbnail-list {
            display: flex;
            gap: 10px;
            overflow-x: auto;
        }
        .thumb-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            cursor: pointer;
            border: 2px solid transparent;
        }
        .thumb-img.active, .thumb-img:hover {
            border-color: var(--primary);
        }
        .detail-info h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        .detail-meta {
            display: flex;
            gap: 15px;
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .detail-price {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 20px;
        }
        .detail-old-price {
            font-size: 16px;
            color: #ccc;
            text-decoration: line-through;
            margin-left: 10px;
        }
        .detail-section {
            padding: 15px 0;
            border-top: 1px solid #eee;
        }
        .variant-select {
            padding: 10px;
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .marketplace-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #f8f9fa;
            color: #333;
            padding: 10px 15px;
            border-radius: 4px;
            text-decoration: none;
            border: 1px solid #ddd;
            transition: all 0.2s;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        .marketplace-btn:hover { background: #e9ecef; }
        .btn-wa { background: #25D366; border-color: #25D366; }
        .btn-wa:hover { background: #1ebe5d; }
        
        @media (max-width: 768px) {
            .product-detail-layout {
                grid-template-columns: 1fr;
            }
        }
        
        /* Quantity Counter Styles */
        .purchase-selector {
            margin: 25px 0;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        .qty-counter {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 15px 0;
        }
        .qty-btn {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            border: none;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
        }
        .qty-btn-minus {
            background-color: #ebedef;
            color: #9fa6b0;
        }
        .qty-btn-plus {
            background-color: #0088ff;
            color: white;
        }
        .qty-input-display {
            font-size: 16px;
            font-weight: 600;
            min-width: 30px;
            text-align: center;
            color: #333;
        }
        .stock-info {
            font-size: 15px;
            color: #333;
        }
        .stock-count {
            color: #42b549;
            font-weight: 700;
        }
        .min-order-note {
            font-size: 13px;
            color: #e74c3c;
            margin-top: 5px;
        }
    </style>

</head>
<body>

<?php
// WA Format Text
$waText = "Halo Admin UM MART,%0A%0ASaya tertarik dengan produk berikut:%0A%0A*".esc($product['name'])."*%0A";
if ($product['discount_price']) {
    $waText .= "Harga: Rp ".number_format($product['discount_price'], 0, ',', '.')."%0A";
} else {
    $waText .= "Harga: Rp ".number_format($product['price'], 0, ',', '.')."%0A";
}
$waText .= "Link: ".base_url('product/'.$product['slug'])."%0A%0AApakah stoknya masih tersedia?";
$waLink = "https://wa.me/6281234567890?text=".$waText;
?>

<!-- Navbar -->
<nav class="navbar-toko">
    <div class="container nav-toko-wrapper">
        <a href="<?= base_url('/') ?>" class="logo-toko">UM MART</a>
        
        <div class="kategori-dropdown">
            <span class="kat-btn">Kategori</span>
            <div class="kat-menu">
                <?php if(isset($categories) && !empty($categories)): ?>
                    <?php foreach($categories as $cat): ?>
                        <a href="<?= base_url('products?category='.$cat['slug']) ?>"><?= esc($cat['name']) ?></a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <a href="<?= base_url('products') ?>">Semua Produk</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="search-toko">
            <form action="<?= base_url('products') ?>" method="get" style="display:flex; width:100%;">
                <i class="fas fa-search search-icon-toko"></i>
                <input type="text" name="q" placeholder="Cari di UM MART..." value="<?= esc($_GET['q'] ?? '') ?>">
            </form>
        </div>

        <div class="nav-icons-toko">
            <a href="<?= base_url('cart') ?>" class="cart-icon-toko">
                <i class="fas fa-shopping-cart"></i>
                <?php if(isset($cartCount) && $cartCount > 0): ?>
                    <span class="cart-badge-toko"><?= $cartCount ?></span>
                <?php endif; ?>
            </a>
            
            <div class="divider-toko"></div>

            <a href="<?= base_url('promotions') ?>" class="btn-toko btn-toko-solid"><i class="fas fa-bullhorn"></i> Promosi</a>


        </div>
    </div>
</nav>

<div class="container">
    <div style="margin-top:20px; font-size: 14px; color: #7f8c8d;">
        <a href="<?= base_url('/') ?>" style="color:inherit;text-decoration:none;">Beranda</a> &rsaquo; 
        <a href="<?= base_url('products?category='.esc($product['category_slug'])) ?>" style="color:inherit;text-decoration:none;"><?= esc($product['category_name']) ?></a> &rsaquo; 
        <?= esc($product['name']) ?>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div style="background:#d4edda; color:#155724; padding:15px; border-radius:6px; margin-top:20px;">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:6px; margin-top:20px;">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="product-detail-layout flex-md-col" style="display: flex; gap: 40px; align-items: flex-start; padding: 20px 0;">
        <!-- Gallery Section -->
        <div class="w-100-md" style="flex: 1; max-width: 500px;">
            <?php 
                $primaryImgUrl = 'https://via.placeholder.com/600x600/f0f0f0/333?text='.urlencode($product['name']);
                if(!empty($product['images'])) {
                    foreach($product['images'] as $img) {
                        if($img['is_primary']) {
                            $primaryImgUrl = $img['image'] !== 'default.png' 
                                ? base_url('uploads/products/'.$img['image']) 
                                : $primaryImgUrl;
                            break;
                        }
                    }
                    if($primaryImgUrl === 'https://via.placeholder.com/600x600/f0f0f0/333?text='.urlencode($product['name'])) {
                        $primaryImgUrl = $product['images'][0]['image'] !== 'default.png'
                            ? base_url('uploads/products/'.$product['images'][0]['image'])
                            : $primaryImgUrl;
                    }
                }
            ?>
            <img src="<?= $primaryImgUrl ?>" id="mainImage" class="main-img" alt="<?= esc($product['name']) ?>" style="background: #f4f4f4; border-radius: 12px; width: 100%; aspect-ratio: 1/1; object-fit: cover; cursor: zoom-in;" onclick="openLightbox(this.src)">
            
            <?php if(!empty($product['images']) && count($product['images']) > 1): ?>
            <div class="thumbnail-list" style="display: flex; gap: 15px; margin-top: 15px; overflow-x: auto; padding-bottom: 5px; justify-content: flex-start;">
                <?php foreach($product['images'] as $key => $img): 
                    if($img['image'] === 'default.png') continue;
                    $url = base_url('uploads/products/'.$img['image']);
                ?>
                <img src="<?= $url ?>" class="thumb-img-sq" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 2px solid <?= $img['is_primary'] ? '#e74c3c' : 'transparent' ?>; cursor: pointer; transition: border-color 0.2s; background: #fdfdfd;" onclick="document.getElementById('mainImage').src='<?= $url ?>';document.querySelectorAll('.thumb-img-sq').forEach(el=>el.style.borderColor='transparent');this.style.borderColor='#e74c3c';" alt="Thumbnail">
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Info Section -->
        <div class="detail-info" style="padding-top: 10px;">
            <h1 style="font-size: 26px; color: #444; margin-bottom: 20px;"><?= esc($product['name']) ?></h1>
            
            <div class="detail-price" style="margin-bottom: 25px;">
                <?php if($product['discount_price']): ?>
                    <div style="color: #e74c3c; text-decoration: line-through; font-size: 16px; margin-bottom: 5px;">Rp <?= number_format($product['price'], 0, ',', '.') ?></div>
                    <div style="font-size: 26px; font-weight: 400; color: #555;">Rp <?= number_format($product['discount_price'], 0, ',', '.') ?></div>
                <?php else: ?>
                    <div style="font-size: 26px; font-weight: 400; color: #555;">Rp <?= number_format($product['price'], 0, ',', '.') ?></div>
                <?php endif; ?>
            </div>

            <p style="color:#666; font-size:16px; margin-bottom:30px; line-height: 1.6;"><?= nl2br(esc($product['short_description'])) ?></p>

            <!-- Varian (jika ada) -->
            <?php if(!empty($product['variants'])): ?>
                <div style="margin-bottom: 20px;">
                <label style="display:block;margin-bottom:8px;font-weight:600; color:#555;">Pilih Varian:</label>
                <select class="variant-select" id="variantSelect" style="border-radius: 6px;">
                    <?php foreach($product['variants'] as $var): ?>
                        <option value="<?= esc($var['color']) ?>" <?= $var['stock'] <= 0 ? 'disabled' : '' ?>>
                            <?= esc($var['color']) ?> <?= $var['size'] ? ' - '.esc($var['size']) : '' ?> (Sisa <?= $var['stock'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                </div>
            <?php endif; ?>


            <div class="purchase-selector">
                <div class="stock-info">
                    Stok tersedia <span class="stock-count"><?= $product['stock'] ?></span>
                </div>
                <div style="font-size: 15px; margin-top: 15px; font-weight: 500;">
                    Jumlah yang ingin dibeli
                </div>
                <div class="qty-counter">
                    <button type="button" class="qty-btn qty-btn-minus" id="detailMinusBtn" onclick="changeDetailQty(-1)">-</button>
                    <span class="qty-input-display" id="detailQtyDisplay">1</span>
                    <button type="button" class="qty-btn qty-btn-plus" id="detailPlusBtn" onclick="changeDetailQty(1)">+</button>
                </div>
                <div class="min-order-note">
                    Minimal pembelian mulai dari 1 barang
                </div>
            </div>

            <?php if($product['stock'] > 0): ?>
                <div style="display:flex; gap:12px; margin-top:20px; flex-wrap: wrap;">
                    <form action="<?= base_url('cart/add') ?>" method="post" style="flex:1; min-width: 160px; position:relative;" id="cartAddForm">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="qty" id="hiddenQtyInput" value="1">
                        <button type="submit" style="width:100%; padding: 12px 15px; background: #5cb85c; color: white; border: none; border-radius: 6px; font-weight: 600; font-size: 14px; cursor: pointer; display:flex; align-items:center; justify-content:center; gap:8px; position:relative;">
                            <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                        </button>
                        <?php if(isset($productCartQty) && $productCartQty > 0): ?>
                        <span style="position:absolute; top:-8px; right: -8px; background:#1b8f3a; color:white; border-radius:50%; width:20px; height:20px; font-size:11px; display:flex; align-items:center; justify-content:center; z-index:10; font-weight:bold;"><?= $productCartQty ?></span>
                        <?php endif; ?>
                    </form>
                    
                    <a href="<?= $waLink ?>" target="_blank" id="waCheckoutBtn" style="flex:1; min-width: 160px; text-align:center; padding: 12px 15px; background: #5bc0de; color: white; border: none; border-radius: 6px; font-weight: 600; font-size: 14px; text-decoration: none; display:flex; align-items:center; justify-content:center; gap:8px;">
                        <i class="fab fa-whatsapp"></i> Checkout via Chat
                    </a>
                    
                    <button type="button" onclick="document.getElementById('marketplaceModal').style.display='flex'" style="flex:1; min-width: 160px; text-align:center; padding: 12px 15px; background: #f0ad4e; color: white; border: none; border-radius: 6px; font-weight: 600; font-size: 14px; text-decoration: none; display:flex; align-items:center; justify-content:center; gap:8px; cursor:pointer;">
                        <i class="fas fa-shopping-cart"></i> Beli di Marketplace
                    </button>
                </div>
            <?php else: ?>
                <button class="btn" style="background:#ccc; width:100%; cursor:not-allowed; border-radius:6px; margin-top: 20px;" disabled>STOK HABIS</button>
            <?php endif; ?>

        </div>
    </div>

    <!-- Long Description Box -->
    <div style="background: #f8f9fa; border: 1px dashed #e2e2e2; border-radius: 8px; padding: 30px; margin-top: 20px;">
        <div style="line-height:1.8; color:#666; font-size: 15px;">
            <?= nl2br(esc($product['description'])) ?>
        </div>
    </div>

    <!-- Share -->
    <div style="margin-top: 20px; padding: 10px 0;">
        <a href="#" style="color:#555; text-decoration: none; font-weight: 700; font-size: 13px;"><i class="fas fa-share" style="margin-right:8px;"></i> BERBAGI</a>
    </div>

    <!-- Related Products -->
    <?php if(!empty($related)): ?>
    <div style="margin-top:50px;">
        <h3 style="margin-bottom:20px; font-weight:600; text-transform:uppercase;">Produk Terkait</h3>
        <div class="grid list-vertical grid-4">
            <?php foreach($related as $prod): 
                $imgSrc = !empty($prod['primary_image']) && $prod['primary_image'] !== 'default.png'
                    ? base_url('uploads/products/'.$prod['primary_image'])
                    : 'https://via.placeholder.com/300x200/f0f0f0/333?text='.urlencode($prod['name']);
            ?>
            <div class="card product-card flex-col">
                <a href="<?= base_url('product/'.$prod['slug']) ?>" style="text-decoration:none;color:inherit;">
                    <div class="product-img-cover">
                        <img src="<?= $imgSrc ?>" alt="<?= esc($prod['name']) ?>">
                    </div>
                    <div class="product-info-bottom">
                        <span class="cat-label"><?= esc(strtoupper($prod['category_name'])) ?></span>
                        <h4><?= esc($prod['name']) ?></h4>
                        <div class="price">
                            <?php if($prod['discount_price']): ?>
                                <span class="old-price">Rp <?= number_format($prod['price'], 0, ',', '.') ?></span>
                                <span class="new-price">Rp <?= number_format($prod['discount_price'], 0, ',', '.') ?></span>
                            <?php else: ?>
                                <span class="new-price" style="color:#000;">Rp <?= number_format($prod['price'], 0, ',', '.') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="footer" style="margin-top:60px;">
    <div class="footer-bottom">
        <p class="copyright">&copy; <?= date('Y') ?> - UM MART. All rights reserved.</p>
    </div>
</footer>

<!-- Floating Modal Checkout via Chat -->
<div id="checkoutModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:white; border-radius:8px; width:90%; max-width:500px; padding:25px; position:relative; max-height:90vh; overflow-y:auto; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
        <button onclick="document.getElementById('checkoutModal').style.display='none'" style="position:absolute; top: 10px; right:10px; background:#d35400; color:white; border:none; width:30px; height:30px; border-radius:50%; font-size:16px; cursor:pointer; display:flex; align-items:center; justify-content:center;">&times;</button>
        
        <h3 style="text-align:center; color:#555; font-size:18px; margin-bottom: 25px;">CHECKOUT VIA CHAT</h3>

        <div style="background:#f9f9f9; padding:15px; border-radius:6px; margin-bottom:20px;">
            <p style="font-weight:600; color:#555; margin-bottom:15px; font-size:14px;">Item di Keranjang:</p>
            
            <div id="cartItemsList">
                <!-- Cart items will be rendered here by JS -->
            </div>
            
            <div style="border-top:1px solid #ddd; padding-top:10px; margin-top:10px;">
                <p style="color:#e67e22; font-weight:bold; font-size:16px; margin:0;" id="cartTotalText">Total: Rp 0</p>
            </div>
        </div>

        <form id="checkoutForm">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:15px;">
                <input type="text" id="coNama" placeholder="Nama" required style="padding:10px; border:1px solid #ccc; border-radius:4px; font-size:14px;">
                <input type="text" id="coAlamat" placeholder="Alamat lengkap (Kecamatan dll)" required style="padding:10px; border:1px solid #ccc; border-radius:4px; font-size:14px;">
                <input type="email" id="coEmail" placeholder="Email" style="padding:10px; border:1px solid #ccc; border-radius:4px; font-size:14px;">
                <input type="text" id="coKota" placeholder="Kota" required style="padding:10px; border:1px solid #ccc; border-radius:4px; font-size:14px;">
            </div>

            <button type="submit" style="background:#2ecc71; color:white; border:none; padding:12px 20px; border-radius:6px; font-weight:bold; font-size:15px; cursor:pointer; display:inline-flex; align-items:center; gap:8px;">
                <i class="fab fa-whatsapp" style="font-size:18px;"></i> Chat Admin
            </button>
        </form>

        <div style="background:#fffcf5; border:1px dashed #e5c07b; padding:10px; border-radius:4px; margin-top:20px; color:#b8860b; font-size:13px; display:flex; align-items:center; gap:8px;">
            <i class="fas fa-exclamation-circle"></i> Harga belum termasuk ongkos kirim
        </div>
    </div>
</div>

<!-- Lightbox / Preview Modal -->
<div id="lightboxModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.85); z-index:10000; justify-content:center; align-items:center; flex-direction:column;">
    <button onclick="document.getElementById('lightboxModal').style.display='none'" style="position:absolute; top:20px; right:30px; background:transparent; color:white; border:none; font-size:40px; cursor:pointer;">&times;</button>
    <img id="lightboxImage" src="" style="max-width:90%; max-height:80vh; border-radius:8px; object-fit:contain; box-shadow: 0 5px 25px rgba(0,0,0,0.5);">
    <h3 style="color:white; margin-top:20px; text-align:center; font-weight:500; font-size: 20px;"><?= esc($product['name']) ?></h3>
</div>

<!-- Marketplace Modal -->
<div id="marketplaceModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:10001; justify-content:center; align-items:center;">
    <div style="background:white; border-radius:8px; width:90%; max-width:400px; padding:35px 25px 30px; position:relative; box-shadow: 0 4px 20px rgba(0,0,0,0.15); text-align:center; border-top: 5px dashed #f0ad4e;">
        <button onclick="document.getElementById('marketplaceModal').style.display='none'" style="position:absolute; top: -12px; right: -12px; background:#d35400; color:white; border:none; width:34px; height:34px; border-radius:50%; font-size:20px; font-weight:bold; cursor:pointer; display:flex; align-items:center; justify-content:center; box-shadow: 0 2px 5px rgba(0,0,0,0.3);">&times;</button>
        
        <h3 style="color:#555; font-size:18px; margin-bottom: 25px; text-transform:uppercase; letter-spacing: 1px;">BELI DI MARKETPLACE</h3>

        <div style="display:flex; gap:15px; justify-content:center; flex-wrap:wrap;">
            <?php if(!empty($product['marketplaces'])): ?>
                <?php foreach($product['marketplaces'] as $mp): ?>
                    <?php 
                        $bg = '#555';
                        if(stripos($mp['name'], 'tokopedia') !== false) $bg = '#40923e';
                        elseif(stripos($mp['name'], 'shopee') !== false) $bg = '#ee4d2d';
                        elseif(stripos($mp['name'], 'lazada') !== false) $bg = '#0f136e';
                        elseif(stripos($mp['name'], 'bukalapak') !== false) $bg = '#e31e52';
                        elseif(stripos($mp['name'], 'blibli') !== false) $bg = '#0085d0';
                    ?>
                    <a href="<?= esc($mp['url']) ?>" target="_blank" style="flex:1; min-width:130px; text-align:center; padding: 12px 15px; background: <?= $bg ?>; color: white; border: none; border-radius: 6px; font-weight: 600; font-size: 15px; text-decoration: none; display:flex; align-items:center; justify-content:center; gap:8px;">
                        <i class="fas fa-external-link-alt"></i> <?= esc($mp['name']) ?>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color:#777; font-size:14px; width:100%;">Belum tersedia di marketplace eksternal.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function openLightbox(src) {
        document.getElementById('lightboxImage').src = src;
        document.getElementById('lightboxModal').style.display = 'flex';
    }

    const currentProductParams = {
        name: "<?= esc($product['name']) ?>",
        price: <?= $product['discount_price'] ?: $product['price'] ?>
    };
    
    // Fallback if cart is empty or user not logged in: just show the current single item
    let checkoutItems = <?= json_encode($cartItems ?? []) ?>;
    
    if(!checkoutItems || checkoutItems.length === 0) {
        checkoutItems = [{
            name: currentProductParams.name,
            qty: 1,
            price: currentProductParams.price,
            discount_price: null
        }];
    }

    function renderCheckoutItems() {
        const container = document.getElementById('cartItemsList');
        let html = '';
        let total = 0;
        
        checkoutItems.forEach((item, index) => {
            let itemPrice = item.discount_price ? item.discount_price : item.price;
            let subtotal = itemPrice * item.qty;
            total += subtotal;
            
            html += `
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; border-bottom:1px solid #eee; padding-bottom:10px;">
                <div style="flex:1;">
                    <h5 style="margin:0 0 5px; font-size:14px; font-weight:400; color:#555;">${item.name}</h5>
                    <div style="color:#777; font-size:13px;">Rp ${parseInt(itemPrice).toLocaleString('id-ID')}</div>
                </div>
                <div style="display:flex; align-items:center; gap:10px;">
                    <span style="font-size:13px; color:#555;">Qty:</span>
                    <div style="display:flex; align-items:center; border:1px solid #ddd; border-radius:4px; overflow:hidden;">
                        <button type="button" onclick="updateQty(${index}, -1)" style="border:none; background:#f4f4f4; padding:5px 10px; cursor:pointer;">-</button>
                        <span style="padding:0 10px; font-size:13px; min-width:20px; text-align:center;">${item.qty}</span>
                        <button type="button" onclick="updateQty(${index}, 1)" style="border:none; background:#f4f4f4; padding:5px 10px; cursor:pointer;">+</button>
                    </div>
                    <button type="button" onclick="removeItem(${index})" style="border:none; background:transparent; color:#aaa; font-size:14px; cursor:pointer; padding:5px;">&times;</button>
                </div>
            </div>`;
        });
        
        if(checkoutItems.length === 0) {
            html = '<p style="color:#999;font-size:13px;text-align:center;margin:10px 0;">Keranjang kosong.</p>';
        }
        
        container.innerHTML = html;
        document.getElementById('cartTotalText').innerText = `Total: Rp ${total.toLocaleString('id-ID')}`;
    }

    function updateQty(index, change) {
        if(checkoutItems[index]) {
            checkoutItems[index].qty = parseInt(checkoutItems[index].qty) + change;
            if(checkoutItems[index].qty < 1) checkoutItems[index].qty = 1;
            renderCheckoutItems();
        }
    }
    
    function removeItem(index) {
        checkoutItems.splice(index, 1);
        renderCheckoutItems();
    }

    // Initialize modal on 'Checkout via Chat' link click
    document.querySelectorAll('a').forEach(a => {
        if(a.innerText.includes('Checkout via Chat')) {
            a.addEventListener('click', function(e) {
                e.preventDefault();
                document.getElementById('checkoutModal').style.display = 'flex';
                renderCheckoutItems();
            });
        }
    });

    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        if(checkoutItems.length === 0) {
            alert("Keranjang kosong!");
            return;
        }

        const nama = document.getElementById('coNama').value;
        const alamat = document.getElementById('coAlamat').value;
        const kota = document.getElementById('coKota').value;
        const email = document.getElementById('coEmail').value;

        let total = 0;
        let itemText = "";
        checkoutItems.forEach(item => {
            let itemPrice = item.discount_price ? item.discount_price : item.price;
            total += (itemPrice * item.qty);
            itemText += `- ${item.name} (${item.qty} x Rp ${parseInt(itemPrice).toLocaleString('id-ID')})\n`;
        });

        let msg = `Halo <?= !empty($product['sales_name']) ? esc($product['sales_name']) : 'Admin UM MART' ?>,\n\nSaya ingin memesan produk berikut:\n${itemText}\n*Total Belanja (tanpa ongkir): Rp ${total.toLocaleString('id-ID')}*\n\nData Pengiriman:\nNama: ${nama}\nAlamat: ${alamat}\nKota: ${kota}\nEmail: ${email}\n\nMohon info ongkos kirim dan instruksi pembayaran. Terima kasih!`;
        
        <?php 
        $salesWA = !empty($product['sales_phone']) ? preg_replace('/[^0-9]/', '', $product['sales_phone']) : '6281234567890';
        if(substr($salesWA, 0, 1) === '0') {
            $salesWA = '62' . substr($salesWA, 1);
        }
        ?>
        let waLink = `https://wa.me/<?= $salesWA ?>?text=${encodeURIComponent(msg)}`;
        window.open(waLink, '_blank');
        document.getElementById('checkoutModal').style.display = 'none';
    });

    // Close on overlay click
    document.getElementById('checkoutModal').addEventListener('click', function(e) {
        if(e.target === this) {
            this.style.display = 'none';
        }
    });

    document.getElementById('marketplaceModal').addEventListener('click', function(e) {
        if(e.target === this) {
            this.style.display = 'none';
        }
    });

    function changeDetailQty(amount) {
        const display = document.getElementById('detailQtyDisplay');
        const hiddenInput = document.getElementById('hiddenQtyInput');
        const waBtn = document.getElementById('waCheckoutBtn');
        const maxStock = <?= (int)$product['stock'] ?>;
        
        let currentQty = parseInt(display.innerText);
        let newQty = currentQty + amount;
        
        if (newQty < 1) newQty = 1;
        if (newQty > maxStock) newQty = maxStock;
        
        display.innerText = newQty;
        hiddenInput.value = newQty;
        
        // Update WA Link
        const baseWaText = "<?= $waText ?>";
        const productName = "<?= esc($product['name']) ?>";
        const productSlug = "<?= esc($product['slug']) ?>";
        const price = <?= $product['discount_price'] ?: $product['price'] ?>;
        
        let newMsg = `Halo Admin UM MART,\n\nSaya tertarik dengan produk berikut:\n\n*${productName}*\nJumlah: ${newQty}\nHarga Satuan: Rp ${price.toLocaleString('id-ID')}\nTotal: Rp ${(price * newQty).toLocaleString('id-ID')}\nLink: ${window.location.href}\n\nApakah stoknya masih tersedia?`;
        
        waBtn.href = `https://wa.me/6281234567890?text=${encodeURIComponent(newMsg)}`;
    }
</script>


</body>
</html>
