<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - UM MART</title>
    <meta name="description" content="Temukan semua produk terbaik di UM MART dengan harga terjangkau.">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('favicon.ico') ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .catalog-layout {
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 30px;
            margin-top: 30px;
        }
        .sidebar-filter {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            height: fit-content;
        }
        .sidebar-filter h4 {
            margin-bottom: 15px;
            font-size: 15px;
        }
        .sidebar-filter ul { list-style: none; padding: 0; }
        .sidebar-filter ul li a {
            display: block;
            padding: 8px 5px;
            color: #555;
            text-decoration: none;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            transition: color 0.2s;
        }
        .sidebar-filter ul li a:hover,
        .sidebar-filter ul li a.active {
            color: #ff8c00;
            font-weight: 600;
        }
        .catalog-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .sort-select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .search-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .search-bar input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        @media (max-width: 768px) {
            .catalog-layout { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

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


    <div class="catalog-layout">
        <!-- Sidebar -->
        <aside class="sidebar-filter">
            <h4>KATEGORI</h4>
            <ul>
                <li><a href="<?= base_url('products') ?>" class="<?= !$categorySlug ? 'active' : '' ?>">Semua Produk</a></li>
                <?php foreach($categories as $cat): ?>
                    <li>
                        <a href="<?= base_url('products?category='.$cat['slug']) ?>" 
                           class="<?= $categorySlug == $cat['slug'] ? 'active' : '' ?>">
                            <?php if($cat['icon']): ?><i class="<?= esc($cat['icon']) ?>"></i> <?php endif; ?>
                            <?= esc($cat['name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </aside>

        <!-- Products Grid -->
        <div style="flex:1;">
            <div class="catalog-header" style="border-bottom: 1px solid #eee; padding-bottom: 15px; align-items: center;">
                <p style="color:#7f8c8d; margin:0;"><?= count($products) ?> produk ditemukan <?= $search ? 'untuk "<strong>'.esc($search).'</strong>"' : '' ?></p>
                <form action="" method="get" id="sort-form" style="margin:0;">
                    <?php if($categorySlug): ?><input type="hidden" name="category" value="<?= esc($categorySlug) ?>"><?php endif; ?>
                    <?php if($search): ?><input type="hidden" name="q" value="<?= esc($search) ?>"><?php endif; ?>
                    <select name="sort" class="sort-select" onchange="document.getElementById('sort-form').submit()" style="padding: 6px 10px; border:1px solid #ccc;">
                        <option value="newest" <?= $sort == 'newest' ? 'selected' : '' ?>>Terbaru</option>
                        <option value="price_low" <?= $sort == 'price_low' ? 'selected' : '' ?>>Harga Terendah</option>
                        <option value="price_high" <?= $sort == 'price_high' ? 'selected' : '' ?>>Harga Tertinggi</option>
                        <option value="popular" <?= $sort == 'popular' ? 'selected' : '' ?>>Populer</option>
                    </select>
                </form>
            </div>

            <?php if(empty($products)): ?>
                <div style="text-align:center; padding: 100px 20px; color: #7f8c8d;">
                    <i class="fas fa-box-open" style="font-size: 54px; margin-bottom:15px; color:#95a5a6;"></i>
                    <p style="margin-bottom:20px;">Tidak ada produk ditemukan.</p>
                    <a href="<?= base_url('products') ?>" style="background: #ff8c00; color: white; padding: 12px 25px; text-decoration: none; border-radius: 4px; font-weight: 600; display:inline-block;">Lihat Semua Produk</a>
                </div>
            <?php else: ?>
            <div class="product-grid-container" style="margin-top:20px;">
                <?php foreach($products as $prod):
                    $imgSrc = !empty($prod['primary_image']) && $prod['primary_image'] !== 'default.png'
                        ? base_url('uploads/products/'.$prod['primary_image'])
                        : 'https://via.placeholder.com/400x400/f4f4f4/555?text='.urlencode($prod['name']);
                ?>
                <div>
                    <a href="<?= base_url('product/'.$prod['slug']) ?>" class="product-card-modern" style="height: 100%;">
                        <div class="img-container">
                            <img src="<?= $imgSrc ?>" alt="<?= esc($prod['name']) ?>" <?= $prod['stock'] <= 0 ? 'style="opacity:0.6;"' : '' ?>>
                            <?php if($prod['stock'] <= 0): ?>
                                <div class="stok-habis-overlay" style="top: 50%; transform: translateY(-50%);">STOK HABIS</div>
                            <?php endif; ?>
                        </div>
                        <div class="card-content">
                            <div class="product-title"><?= esc($prod['name']) ?></div>
                            <div class="rating-sold">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                <span> 0 Terjual</span>
                            </div>
                            <div class="price">
                                Rp <?= number_format($prod['discount_price'] ?: $prod['price'], 0, ',', '.') ?>
                            </div>
                            <div class="card-footer">
                                <i class="fas fa-house-user"></i>
                                <span><?= esc($prod['brand_name'] ?? 'UM MART') ?></span>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div style="text-align:center; margin-top:40px; margin-bottom: 20px;">
                <button style="background:#ff8c00; color:white; border:none; padding:12px 30px; border-radius:6px; font-size:14px; font-weight:bold; cursor:pointer;">
                    MUAT LAINNYA
                </button>
            </div>
            
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer" style="margin-top:40px;">
    <div class="footer-bottom">
        <p class="copyright">&copy; <?= date('Y') ?> - UM MART. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
