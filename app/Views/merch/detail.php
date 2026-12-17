<?= $this->extend('layouts/home_template'); ?>
<?= $this->section('contenthome'); ?>

<div class="merch-detail-page" style="background: #141414; min-height: 85vh; padding: 40px 0 80px 0; color: #fff;">
    <div class="container">
        <div class="mb-4">
            <a href="<?= base_url('merch') ?>" style="color: #aaa; font-size: 0.9rem; text-decoration: none;">
                <i class="fa fa-arrow-left mr-1"></i> KEMBALI KE SHOP
            </a>
        </div>

        <?php if (session()->getFlashdata('merch_error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('merch_error')) ?></div>
        <?php endif; ?>

        <div class="row">
            <!-- Kiri: Galeri Foto Produk (ala mockup & Gozeal) -->
            <div class="col-md-6 mb-4">
                <div class="bg-white p-2 mb-3" style="border: 1px solid #2d2d2d;">
                    <?php $mainImg = !empty($images) ? $images[0]['image_path'] : ''; ?>
                    <?php if ($mainImg !== ''): ?>
                        <img id="mainProductImg" src="<?= base_url($mainImg) ?>" alt="<?= esc($product['nama']) ?>" class="img-fluid w-100" style="aspect-ratio: 1/1; object-fit: cover;">
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center text-muted" style="height: 400px;">No Image</div>
                    <?php endif; ?>
                </div>

                <?php if (count($images) > 1): ?>
                    <div class="d-flex flex-wrap" style="gap: 10px;">
                        <?php foreach ($images as $idx => $img): ?>
                            <div class="merch-thumb-item bg-white p-1 <?= $idx === 0 ? 'active' : '' ?>" onclick="switchMainImg('<?= base_url($img['image_path']) ?>', this)" style="width: 72px; height: 72px; cursor: pointer; border: 2px solid <?= $idx === 0 ? '#ff1414' : '#333' ?>;">
                                <img src="<?= base_url($img['image_path']) ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Kanan: Info Produk, Size Chart, Varian & Add to Cart -->
            <div class="col-md-6">
                <?php if (!empty($product['category_nama'])): ?>
                    <div style="color: #ff1414; font-size: 0.8rem; font-weight: 800; letter-spacing: 2px; text-transform: uppercase;">
                        <?= esc($product['category_nama']) ?>
                    </div>
                <?php endif; ?>

                <h2 style="color: #fff; font-weight: 900; text-transform: uppercase; margin-top: 4px;"><?= esc($product['nama']) ?></h2>

                <!-- Box Harga ala Mockup -->
                <div class="p-3 my-3 text-center" style="background: #000000; border: 1px solid #333;">
                    <span id="displayPrice" style="font-size: 1.9rem; font-weight: 900; color: #fff;">
                        Rp <?= number_format($product['harga'], 0, ',', '.') ?>,-
                    </span>
                    <?php if (!empty($product['harga_coret'])): ?>
                        <span class="ml-2 text-muted" style="font-size: 1rem;"><del>Rp <?= number_format($product['harga_coret'], 0, ',', '.') ?></del></span>
                    <?php endif; ?>
                </div>

                <!-- Box Order (White Box ala Mockup Heretic + Gozeal) -->
                <form action="<?= base_url('cart/add') ?>" method="post" class="p-4 mb-4" style="background: #ffffff; color: #111111; border-radius: 2px;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

                    <div class="form-group">
                        <label style="font-size: 0.8rem; font-weight: 800; letter-spacing: 1px; text-transform: uppercase;">SIZE / VARIAN</label>
                        <select name="variant_id" id="variantSelect" class="form-control" required style="border: 1px solid #ccc; border-radius: 0; font-weight: 700; color: #111;">
                            <option value="">Choose an option</option>
                            <?php foreach ($variants as $v): ?>
                                <?php
                                $vPrice = !empty($v['price_override']) ? $v['price_override'] : $product['harga'];
                                $disabled = ((int) $v['stok'] <= 0) ? 'disabled' : '';
                                ?>
                                <option value="<?= $v['id'] ?>" data-stok="<?= (int) $v['stok'] ?>" data-price="<?= $vPrice ?>" <?= $disabled ?>>
                                    <?= esc($v['variant_name']) ?> <?= (int) $v['stok'] <= 0 ? '(HABIS)' : '(Stok: ' . (int) $v['stok'] . ')' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label style="font-size: 0.8rem; font-weight: 800; letter-spacing: 1px; text-transform: uppercase;">QUANTITY</label>
                        <div class="input-group" style="max-width: 180px;">
                            <div class="input-group-prepend">
                                <button type="button" class="btn btn-outline-dark" id="qtyMinus" style="border-radius: 0;">-</button>
                            </div>
                            <input type="number" name="qty" id="qtyInput" class="form-control text-center font-weight-bold" value="1" min="1" style="border-color: #343a40; color: #111;">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-outline-dark" id="qtyPlus" style="border-radius: 0;">+</button>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-sm-6 mb-2 mb-sm-0">
                            <button type="submit" class="btn btn-dark btn-block py-2 font-weight-bold" style="border-radius: 0; letter-spacing: 1px; background: #1a1a1a;">
                                <i class="ti-shopping-cart mr-1"></i> ADD TO CART
                            </button>
                        </div>
                        <div class="col-sm-6">
                            <button type="submit" name="buy_now" value="1" class="btn btn-danger btn-block py-2 font-weight-bold" style="border-radius: 0; letter-spacing: 1px; background: #ff1414; border-color: #ff1414;">
                                BELI SEKARANG
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Deskripsi & Size Chart -->
                <?php if (!empty($product['deskripsi'])): ?>
                    <div class="mb-4" style="color: #cccccc; font-size: 0.92rem; line-height: 1.7;">
                        <h6 style="color: #fff; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; border-bottom: 1px solid #333; padding-bottom: 6px;">DESCRIPTION</h6>
                        <?= nl2br(esc($product['deskripsi'])) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($product['size_chart'])): ?>
                    <div class="mb-3" style="color: #cccccc; font-size: 0.92rem; line-height: 1.7;">
                        <h6 style="color: #fff; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; border-bottom: 1px solid #333; padding-bottom: 6px;">SIZE CHART</h6>
                        <div class="p-3" style="background: #1c1c1c; border-left: 3px solid #ff1414; font-family: monospace;">
                            <?= nl2br(esc($product['size_chart'])) ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function switchMainImg(src, el) {
    document.getElementById('mainProductImg').src = src;
    document.querySelectorAll('.merch-thumb-item').forEach(function(item) {
        item.style.borderColor = '#333';
    });
    el.style.borderColor = '#ff1414';
}

const variantSelect = document.getElementById('variantSelect');
const qtyInput = document.getElementById('qtyInput');
const displayPrice = document.getElementById('displayPrice');

variantSelect.addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    const stok = parseInt(opt.getAttribute('data-stok') || '1', 10);
    const price = parseFloat(opt.getAttribute('data-price') || '0');
    if (price > 0) {
        displayPrice.textContent = 'Rp ' + price.toLocaleString('id-ID') + ',-';
    }
    qtyInput.max = stok;
    if (parseInt(qtyInput.value, 10) > stok) {
        qtyInput.value = Math.max(1, stok);
    }
});

document.getElementById('qtyMinus').addEventListener('click', function() {
    const v = parseInt(qtyInput.value, 10) || 1;
    if (v > 1) qtyInput.value = v - 1;
});

document.getElementById('qtyPlus').addEventListener('click', function() {
    const v = parseInt(qtyInput.value, 10) || 1;
    const max = parseInt(qtyInput.max || '99', 10);
    if (v < max) qtyInput.value = v + 1;
});
</script>

<?= $this->endSection(); ?>
