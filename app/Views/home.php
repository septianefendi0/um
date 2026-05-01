<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UM MART - Belanja Mudah, Hemat, Terpercaya</title>
    <meta name="description" content="UM MART adalah platform belanja online terpercaya. Temukan produk terbaik dengan harga terjangkau.">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('favicon.ico') ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .hero-swiper {
            width: 100%;
            padding: 20px 0 50px 0;
        }
        .hero-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 20px 40px rgba(118, 75, 162, 0.2);
            margin-bottom: 20px;
            min-height: 400px;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .hero-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 60%);
            animation: rotate 20s linear infinite;
        }
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .hero-content {
            z-index: 2;
            max-width: 50%;
        }
        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 15px;
            color: #fff;
            text-shadow: 0 2px 10px rgba(0,0,0,0.1);
            line-height: 1.1;
        }
        .hero-content p {
            font-size: 1.2rem;
            color: rgba(255,255,255,0.9);
            margin-bottom: 30px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(5px);
            padding: 8px 15px;
            border-radius: 50px;
            display: inline-block;
        }
        .btn-hero {
            display: inline-block;
            padding: 15px 35px;
            background: #fff;
            color: #764ba2;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            background: #f8f9fa;
        }
        .hero-image {
            z-index: 2;
            flex: 1;
            display: flex;
            justify-content: center;
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .hero-image img {
            max-width: 80%;
            max-height: 300px;
            height: auto;
            border-radius: 20px;
            filter: drop-shadow(0 20px 30px rgba(0,0,0,0.3));
        }
        .swiper-pagination-bullet {
            width: 12px;
            height: 12px;
            background: #ccc;
            opacity: 1;
        }
        .swiper-pagination-bullet-active {
            width: 30px;
            border-radius: 12px;
            background: #764ba2 !important;
        }
        .swiper-button-next, .swiper-button-prev {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(5px);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            color: #fff !important;
        }
        .swiper-button-next:after, .swiper-button-prev:after {
            font-size: 20px;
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

<!-- Hero Section -->
<section class="hero container">
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">
            <?php if(!empty($promotions)): ?>
                <?php foreach($promotions as $promo): ?>
                <div class="swiper-slide">
                    <div class="hero-card">
                        <div class="hero-content">
                            <h1><?= esc($promo['title']) ?></h1>
                            <p>Berlaku sampai <?= date('d M Y', strtotime($promo['end_date'])) ?></p>
                            <a href="<?= base_url('products') ?>" class="btn-hero">SHOP NOW</a>
                        </div>
                        <div class="hero-image">
                            <img src="<?= base_url('uploads/promotions/'.$promo['image']) ?>" alt="<?= esc($promo['title']) ?>">
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="swiper-slide">
                    <div class="hero-card">
                        <div class="hero-content">
                            <h1>SALE</h1>
                            <p>UP TO 20% OFF</p>
                            <a href="<?= base_url('products') ?>" class="btn-hero">SHOP NOW</a>
                        </div>
                        <!-- <div class="hero-image">
                            <img src="https://via.placeholder.com/600x400/e6e6e6/000000?text=Featured+Product" alt="Promo">
                        </div> -->
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <!-- Add Pagination -->
        <div class="swiper-pagination"></div>
        <!-- Add Navigation -->
        <div class="swiper-button-next" style="color: var(--primary);"></div>
        <div class="swiper-button-prev" style="color: var(--primary);"></div>
    </div>
</section>

<!-- Category Section -->
<?php if(!empty($categories)): ?>
<section class="container mb-4">
    <div class="card" style="padding: 0; overflow: hidden; border-radius: 8px;">
        <div class="category-header" style="padding: 15px 20px; margin-bottom: 0;">
            <h3>KATEGORI</h3>
        </div>
        <div class="category-grid">
            <?php foreach($categories as $cat): ?>
                <a href="<?= base_url('products?category='.$cat['slug']) ?>" class="category-item">
                    <div class="category-img-wrapper">
                        <?php if($cat['image']): ?>
                            <img src="<?= base_url('uploads/categories/'.$cat['image']) ?>" alt="<?= esc($cat['name']) ?>">
                        <?php else: ?>
                            <i class="<?= $cat['icon'] ?: 'fas fa-th-large' ?>"></i>
                        <?php endif; ?>
                    </div>
                    <span class="category-name"><?= esc($cat['name']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Featured Products Section -->
<?php if(!empty($featuredProducts)): ?>
<section class="container mb-4">
    <div class="section-header">
        <h3>PRODUK UNGGULAN</h3>
        <a href="<?= base_url('products') ?>" class="view-all"><i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="product-grid-container">
        <?php foreach($featuredProducts as $prod):
            $imgSrc = !empty($prod['primary_image']) && $prod['primary_image'] !== 'default.png'
                ? base_url('uploads/products/'.$prod['primary_image'])
                : 'https://via.placeholder.com/150/e2e2e2/333?text='.urlencode($prod['name']);
        ?>
        <div>
            <a href="<?= base_url('product/'.$prod['slug']) ?>" class="product-card-modern">
                <div class="img-container">
                    <img src="<?= $imgSrc ?>" alt="<?= esc($prod['name']) ?>">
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
                        <i class="fas fa-store"></i>
                        <span><?= esc($prod['brand_name'] ?? 'UM MART') ?></span>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>

        <div style="display:flex; justify-content:center; align-items:center;">
            <a href="<?= base_url('products') ?>"><button class="btn-circle" style="width:50px; height:50px;"><i class="fas fa-chevron-right"></i></button></a>
        </div>
    </div>
</section>
<?php endif; ?>

    <?php if(empty($productsByCategory)): ?>
        <div style="text-align:center; padding: 40px; color: #7f8c8d;">
            <i class="fas fa-box-open" style="font-size: 48px; margin-bottom: 15px;"></i>
            <p>Belum ada produk tersedia.<br>
               <a href="<?= base_url('admin/products/create') ?>" style="color: var(--primary);">Tambahkan produk pertama Anda →</a>
            </p>
        </div>
    <?php else: ?>
        <?php foreach($productsByCategory as $group): ?>
        <section class="container mt-4 mb-4">
            <div class="section-header">
                <h3><?= esc(strtoupper($group['category']['name'])) ?></h3>
                <a href="<?= base_url('products?category='.$group['category']['slug']) ?>" class="view-all">Lihat Semua <?= esc($group['category']['name']) ?> <i class="fas fa-arrow-right"></i></a>
            </div>

            <div class="product-grid-container">
                <?php foreach($group['products'] as $prod):
                    $imgSrc = !empty($prod['primary_image']) && $prod['primary_image'] !== 'default.png'
                        ? base_url('uploads/products/'.$prod['primary_image'])
                        : 'https://via.placeholder.com/300x200/f0f0f0/333?text='.urlencode($prod['name']);
                ?>
                <div>
                    <a href="<?= base_url('product/'.$prod['slug']) ?>" class="product-card-modern">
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
                                <i class="fas fa-store"></i>
                                <span><?= esc($prod['brand_name'] ?? 'UM MART') ?></span>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>

            </div>
        </section>
        <?php endforeach; ?>
    <?php endif; ?>

<!-- Testimonial Section -->
<section class="container testimonial-section">
    <h4>TESTIMONIAL</h4>
    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
    <p class="testimonial-text">
        UM MART memudahkan saya berbelanja produk lokal berkualitas. Pengiriman cepat, harga terjangkau, dan pelayanan yang sangat memuaskan!
    </p>
</section>

<!-- Footer ... -->
<footer class="footer">
    <div class="container footer-grid">
        <div class="footer-col">
            <h5>KATEGORI</h5>
            <div class="tags">
                <?php foreach($categories as $cat): ?>
                    <a href="<?= base_url('products?category='.$cat['slug']) ?>">
                        <span class="tag"><?= esc(strtoupper($cat['name'])) ?></span>
                    </a>
                <?php endforeach; ?>
                <?php if(empty($categories)): ?>
                    <span class="tag">SEMUA PRODUK</span>
                <?php endif; ?>
            </div>
        </div>
        <div class="footer-col">
            <h5>HALAMAN</h5>
            <ul class="footer-links">
                <li><a href="<?= base_url('/') ?>"><i class="far fa-file-alt"></i> Beranda</a></li>
                <li><a href="<?= base_url('products') ?>"><i class="far fa-file-alt"></i> Katalog Produk</a></li>
                <li><a href="<?= base_url('login') ?>"><i class="far fa-file-alt"></i> Login / Daftar</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h5>UM MART</h5>
            <p class="author-desc">Platform belanja online di Desa Seresam untuk UMKM dan brand lokal Indonesia. Belanja mudah, hemat, dan terpercaya.</p>
            <div style="margin-top:10px;">
                <a href="#" class="profile-link"><i class="fas fa-envelope"></i> ummart@gmail.com</a>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <div class="social-links">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
        <p class="copyright">&copy; <?= date('Y') ?> - UM MART. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    const swiper = new Swiper('.hero-swiper', {
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
    });
</script>
</body>
</html>
