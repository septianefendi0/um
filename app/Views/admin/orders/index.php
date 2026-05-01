<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="card" style="padding: 20px;">
    <div style="margin-bottom: 20px;">
        <h3>Manajemen Pesanan</h3>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Total Belanja</th>
                    <th>Status Pesanan</th>
                    <th>Status Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $ord): ?>
                <tr>
                    <td><strong><?= esc($ord['order_code']) ?></strong></td>
                    <td>
                        <?= esc($ord['user_name']) ?><br>
                        <small style="color: #7f8c8d;"><?= esc($ord['email']) ?></small>
                    </td>
                    <td>Rp <?= number_format($ord['grand_total'], 0, ',', '.') ?></td>
                    <td>
                        <?php 
                        $statusColors = [
                            'pending' => '#f1c40f',
                            'processing' => '#3498db',
                            'shipped' => '#9b59b6',
                            'completed' => '#2ecc71',
                            'cancelled' => '#e74c3c'
                        ];
                        $color = $statusColors[$ord['status']] ?? '#95a5a6';
                        ?>
                        <span class="tag" style="background-color: <?= $color ?>;">
                            <?= strtoupper($ord['status']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if($ord['payment_status'] == 'paid'): ?>
                            <span class="tag" style="background-color: #2ecc71;">LUNAS</span>
                        <?php else: ?>
                            <span class="tag" style="background-color: #f1c40f;">BELUM LUNAS</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?= base_url('admin/orders/detail/'.$ord['id']) ?>" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i> Detail</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($orders)): ?>
                <tr><td colspan="6" style="text-align: center;">Belum ada pesanan</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
