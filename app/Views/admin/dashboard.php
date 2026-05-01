<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .stat-cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }
    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: white;
        flex-shrink: 0;
    }
    .stat-info h3 {
        font-size: 22px;
        margin: 0;
        color: #333;
    }
    .stat-info p {
        margin: 2px 0 0;
        color: #7f8c8d;
        font-size: 13px;
    }
    @media(max-width: 900px) {
        .stat-cards { grid-template-columns: 1fr 1fr; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="stat-cards">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#3498db,#2980b9);">
            <i class="fas fa-shopping-bag"></i>
        </div>
        <div class="stat-info">
            <h3><?= $totalOrders ?></h3>
            <p>Total Pesanan</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#2ecc71,#27ae60);">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="stat-info">
            <h3>Rp <?= number_format($revenue / 1000000, 1) ?>Jt</h3>
            <p>Total Pendapatan</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#f39c12,#d68910);">
            <i class="fas fa-box-open"></i>
        </div>
        <div class="stat-info">
            <h3><?= $totalProducts ?></h3>
            <p>Total Produk</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#e74c3c,#c0392b);">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3><?= $totalUsers ?></h3>
            <p>Total Pelanggan</p>
        </div>
    </div>
</div>

<div class="card" style="padding: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h3>Pesanan Terbaru</h3>
        <a href="<?= base_url('admin/orders') ?>" class="btn btn-primary" style="padding:6px 14px;">Lihat Semua</a>
    </div>

    <?php if(empty($latestOrders)): ?>
        <p style="color:#7f8c8d; text-align:center; padding:20px;">Belum ada pesanan masuk.</p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Grand Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($latestOrders as $ord):
                    $statusColors = [
                        'pending'    => '#f1c40f',
                        'processing' => '#3498db',
                        'shipped'    => '#9b59b6',
                        'completed'  => '#2ecc71',
                        'cancelled'  => '#e74c3c'
                    ];
                    $color = $statusColors[$ord['status']] ?? '#95a5a6';
                ?>
                <tr>
                    <td><strong><?= esc($ord['order_code']) ?></strong></td>
                    <td><?= esc($ord['user_name']) ?></td>
                    <td>Rp <?= number_format($ord['grand_total'], 0, ',', '.') ?></td>
                    <td><span class="tag" style="background:<?= $color ?>;"><?= strtoupper($ord['status']) ?></span></td>
                    <td><a href="<?= base_url('admin/orders/detail/'.$ord['id']) ?>" class="btn btn-sm btn-primary">Detail</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<div style="margin-top: 20px; padding: 15px; background: #eaf4fb; border-radius: 8px; border-left: 4px solid #3498db;">
    <strong><i class="fas fa-info-circle"></i> Panduan Cepat:</strong>
    <ul style="margin: 10px 0 0; padding-left: 20px;">
        <li>Tambahkan <a href="<?= base_url('admin/categories/create') ?>">Kategori</a> terlebih dahulu sebelum menambahkan produk</li>
        <li>Tambahkan <a href="<?= base_url('admin/products/create') ?>">Produk</a> untuk tampil di halaman utama</li>
        <li>Lihat tampilan <a href="<?= base_url('/') ?>" target="_blank">Halaman Utama (Frontend) →</a></li>
    </ul>
</div>

<?= $this->endSection() ?>
