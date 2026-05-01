<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - UM MART</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/detail.css') ?>">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('favicon.ico') ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="container nav-wrapper">
        <a href="<?= base_url() ?>" class="logo">UM MART</a>
        <ul class="nav-links">
            <li><a href="#">TENTANG</a></li>
            <li><a href="#">SUPPORT</a></li>
            <li><a href="#">MENU</a></li>
            <li><a href="#">MENU LAINNYA ▾</a></li>
            <li><a href="#">BLOG</a></li>
        </ul>
        <div class="nav-icons">
            <a href="#"><i class="fas fa-clock"></i></a>
            <a href="#"><i class="fas fa-search"></i></a>
        </div>
    </div>
</nav>

<div class="container product-detail-page mt-4 mb-4">
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="<?= base_url() ?>">Beranda</a> &rsaquo; 
        <a href="#">Sepatu</a> &rsaquo; 
        <span>Sepatu Running Murah</span>
    </div>

    <!-- Main Product Section -->
    <div class="product-main">
        <div class="product-image-container">
            <div class="badge-tag-large">TERBARU</div>
            <img src="https://via.placeholder.com/600x600/516a7f/fff?text=Sepatu+Running" alt="Sepatu Running Murah" class="product-image-main">
        </div>
        
        <div class="product-details-info">
            <h1 class="product-title">Sepatu Running Murah</h1>
            
            <div class="product-price-large">
                <span class="old-price">Rp 300.000</span>
                <span class="new-price">Rp 250.000</span>
            </div>

            <p class="short-description">
                Deskripsi produk singkat di sini.
            </p>

            <div class="action-buttons">
                <button class="btn-action btn-cart">
                    <i class="fas fa-cart-shopping"></i> Tambah ke Keranjang
                    <span class="cart-badge">15</span>
                </button>
                <button class="btn-action btn-chat">
                    <i class="fab fa-whatsapp"></i> Checkout via Chat
                </button>
                <button class="btn-action btn-market">
                    <i class="fas fa-cart-shopping"></i> Beli di Marketplace
                </button>
            </div>
        </div>
    </div>

    <!-- Full Description -->
    <div class="full-description-box">
        <p>
            Deskripsi produk lengkap di sini. Deskripsi produk lengkap di sini. Deskripsi produk lengkap di sini. Deskripsi produk lengkap di sini. Deskripsi produk lengkap di sini. Deskripsi produk lengkap di sini. Deskripsi produk lengkap di sini. Deskripsi produk lengkap di sini. Deskripsi produk lengkap di sini. Deskripsi produk lengkap di sini. Deskripsi produk lengkap di sini. Deskripsi produk lengkap di sini. Deskripsi produk lengkap di sini. Deskripsi produk lengkap di sini. Deskripsi produk lengkap di sini. Deskripsi produk lengkap di sini.
        </p>
    </div>

    <!-- Share Link -->
    <div class="share-link-wrap">
        <a href="#" class="share-link"><i class="fas fa-share"></i> BERBAGI</a>
    </div>

    <!-- Related Products -->
    <div class="related-products mt-4">
        <h3 class="section-title-simple">PRODUK TERKAIT</h3>
        
        <div class="grid grid-3">
            <!-- Related 1 -->
            <div class="card product-card flex-col">
                <div class="product-img-cover bg-light-grey">
                    <img src="https://via.placeholder.com/300x200/fff/333?text=Sepatu+Sport" alt="Sepatu Sport">
                </div>
                <div class="product-info-bottom">
                    <h4>Sepatu Sport Original</h4>
                    <div class="price">
                        <span class="new-price" style="color:#000;">Rp 750.000</span>
                    </div>
                </div>
            </div>

            <!-- Related 2 -->
            <div class="card product-card flex-col">
                <div class="product-img-cover bg-light-grey">
                    <img src="https://via.placeholder.com/300x200/f1f1f1/333?text=Sepatu+Nike" alt="Sepatu Nike">
                </div>
                <div class="product-info-bottom">
                    <h4>Sepatu Nike KW Spesial</h4>
                    <div class="price">
                        <span class="old-price">Rp 600.000</span>
                        <span class="new-price">Rp 400.000</span>
                    </div>
                </div>
            </div>

            <!-- Related 3 -->
            <div class="card product-card flex-col">
                <div class="product-img-cover bg-light-grey">
                    <img src="https://via.placeholder.com/300x200/f6f6f6/333?text=Sepatu+Promo" alt="Sepatu Promo">
                </div>
                <div class="product-info-bottom">
                    <h4>Sepatu Promo</h4>
                    <div class="price">
                        <span class="old-price">Rp 320.000</span>
                        <span class="new-price">Rp 299.000</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Discussion Button -->
    <button class="btn-diskusi mt-4">
        DISKUSI <i class="fas fa-chevron-down"></i>
    </button>
</div>

<!-- Footer -->
<footer class="footer">
    <div class="container footer-grid">
        <div class="footer-col">
            <h5>LABEL</h5>
            <div class="tags">
                <span class="tag">ARTIKEL</span>
                <span class="tag">FLASHDISK</span>
                <span class="tag">FURNITUR</span>
                <span class="tag">GADGET</span>
                <span class="tag">GAME</span>
                <span class="tag">HARDDISK</span>
                <span class="tag">HEADPHONE</span>
                <span class="tag">PROMO / DISKON</span>
                <span class="tag">SEPATU</span>
                <span class="tag" style="background-color: #ccc;">STOK HABIS</span>
                <span class="tag">TEMPLATE</span>
                <span class="tag">TIPS TRICK</span>
                <span class="tag">VIDEO</span>
            </div>
        </div>
        <div class="footer-col">
            <h5>HALAMAN</h5>
            <ul class="footer-links">
                <li><a href="#"><i class="far fa-file-alt"></i> Kode HTML Tombol-Tombol</a></li>
                <li><a href="#"><i class="far fa-file-alt"></i> About</a></li>
                <li><a href="#"><i class="far fa-file-alt"></i> Privacy Policy</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h5>ABOUT</h5>
            <div class="about-author">
                <img src="https://via.placeholder.com/50" alt="Author" class="author-img">
                <div class="author-info">
                    <h6>Mas Sugeng</h6>
                    <small><i class="fas fa-map-marker-alt"></i> Jawa Tengah, Indonesia</small>
                </div>
            </div>
            <p class="author-desc">Pembuat dan penjual template / tema blogger Indonesia.</p>
            <a href="#" class="profile-link"><i class="fas fa-external-link-alt"></i> Lihat profil lengkapku</a>
        </div>
    </div>
    
    <div class="footer-bottom">
        <div class="social-links">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
            <a href="#"><i class="fab fa-github"></i></a>
        </div>
        <p class="copyright">&copy; 2023 - UM MART</p>
    </div>
</footer>

</body>
</html>
