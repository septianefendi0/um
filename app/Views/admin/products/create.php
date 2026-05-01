<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="card" style="padding: 20px; max-width: 800px;">
    <div style="margin-bottom: 20px;">
        <h3>Tambah Produk</h3>
    </div>

    <?php if(session()->get('errors')): ?>
        <div class="alert" style="background-color: #f8d7da; color: #721c24;">
            <ul>
                <?php foreach(session()->get('errors') as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/products/store') ?>" method="post" enctype="multipart/form-data">
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Nama Produk *</label>
                <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
            </div>
            <div class="form-group">
                <label>Kategori *</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Pilih Kategori</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Toko</label>
                <select name="brand_id" class="form-control">
                    <option value="">Pilih Toko</option>
                    <?php foreach($brands as $b): ?>
                        <option value="<?= $b['id'] ?>" <?= old('brand_id') == $b['id'] ? 'selected' : '' ?>><?= esc($b['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Sales / CS</label>
                <select name="sales_id" class="form-control">
                    <option value="">Pilih Akun Sales</option>
                    <?php foreach($salesUsers as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= old('sales_id') == $s['id'] ? 'selected' : '' ?>><?= esc($s['name']) ?> (<?= esc($s['phone']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Deskripsi Singkat</label>
                <input type="text" name="short_description" class="form-control" value="<?= old('short_description') ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Deskripsi Lengkap</label>
            <textarea name="description" class="form-control" rows="5"><?= old('description') ?></textarea>
        </div>

        <div class="form-group">
            <label>Foto Produk (Bisa pilih lebih dari 1)</label>
            <input type="file" name="images[]" class="form-control" multiple accept="image/*">
            <small style="color:#7f8c8d;">Kosongkan jika ingin menggunakan gambar default.</small>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Harga Regular *</label>
                <input type="number" name="price" class="form-control" value="<?= old('price') ?>" required>
            </div>
            <div class="form-group">
                <label>Harga Diskon (Opsi)</label>
                <input type="number" name="discount_price" class="form-control" value="<?= old('discount_price') ?>">
            </div>
            <div class="form-group">
                <label>Stok *</label>
                <input type="number" name="stock" class="form-control" value="<?= old('stock', 0) ?>" required>
            </div>
            <div class="form-group">
                <label>Berat (gram) *</label>
                <input type="number" name="weight" class="form-control" value="<?= old('weight', 0) ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label>Varian Stok (Opsi) <small>Format: "Warna1:Stok, Warna2:Stok"</small></label>
            <input type="text" name="variants" class="form-control" placeholder="Contoh: Merah:10, Biru:5" value="<?= old('variants') ?>">
        </div>

        <div class="form-group">
            <label>Link Marketplace Aktif (Opsi)</label>
            <?php foreach($marketplaces as $mp): ?>
            <div style="display:flex; align-items:center; margin-bottom:10px; gap:10px;">
                <i class="<?= $mp['icon'] ?>" style="width:20px; color:#555;"></i>
                <span style="width:80px;"><?= $mp['name'] ?></span>
                <input type="url" name="marketplaces[<?= $mp['id'] ?>]" class="form-control" placeholder="URL <?= $mp['name'] ?>">
            </div>
            <?php endforeach; ?>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Status Posting</label>
                <select name="status" class="form-control">
                    <option value="published" <?= old('status') == 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= old('status') == 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="archived" <?= old('status') == 'archived' ? 'selected' : '' ?>>Archived</option>
                </select>
            </div>
            <div class="form-group" style="display:flex; flex-direction:column; gap:5px; margin-top: 10px;">
                <label>
                    <input type="checkbox" name="is_featured" value="1" <?= old('is_featured') ? 'checked' : '' ?>>
                    Produk Unggulan (Featured)
                </label>
                <label>
                    <input type="checkbox" name="is_new" value="1" <?= old('is_new') ? 'checked' : '' ?>>
                    Produk Baru (New)
                </label>
            </div>
        </div>

        <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">

        <button type="submit" class="btn btn-primary">Simpan Produk</button>
        <a href="<?= base_url('admin/products') ?>" class="btn" style="background:#ccc;">Batal</a>
    </form>
</div>

<?= $this->endSection() ?>
