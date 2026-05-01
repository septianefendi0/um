<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Dashboard' ?> - UM MART</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('favicon.ico') ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            padding-top: 20px;
        }
        .sidebar .logo {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 30px;
            display: block;
            color: #fff;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
        }
        .sidebar-menu li a {
            display: block;
            padding: 15px 20px;
            color: #bdc3c7;
            text-decoration: none;
            border-left: 3px solid transparent;
        }
        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background-color: #34495e;
            color: #fff;
            border-left-color: var(--primary);
        }
        .sidebar-menu li a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        .main-content {
            flex: 1;
            background-color: #f5f6fa;
        }
        .topbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .dashboard-content {
            padding: 30px;
        }
        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .table th, .table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        .table tbody tr:hover {
            background-color: #f5f5f5;
        }
        /* Form Styles */
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }
        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }
        .btn-warning {
            background-color: #f1c40f;
            color: white;
        }
        .btn-success {
            background-color: #2ecc71;
            color: white;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>

<div class="admin-layout">
    <aside class="sidebar">
        <a href="<?= base_url('admin/dashboard') ?>" class="logo">UM MART ADMIN</a>
        <ul class="sidebar-menu">
            <li style="padding: 10px 20px; font-size: 12px; color: #7f8c8d; text-transform: uppercase; font-weight: bold; margin-top: 10px; letter-spacing: 1px;">Home</li>
            <li><a href="<?= base_url('admin/dashboard') ?>" class="<?= (url_is('admin/dashboard') ? 'active' : '') ?>"><i class="fas fa-home"></i> Dashboard</a></li>
            
            <li style="padding: 10px 20px; font-size: 12px; color: #7f8c8d; text-transform: uppercase; font-weight: bold; margin-top: 10px; letter-spacing: 1px;">Katalog</li>
            <?php if(session()->get('role') == 'admin'): ?>
            <li><a href="<?= base_url('admin/categories') ?>" class="<?= (url_is('admin/categories*') ? 'active' : '') ?>"><i class="fas fa-tags"></i> Kategori</a></li>
            <?php endif; ?>
            <li><a href="<?= base_url('admin/brands') ?>" class="<?= (url_is('admin/brands*') ? 'active' : '') ?>"><i class="fas fa-store"></i> Toko</a></li>
            <li><a href="<?= base_url('admin/products') ?>" class="<?= (url_is('admin/products*') ? 'active' : '') ?>"><i class="fas fa-box"></i> Produk</a></li>
            <?php if(session()->get('role') == 'admin'): ?>
            <li><a href="<?= base_url('admin/marketplaces') ?>" class="<?= (url_is('admin/marketplaces*') ? 'active' : '') ?>"><i class="fas fa-store"></i> Marketplace</a></li>
            <?php endif; ?>
            
            <li style="padding: 10px 20px; font-size: 12px; color: #7f8c8d; text-transform: uppercase; font-weight: bold; margin-top: 10px; letter-spacing: 1px;">Penjualan</li>
            <li><a href="<?= base_url('admin/orders') ?>" class="<?= (url_is('admin/orders*') ? 'active' : '') ?>"><i class="fas fa-shopping-cart"></i> Pesanan</a></li>
            <?php if(session()->get('role') == 'admin'): ?>
            <li><a href="<?= base_url('admin/discounts') ?>" class="<?= (url_is('admin/discounts*') ? 'active' : '') ?>"><i class="fas fa-percent"></i> Diskon / Promo</a></li>
            <li><a href="<?= base_url('admin/promotions') ?>" class="<?= (url_is('admin/promotions*') ? 'active' : '') ?>"><i class="fas fa-bullhorn"></i> Promosi</a></li>
            
            <li style="padding: 10px 20px; font-size: 12px; color: #7f8c8d; text-transform: uppercase; font-weight: bold; margin-top: 10px; letter-spacing: 1px;">Interaksi</li>
            <li><a href="<?= base_url('admin/reviews') ?>" class="<?= (url_is('admin/reviews*') ? 'active' : '') ?>"><i class="fas fa-star"></i> Ulasan</a></li>

            <li style="padding: 10px 20px; font-size: 12px; color: #7f8c8d; text-transform: uppercase; font-weight: bold; margin-top: 10px; letter-spacing: 1px;">Sistem</li>
            <li><a href="<?= base_url('admin/users') ?>" class="<?= (url_is('admin/users*') ? 'active' : '') ?>"><i class="fas fa-users"></i> Pengguna</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> Pengaturan</a></li>
            <?php endif; ?>
        </ul>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <h2><?= $title ?? 'Dashboard' ?></h2>
            <div class="user-info">
                <span>Halo, <?= session()->get('name') ?></span>
                <a href="<?= base_url('logout') ?>" class="btn btn-primary" style="padding: 5px 15px;">Logout</a>
            </div>
        </header>

        <div class="dashboard-content">
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </main>
</div>

<?= $this->renderSection('scripts') ?>
</body>
</html>
