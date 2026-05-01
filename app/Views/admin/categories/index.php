<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="card" style="padding: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>Daftar Kategori</h3>
        <a href="<?= base_url('admin/categories/create') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Kategori</a>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Slug</th>
                    <th>Icon</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($categories as $cat): ?>
                <tr>
                    <td><?= $cat['id'] ?></td>
                    <td>
                        <?php if($cat['image']): ?>
                            <img src="<?= base_url('uploads/categories/'.$cat['image']) ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        <?php else: ?>
                            <div style="width: 50px; height: 50px; background: #eee; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-image" style="color: #ccc;"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($cat['name']) ?></td>
                    <td><?= esc($cat['slug']) ?></td>
                    <td><i class="<?= esc($cat['icon']) ?>"></i> <?= esc($cat['icon']) ?></td>
                    <td>
                        <?php if($cat['is_active']): ?>
                            <span class="tag" style="background-color: #2ecc71;">Aktif</span>
                        <?php else: ?>
                            <span class="tag" style="background-color: #e74c3c;">Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?= base_url('admin/categories/edit/'.$cat['id']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <form action="<?= base_url('admin/categories/delete/'.$cat['id']) ?>" method="post" style="display:inline;">
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($categories)): ?>
                <tr><td colspan="6" style="text-align: center;">Belum ada data kategori</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
