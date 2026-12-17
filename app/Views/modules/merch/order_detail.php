<?= $this->extend('layouts/template'); ?>
<?= $this->section('content'); ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?= esc($title) ?></h1>
    <a href="<?= base_url('admin/merch/orders') ?>" class="btn btn-sm btn-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<?php if (session()->getFlashdata('pesan')): ?>
    <?= session()->getFlashdata('pesan') ?>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Item Pesanan</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Varian / Size</th>
                            <th class="text-right">Harga</th>
                            <th class="text-center">Qty</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $it): ?>
                            <tr>
                                <td><?= esc($it['product_name']) ?></td>
                                <td><span class="badge badge-dark"><?= esc($it['variant_name'] ?: '-') ?></span></td>
                                <td class="text-right">Rp <?= number_format($it['price'], 0, ',', '.') ?></td>
                                <td class="text-center"><?= (int) $it['qty'] ?></td>
                                <td class="text-right font-weight-bold">Rp <?= number_format($it['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr>
                            <th colspan="4" class="text-right">TOTAL</th>
                            <th class="text-right text-primary">Rp <?= number_format($order['total_nominal'], 0, ',', '.') ?></th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Info Pembeli & Status</h6>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Nama:</strong> <?= esc($order['customer_name']) ?></p>
                <p class="mb-1"><strong>No. WA:</strong> <?= esc($order['customer_phone']) ?></p>
                <p class="mb-1"><strong>Email:</strong> <?= esc($order['customer_email']) ?></p>
                <p class="mb-1"><strong>Tipe:</strong> <?= $order['delivery_type'] === 'pickup' ? 'Pickup di Cabang (' . esc($order['cabang_nama'] ?? $order['kdcab_pickup']) . ')' : 'Kirim Alamat' ?></p>
                <?php if (!empty($order['shipping_address'])): ?>
                    <p class="mb-1"><strong>Alamat:</strong> <?= nl2br(esc($order['shipping_address'])) ?></p>
                <?php endif; ?>
                <?php if (!empty($order['notes'])): ?>
                    <p class="mb-1"><strong>Catatan:</strong> <?= nl2br(esc($order['notes'])) ?></p>
                <?php endif; ?>
                <hr>
                <form action="<?= base_url('admin/merch/orders/status') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $order['id'] ?>">
                    <div class="form-group">
                        <label>Status Pembayaran</label>
                        <select name="payment_status" class="form-control form-control-sm">
                            <?php foreach (['pending', 'paid', 'failed', 'expired'] as $ps): ?>
                                <option value="<?= $ps ?>" <?= $order['payment_status'] === $ps ? 'selected' : '' ?>><?= strtoupper($ps) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status Pesanan</label>
                        <select name="order_status" class="form-control form-control-sm">
                            <?php foreach (['pending' => 'Pending', 'processing' => 'Diproses', 'ready_pickup' => 'Siap Diambil', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $k => $v): ?>
                                <option value="<?= $k ?>" <?= $order['order_status'] === $k ? 'selected' : '' ?>><?= $v ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm btn-block">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
