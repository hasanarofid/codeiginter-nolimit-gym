<?= $this->extend('layouts/home_template'); ?>
<?= $this->section('contenthome'); ?>

<div style="background: #111111; min-height: 80vh; padding: 50px 0 80px 0; color: #fff;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="color: #fff; font-weight: 900; font-style: italic; text-transform: uppercase;">SHOPPING CART</h2>
            <a href="<?= base_url('merch') ?>" class="btn btn-sm btn-outline-light" style="border-radius: 0;">Lanjut Belanja</a>
        </div>

        <?php if (session()->getFlashdata('merch_success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('merch_success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('merch_error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('merch_error')) ?></div>
        <?php endif; ?>

        <?php if (empty($cart)): ?>
            <div class="text-center py-5" style="background: #1a1a1a; border: 1px solid #2b2b2b;">
                <i class="ti-shopping-cart" style="font-size: 3rem; color: #ff1414;"></i>
                <h4 class="mt-3 text-white">Keranjang Anda masih kosong</h4>
                <a href="<?= base_url('merch') ?>" class="btn btn-danger mt-3 px-4" style="background: #ff1414; border-color: #ff1414; border-radius: 0; font-weight: 800;">LIHAT MERCHANDISE</a>
            </div>
        <?php else: ?>
            <form action="<?= base_url('cart/update') ?>" method="post">
                <?= csrf_field() ?>
                <div class="table-responsive" style="background: #1a1a1a; border: 1px solid #2b2b2b;">
                    <table class="table table-dark mb-0">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Size</th>
                                <th class="text-right">Harga</th>
                                <th width="120" class="text-center">Qty</th>
                                <th class="text-right">Subtotal</th>
                                <th width="60" class="text-center">Hapus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart as $key => $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($item['image'])): ?>
                                                <img src="<?= base_url($item['image']) ?>" alt="" style="width: 55px; height: 55px; object-fit: cover; margin-right: 12px; background: #fff;">
                                            <?php endif; ?>
                                            <a href="<?= base_url('merch/' . $item['slug']) ?>" class="text-white font-weight-bold"><?= esc($item['nama']) ?></a>
                                        </div>
                                    </td>
                                    <td class="align-middle"><span class="badge badge-light"><?= esc($item['variant_name']) ?></span></td>
                                    <td class="align-middle text-right">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                    <td class="align-middle">
                                        <input type="number" name="qty[<?= esc($key) ?>]" value="<?= (int) $item['qty'] ?>" min="1" max="<?= (int) $item['stok'] ?>" class="form-control form-control-sm text-center">
                                    </td>
                                    <td class="align-middle text-right font-weight-bold" style="color: #ff1414;">
                                        Rp <?= number_format($item['price'] * $item['qty'], 0, ',', '.') ?>
                                    </td>
                                    <td class="align-middle text-center">
                                        <a href="<?= base_url('cart/remove/' . urlencode($key)) ?>" class="text-danger" title="Hapus"><i class="fa fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="row mt-4 align-items-center">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <button type="submit" class="btn btn-outline-light" style="border-radius: 0;">Update Keranjang</button>
                    </div>
                    <div class="col-md-6 text-md-right">
                        <h4 class="text-white mb-3">Total: <span style="color: #ff1414; font-weight: 900;">Rp <?= number_format($total, 0, ',', '.') ?></span></h4>
                        <a href="<?= base_url('checkout') ?>" class="btn btn-danger btn-lg px-5 font-weight-bold" style="background: #ff1414; border-color: #ff1414; border-radius: 0; letter-spacing: 1px;">
                            CHECKOUT SEKARANG
                        </a>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection(); ?>
