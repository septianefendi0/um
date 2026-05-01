<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promosi - UM MART</title>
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
    <h2 class="section-title mb-4">Promosi Menarik Khusus Untukmu</h2>
    
    <div class="promo-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
        <?php if(!empty($promotions)): ?>
            <?php foreach($promotions as $promo): ?>
            <div style="border: 1px solid #eee; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); transition: transform 0.2s; display:flex; flex-direction:column;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                <img src="<?= base_url('uploads/promotions/'.esc($promo['image'])) ?>" alt="<?= esc($promo['title']) ?>" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="padding: 15px; flex-grow: 1; display:flex; flex-direction:column; justify-content:space-between;">
                    <div>
                        <h5 style="margin: 0 0 15px 0; font-size: 16px; color: #333; font-weight: 600; line-height: 1.4;"><?= esc($promo['title']) ?></h5>
                        
                        <?php if(!empty($promo['end_date'])): ?>
                            <div class="promo-countdown" data-end="<?= $promo['end_date'] ?>" style="display:flex; align-items:flex-start; gap:8px;">
                                <i class="far fa-clock" style="color: #ccc; font-size: 20px; margin-top: 2px;"></i>
                                <div>
                                    <div style="font-size: 11px; color: #999; margin-bottom: 2px;" class="status-text">Berlaku hingga</div>
                                    <div style="font-size: 14px; font-weight: 600; color: #555;" class="timer-text">
                                        <span class="days">--</span> hari 
                                        <span class="hours">--</span> jam 
                                        <span class="mins">--</span> menit
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: span 4; text-align: center; padding: 50px 20px; color: #7f8c8d;">
                <i class="fas fa-box-open" style="font-size: 40px; margin-bottom: 10px; color: #ccc;"></i>
                <p>Belum ada promosi yang aktif saat ini.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const countdowns = document.querySelectorAll('.promo-countdown');
    
    countdowns.forEach(function(el) {
        const endDateStr = el.getAttribute('data-end');
        if (!endDateStr) return;
        
        // Convert the MySQL DATETIME string to a precise Date object (treating it as local time)
        // Format: YYYY-MM-DD HH:MM:SS
        const parts = endDateStr.split(/[- :]/);
        // month is 0-indexed in JS Date
        const endDate = new Date(parts[0], parts[1]-1, parts[2], parts[3]||0, parts[4]||0, parts[5]||0).getTime();
        
        const timerText = el.querySelector('.timer-text');
        const statusText = el.querySelector('.status-text');
        const clockIcon = el.querySelector('.fa-clock');
        
        function updateTimer() {
            const now = new Date().getTime();
            const distance = endDate - now;
            
            if (distance < 0) {
                // Promo Ended
                statusText.innerText = "Promo berakhir";
                statusText.style.color = "#ff4d4f";
                statusText.style.fontWeight = "600";
                
                clockIcon.style.color = "#ff4d4f";
                
                timerText.style.display = "none";
                return;
            }
            
            // Time calculations for days, hours, minutes
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            
            el.querySelector('.days').innerText = days;
            
            // Pad hours and minutes with leading zero if needed
            el.querySelector('.hours').innerText = hours.toString().padStart(2, '0');
            el.querySelector('.mins').innerText = minutes.toString().padStart(2, '0');
        }
        
        // Initial call
        updateTimer();
        
        // Update every second
        setInterval(updateTimer, 1000);
    });
});
</script>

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
                <?php endif; ?>
            </div>
        </div>

        <div class="footer-col">
            <h5>TENTANG UM MART</h5>
            <ul class="footer-links" style="list-style: none; padding: 0;">
                <li><a href="#" style="text-decoration: none; color: #555;">Tentang Kami</a></li>
                <li><a href="#" style="text-decoration: none; color: #555;">Kebijakan Privasi</a></li>
                <li><a href="#" style="text-decoration: none; color: #555;">Syarat & Ketentuan</a></li>
            </ul>
        </div>
        
        <div class="footer-col" style="flex: 2;">
            <div class="about-author">
                <div class="author-info">
                    <h6>Dikembangkan Oleh:</h6>
                    <small>Tim UM MART</small>
                </div>
            </div>
            <p class="author-desc" style="color: #666; font-size: 13px; line-height: 1.5;">UM MART adalah platform belanja online terpercaya yang menyediakan berbagai produk berkualitas dengan penawaran dan promosi menarik setiap harinya.</p>
        </div>
    </div>
</footer>

</body>
</html>
