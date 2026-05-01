<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="card" style="padding: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>Daftar Produk</h3>
        <div style="display: flex; gap: 10px;">
            <!-- Hidden form for CSV import -->
            <form action="<?= base_url('admin/products/import') ?>" method="post" enctype="multipart/form-data" style="display:none;" id="importForm">
                <input type="file" name="file_csv" id="importCsvBtn" accept=".csv" onchange="document.getElementById('importForm').submit()">
            </form>
            
            <a href="<?= base_url('admin/products/export_format') ?>" class="btn btn-secondary" style="background:#6c757d; color:white; border:none;" title="Download Format CSV"><i class="fas fa-download"></i> Format</a>
            <button type="button" class="btn btn-success" onclick="document.getElementById('importCsvBtn').click()"><i class="fas fa-file-import"></i> Import CSV</button>
            <a href="<?= base_url('admin/products/export') ?>" class="btn btn-info" style="background:#17a2b8; color:white; border:none;"><i class="fas fa-file-export"></i> Export CSV</a>
            <a href="<?= base_url('admin/products/create') ?>" class="btn btn-warning" style="background:#f39c12; color:white; border:none;"><i class="fas fa-plus"></i> Tambah Produk</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Toko</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($products as $prod): ?>
                <tr>
                    <td><?= $prod['id'] ?></td>
                    <td><?= esc($prod['name']) ?></td>
                    <td><?= esc($prod['brand_name'] ?? '-') ?></td>
                    <td><?= esc($prod['category_name']) ?></td>
                    <td>Rp <?= number_format($prod['price'], 0, ',', '.') ?></td>
                    <td><?= esc($prod['stock']) ?></td>
                    <td>
                        <?php if($prod['status'] == 'published'): ?>
                            <span class="tag" style="background-color: #2ecc71;">Published</span>
                        <?php else: ?>
                            <span class="tag" style="background-color: #f1c40f;">Draft</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?= base_url('admin/products/edit/'.$prod['id']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <form action="<?= base_url('admin/products/delete/'.$prod['id']) ?>" method="post" style="display:inline;">
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($products)): ?>
                <tr><td colspan="7" style="text-align: center;">Belum ada data produk</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
