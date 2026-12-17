<?= $this->extend('layouts/home_template'); ?>
<?= $this->section('contenthome'); ?>

<div class="merch-page" style="background: #111111; min-height: 80vh; padding-bottom: 80px;">
    <!-- Banner Promo (ala mockup SPECIAL COLLABORATION) -->
    <?php if (!empty($banners)): ?>
        <div id="merchBannerCarousel" class="carousel slide mb-5" data-ride="carousel">
            <div class="carousel-inner">
                <?php foreach ($banners as $idx => $b): ?>
                    <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                        <div class="merch-hero-banner" style="position: relative; max-height: 360px; overflow: hidden;">
                            <img src="<?= base_url($b['image_path']) ?>" class="d-block w-100" alt="<?= esc($b['title'] ?? 'Merch Banner') ?>" style="object-fit: cover; max-height: 360px; width: 100%;">
                            <?php if (!empty($b['title']) || !empty($b['subtitle'])): ?>
                                <div class="merch-banner-overlay d-flex flex-column justify-content-center align-items-center text-center" style="position: absolute; inset: 0; background: rgba(0,0,0,0.45); padding: 20px;">
                                    <?php if (!empty($b['title'])): ?>
                                        <h1 style="color: #fff; font-weight: 800; letter-spacing: 3px; text-transform: uppercase; font-size: 2.3rem; margin-bottom: 6px;"><?= esc($b['title']) ?></h1>
                                    <?php endif; ?>
                                    <?php if (!empty($b['subtitle'])): ?>
                                        <p style="color: #ddd; letter-spacing: 1px; margin: 0;"><?= esc($b['subtitle']) ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="py-5 text-center mb-4" style="background: linear-gradient(135deg, #000000 0%, #2a0404 100%); border-bottom: 2px solid #ff1414;">
            <div class="container">
                <h1 style="color: #fff; font-weight: 900; font-style: italic; letter-spacing: 3px; text-transform: uppercase;">NO LIMITS MERCHANDISE</h1>
                <p style="color: #bbb; margin-bottom: 0;">Official Apparel & Training Gear</p>
            </div>
        </div>
    <?php endif; ?>

    <div class="container">
        <!-- Filter Kategori -->
        <div class="d-flex flex-wrap justify-content-center mb-4" style="gap: 10px;">
            <a href="<?= base_url('merch') ?>" class="btn btn-sm <?= empty($activeCat) ? 'btn-danger' : 'btn-outline-light' ?>" style="border-radius: 2px; font-weight: 700; letter-spacing: 1px; <?= empty($activeCat) ? 'background:#ff1414;border-color:#ff1414;' : '' ?>">
                ALL ITEMS
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?= base_url('merch?category=' . urlencode($cat['slug'])) ?>" class="btn btn-sm <?= ($activeCat === $cat['slug']) ? 'btn-danger' : 'btn-outline-light' ?>" style="border-radius: 2px; font-weight: 700; letter-spacing: 1px; <?= ($activeCat === $cat['slug']) ? 'background:#ff1414;border-color:#ff1414;' : '' ?>">
                    <?= strtoupper(esc($cat['nama'])) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Grid Produk -->
        <?php if (empty($products)): ?>
            <div class="text-center py-5 text-white">
                <i class="ti-bag" style="font-size: 3rem; color: #ff1414;"></i>
                <h4 class="mt-3 text-white">Belum ada produk tersedia</h4>
                <p class="text-muted">Nantikan drop merchandise terbaru dari No Limits.</p>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($products as $p): ?>
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        <a href="<?= base_url('merch/' . $p['slug']) ?>" class="merch-card d-block text-decoration-none">
                            <div class="merch-thumb-wrap">
                                <?php if (!empty($p['primary_image'])): ?>
                                    <img src="<?= base_url($p['primary_image']) ?>" alt="<?= esc($p['nama']) ?>" class="merch-thumb-img">
                                <?php else: ?>
                                    <div class="d-flex align-items-center justify-content-center h-100 text-muted">No Image</div>
                                <?php endif; ?>

                                <?php if ((int) $p['total_stok'] <= 0): ?>
                                    <span class="merch-soldout-badge">SOLD OUT</span>
                                <?php endif; ?>

                                <div class="merch-hover-overlay">
                                    <span>DETAIL</span>
                                </div>
                            </div>
                            <div class="pt-2 text-center">
                                <div class="merch-title"><?= esc($p['nama']) ?></div>
                                <div class="merch-price">
                                    Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                                    <?php if (!empty($p['harga_coret'])): ?>
                                        <small class="text-muted ml-1"><del>Rp <?= number_format($p['harga_coret'], 0, ',', '.') ?></del></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.merch-card {
    transition: transform 0.25s ease;
}
.merch-card:hover {
    transform: translateY(-4px);
}
.merch-thumb-wrap {
    position: relative;
    background: #ffffff;
    aspect-ratio: 1 / 1;
    overflow: hidden;
    border: 1px solid #2a2a2a;
}
.merch-thumb-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.35s ease;
}
.merch-card:hover .merch-thumb-img {
    transform: scale(1.05);
}
.merch-hover-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.25s ease;
}
.merch-hover-overlay span {
    color: #ffffff;
    font-weight: 800;
    letter-spacing: 3px;
    font-size: 0.9rem;
    border: 1px solid #fff;
    padding: 6px 16px;
}
.merch-card:hover .merch-hover-overlay {
    opacity: 1;
}
.merch-soldout-badge {
    position: absolute;
    top: 8px;
    left: 8px;
    background: #ff1414;
    color: #fff;
    font-size: 10px;
    font-weight: 800;
    padding: 3px 8px;
    letter-spacing: 1px;
}
.merch-title {
    color: #ffffff;
    font-size: 0.92rem;
    font-weight: 700;
    line-height: 1.3;
}
.merch-price {
    color: #ff1414;
    font-size: 0.95rem;
    font-weight: 800;
    margin-top: 3px;
}
</style>

<?= $this->endSection(); ?>
