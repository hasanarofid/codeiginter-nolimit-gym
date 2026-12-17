-- =========================================================================
-- Data Contoh (Demo) Modul Merchandise - NoLimit Training Facility
-- Jalankan di phpMyAdmin setelah tabel merch_* dibuat.
-- Gambar awal memakai aset lokal yang sudah ada di public/img/ sebagai
-- placeholder agar langsung tampil, dan bisa diganti kapan saja lewat Admin.
-- =========================================================================

-- 1. Kategori
INSERT INTO `merch_categories` (`id`, `nama`, `slug`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'T-Shirt', 't-shirt', 1, 1, NOW(), NOW()),
(2, 'Fighting Gear', 'fighting-gear', 2, 1, NOW(), NOW()),
(3, 'Hoodie & Longsleeve', 'hoodie-longsleeve', 3, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `nama` = VALUES(`nama`), `is_active` = VALUES(`is_active`);

-- 2. Banner Promo Halaman /merch
INSERT INTO `merch_banners` (`id`, `title`, `subtitle`, `image_path`, `link_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'NO LIMITS OFFICIAL MERCH', 'Training Apparel & Fight Gear Collection', 'img/bg-3.jpeg', '/merch', 1, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `image_path` = VALUES(`image_path`);

-- 3. Tiga Produk Contoh
INSERT INTO `merch_products` (`id`, `category_id`, `sku`, `nama`, `slug`, `harga`, `harga_coret`, `deskripsi`, `size_chart`, `is_featured`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'NL-TS-001', 'NoLimits Regular T-Shirt Black', 'nolimits-regular-t-shirt-black', 159000, 199000,
 'Official NoLimits Training Facility T-Shirt.\nBahan Cotton Combed 24s premium, nyaman untuk latihan gym maupun daily wear.\nSablon Plastisol High-Density.\n\n*Toleransi ukuran 1 - 2 cm karena pengukuran manual.',
 'S  : 51 x 69 cm\nM  : 52 x 72 cm\nL  : 54 x 74 cm\nXL : 58 x 78 cm',
 1, 1, 'sadmin', NOW(), NOW()),

(2, 2, 'NL-GLV-001', 'NoLimits Pro Boxing Gloves', 'nolimits-pro-boxing-gloves', 450000, 520000,
 'Sarung tinju & muaythai resmi NoLimits dengan padding multi-layer untuk perlindungan maksimal saat heavy bag dan sparring.\nMaterial Synthetic Leather tahan lama dengan velcro wrist support.',
 '10 oz : Berat Badan < 60 kg\n12 oz : Berat Badan 60 - 75 kg\n14 oz : Berat Badan > 75 kg',
 1, 1, 'sadmin', NOW(), NOW()),

(3, 3, 'NL-HD-001', 'NoLimits Heavyweight Training Hoodie', 'nolimits-heavyweight-training-hoodie', 325000, 375000,
 'Hoodie fleece 330gsm potongan boxy/regular fit untuk pemanasan sebelum latihan atau dipakai harian.\nDilengkapi saku kanguru dan bordir logo NoLimits.',
 'M  : 56 x 70 cm\nL  : 59 x 73 cm\nXL : 62 x 76 cm',
 0, 1, 'sadmin', NOW(), NOW())
ON DUPLICATE KEY UPDATE `nama` = VALUES(`nama`), `harga` = VALUES(`harga`), `is_active` = VALUES(`is_active`);

-- 4. Varian Ukuran & Stok
INSERT INTO `merch_product_variants` (`product_id`, `variant_name`, `stok`, `price_override`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'S', 10, NULL, 1, 1, NOW(), NOW()),
(1, 'M', 15, NULL, 2, 1, NOW(), NOW()),
(1, 'L', 15, NULL, 3, 1, NOW(), NOW()),
(1, 'XL', 8, NULL, 4, 1, NOW(), NOW()),

(2, '10 oz', 6, NULL, 1, 1, NOW(), NOW()),
(2, '12 oz', 10, NULL, 2, 1, NOW(), NOW()),
(2, '14 oz', 5, NULL, 3, 1, NOW(), NOW()),

(3, 'M', 7, NULL, 1, 1, NOW(), NOW()),
(3, 'L', 10, NULL, 2, 1, NOW(), NOW()),
(3, 'XL', 5, NULL, 3, 1, NOW(), NOW());

-- 5. Gambar Produk Demo (file sudah disiapkan di public/uploads/merch/products/)
DELETE FROM `merch_product_images` WHERE `product_id` IN (1, 2, 3);
INSERT INTO `merch_product_images` (`product_id`, `image_path`, `is_primary`, `sort_order`, `created_at`) VALUES
(1, 'uploads/merch/products/demo-tshirt.jpg', 1, 1, NOW()),
(2, 'uploads/merch/products/demo-gloves.jpg', 1, 1, NOW()),
(3, 'uploads/merch/products/demo-hoodie.jpg', 1, 1, NOW());
