<?= $this->extend('layouts/home_template'); ?>
<?= $this->section('contenthome'); ?>

<div style="background: #111111; min-height: 85vh; padding: 50px 0 80px 0; color: #fff;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="p-4" style="background: #1a1a1a; border: 1px solid #333;">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                        <div>
                            <small class="text-muted">KODE ORDER</small>
                            <h3 class="text-white font-weight-bold mb-0"><?= esc($order['order_code']) ?></h3>
                        </div>
                        <div class="text-right">
                            <?php
                            $badgeColor = ['pending' => 'warning', 'paid' => 'success', 'failed' => 'danger', 'expired' => 'secondary'][$order['payment_status']] ?? 'secondary';
                            ?>
                            <span class="badge badge-<?= $badgeColor ?> px-3 py-2" style="font-size: 0.9rem;">
                                PEMBAYARAN: <?= strtoupper($order['payment_status']) ?>
                            </span>
                        </div>
                    </div>

                    <hr style="border-color: #333;">

                    <div class="row mb-3" style="font-size: 0.92rem;">
                        <div class="col-sm-6">
                            <p class="mb-1"><strong>Pembeli:</strong> <?= esc($order['customer_name']) ?></p>
                            <p class="mb-1"><strong>No. WA:</strong> <?= esc($order['customer_phone']) ?></p>
                            <p class="mb-1"><strong>Email:</strong> <?= esc($order['customer_email']) ?></p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-1"><strong>Metode:</strong> <?= $order['delivery_type'] === 'pickup' ? 'Pickup di ' . esc($order['cabang_nama'] ?? $order['kdcab_pickup']) : 'Kirim ke Alamat' ?></p>
                            <?php if (!empty($order['shipping_address'])): ?>
                                <p class="mb-1"><strong>Alamat:</strong> <?= esc($order['shipping_address']) ?></p>
                            <?php endif; ?>
                            <p class="mb-1"><strong>Status Order:</strong> <?= strtoupper(str_replace('_', ' ', $order['order_status'])) ?></p>
                        </div>
                    </div>

                    <table class="table table-dark table-bordered">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Size</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $it): ?>
                                <tr>
                                    <td><?= esc($it['product_name']) ?></td>
                                    <td><?= esc($it['variant_name']) ?></td>
                                    <td class="text-center"><?= (int) $it['qty'] ?></td>
                                    <td class="text-right">Rp <?= number_format($it['subtotal'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <th colspan="3" class="text-right">TOTAL</th>
                                <th class="text-right" style="color: #ff1414;">Rp <?= number_format($order['total_nominal'], 0, ',', '.') ?></th>
                            </tr>
                        </tbody>
                    </table>

                    <?php if ($order['payment_status'] === 'pending'): ?>
                        <div class="text-center mt-4">
                            <?php if (!empty($order['snap_token'])): ?>
                                <button type="button" id="payButton" class="btn btn-danger btn-lg px-5 font-weight-bold mr-2 mb-2" style="background: #ff1414; border-color: #ff1414; border-radius: 0;">
                                    BAYAR SEKARANG
                                </button>
                            <?php endif; ?>
                            <button type="button" id="syncBtn" class="btn btn-outline-light btn-lg px-4 mb-2" style="border-radius: 0;">
                                CEK STATUS PEMBAYARAN
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="text-center mt-4">
                            <a href="<?= base_url('merch') ?>" class="btn btn-outline-light px-4" style="border-radius: 0;">Kembali ke Shop</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($order['payment_status'] === 'pending'): ?>
<script src="<?= $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' ?>" data-client-key="<?= esc($midtransClient) ?>"></script>
<script>
const orderCode = <?= json_encode($order['order_code']) ?>;
const snapToken = <?= json_encode($order['snap_token'] ?? '') ?>;

function syncOrderStatus(extra) {
    fetch('<?= base_url('merch/payment/sync') ?>', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
        body: JSON.stringify(Object.assign({order_id: orderCode}, extra || {}))
    })
    .then(r => r.json())
    .then(() => location.reload())
    .catch(() => location.reload());
}

function openSnap() {
    if (!snapToken || typeof snap === 'undefined') return;
    snap.pay(snapToken, {
        onSuccess: function(result) { syncOrderStatus(result); },
        onPending: function(result) { syncOrderStatus(result); },
        onError: function(result) { syncOrderStatus(result); }
    });
}

const payBtn = document.getElementById('payButton');
if (payBtn) {
    payBtn.addEventListener('click', openSnap);
    window.addEventListener('load', openSnap);
}

const syncBtn = document.getElementById('syncBtn');
if (syncBtn) {
    syncBtn.addEventListener('click', function() { syncOrderStatus({}); });
}
</script>
<?php endif; ?>

<?= $this->endSection(); ?>
