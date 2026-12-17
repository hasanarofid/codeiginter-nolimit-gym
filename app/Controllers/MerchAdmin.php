<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ModelMerchBanner;
use App\Models\ModelMerchCategory;
use App\Models\ModelMerchImage;
use App\Models\ModelMerchOrder;
use App\Models\ModelMerchOrderItem;
use App\Models\ModelMerchProduct;
use App\Models\ModelMerchVariant;

class MerchAdmin extends BaseController
{
    protected $modelProduct;
    protected $modelCategory;
    protected $modelImage;
    protected $modelVariant;
    protected $modelBanner;
    protected $modelOrder;
    protected $modelOrderItem;

    public function __construct()
    {
        $this->modelProduct   = new ModelMerchProduct();
        $this->modelCategory  = new ModelMerchCategory();
        $this->modelImage     = new ModelMerchImage();
        $this->modelVariant   = new ModelMerchVariant();
        $this->modelBanner    = new ModelMerchBanner();
        $this->modelOrder     = new ModelMerchOrder();
        $this->modelOrderItem = new ModelMerchOrderItem();
    }

    private function canAccessAdmin(): bool
    {
        return in_array(session()->group, ['SA', 'AD', 'OP'], true);
    }

    public function index()
    {
        if (!$this->canAccessAdmin()) {
            return redirect()->to(base_url('dashboard'));
        }

        $data = [
            'title'      => 'Merchandise - Produk & Stok',
            'products'   => $this->modelProduct->getProductsWithMeta(null, false, false),
            'permission' => $this->permission,
        ];

        return view('modules/merch/index', $data);
    }

    public function create()
    {
        if (!$this->canAccessAdmin()) {
            return redirect()->to(base_url('dashboard'));
        }

        $data = [
            'title'      => 'Tambah Produk Merchandise',
            'product'    => null,
            'categories' => $this->modelCategory->orderBy('sort_order', 'ASC')->findAll(),
            'images'     => [],
            'variants'   => [
                ['id' => '', 'variant_name' => 'S', 'stok' => 0, 'price_override' => ''],
                ['id' => '', 'variant_name' => 'M', 'stok' => 0, 'price_override' => ''],
                ['id' => '', 'variant_name' => 'L', 'stok' => 0, 'price_override' => ''],
                ['id' => '', 'variant_name' => 'XL', 'stok' => 0, 'price_override' => ''],
            ],
        ];

        return view('modules/merch/form', $data);
    }

    public function edit($id)
    {
        if (!$this->canAccessAdmin()) {
            return redirect()->to(base_url('dashboard'));
        }

        $product = $this->modelProduct->find((int) $id);
        if (!$product) {
            session()->setFlashdata('pesan', '<div class="alert alert-danger">Produk tidak ditemukan.</div>');
            return redirect()->to(base_url('admin/merch'));
        }

        $data = [
            'title'      => 'Edit Produk Merchandise',
            'product'    => $product,
            'categories' => $this->modelCategory->orderBy('sort_order', 'ASC')->findAll(),
            'images'     => $this->modelImage->getByProduct((int) $id),
            'variants'   => $this->modelVariant->getByProduct((int) $id),
        ];

        return view('modules/merch/form', $data);
    }

    public function save()
    {
        if (!$this->canAccessAdmin()) {
            return redirect()->to(base_url('dashboard'));
        }

        $id          = (int) $this->request->getPost('id');
        $nama        = trim((string) $this->request->getPost('nama'));
        $sku         = trim((string) $this->request->getPost('sku'));
        $categoryId  = $this->request->getPost('category_id') ?: null;
        $harga       = (float) $this->request->getPost('harga');
        $hargaCoret  = $this->request->getPost('harga_coret');
        $deskripsi   = (string) $this->request->getPost('deskripsi');
        $sizeChart   = (string) $this->request->getPost('size_chart');
        $isFeatured  = $this->request->getPost('is_featured') ? 1 : 0;
        $isActive    = $this->request->getPost('is_active') ? 1 : 0;

        if ($nama === '' || $harga <= 0) {
            session()->setFlashdata('pesan', '<div class="alert alert-danger">Nama produk dan harga wajib diisi.</div>');
            return redirect()->back()->withInput();
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $payload = [
            'category_id' => $categoryId ? (int) $categoryId : null,
            'sku'         => $sku ?: null,
            'nama'        => $nama,
            'slug'        => $this->modelProduct->makeUniqueSlug($nama, $id > 0 ? $id : null),
            'harga'       => $harga,
            'harga_coret' => ($hargaCoret !== '' && $hargaCoret !== null) ? (float) $hargaCoret : null,
            'deskripsi'   => $deskripsi,
            'size_chart'  => $sizeChart,
            'is_featured' => $isFeatured,
            'is_active'   => $isActive,
        ];

        if ($id > 0) {
            $this->modelProduct->update($id, $payload);
            $productId = $id;
        } else {
            $payload['created_by'] = $this->userId;
            $productId = (int) $this->modelProduct->insert($payload, true);
        }

        // Sync varian ukuran & stok
        $varIds    = (array) $this->request->getPost('variant_id');
        $varNames  = (array) $this->request->getPost('variant_name');
        $varStocks = (array) $this->request->getPost('variant_stok');
        $varPrices = (array) $this->request->getPost('variant_price');

        $keptVariantIds = [];
        foreach ($varNames as $idx => $vName) {
            $vName = trim((string) $vName);
            if ($vName === '') {
                continue;
            }
            $vId    = isset($varIds[$idx]) ? (int) $varIds[$idx] : 0;
            $vStok  = isset($varStocks[$idx]) ? max(0, (int) $varStocks[$idx]) : 0;
            $vPrice = (isset($varPrices[$idx]) && $varPrices[$idx] !== '') ? (float) $varPrices[$idx] : null;

            $varData = [
                'product_id'     => $productId,
                'variant_name'   => $vName,
                'stok'           => $vStok,
                'price_override' => $vPrice,
                'sort_order'     => $idx,
                'is_active'      => 1,
            ];

            if ($vId > 0) {
                $this->modelVariant->update($vId, $varData);
                $keptVariantIds[] = $vId;
            } else {
                $newVarId = (int) $this->modelVariant->insert($varData, true);
                $keptVariantIds[] = $newVarId;
            }
        }

        // Soft delete varian yang dihapus dari form
        $existingVars = $this->modelVariant->getByProduct($productId);
        foreach ($existingVars as $ev) {
            if (!in_array((int) $ev['id'], $keptVariantIds, true)) {
                $this->modelVariant->delete((int) $ev['id']);
            }
        }

        // Upload multi-gambar produk
        $files = $this->request->getFileMultiple('images');
        if ($files) {
            $uploadDir = FCPATH . 'uploads/merch/products';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $existingImgs = $this->modelImage->getByProduct($productId);
            $hasPrimary   = false;
            foreach ($existingImgs as $img) {
                if ((int) $img['is_primary'] === 1) {
                    $hasPrimary = true;
                    break;
                }
            }
            $sortIdx = count($existingImgs);

            foreach ($files as $file) {
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $ext = strtolower((string) $file->getExtension());
                    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                        continue;
                    }
                    $newName = 'prod_' . $productId . '_' . $file->getRandomName();
                    $file->move($uploadDir, $newName);

                    $this->modelImage->insert([
                        'product_id' => $productId,
                        'image_path' => 'uploads/merch/products/' . $newName,
                        'is_primary' => $hasPrimary ? 0 : 1,
                        'sort_order' => $sortIdx++,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                    $hasPrimary = true;
                }
            }
        }

        $db->transComplete();

        session()->setFlashdata('pesan', '<div class="alert alert-success">Produk merchandise berhasil disimpan.</div>');
        return redirect()->to(base_url('admin/merch/edit/' . $productId));
    }

    public function setPrimaryImage($imageId)
    {
        if (!$this->canAccessAdmin()) {
            return redirect()->to(base_url('dashboard'));
        }

        $img = $this->modelImage->find((int) $imageId);
        if ($img) {
            $this->modelImage->where('product_id', $img['product_id'])->set(['is_primary' => 0])->update();
            $this->modelImage->update((int) $imageId, ['is_primary' => 1]);
            session()->setFlashdata('pesan', '<div class="alert alert-success">Foto utama berhasil diubah.</div>');
            return redirect()->to(base_url('admin/merch/edit/' . $img['product_id']));
        }

        return redirect()->to(base_url('admin/merch'));
    }

    public function deleteImage($imageId)
    {
        if (!$this->canAccessAdmin()) {
            return redirect()->to(base_url('dashboard'));
        }

        $img = $this->modelImage->find((int) $imageId);
        if ($img) {
            $productId = (int) $img['product_id'];
            $fullPath  = FCPATH . $img['image_path'];
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
            $this->modelImage->delete((int) $imageId);

            if ((int) $img['is_primary'] === 1) {
                $nextImg = $this->modelImage->where('product_id', $productId)->orderBy('sort_order', 'ASC')->first();
                if ($nextImg) {
                    $this->modelImage->update($nextImg['id'], ['is_primary' => 1]);
                }
            }

            session()->setFlashdata('pesan', '<div class="alert alert-info">Foto produk dihapus.</div>');
            return redirect()->to(base_url('admin/merch/edit/' . $productId));
        }

        return redirect()->to(base_url('admin/merch'));
    }

    public function delete($id)
    {
        if (!$this->canAccessAdmin()) {
            return redirect()->to(base_url('dashboard'));
        }

        $this->modelProduct->delete((int) $id);
        session()->setFlashdata('pesan', '<div class="alert alert-info">Produk berhasil dihapus.</div>');
        return redirect()->to(base_url('admin/merch'));
    }

    public function master()
    {
        if (!$this->canAccessAdmin()) {
            return redirect()->to(base_url('dashboard'));
        }

        $data = [
            'title'      => 'Kategori & Banner Merchandise',
            'categories' => $this->modelCategory->orderBy('sort_order', 'ASC')->findAll(),
            'banners'    => $this->modelBanner->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->findAll(),
        ];

        return view('modules/merch/master', $data);
    }

    public function saveCategory()
    {
        if (!$this->canAccessAdmin()) {
            return redirect()->to(base_url('dashboard'));
        }

        $id   = (int) $this->request->getPost('id');
        $nama = trim((string) $this->request->getPost('nama'));
        $sort = (int) $this->request->getPost('sort_order');
        $act  = $this->request->getPost('is_active') ? 1 : 0;

        if ($nama === '') {
            session()->setFlashdata('pesan', '<div class="alert alert-danger">Nama kategori wajib diisi.</div>');
            return redirect()->to(base_url('admin/merch/master'));
        }

        $slug = url_title($nama, '-', true);
        $data = [
            'nama'       => $nama,
            'slug'       => $slug,
            'sort_order' => $sort,
            'is_active'  => $act,
        ];

        if ($id > 0) {
            $this->modelCategory->update($id, $data);
        } else {
            $this->modelCategory->insert($data);
        }

        session()->setFlashdata('pesan', '<div class="alert alert-success">Kategori berhasil disimpan.</div>');
        return redirect()->to(base_url('admin/merch/master'));
    }

    public function deleteCategory($id)
    {
        if (!$this->canAccessAdmin()) {
            return redirect()->to(base_url('dashboard'));
        }

        $this->modelCategory->delete((int) $id);
        session()->setFlashdata('pesan', '<div class="alert alert-info">Kategori dihapus.</div>');
        return redirect()->to(base_url('admin/merch/master'));
    }

    public function saveBanner()
    {
        if (!$this->canAccessAdmin()) {
            return redirect()->to(base_url('dashboard'));
        }

        $title    = trim((string) $this->request->getPost('title'));
        $subtitle = trim((string) $this->request->getPost('subtitle'));
        $linkUrl  = trim((string) $this->request->getPost('link_url'));
        $sort     = (int) $this->request->getPost('sort_order');
        $file     = $this->request->getFile('image');

        if (!$file || !$file->isValid() || $file->hasMoved()) {
            session()->setFlashdata('pesan', '<div class="alert alert-danger">Gambar banner wajib diupload.</div>');
            return redirect()->to(base_url('admin/merch/master'));
        }

        $ext = strtolower((string) $file->getExtension());
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            session()->setFlashdata('pesan', '<div class="alert alert-danger">Format banner harus JPG, PNG, atau WEBP.</div>');
            return redirect()->to(base_url('admin/merch/master'));
        }

        $uploadDir = FCPATH . 'uploads/merch/banners';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newName = 'banner_' . $file->getRandomName();
        $file->move($uploadDir, $newName);

        $this->modelBanner->insert([
            'title'      => $title ?: null,
            'subtitle'   => $subtitle ?: null,
            'image_path' => 'uploads/merch/banners/' . $newName,
            'link_url'   => $linkUrl ?: null,
            'sort_order' => $sort,
            'is_active'  => 1,
        ]);

        session()->setFlashdata('pesan', '<div class="alert alert-success">Banner promo berhasil ditambahkan.</div>');
        return redirect()->to(base_url('admin/merch/master'));
    }

    public function deleteBanner($id)
    {
        if (!$this->canAccessAdmin()) {
            return redirect()->to(base_url('dashboard'));
        }

        $banner = $this->modelBanner->find((int) $id);
        if ($banner) {
            $fullPath = FCPATH . $banner['image_path'];
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
            $this->modelBanner->delete((int) $id);
        }

        session()->setFlashdata('pesan', '<div class="alert alert-info">Banner dihapus.</div>');
        return redirect()->to(base_url('admin/merch/master'));
    }

    public function orders()
    {
        if (!$this->canAccessAdmin()) {
            return redirect()->to(base_url('dashboard'));
        }

        $status = $this->request->getGet('status');
        $data = [
            'title'          => 'Pesanan Merchandise',
            'orders'         => $this->modelOrder->getOrdersWithCabang($status ?: null),
            'selectedStatus' => $status,
        ];

        return view('modules/merch/orders', $data);
    }

    public function orderDetail($id)
    {
        if (!$this->canAccessAdmin()) {
            return redirect()->to(base_url('dashboard'));
        }

        $order = $this->modelOrder->find((int) $id);
        if (!$order) {
            session()->setFlashdata('pesan', '<div class="alert alert-danger">Pesanan tidak ditemukan.</div>');
            return redirect()->to(base_url('admin/merch/orders'));
        }

        $fullOrder = $this->modelOrder->getByOrderCode($order['order_code']);

        $data = [
            'title' => 'Detail Pesanan #' . $order['order_code'],
            'order' => $fullOrder,
            'items' => $this->modelOrderItem->getByOrderId((int) $id),
        ];

        return view('modules/merch/order_detail', $data);
    }

    public function updateOrderStatus()
    {
        if (!$this->canAccessAdmin()) {
            return redirect()->to(base_url('dashboard'));
        }

        $id            = (int) $this->request->getPost('id');
        $orderStatus   = (string) $this->request->getPost('order_status');
        $paymentStatus = (string) $this->request->getPost('payment_status');

        $order = $this->modelOrder->find($id);
        if (!$order) {
            return redirect()->to(base_url('admin/merch/orders'));
        }

        $allowedOrder   = ['pending', 'processing', 'ready_pickup', 'shipped', 'completed', 'cancelled'];
        $allowedPayment = ['pending', 'paid', 'failed', 'expired'];

        $updateData = [];
        if (in_array($orderStatus, $allowedOrder, true)) {
            $updateData['order_status'] = $orderStatus;
        }
        if (in_array($paymentStatus, $allowedPayment, true)) {
            $updateData['payment_status'] = $paymentStatus;
            if ($paymentStatus === 'paid' && empty($order['paid_at'])) {
                $updateData['paid_at'] = date('Y-m-d H:i:s');
            }
        }

        // Kembalikan stok varian jika order dibatalkan dari status aktif
        if ($orderStatus === 'cancelled' && $order['order_status'] !== 'cancelled') {
            $items = $this->modelOrderItem->getByOrderId($id);
            foreach ($items as $item) {
                if (!empty($item['variant_id'])) {
                    $variant = $this->modelVariant->find((int) $item['variant_id']);
                    if ($variant) {
                        $this->modelVariant->update((int) $variant['id'], [
                            'stok' => (int) $variant['stok'] + (int) $item['qty'],
                        ]);
                    }
                }
            }
        }

        if (!empty($updateData)) {
            $this->modelOrder->update($id, $updateData);
            session()->setFlashdata('pesan', '<div class="alert alert-success">Status pesanan berhasil diperbarui.</div>');
        }

        return redirect()->to(base_url('admin/merch/orders/detail/' . $id));
    }
}
