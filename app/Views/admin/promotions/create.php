<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card mb-4 shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                <h5 class="mb-0 fw-bold" style="color: #2c3e50;"><i class="fas fa-bullhorn me-2 text-primary"></i> Tambah Promosi Baru</h5>
                <p class="text-muted small">Buat banner promosi untuk ditampilkan di halaman utama.</p>
            </div>
            <div class="card-body px-4 pb-4">
                
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger border-0 shadow-sm" style="border-radius: 8px;">
                        <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('admin/promotions/store') ?>" method="post" enctype="multipart/form-data">
                    
                    <div class="mb-4">
                        <label for="title" class="form-label fw-600">Judul Promosi <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-heading text-muted"></i></span>
                            <input type="text" class="form-control border-start-0" id="title" name="title" value="<?= old('title') ?>" placeholder="Contoh: Promo Lebaran 2024" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="end_date" class="form-label fw-600">Batas Waktu Promosi <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-calendar-alt text-muted"></i></span>
                            <input type="datetime-local" class="form-control border-start-0" id="end_date" name="end_date" value="<?= old('end_date') ?>" required>
                        </div>
                        <div class="form-text mt-1">Kapan promosi ini akan otomatis berhenti ditampilkan.</div>
                    </div>

                    <div class="mb-4">
                        <label for="images" class="form-label fw-600">Gambar Promosi <span class="text-danger">*</span></label>
                        <div class="upload-container" style="border: 2px dashed #dce1e6; border-radius: 8px; padding: 30px; text-align: center; background: #f8f9fa; cursor: pointer; transition: all 0.3s;" onclick="document.getElementById('images').click();" onmouseover="this.style.borderColor='var(--primary)'; this.style.backgroundColor='#fff';" onmouseout="this.style.borderColor='#dce1e6'; this.style.backgroundColor='#f8f9fa';">
                            <i class="fas fa-cloud-upload-alt fa-3x mb-3 text-muted"></i>
                            <h6 class="mb-1">Klik atau seret gambar ke sini</h6>
                            <p class="text-muted small mb-0">Bisa pilih banyak gambar sekaligus (JPG, PNG, max 2MB/file)</p>
                            <input type="file" class="d-none" id="images" name="images[]" accept="image/*" multiple required onchange="previewImages(this)">
                        </div>
                        <div id="image-preview-container" class="mt-3 d-flex flex-wrap gap-2"></div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-5">
                        <a href="<?= base_url('admin/promotions') ?>" class="text-decoration-none text-muted fw-bold"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
                        <button type="submit" class="btn btn-primary px-4 py-2 shadow-sm" style="border-radius: 8px; font-weight: 600;">
                            <i class="fas fa-save me-2"></i> Simpan Promosi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImages(input) {
    const container = document.getElementById('image-preview-container');
    container.innerHTML = '';
    
    if (input.files) {
        Array.from(input.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const wrapper = document.createElement('div');
                wrapper.style.position = 'relative';
                wrapper.style.width = '100px';
                wrapper.style.height = '100px';
                wrapper.style.borderRadius = '8px';
                wrapper.style.overflow = 'hidden';
                wrapper.style.boxShadow = '0 2px 5px rgba(0,0,0,0.1)';
                
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.width = '100%';
                img.style.height = '100%';
                img.style.objectFit = 'cover';
                
                wrapper.appendChild(img);
                container.appendChild(wrapper);
            }
            reader.readAsDataURL(file);
        });
    }
}
</script>
<?= $this->endSection() ?>

