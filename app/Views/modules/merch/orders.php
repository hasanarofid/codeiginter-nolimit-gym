<?= $this->extend('layouts/template'); ?>
<?= $this->section('content'); ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?= esc($title) ?></h1>
    <form method="get" class="form-inline">
        <select name="status" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <?php foreach (['pending' => 'Pending', 'processing' => 'Diproses', 'ready_pickup' => 'Siap Diambil', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $k => $v): ?>
                <option value="<?= $k ?>" <?= ($selectedStatus === $k) ? 'selected' : '' ?>><?= $v ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<?php if (session()->getFlashdata('pesan')): ?>
    <?= session()->getFlashdata('pesan') ?>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Pesanan Merchandise</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered data-tables" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Kode Order</th>
                        <th>Tanggal</th>
                        <th>Pembeli</th>
                        <th>Pengambilan / Kirim</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status Order</th>
                        <th width="80">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td><strong><?= esc($o['order_code']) ?></strong></td>
                            <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                            <td>
                                <?= esc($o['customer_name']) ?><br>
                                <small class="text-muted"><?= esc($o['customer_phone']) ?></small>
                            </td>
                            <td>
                                <?php if ($o['delivery_type'] === 'pickup'): ?>
                                    <span class="badge badge-info">Pickup Cabang</span>
                                    <br><small><?= esc($o['cabang_nama'] ?? $o['kdcab_pickup']) ?></small>
                                <?php else: ?>
                                    <span class="badge badge-primary">Kirim Alamat</span>
                                <?php endif; ?>
                            </td>
                            <td class="font-weight-bold">Rp <?= number_format($o['total_nominal'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <?php
                                $payBadge = ['pending' => 'warning', 'paid' => 'success', 'failed' => 'danger', 'expired' => 'secondary'][$o['payment_status']] ?? 'secondary';
                                ?>
                                <span class="badge badge-<?= $payBadge ?>"><?= strtoupper($o['payment_status']) ?></span>
                            </td>
                            <td class="text-center">
                                <?php
                                $ordBadge = [
                                    'pending'      => 'secondary',
                                    'processing'   => 'primary',
                                    'ready_pickup' => 'info',
                                    'shipped'      => 'info',
                                    'completed'    => 'success',
                                    'cancelled'    => 'danger',
                                ][$o['order_status']] ?? 'secondary';
                                ?>
                                <span class="badge badge-<?= $ordBadge ?>"><?= strtoupper(str_replace('_', ' ', $o['order_status'])) ?></span>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('admin/merch/orders/detail/' . $o['id']) ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
