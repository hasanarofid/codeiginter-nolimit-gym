<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Model_cabang;
use App\Models\Model_customer;
use App\Models\ModelMerchBanner;
use App\Models\ModelMerchCategory;
use App\Models\ModelMerchImage;
use App\Models\ModelMerchOrder;
use App\Models\ModelMerchOrderItem;
use App\Models\ModelMerchProduct;
use App\Models\ModelMerchVariant;

class Merch extends BaseController
{
    protected $modelProduct;
    protected $modelCategory;
    protected $modelImage;
    protected $modelVariant;
    protected $modelBanner;
    protected $modelOrder;
    protected $modelOrderItem;
    protected $modelCabang;
    protected $modelCustomer;

    public function __construct()
    {
        $this->modelProduct   = new ModelMerchProduct();
        $this->modelCategory  = new ModelMerchCategory();
        $this->modelImage     = new ModelMerchImage();
        $this->modelVariant   = new ModelMerchVariant();
        $this->modelBanner    = new ModelMerchBanner();
        $this->modelOrder     = new ModelMerchOrder();
        $this->modelOrderItem = new ModelMerchOrderItem();
        $this->modelCabang    = new Model_cabang();
        $this->modelCustomer  = new Model_customer();
    }

    private function configureMidtrans(): void
    {
        $serverKey = getenv('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$serverKey    = $serverKey ?: 'SB-Mid-server-gjTHQeKzrXnWReRWgArTQWhB';
        \Midtrans\Config::$isProduction = (getenv('MIDTRANS_IS_PRODUCTION') === 'true');
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;
    }

    private function getMidtransClientKey(): string
    {
        $clientKey = getenv('MIDTRANS_CLIENT_KEY');
        return $clientKey ?: 'SB-Mid-client-_-BUF2ld7yxAhFMo';
    }

    public function index()
    {
        $catSlug = $this->request->getGet('category');
        $data = [
            'title'         => '| Merch',
            'banners'       => $this->modelBanner->getActiveBanners(),
            'categories'    => $this->modelCategory->getActiveCategories(),
            'products'      => $this->modelProduct->getProductsWithMeta($catSlug ?: null, true, false),
            'activeCat'     => $catSlug,
            'cabangs'       => $this->modelCabang->get_cabang('%'),
            'cabang_footer' => $this->mcabangku->findAll(),
        ];

        return view('merch/index', $data);
    }

    public function detail($slug)
    {
        $product = $this->modelProduct->getBySlug($slug);
        if (!$product) {
            return redirect()->to(base_url('merch'));
        }

        $images   = $this->modelImage->getByProduct((int) $product['id']);
        $variants = $this->modelVariant->getByProduct((int) $product['id'], true);

        $data = [
            'title'         => '| ' . $product['nama'],
            'product'       => $product,
            'images'        => $images,
            'variants'      => $variants,
            'cabangs'       => $this->modelCabang->get_cabang('%'),
            'cabang_footer' => $this->mcabangku->findAll(),
        ];

        return view('merch/detail', $data);
    }

    public function cart()
    {
        $cart = session()->get('merch_cart') ?? [];
        $total = 0;
        foreach ($cart as $item) {
            $total += ($item['price'] * $item['qty']);
        }

        $data = [
            'title'         => '| Cart',
            'cart'          => $cart,
            'total'         => $total,
            'cabangs'       => $this->modelCabang->get_cabang('%'),
            'cabang_footer' => $this->mcabangku->findAll(),
        ];

        return view('merch/cart', $data);
    }

    public function addToCart()
    {
        $productId = (int) $this->request->getPost('product_id');
        $variantId = (int) $this->request->getPost('variant_id');
        $qty       = max(1, (int) $this->request->getPost('qty'));
        $buyNow    = $this->request->getPost('buy_now') === '1';

        $product = $this->modelProduct->find($productId);
        $variant = $this->modelVariant->find($variantId);

        if (!$product || (int) $product['is_active'] !== 1 || !$variant || (int) $variant['product_id'] !== $productId) {
            session()->setFlashdata('merch_error', 'Produk atau ukuran tidak valid.');
            return redirect()->back();
        }

        if ((int) $variant['stok'] < $qty) {
            session()->setFlashdata('merch_error', 'Stok ukuran ' . $variant['variant_name'] . ' tidak mencukupi (tersisa ' . $variant['stok'] . ').');
            return redirect()->back();
        }

        $images = $this->modelImage->getByProduct($productId);
        $primaryImg = !empty($images) ? $images[0]['image_path'] : '';
        $price = !empty($variant['price_override']) ? (float) $variant['price_override'] : (float) $product['harga'];

        $cart = session()->get('merch_cart') ?? [];
        $cartKey = $productId . '_' . $variantId;

        if (isset($cart[$cartKey])) {
            $newQty = $cart[$cartKey]['qty'] + $qty;
            if ($newQty > (int) $variant['stok']) {
                $newQty = (int) $variant['stok'];
            }
            $cart[$cartKey]['qty'] = $newQty;
        } else {
            $cart[$cartKey] = [
                'key'          => $cartKey,
                'product_id'   => $productId,
                'variant_id'   => $variantId,
                'nama'         => $product['nama'],
                'slug'         => $product['slug'],
                'variant_name' => $variant['variant_name'],
                'price'        => $price,
                'qty'          => $qty,
                'stok'         => (int) $variant['stok'],
                'image'        => $primaryImg,
            ];
        }

        session()->set('merch_cart', $cart);

        if ($buyNow) {
            return redirect()->to(base_url('checkout'));
        }

        session()->setFlashdata('merch_success', 'Produk ditambahkan ke keranjang.');
        return redirect()->to(base_url('cart'));
    }

    public function updateCart()
    {
        $cart = session()->get('merch_cart') ?? [];
        $qtys = (array) $this->request->getPost('qty');

        foreach ($qtys as $key => $qtyVal) {
            if (!isset($cart[$key])) {
                continue;
            }
            $qty = (int) $qtyVal;
            if ($qty <= 0) {
                unset($cart[$key]);
                continue;
            }
            $variant = $this->modelVariant->find((int) $cart[$key]['variant_id']);
            $maxStok = $variant ? (int) $variant['stok'] : 0;
            if ($maxStok <= 0) {
                unset($cart[$key]);
                continue;
            }
            $cart[$key]['qty']  = min($qty, $maxStok);
            $cart[$key]['stok'] = $maxStok;
        }

        session()->set('merch_cart', $cart);
        session()->setFlashdata('merch_success', 'Keranjang berhasil diperbarui.');
        return redirect()->to(base_url('cart'));
    }

    public function removeCart($key)
    {
        $cart = session()->get('merch_cart') ?? [];
        if (isset($cart[$key])) {
            unset($cart[$key]);
            session()->set('merch_cart', $cart);
        }

        return redirect()->to(base_url('cart'));
    }

    public function checkout()
    {
        $cart = session()->get('merch_cart') ?? [];
        if (empty($cart)) {
            session()->setFlashdata('merch_error', 'Keranjang belanja masih kosong.');
            return redirect()->to(base_url('merch'));
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += ($item['price'] * $item['qty']);
        }

        $member = null;
        if (session()->userid && session()->group === 'MS') {
            $member = $this->modelCustomer->get_customer(session()->userid);
        }

        $data = [
            'title'         => '| Checkout',
            'cart'          => $cart,
            'total'         => $total,
            'member'        => $member,
            'cabangs'       => $this->modelCabang->get_cabang('%'),
            'cabang_footer' => $this->mcabangku->findAll(),
        ];

        return view('merch/checkout', $data);
    }

    public function processCheckout()
    {
        $cart = session()->get('merch_cart') ?? [];
        if (empty($cart)) {
            return redirect()->to(base_url('merch'));
        }

        $customerName  = trim((string) $this->request->getPost('customer_name'));
        $customerPhone = trim((string) $this->request->getPost('customer_phone'));
        $customerEmail = trim((string) $this->request->getPost('customer_email'));
        $deliveryType  = $this->request->getPost('delivery_type') === 'delivery' ? 'delivery' : 'pickup';
        $kdcabPickup   = trim((string) $this->request->getPost('kdcab_pickup'));
        $shippingAddr  = trim((string) $this->request->getPost('shipping_address'));
        $notes         = trim((string) $this->request->getPost('notes'));

        if ($customerName === '' || $customerPhone === '' || $customerEmail === '') {
            session()->setFlashdata('merch_error', 'Nama, No. WA, dan Email wajib diisi.');
            return redirect()->back()->withInput();
        }

        if ($deliveryType === 'pickup' && $kdcabPickup === '') {
            session()->setFlashdata('merch_error', 'Pilih cabang pengambilan terlebih dahulu.');
            return redirect()->back()->withInput();
        }

        if ($deliveryType === 'delivery' && $shippingAddr === '') {
            session()->setFlashdata('merch_error', 'Alamat pengiriman wajib diisi.');
            return redirect()->back()->withInput();
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $totalNominal = 0;
        $midtransItems = [];
        $validatedItems = [];

        foreach ($cart as $item) {
            $product = $this->modelProduct->find((int) $item['product_id']);
            $variant = $this->modelVariant->find((int) $item['variant_id']);

            if (!$product || !$variant || (int) $variant['stok'] < (int) $item['qty']) {
                $db->transRollback();
                session()->setFlashdata('merch_error', 'Stok tidak mencukupi untuk ' . $item['nama'] . ' (' . $item['variant_name'] . ').');
                return redirect()->to(base_url('cart'));
            }

            $unitPrice = !empty($variant['price_override']) ? (float) $variant['price_override'] : (float) $product['harga'];
            $subtotal  = $unitPrice * (int) $item['qty'];
            $totalNominal += $subtotal;

            $validatedItems[] = [
                'product_id'   => (int) $product['id'],
                'variant_id'   => (int) $variant['id'],
                'product_name' => $product['nama'],
                'variant_name' => $variant['variant_name'],
                'price'        => $unitPrice,
                'qty'          => (int) $item['qty'],
                'subtotal'     => $subtotal,
            ];

            $midtransItems[] = [
                'id'       => 'P' . $product['id'] . '-V' . $variant['id'],
                'price'    => (int) round($unitPrice),
                'quantity' => (int) $item['qty'],
                'name'     => substr($product['nama'] . ' (' . $variant['variant_name'] . ')', 0, 50),
            ];

            // Kurangi stok varian
            $this->modelVariant->update((int) $variant['id'], [
                'stok' => (int) $variant['stok'] - (int) $item['qty'],
            ]);
        }

        $orderCode = $this->modelOrder->generateOrderCode();
        $custId    = (session()->userid && session()->group === 'MS') ? session()->userid : null;

        $orderId = (int) $this->modelOrder->insert([
            'order_code'       => $orderCode,
            'custid'           => $custId,
            'customer_name'    => $customerName,
            'customer_phone'   => $customerPhone,
            'customer_email'   => $customerEmail,
            'delivery_type'    => $deliveryType,
            'kdcab_pickup'     => $deliveryType === 'pickup' ? $kdcabPickup : null,
            'shipping_address' => $deliveryType === 'delivery' ? $shippingAddr : null,
            'notes'            => $notes ?: null,
            'total_nominal'    => $totalNominal,
            'payment_status'   => 'pending',
            'order_status'     => 'pending',
        ], true);

        foreach ($validatedItems as $vi) {
            $vi['order_id'] = $orderId;
            $this->modelOrderItem->insert($vi);
        }

        // Request Midtrans Snap Token
        $snapToken = null;
        try {
            $this->configureMidtrans();
            $params = [
                'transaction_details' => [
                    'order_id'     => $orderCode,
                    'gross_amount' => (int) round($totalNominal),
                ],
                'item_details'     => $midtransItems,
                'customer_details' => [
                    'first_name' => $customerName,
                    'email'      => $customerEmail,
                    'phone'      => $customerPhone,
                ],
            ];
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            $this->modelOrder->update($orderId, ['snap_token' => $snapToken]);
        } catch (\Throwable $e) {
            log_message('error', 'Midtrans Merch Snap Error: ' . $e->getMessage());
        }

        $db->transComplete();

        session()->remove('merch_cart');
        return redirect()->to(base_url('merch/order/' . $orderCode));
    }

    public function orderDetail($orderCode)
    {
        $order = $this->modelOrder->getByOrderCode($orderCode);
        if (!$order) {
            return redirect()->to(base_url('merch'));
        }

        // Jika masih pending dan belum ada snap_token, coba generate ulang
        if ($order['payment_status'] === 'pending' && empty($order['snap_token'])) {
            try {
                $this->configureMidtrans();
                $items = $this->modelOrderItem->getByOrderId((int) $order['id']);
                $midtransItems = [];
                foreach ($items as $it) {
                    $midtransItems[] = [
                        'id'       => 'P' . $it['product_id'] . '-V' . $it['variant_id'],
                        'price'    => (int) round($it['price']),
                        'quantity' => (int) $it['qty'],
                        'name'     => substr($it['product_name'] . ' (' . $it['variant_name'] . ')', 0, 50),
                    ];
                }
                $params = [
                    'transaction_details' => [
                        'order_id'     => $order['order_code'],
                        'gross_amount' => (int) round($order['total_nominal']),
                    ],
                    'item_details'     => $midtransItems,
                    'customer_details' => [
                        'first_name' => $order['customer_name'],
                        'email'      => $order['customer_email'],
                        'phone'      => $order['customer_phone'],
                    ],
                ];
                $snapToken = \Midtrans\Snap::getSnapToken($params);
                $this->modelOrder->update((int) $order['id'], ['snap_token' => $snapToken]);
                $order['snap_token'] = $snapToken;
            } catch (\Throwable $e) {
                log_message('error', 'Midtrans Regenerate Snap Error: ' . $e->getMessage());
            }
        }

        $data = [
            'title'           => '| Order ' . $order['order_code'],
            'order'           => $order,
            'items'           => $this->modelOrderItem->getByOrderId((int) $order['id']),
            'midtransClient'  => $this->getMidtransClientKey(),
            'isProduction'    => (getenv('MIDTRANS_IS_PRODUCTION') === 'true'),
            'cabangs'         => $this->modelCabang->get_cabang('%'),
            'cabang_footer'   => $this->mcabangku->findAll(),
        ];

        return view('merch/order_status', $data);
    }

    /**
     * Sinkronisasi status pembayaran dari Midtrans Snap callback JS atau tombol Cek Status.
     */
    public function syncPaymentStatus()
    {
        $json = $this->request->getJSON(true);
        $orderCode = $json['order_id'] ?? $this->request->getPost('order_code');
        if (!$orderCode) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Order code missing']);
        }

        $order = $this->modelOrder->getByOrderCode($orderCode);
        if (!$order) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Order not found']);
        }

        try {
            $this->configureMidtrans();
            $status = \Midtrans\Transaction::status($orderCode);
            $txStatus = $status->transaction_status ?? 'pending';
            $fraudStatus = $status->fraud_status ?? null;
            $paymentType = $status->payment_type ?? ($json['payment_type'] ?? null);
            $txId = $status->transaction_id ?? ($json['transaction_id'] ?? null);

            $update = [
                'payment_method'          => $paymentType,
                'midtrans_transaction_id' => $txId,
            ];

            if ($txStatus === 'settlement' || ($txStatus === 'capture' && $fraudStatus === 'accept')) {
                $update['payment_status'] = 'paid';
                if ($order['order_status'] === 'pending') {
                    $update['order_status'] = 'processing';
                }
                if (empty($order['paid_at'])) {
                    $update['paid_at'] = date('Y-m-d H:i:s');
                }
            } elseif (in_array($txStatus, ['deny', 'cancel'], true)) {
                $update['payment_status'] = 'failed';
            } elseif ($txStatus === 'expire') {
                $update['payment_status'] = 'expired';
            }

            $this->modelOrder->update((int) $order['id'], $update);

            return $this->response->setJSON([
                'status'         => 'success',
                'payment_status' => $update['payment_status'] ?? $order['payment_status'],
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
