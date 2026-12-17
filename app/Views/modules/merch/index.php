<?= $this->extend('layouts/template'); ?>
<?= $this->section('content'); ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?= esc($title) ?></h1>
    <div>
        <a href="<?= base_url('merch') ?>" target="_blank" class="btn btn-sm btn-outline-dark mr-2">
            <i class="fas fa-external-link-alt mr-1"></i> Lihat Web Store
        </a>
        <a href="<?= base_url('admin/merch/create') ?>" class="btn btn-sm btn-primary">
            <i class="fas fa-plus mr-1"></i> Tambah Produk
        </a>
    </div>
</div>

<?php if (session()->getFlashdata('pesan')): ?>
    <?= session()->getFlashdata('pesan') ?>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Produk Merchandise</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered data-tables" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="45">No</th>
                        <th width="70">Foto</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th width="80">Total Stok</th>
                        <th width="100">Status</th>
                        <th width="110">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($products as $p): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="text-center">
                                <?php if (!empty($p['primary_image'])): ?>
                                    <img src="<?= base_url($p['primary_image']) ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
                                <?php else: ?>
                                    <span class="badge badge-secondary">No Img</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= esc($p['nama']) ?></strong>
                                <?php if (!empty($p['sku'])): ?>
                                    <br><small class="text-muted">SKU: <?= esc($p['sku']) ?></small>
                                <?php endif; ?>
                                <?php if ((int) $p['is_featured'] === 1): ?>
                                    <span class="badge badge-warning ml-1">Featured</span>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($p['category_nama'] ?? '-') ?></td>
                            <td>
                                Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                                <?php if (!empty($p['harga_coret'])): ?>
                                    <br><small class="text-muted"><del>Rp <?= number_format($p['harga_coret'], 0, ',', '.') ?></del></small>
                                <?php endif; ?>
                            </td>
                            <td class="text-center font-weight-bold <?= (int) $p['total_stok'] <= 3 ? 'text-danger' : 'text-success' ?>">
                                <?= (int) $p['total_stok'] ?>
                            </td>
                            <td class="text-center">
                                <?php if ((int) $p['is_active'] === 1): ?>
                                    <span class="badge badge-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Draft</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('admin/merch/edit/' . $p['id']) ?>" class="btn btn-sm btn-info" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="<?= base_url('admin/merch/delete/' . $p['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
