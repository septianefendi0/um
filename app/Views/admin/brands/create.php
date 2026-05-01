<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="card" style="padding: 20px; max-width: 600px;">
    <div style="margin-bottom: 20px;">
        <h3>Tambah Toko</h3>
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

    <form action="<?= base_url('admin/brands/store') ?>" method="post">
        <div class="form-group">
            <label>Nama Toko</label>
            <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
        </div>
        <div class="form-group">
            <label>Slug (URL ramah)</label>
            <input type="text" name="slug" class="form-control" value="<?= old('slug') ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?= base_url('admin/brands') ?>" class="btn" style="background:#ccc;">Batal</a>
    </form>
</div>

<?= $this->endSection() ?>
