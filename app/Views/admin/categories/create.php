<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="card" style="padding: 20px; max-width: 600px;">
    <div style="margin-bottom: 20px;">
        <h3>Tambah Kategori</h3>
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

    <form action="<?= base_url('admin/categories/store') ?>" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
        </div>
        <div class="form-group">
            <label>Slug (URL ramah)</label>
            <input type="text" name="slug" class="form-control" value="<?= old('slug') ?>" required>
        </div>
        <div class="form-group">
            <label>Icon (Class FontAwesome, misal: fas fa-box)</label>
            <input type="text" name="icon" class="form-control" value="<?= old('icon') ?>">
        </div>
        <div class="form-group">
            <label>Gambar Kategori</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
            <small style="color: #666;">Format: JPG, PNG, JPEG. Maks: 1MB</small>
        </div>
        <div class="form-group" style="margin-top: 15px;">
            <label>
                <input type="checkbox" name="is_active" value="1" <?= old('is_active') === null || old('is_active') == '1' ? 'checked' : '' ?>>
                Kategori Aktif
            </label>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?= base_url('admin/categories') ?>" class="btn" style="background:#ccc;">Batal</a>
    </form>
</div>

<?= $this->endSection() ?>
