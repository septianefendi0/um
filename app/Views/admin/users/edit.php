<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="card" style="padding: 20px; max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <h3>Edit Pengguna</h3>
    </div>

    <form action="<?= base_url('admin/users/update/'.$user['id']) ?>" method="post">
        <?= csrf_field() ?>
        
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" value="<?= esc($user['name']) ?>" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">Email</label>
            <input type="email" name="email" class="form-control" value="<?= esc($user['email']) ?>" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">Password <small style="color:#777;">(Kosongkan jika tidak ingin mengubah)</small></label>
            <input type="password" name="password" class="form-control" placeholder="Isi untuk mengubah">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">No. Telepon</label>
            <input type="text" name="phone" class="form-control" value="<?= esc($user['phone']) ?>">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">Alamat</label>
            <textarea name="address" class="form-control" rows="3"><?= esc($user['address']) ?></textarea>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display:block; margin-bottom:5px;">Role</label>
            <select name="role" class="form-control">
                <option value="customer" <?= $user['role'] == 'customer' ? 'selected' : '' ?>>Customer</option>
                <option value="sales" <?= $user['role'] == 'sales' ? 'selected' : '' ?>>Sales</option>
                <option value="seller" <?= $user['role'] == 'seller' ? 'selected' : '' ?>>Seller (Admin Toko)</option>
                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
        </div>

        <div id="brand_selection" style="margin-bottom: 20px;">
            <label style="display:block; margin-bottom:5px;">Pilih Toko (Khusus Seller)</label>
            <select name="brand_id" class="form-control">
                <option value="">-- Pilih Toko --</option>
                <?php foreach($brands as $b): ?>
                    <option value="<?= $b['id'] ?>" <?= $user['brand_id'] == $b['id'] ? 'selected' : '' ?>><?= esc($b['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
            <a href="<?= base_url('admin/users') ?>" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
