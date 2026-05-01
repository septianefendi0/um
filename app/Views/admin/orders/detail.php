<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div style="display: flex; gap: 20px;">
    <!-- Order Info -->
    <div class="card" style="padding: 20px; flex: 2;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3>Detail Pesanan #<?= esc($order['order_code']) ?></h3>
            <?php 
            $statusColors = [
                'pending' => '#f1c40f',
                'processing' => '#3498db',
                'shipped' => '#9b59b6',
                'completed' => '#2ecc71',
                'cancelled' => '#e74c3c'
            ];
            $color = $statusColors[$order['status']] ?? '#95a5a6';
            ?>
            <span class="tag" style="background-color: <?= $color ?>; font-size: 14px;">
                <?= strtoupper($order['status']) ?>
            </span>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div>
                <strong>Informasi Pelanggan:</strong><br>
                <?= esc($order['user_name']) ?><br>
                <?= esc($order['email']) ?><br>
                <?= esc($order['phone']) ?>
            </div>
            <div>
                <strong>Alamat Pengiriman:</strong><br>
                <?= nl2br(esc($order['address'])) ?>
            </div>
        </div>

        <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">

        <h4>Daftar Produk</h4>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($items)): ?>
                        <tr><td colspan="4" style="text-align: center;">Detail item tidak tersedia (mock)</td></tr>
                    <?php else: ?>
                        <?php foreach($items as $item): ?>
                        <tr>
                            <td><?= esc($item['product_name']) ?></td>
                            <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" style="text-align: right;">Total Produk:</th>
                        <th>Rp <?= number_format($order['total'], 0, ',', '.') ?></th>
                    </tr>
                    <tr>
                        <th colspan="3" style="text-align: right;">Ongkos Kirim (<?= strtoupper($order['courier'].' - '.$order['service']) ?>):</th>
                        <th>Rp <?= number_format($order['shipping_cost'], 0, ',', '.') ?></th>
                    </tr>
                    <tr>
                        <th colspan="3" style="text-align: right; font-size: 18px;">Grand Total:</th>
                        <th style="font-size: 18px; color: #e74c3c;">Rp <?= number_format($order['grand_total'], 0, ',', '.') ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Update Status -->
    <div class="card" style="padding: 20px; flex: 1; height: fit-content;">
        <h3>Update Status</h3>
        <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
        
        <form action="<?= base_url('admin/orders/update_status/'.$order['id']) ?>" method="post">
            <div class="form-group">
                <label>Status Pesanan</label>
                <select name="status" class="form-control">
                    <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="processing" <?= $order['status'] == 'processing' ? 'selected' : '' ?>>Processing</option>
                    <option value="shipped" <?= $order['status'] == 'shipped' ? 'selected' : '' ?>>Shipped</option>
                    <option value="completed" <?= $order['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                    <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                </select>
            </div>
            <div class="form-group">
                <label>Nomor Resi (Jika dikirim)</label>
                <input type="text" name="tracking_no" class="form-control" value="<?= esc($order['tracking_no']) ?>">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Update Pesanan</button>
        </form>

        <div style="margin-top: 30px;">
            <strong>Status Pembayaran:</strong><br>
            <?php if($order['payment_status'] == 'paid'): ?>
                <span style="color: #2ecc71; font-weight: bold; font-size: 18px;">LUNAS</span>
            <?php else: ?>
                <span style="color: #f1c40f; font-weight: bold; font-size: 18px;">BELUM LUNAS</span>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
