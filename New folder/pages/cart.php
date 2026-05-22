<?php
// pages/cart.php
require_once '../config/database.php';
$base_url = '';
include '../components/header.php';

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total_price = 0;
?>

<div class="container my-5 cart-page-content">
    <h2 class="fw-bold mb-4">Keranjang Belanja</h2>
    
    <div class="row">
        <div class="col-lg-8">
            <?php if(count($cart) > 0): ?>
                <?php foreach($cart as $id => $item): 
                    $subtotal = $item['price'] * $item['quantity'];
                    $total_price += $subtotal;
                ?>
                <div class="cart-item">
                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                    <div class="flex-grow-1 ms-3">
                        <h5 class="fw-semibold mb-1"><?= htmlspecialchars($item['name']) ?></h5>
                        <div class="text-primary fw-bold mb-2">Rp <?= number_format($item['price'], 0, ',', '.') ?></div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <form action="../functions/api.php" method="POST" class="cart-update-form m-0 p-0">
                            <input type="hidden" name="action" value="update_cart">
                            <input type="hidden" name="product_id" value="<?= $id ?>">
                            <div class="qty-selector border p-1 rounded-pill bg-light d-flex align-items-center">
                                <button type="button" class="btn btn-sm btn-link text-decoration-none text-dark fw-bold qty-minus">-</button>
                                <input type="number" name="quantity" data-id="<?= $id ?>" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>" class="form-control border-0 bg-transparent text-center fw-bold p-0 m-0" style="width: 40px;" readonly>
                                <button type="button" class="btn btn-sm btn-link text-decoration-none text-dark fw-bold qty-plus">+</button>
                            </div>
                        </form>
                        <form action="../functions/api.php" method="POST" class="m-0 p-0">
                            <input type="hidden" name="action" value="remove_from_cart">
                            <input type="hidden" name="product_id" value="<?= $id ?>">
                            <button type="submit" class="btn btn-link text-danger p-0" title="Hapus"><i class="fa-regular fa-trash-can fs-5"></i></button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5 bg-white rounded-3 shadow-sm">
                    <img src="https://cdn-icons-png.flaticon.com/512/102/102661.png" alt="Empty Cart" width="100" class="mb-4 opacity-50">
                    <h4>Keranjang belanja Anda kosong</h4>
                    <p class="text-muted">Yuk, mulai penuhi dengan hasil tani segar!</p>
                    <a href="../index.php" class="btn btn-primary mt-2">Mulai Belanja</a>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="col-lg-4">
            <div class="summary-card">
                <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Harga (<?= array_sum(array_column($cart, 'quantity')) ?> barang)</span>
                    <span class="fw-semibold">Rp <?= number_format($total_price, 0, ',', '.') ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold fs-5">Total Bayar</span>
                    <span class="fw-bold fs-5 text-primary">Rp <?= number_format($total_price, 0, ',', '.') ?></span>
                </div>
                <a href="checkout.php" class="btn btn-primary w-100 py-2 rounded-pill fw-bold" <?= count($cart) == 0 ? 'disabled onclick="return false;"' : '' ?>>
                    Beli (<span id="cart-total-items"><?= array_sum(array_column($cart, 'quantity')) ?></span>)
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../components/footer.php'; ?>
