<?php
// pages/product_detail.php
require_once '../config/database.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM produk WHERE id = :id");
$stmt->execute(['id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$product) {
    header("Location: ../index.php");
    exit;
}

$base_url = '';
include '../components/header.php';
?>

<div class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="../index.php?q=<?= urlencode($product['category']) ?>"><?= htmlspecialchars($product['category']) ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm" style="border-radius: var(--radius-lg); overflow: hidden;">
        <div class="row g-0">
            <div class="col-md-5">
                <img src="<?= htmlspecialchars($product['image']) ?>" class="img-fluid w-100 h-100 object-fit-cover" alt="<?= htmlspecialchars($product['name']) ?>">
            </div>
            <div class="col-md-7">
                <div class="card-body p-5">
                    <span class="badge bg-success mb-2"><?= htmlspecialchars($product['category']) ?></span>
                    <h2 class="fw-bold mb-3"><?= htmlspecialchars($product['name']) ?></h2>
                    <h3 class="text-primary fw-bold mb-4">Rp <?= number_format($product['price'], 0, ',', '.') ?></h3>
                    
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        <?= nl2br(htmlspecialchars($product['description'])) ?>
                    </p>
                    
                    <div class="d-flex align-items-center mb-4">
                        <span class="fw-semibold me-3">Stok Tersedia:</span>
                        <span class="badge bg-secondary px-3 py-2 fs-6"><?= $product['stock'] ?></span>
                    </div>

                    <form action="../functions/api.php" method="POST" class="d-flex align-items-center gap-3">
                        <input type="hidden" name="action" value="add_to_cart">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        
                        <div class="qty-selector border p-1 rounded-pill bg-light d-flex align-items-center" style="width: fit-content;">
                            <button type="button" class="btn btn-sm btn-link text-decoration-none text-dark fw-bold qty-minus px-3">-</button>
                            <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>" class="form-control border-0 bg-transparent text-center fw-bold" style="width: 50px;" readonly>
                            <button type="button" class="btn btn-sm btn-link text-decoration-none text-dark fw-bold qty-plus px-3">+</button>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-4" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>
                            <i class="fa-solid fa-cart-plus me-2"></i> Tambah ke Keranjang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../components/footer.php'; ?>
