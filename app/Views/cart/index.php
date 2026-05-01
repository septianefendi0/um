<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - UM MART</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('favicon.ico') ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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

<div class="container" style="margin-top: 30px; margin-bottom: 50px;">
    <h2 class="section-title mb-4">Keranjang Belanja</h2>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <?php if(empty($cartItems)): ?>
        <div style="text-align: center; padding: 50px 20px; border: 1px solid #eee; border-radius: 8px;">
            <i class="fas fa-shopping-cart" style="font-size: 50px; color: #ccc; margin-bottom: 20px;"></i>
            <h4>Keranjang belanja Anda masih kosong</h4>
            <p style="color: #7f8c8d; margin-bottom: 20px;">Yuk mulai belanja dan isi keranjangmu dengan barang menarik!</p>
            <a href="<?= base_url('products') ?>" class="btn-toko btn-toko-solid">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <div class="flex-md-col" style="display: flex; gap: 20px; align-items: flex-start;">
            <!-- Cart Items List -->
            <div class="w-100-md" style="flex: 2;">
                <?php 
                $totalPrice = 0;
                $groupedCart = [];
                foreach($cartItems as $item) {
                    $sId = $item['sales_id'] ?? 'admin';
                    if (!isset($groupedCart[$sId])) {
                        $groupedCart[$sId] = [
                            'sales_name' => $item['sales_name'] ?? 'Admin Toko',
                            'sales_phone' => $item['sales_phone'] ?? '6281234567890',
                            'items' => []
                        ];
                    }
                    $groupedCart[$sId]['items'][] = $item;
                    $price = $item['discount_price'] > 0 ? $item['discount_price'] : $item['price'];
                    $totalPrice += $price * $item['qty'];
                }
                
                foreach($groupedCart as $groupId => $group):
                ?>
                <div style="background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #eee; margin-bottom: 25px; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                    <div style="border-bottom: 2px solid #f4f4f4; padding-bottom: 15px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-store" style="color: var(--primary); font-size: 20px;"></i>
                        <h4 style="margin: 0; color: #333; font-size: 18px;">Penjual: <?= esc($group['sales_name']) ?></h4>
                    </div>
                    
                    <?php 
                    $groupTotal = 0;
                    foreach($group['items'] as $item): 
                        $price = $item['discount_price'] > 0 ? $item['discount_price'] : $item['price'];
                        $subtotal = $price * $item['qty'];
                        $groupTotal += $subtotal;
                    ?>
                    <div style="display: flex; gap: 15px; border: 1px solid #eee; padding: 15px; border-radius: 8px; margin-bottom: 15px; align-items: center;">
                        <!-- Product Image -->
                        <img src="<?= base_url('uploads/products/'.($item['primary_image'] ?? 'default.jpg')) ?>" alt="<?= esc($item['name']) ?>" style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px;">
                        
                        <!-- Product Details -->
                        <div style="flex-grow: 1;">
                            <a href="<?= base_url('product/'.$item['slug']) ?>" style="text-decoration: none; color: #333; font-weight: 600; font-size: 16px;"><?= esc($item['name']) ?></a>
                            <div style="font-weight: bold; color: #e74c3c; margin-top: 5px;">Rp <?= number_format($price, 0, ',', '.') ?></div>
                        </div>
                        
                        <!-- Quantity & Actions -->
                        <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 10px;">
                            <div style="font-weight: bold; color: #333;">Subtotal: Rp <?= number_format($subtotal, 0, ',', '.') ?></div>
                            
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <!-- Hapus -->
                                <form action="<?= base_url('cart/remove/'.$item['id']) ?>" method="post" style="margin: 0;">
                                    <button type="submit" style="background: none; border: none; color: #7f8c8d; cursor: pointer; font-size: 14px;"><i class="fas fa-trash"></i> Hapus</button>
                                </form>
                                
                                <!-- Qty Control -->
                                <div style="display: flex; align-items: center; border: 1px solid #ccc; border-radius: 4px; overflow: hidden;">
                                    <form action="<?= base_url('cart/update_qty/'.$item['id']) ?>" method="post" style="margin: 0;">
                                        <input type="hidden" name="action" value="minus">
                                        <button type="submit" style="background: #f8f9fa; border: none; padding: 5px 10px; cursor: pointer; color: #333;" <?= $item['qty'] <= 1 ? 'disabled' : '' ?>>-</button>
                                    </form>
                                    <div style="padding: 5px 15px; border-left: 1px solid #ccc; border-right: 1px solid #ccc; font-weight: bold; min-width: 40px; text-align: center;">
                                        <?= $item['qty'] ?>
                                    </div>
                                    <form action="<?= base_url('cart/update_qty/'.$item['id']) ?>" method="post" style="margin: 0;">
                                        <input type="hidden" name="action" value="plus">
                                        <button type="submit" style="background: #f8f9fa; border: none; padding: 5px 10px; cursor: pointer; color: #333;">+</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <!-- Group Checkout Button -->
                    <div style="margin-top: 20px; border-top: 1px dashed #eee; padding-top: 15px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="color: #7f8c8d; font-size: 14px;">Total Pesanan <?= esc($group['sales_name']) ?>:</span><br>
                            <span style="font-weight: bold; font-size: 18px; color: #e74c3c;">Rp <?= number_format($groupTotal, 0, ',', '.') ?></span>
                        </div>
                        <?php 
                            // Generate WA Message for this group
                            $waMessage = "Halo ".esc($group['sales_name']).",%0A%0ASaya ingin checkout pesanan saya:%0A";
                            foreach($group['items'] as $item) {
                                $pPrice = $item['discount_price'] > 0 ? $item['discount_price'] : $item['price'];
                                $waMessage .= "- " . esc($item['name']) . " (" . $item['qty'] . "x) = Rp " . number_format($pPrice * $item['qty'], 0, ',', '.') . "%0A";
                            }
                            $waMessage .= "%0ATotal: *Rp " . number_format($groupTotal, 0, ',', '.') . "*%0A%0AMohon panduan selanjutnya.";
                            
                            $sPhone = preg_replace('/[^0-9]/', '', $group['sales_phone']);
                            if(substr($sPhone, 0, 1) === '0') $sPhone = '62' . substr($sPhone, 1);
                            $waLink = "https://wa.me/".$sPhone."?text=" . $waMessage;
                        ?>
                        <a href="<?= $waLink ?>" target="_blank" class="btn-toko btn-toko-solid" style="padding: 10px 20px; font-size: 14px; background-color: #25D366; border-color: #25D366;"><i class="fab fa-whatsapp"></i> Beli dari <?= esc($group['sales_name']) ?></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Cart Summary Summary -->
            <div class="w-100-md" style="flex: 1; border: 1px solid #eee; padding: 20px; border-radius: 8px; position: sticky; top: 90px;">
                <h4 style="margin-top: 0; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px;">Ringkasan Belanja</h4>
                
                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <span style="color: #7f8c8d;">Total Harga (<?= $cartCount ?> Barang)</span>
                    <span style="font-weight: bold;">Rp <?= number_format($totalPrice, 0, ',', '.') ?></span>
                </div>
                
                <div style="border-top: 1px solid #eee; margin: 15px 0;"></div>
                
                <div style="display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 18px;">
                    <span style="font-weight: bold;">Total Keseluruhan</span>
                    <span style="font-weight: bold; color: #e74c3c;">Rp <?= number_format($totalPrice, 0, ',', '.') ?></span>
                </div>
                
                <p style="font-size: 13px; color: #7f8c8d; line-height: 1.5; margin-bottom: 0;">Barang di keranjang Anda dikelompokkan berdasarkan penjual (Sales). Silakan selesaikan checkout satu per satu menggunakan tombol WhatsApp di setiap kelompok penjual pada daftar sebelah kiri.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="footer">
    <div class="container footer-grid">
        <div class="footer-col">
            <h5>KATEGORI</h5>
            <div class="tags">
                <?php if(isset($categories) && !empty($categories)): ?>
                    <?php foreach($categories as $cat): ?>
                        <a href="<?= base_url('products?category='.$cat['slug']) ?>">
                            <span class="tag"><?= esc(strtoupper($cat['name'])) ?></span>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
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
            <p class="author-desc">Platform belanja online untuk UMKM dan brand lokal Indonesia. Belanja mudah, hemat, dan terpercaya.</p>
            <div style="margin-top:10px;">
                <a href="#" class="profile-link"><i class="fas fa-envelope"></i> info@UM MART.com</a>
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

</body>
</html>
