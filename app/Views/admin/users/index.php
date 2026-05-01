<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="card" style="padding: 20px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h3>Manajemen Pengguna</h3>
        <a href="<?= base_url('admin/users/create') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Pengguna</a>
    </div>

    <?php if(session()->get('error')): ?>
        <div class="alert" style="background-color: #f8d7da; color: #721c24;">
            <?= session()->get('error') ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= esc($user['name']) ?></td>
                    <td><?= esc($user['email']) ?></td>
                    <td><?= esc($user['phone']) ?: '-' ?></td>
                    <td>
                        <form action="<?= base_url('admin/users/edit_role/'.$user['id']) ?>" method="post" style="display:flex; gap:10px;">
                            <select name="role" class="form-control" style="width: auto; padding: 5px;">
                                <option value="customer" <?= $user['role'] == 'customer' ? 'selected' : '' ?>>Customer</option>
                                <option value="sales" <?= $user['role'] == 'sales' ? 'selected' : '' ?>>Sales</option>
                                <option value="seller" <?= $user['role'] == 'seller' ? 'selected' : '' ?>>Seller (Admin Toko)</option>
                                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Save</button>
                        </form>
                    </td>
                    <td>
                        <?php if($user['id'] != session()->get('id')): ?>
                        <div style="display:flex; gap:5px;">
                            <a href="<?= base_url('admin/users/edit/'.$user['id']) ?>" class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Edit</a>
                            <form action="<?= base_url('admin/users/delete/'.$user['id']) ?>" method="post" style="display:inline;">
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pengguna ini?')"><i class="fas fa-trash"></i> Hapus</button>
                            </form>
                        </div>
                        <?php else: ?>
                        <div style="display:flex; gap:5px; align-items:center;">
                            <a href="<?= base_url('admin/users/edit/'.$user['id']) ?>" class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Edit</a>
                            <span style="color:#7f8c8d; font-size:12px; margin-left:5px;">(Akun Anda)</span>
                        </div>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
