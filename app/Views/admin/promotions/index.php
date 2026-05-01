<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Promosi</h5>
        <a href="<?= base_url('admin/promotions/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Promosi</a>
    </div>
    <div class="card-body">
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">Gambar</th>
                        <th>Judul Promosi</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($promotions)): ?>
                    <tr>
                        <td colspan="4" class="text-center">Belum ada data promosi</td>
                    </tr>
                    <?php endif; ?>
                    
                    <?php $no=1; foreach($promotions as $promo): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <img src="<?= base_url('uploads/promotions/'.$promo['image']) ?>" alt="<?= esc($promo['title']) ?>" class="img-thumbnail" style="max-height: 80px;">
                        </td>
                        <td><?= esc($promo['title']) ?></td>
                        <td>
                            <a href="<?= base_url('admin/promotions/edit/'.$promo['id']) ?>" class="btn btn-sm btn-info text-white" title="Edit"><i class="fas fa-edit"></i></a>
                            <form action="<?= base_url('admin/promotions/delete/'.$promo['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus promosi ini?');">
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
