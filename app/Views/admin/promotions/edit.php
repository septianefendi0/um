<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Edit Promosi</h5>
    </div>
    <div class="card-body">
        
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form action="<?= base_url('admin/promotions/update/'.$promotion['id']) ?>" method="post" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label for="title" class="form-label">Judul Promosi <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="title" name="title" value="<?= old('title', $promotion['title']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="end_date" class="form-label">Batas Waktu Promosi <span class="text-danger">*</span></label>
                <!-- the datetime-local value expects format YYYY-MM-DDThh:mm -->
                <input type="datetime-local" class="form-control" id="end_date" name="end_date" value="<?= old('end_date', isset($promotion['end_date']) ? date('Y-m-d\TH:i', strtotime($promotion['end_date'])) : '') ?>" required>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Gambar Promosi (Biarkan kosong jika tidak ingin mengubah)</label>
                <div class="mb-2">
                    <img src="<?= base_url('uploads/promotions/'.$promotion['image']) ?>" alt="<?= esc($promotion['title']) ?>" class="img-thumbnail" style="max-height: 150px;">
                </div>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                <div class="form-text">Format yang didukung: JPG, JPEG, PNG. Ukuran maksimal 2MB.</div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="<?= base_url('admin/promotions') ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Update Promosi</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
