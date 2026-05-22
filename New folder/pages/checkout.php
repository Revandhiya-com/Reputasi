<?php
// pages/checkout.php
require_once '../config/database.php';
if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if(count($cart) == 0) {
    header("Location: cart.php");
    exit;
}

$total_price = 0;
foreach($cart as $item) {
    $total_price += $item['price'] * $item['quantity'];
}

$base_url = '';
include '../components/header.php';
?>

<div class="container my-5">
    <h2 class="fw-bold mb-4">Pengiriman & Pembayaran</h2>
    
    <div class="row">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--radius-md);">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-location-dot text-danger me-2"></i>Alamat Pengiriman</h5>
                    <form action="../functions/api.php" method="POST" id="checkout-form">
                        <input type="hidden" name="action" value="checkout">
                        <div class="mb-3">
                            <label class="form-label text-muted small">Nama Penerima</label>
                            <input type="text" class="form-control" name="receiver_name" value="<?= htmlspecialchars($_SESSION['user_name']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Alamat Lengkap</label>
                            <textarea class="form-control" name="address" rows="3" required placeholder="Nama Jalan, Gedung, No. Rumah..."></textarea>
                        </div>
                        
                        <h5 class="fw-bold mt-4 mb-3"><i class="fa-solid fa-wallet text-primary me-2"></i>Metode Pembayaran</h5>
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="form-check border p-3 rounded-3 cursor-pointer">
                                    <input class="form-check-input" type="radio" name="payment_method" id="pay1" value="Transfer Bank" checked>
                                    <label class="form-check-label fw-semibold w-100" for="pay1">
                                        Transfer Bank (Virtual Account)
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-check border p-3 rounded-3 cursor-pointer">
                                    <input class="form-check-input" type="radio" name="payment_method" id="pay2" value="COD">
                                    <label class="form-check-label fw-semibold w-100" for="pay2">
                                        Bayar di Tempat (COD)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-5">
            <div class="summary-card">
                <h5 class="fw-bold mb-4">Ringkasan Pesanan</h5>
                <div class="checkout-items mb-3" style="max-height: 300px; overflow-y: auto;">
                    <?php foreach($cart as $item): ?>
                    <div class="d-flex align-items-center mb-3">
                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                        <div class="ms-3 flex-grow-1">
                            <h6 class="mb-0 fw-semibold fs-6"><?= htmlspecialchars($item['name']) ?></h6>
                            <small class="text-muted"><?= $item['quantity'] ?> x Rp <?= number_format($item['price'], 0, ',', '.') ?></small>
                        </div>
                        <div class="fw-bold">
                            Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Harga Barang</span>
                    <span>Rp <?= number_format($total_price, 0, ',', '.') ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Ongkos Kirim</span>
                    <span>Rp 15.000</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold fs-5">Total Tagihan</span>
                    <span class="fw-bold fs-5 text-primary">Rp <?= number_format($total_price + 15000, 0, ',', '.') ?></span>
                </div>
                <button type="button" onclick="document.getElementById('checkout-form').submit();" class="btn btn-primary w-100 py-3 rounded-pill fw-bold fs-5 shadow">
                    Bayar Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

<?php include '../components/footer.php'; ?>
