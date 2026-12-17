<?= $this->extend('layouts/home_template'); ?>
<?= $this->section('contenthome'); ?>

<div style="background: #111111; min-height: 85vh; padding: 50px 0 80px 0; color: #fff;">
    <div class="container">
        <h2 class="mb-4" style="color: #fff; font-weight: 900; font-style: italic; text-transform: uppercase;">CHECKOUT MERCHANDISE</h2>

        <?php if (session()->getFlashdata('merch_error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('merch_error')) ?></div>
        <?php endif; ?>

        <form action="<?= base_url('checkout/process') ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-lg-7 mb-4">
                    <div class="p-4" style="background: #1a1a1a; border: 1px solid #2b2b2b;">
                        <h5 class="text-white font-weight-bold mb-3">Data Pembeli</h5>
                        <div class="form-group">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" class="form-control" required value="<?= esc(old('customer_name') ?? ($member['nama'] ?? '')) ?>">
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>No. WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" name="customer_phone" class="form-control" required value="<?= esc(old('customer_phone') ?? ($member['hp_wa'] ?? '')) ?>" placeholder="0812...">
                            </div>
                            <div class="form-group col-md-6">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" name="customer_email" class="form-control" required value="<?= esc(old('customer_email') ?? ($member['email'] ?? '')) ?>">
                            </div>
                        </div>

                        <hr style="border-color: #333;">
                        <h5 class="text-white font-weight-bold mb-3">Pengambilan / Pengiriman</h5>
                        <div class="form-group">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="delPickup" name="delivery_type" value="pickup" class="custom-control-input" checked onchange="toggleDelivery()">
                                <label class="custom-control-label" for="delPickup">Ambil di Cabang (Pickup)</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="delDelivery" name="delivery_type" value="delivery" class="custom-control-input" onchange="toggleDelivery()">
                                <label class="custom-control-label" for="delDelivery">Kirim ke Alamat</label>
                            </div>
                        </div>

                        <div class="form-group" id="pickupBox">
                            <label>Pilih Cabang Pengambilan <span class="text-danger">*</span></label>
                            <select name="kdcab_pickup" class="form-control">
                                <option value="">-- Pilih Cabang --</option>
                                <?php foreach ($cabangs as $cb): ?>
                                    <option value="<?= esc($cb->id) ?>" <?= (isset($member['kdcab']) && $member['kdcab'] === $cb->id) ? 'selected' : '' ?>>
                                        <?= esc($cb->nama) ?> - <?= esc($cb->alamat) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group d-none" id="deliveryBox">
                            <label>Alamat Pengiriman Lengkap <span class="text-danger">*</span></label>
                            <textarea name="shipping_address" class="form-control" rows="3" placeholder="Jl. ... Kota, Kode Pos"><?= esc(old('shipping_address') ?? ($member['alamat'] ?? '')) ?></textarea>
                        </div>

                        <div class="form-group mb-0">
                            <label>Catatan (Opsional)</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Catatan untuk admin..."><?= esc(old('notes')) ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="p-4" style="background: #1a1a1a; border: 1px solid #ff1414;">
                        <h5 class="text-white font-weight-bold mb-3">Ringkasan Pesanan</h5>
                        <?php foreach ($cart as $item): ?>
                            <div class="d-flex justify-content-between mb-2" style="font-size: 0.92rem;">
                                <div>
                                    <strong><?= esc($item['nama']) ?></strong>
                                    <small class="d-block text-muted">Size: <?= esc($item['variant_name']) ?> &times; <?= (int) $item['qty'] ?></small>
                                </div>
                                <div class="font-weight-bold">Rp <?= number_format($item['price'] * $item['qty'], 0, ',', '.') ?></div>
                            </div>
                        <?php endforeach; ?>
                        <hr style="border-color: #333;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="text-white mb-0">Total Bayar</h5>
                            <h4 class="mb-0" style="color: #ff1414; font-weight: 900;">Rp <?= number_format($total, 0, ',', '.') ?></h4>
                        </div>
                        <button type="submit" class="btn btn-danger btn-lg btn-block font-weight-bold" style="background: #ff1414; border-color: #ff1414; border-radius: 0; letter-spacing: 1px;">
                            BAYAR DENGAN MIDTRANS
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function toggleDelivery() {
    const isDelivery = document.getElementById('delDelivery').checked;
    document.getElementById('pickupBox').classList.toggle('d-none', isDelivery);
    document.getElementById('deliveryBox').classList.toggle('d-none', !isDelivery);
}
</script>

<?= $this->endSection(); ?>
