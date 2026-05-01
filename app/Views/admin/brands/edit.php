<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="card" style="padding: 20px; max-width: 600px;">
    <div style="margin-bottom: 20px;">
        <h3>Edit Toko</h3>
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

    <form action="<?= base_url('admin/brands/update/'.$brand['id']) ?>" method="post">
        <div class="form-group">
            <label>Nama Toko</label>
            <input type="text" name="name" class="form-control" value="<?= old('name', $brand['name']) ?>" required>
        </div>
        <div class="form-group">
            <label>Slug</label>
            <input type="text" name="slug" class="form-control" value="<?= old('slug', $brand['slug']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?= base_url('admin/brands') ?>" class="btn" style="background:#ccc;">Batal</a>
    </form>
</div>

<?= $this->endSection() ?>
