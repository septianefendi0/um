<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="card" style="padding: 20px; max-width: 600px;">
    <div style="margin-bottom: 20px;">
        <h3>Edit Kategori</h3>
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

    <form action="<?= base_url('admin/categories/update/'.$category['id']) ?>" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="name" class="form-control" value="<?= old('name', $category['name']) ?>" required>
        </div>
        <div class="form-group">
            <label>Slug</label>
            <input type="text" name="slug" class="form-control" value="<?= old('slug', $category['slug']) ?>" required>
        </div>
        <div class="form-group">
            <label>Icon</label>
            <input type="text" name="icon" class="form-control" value="<?= old('icon', $category['icon']) ?>">
        </div>
        <div class="form-group">
            <label>Gambar Kategori</label>
            <?php if($category['image']): ?>
                <div style="margin-bottom: 10px;">
                    <img src="<?= base_url('uploads/categories/'.$category['image']) ?>" alt="" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                </div>
            <?php endif; ?>
            <input type="file" name="image" class="form-control" accept="image/*">
            <small style="color: #666;">Pilih file jika ingin mengganti gambar. Format: JPG, PNG, JPEG. Maks: 1MB</small>
        </div>
        <div class="form-group" style="margin-top: 15px;">
            <label>
                <input type="checkbox" name="is_active" value="1" <?= old('is_active', $category['is_active']) ? 'checked' : '' ?>>
                Kategori Aktif
            </label>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?= base_url('admin/categories') ?>" class="btn" style="background:#ccc;">Batal</a>
    </form>
</div>

<?= $this->endSection() ?>
