<?= $this->extend('layouts/template'); ?>
<?= $this->section('content'); ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?= esc($title) ?></h1>
    <a href="<?= base_url('admin/merch') ?>" class="btn btn-sm btn-secondary">
        <i class="fas fa-box mr-1"></i> Daftar Produk
    </a>
</div>

<?php if (session()->getFlashdata('pesan')): ?>
    <?= session()->getFlashdata('pesan') ?>
<?php endif; ?>

<div class="row">
    <!-- Kategori -->
    <div class="col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Kategori Merchandise</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/merch/category/save') ?>" method="post" class="mb-4">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" id="cat_id" value="0">
                    <div class="form-group">
                        <label>Nama Kategori</label>
                        <input type="text" name="nama" id="cat_nama" class="form-control" required placeholder="Contoh: T-Shirt, Gloves, Accessories">
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6">
                            <label>Urutan</label>
                            <input type="number" name="sort_order" id="cat_sort" class="form-control" value="0">
                        </div>
                        <div class="form-group col-6 d-flex align-items-end">
                            <div class="custom-control custom-switch mb-2">
                                <input type="checkbox" class="custom-control-input" id="cat_active" name="is_active" value="1" checked>
                                <label class="custom-control-label" for="cat_active">Aktif</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-save mr-1"></i> Simpan Kategori</button>
                    <button type="button" class="btn btn-sm btn-light" onclick="resetCatForm()">Reset</button>
                </form>

                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th width="60">Urut</th>
                            <th width="70">Status</th>
                            <th width="80">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $c): ?>
                            <tr>
                                <td><?= esc($c['nama']) ?></td>
                                <td class="text-center"><?= (int) $c['sort_order'] ?></td>
                                <td class="text-center"><?= (int) $c['is_active'] === 1 ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-secondary">Off</span>' ?></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-xs btn-info" onclick='editCat(<?= json_encode($c) ?>)'><i class="fas fa-edit"></i></button>
                                    <a href="<?= base_url('admin/merch/category/delete/' . $c['id']) ?>" class="btn btn-xs btn-danger" onclick="return confirm('Hapus kategori ini?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Banner Promo -->
    <div class="col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Banner Promo Halaman Merch</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/merch/banner/save') ?>" method="post" enctype="multipart/form-data" class="mb-4">
                    <?= csrf_field() ?>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Judul Banner (Opsional)</label>
                            <input type="text" name="title" class="form-control" placeholder="SPECIAL COLLABORATION I">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Subjudul (Opsional)</label>
                            <input type="text" name="subtitle" class="form-control" placeholder="Limited Edition Drop">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-7">
                            <label>Gambar Banner (Rekomendasi 1400x400 px) <span class="text-danger">*</span></label>
                            <input type="file" name="image" class="form-control-file" required accept="image/jpeg,image/png,image/webp">
                        </div>
                        <div class="form-group col-md-3">
                            <label>Urutan</label>
                            <input type="number" name="sort_order" class="form-control" value="0">
                        </div>
                        <div class="form-group col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-block btn-sm">Upload</button>
                        </div>
                    </div>
                </form>

                <div class="row">
                    <?php foreach ($banners as $b): ?>
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-2 bg-light">
                                <img src="<?= base_url($b['image_path']) ?>" class="img-fluid mb-2" style="height: 110px; width: 100%; object-fit: cover;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong class="d-block" style="font-size: 13px;"><?= esc($b['title'] ?: 'Banner') ?></strong>
                                        <small class="text-muted"><?= esc($b['subtitle'] ?? '') ?></small>
                                    </div>
                                    <a href="<?= base_url('admin/merch/banner/delete/' . $b['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus banner ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function editCat(c) {
    document.getElementById('cat_id').value = c.id;
    document.getElementById('cat_nama').value = c.nama;
    document.getElementById('cat_sort').value = c.sort_order;
    document.getElementById('cat_active').checked = parseInt(c.is_active) === 1;
}
function resetCatForm() {
    document.getElementById('cat_id').value = 0;
    document.getElementById('cat_nama').value = '';
    document.getElementById('cat_sort').value = 0;
    document.getElementById('cat_active').checked = true;
}
</script>

<?= $this->endSection(); ?>
