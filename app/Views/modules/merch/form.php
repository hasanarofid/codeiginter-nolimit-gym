<?= $this->extend('layouts/template'); ?>
<?= $this->section('content'); ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?= esc($title) ?></h1>
    <a href="<?= base_url('admin/merch') ?>" class="btn btn-sm btn-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<?php if (session()->getFlashdata('pesan')): ?>
    <?= session()->getFlashdata('pesan') ?>
<?php endif; ?>

<form action="<?= base_url('admin/merch/save') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $product['id'] ?? 0 ?>">

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Produk</h6>
                </div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group col-md-8">
                            <label>Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" value="<?= esc($product['nama'] ?? old('nama')) ?>" required placeholder="Contoh: NoLimits Regular T-Shirt Black">
                        </div>
                        <div class="form-group col-md-4">
                            <label>SKU / Kode</label>
                            <input type="text" name="sku" class="form-control" value="<?= esc($product['sku'] ?? old('sku')) ?>" placeholder="NL-TS-001">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>Kategori</label>
                            <select name="category_id" class="form-control">
                                <option value="">-- Tanpa Kategori --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= (isset($product['category_id']) && (int) $product['category_id'] === (int) $cat['id']) ? 'selected' : '' ?>>
                                        <?= esc($cat['nama']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="harga" class="form-control" value="<?= esc($product['harga'] ?? old('harga')) ?>" required min="1000">
                        </div>
                        <div class="form-group col-md-4">
                            <label>Harga Coret (Opsional)</label>
                            <input type="number" name="harga_coret" class="form-control" value="<?= esc($product['harga_coret'] ?? old('harga_coret')) ?>" placeholder="Contoh: 200000">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi & Catatan Kualitas</label>
                        <textarea name="deskripsi" class="form-control" rows="4" placeholder="Bahan Cotton Combed 24s, sablon plastisol, toleransi ukuran 1-2 cm..."><?= esc($product['deskripsi'] ?? old('deskripsi')) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Size Chart (Panduan Ukuran)</label>
                        <textarea name="size_chart" class="form-control" rows="4" placeholder="S : 51 x 69 cm&#10;M : 52 x 72 cm&#10;L : 54 x 74 cm&#10;XL : 58 x 78 cm"><?= esc($product['size_chart'] ?? old('size_chart')) ?></textarea>
                        <small class="text-muted">Tulis 1 ukuran per baris (contoh: <code>S : 51 - 69 cm</code>) agar tampil rapi di halaman detail.</small>
                    </div>
                </div>
            </div>

            <!-- Varian Ukuran & Stok -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Varian Ukuran & Stok</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddVariant">
                        <i class="fas fa-plus mr-1"></i> Tambah Varian
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered" id="variantTable">
                            <thead>
                                <tr>
                                    <th>Ukuran / Varian</th>
                                    <th width="130">Stok</th>
                                    <th width="180">Harga Khusus (Opsional)</th>
                                    <th width="60">Hapus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($variants)): ?>
                                    <?php foreach ($variants as $v): ?>
                                        <tr>
                                            <td>
                                                <input type="hidden" name="variant_id[]" value="<?= esc($v['id'] ?? '') ?>">
                                                <input type="text" name="variant_name[]" class="form-control form-control-sm" value="<?= esc($v['variant_name']) ?>" placeholder="S / M / L / XL / All Size" required>
                                            </td>
                                            <td>
                                                <input type="number" name="variant_stok[]" class="form-control form-control-sm" value="<?= esc($v['stok']) ?>" min="0" required>
                                            </td>
                                            <td>
                                                <input type="number" name="variant_price[]" class="form-control form-control-sm" value="<?= esc($v['price_override'] ?? '') ?>" placeholder="Kosong = ikut harga utama">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-danger btn-remove-var"><i class="fas fa-times"></i></button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Status & Publikasi</h6>
                </div>
                <div class="card-body">
                    <div class="custom-control custom-switch mb-3">
                        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" <?= (!isset($product) || (int) $product['is_active'] === 1) ? 'checked' : '' ?>>
                        <label class="custom-control-label" for="is_active">Tampilkan di Web Store (Aktif)</label>
                    </div>
                    <div class="custom-control custom-switch mb-3">
                        <input type="checkbox" class="custom-control-input" id="is_featured" name="is_featured" value="1" <?= (isset($product) && (int) $product['is_featured'] === 1) ? 'checked' : '' ?>>
                        <label class="custom-control-label" for="is_featured">Produk Unggulan (Featured)</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-save mr-1"></i> Simpan Produk
                    </button>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Upload Foto Produk (Multi-Foto)</h6>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Pilih Foto (Bisa lebih dari 1)</label>
                        <input type="file" name="images[]" class="form-control-file" multiple accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted d-block mt-1">Format JPG/PNG/WEBP. Foto pertama otomatis menjadi foto utama.</small>
                    </div>

                    <?php if (!empty($images)): ?>
                        <hr>
                        <label class="font-weight-bold">Foto Terupload:</label>
                        <div class="row">
                            <?php foreach ($images as $img): ?>
                                <div class="col-6 mb-3">
                                    <div class="border rounded p-1 text-center bg-light">
                                        <img src="<?= base_url($img['image_path']) ?>" class="img-fluid mb-2" style="height: 110px; object-fit: cover; width: 100%;">
                                        <?php if ((int) $img['is_primary'] === 1): ?>
                                            <span class="badge badge-success d-block mb-1">Foto Utama</span>
                                        <?php else: ?>
                                            <a href="<?= base_url('admin/merch/image/primary/' . $img['id']) ?>" class="btn btn-xs btn-outline-primary btn-block mb-1" style="font-size: 11px; padding: 2px 4px;">Jadikan Utama</a>
                                        <?php endif; ?>
                                        <a href="<?= base_url('admin/merch/image/delete/' . $img['id']) ?>" class="btn btn-xs btn-outline-danger btn-block" style="font-size: 11px; padding: 2px 4px;" onclick="return confirm('Hapus foto ini?')">Hapus</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
document.getElementById('btnAddVariant').addEventListener('click', function () {
    const tbody = document.querySelector('#variantTable tbody');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <input type="hidden" name="variant_id[]" value="">
            <input type="text" name="variant_name[]" class="form-control form-control-sm" placeholder="Ukuran / Varian" required>
        </td>
        <td><input type="number" name="variant_stok[]" class="form-control form-control-sm" value="0" min="0" required></td>
        <td><input type="number" name="variant_price[]" class="form-control form-control-sm" placeholder="Kosong = ikut harga utama"></td>
        <td class="text-center"><button type="button" class="btn btn-sm btn-danger btn-remove-var"><i class="fas fa-times"></i></button></td>
    `;
    tbody.appendChild(tr);
});

document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-remove-var');
    if (btn) {
        const tbody = document.querySelector('#variantTable tbody');
        if (tbody.querySelectorAll('tr').length > 1) {
            btn.closest('tr').remove();
        } else {
            alert('Minimal harus ada 1 varian ukuran.');
        }
    }
});
</script>

<?= $this->endSection(); ?>
