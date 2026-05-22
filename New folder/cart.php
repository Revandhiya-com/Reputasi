<?php
// cart.php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle actions before any output
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $product_id = $_POST['product_id'];
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

        $stmt = $conn->prepare("SELECT id, quantity FROM carts WHERE user_id = :user_id AND product_id = :product_id");
        $stmt->execute(['user_id' => $user_id, 'product_id' => $product_id]);
        $cartItem = $stmt->fetch();

        if ($cartItem) {
            $newQuantity = $cartItem['quantity'] + $quantity;
            $update = $conn->prepare("UPDATE carts SET quantity = :qty WHERE id = :id");
            $update->execute(['qty' => $newQuantity, 'id' => $cartItem['id']]);
        } else {
            $insert = $conn->prepare("INSERT INTO carts (user_id, product_id, quantity) VALUES (:user_id, :product_id, :qty)");
            $insert->execute(['user_id' => $user_id, 'product_id' => $product_id, 'qty' => $quantity]);
        }
        header("Location: cart.php");
        exit;
    } elseif ($_POST['action'] == 'update') {
        $cart_id = $_POST['cart_id'];
        $quantity = (int)$_POST['quantity'];
        if ($quantity > 0) {
            $update = $conn->prepare("UPDATE carts SET quantity = :qty WHERE id = :id AND user_id = :user_id");
            $update->execute(['qty' => $quantity, 'id' => $cart_id, 'user_id' => $user_id]);
        }
        header("Location: cart.php");
        exit;
    } elseif ($_POST['action'] == 'remove') {
        $cart_id = $_POST['cart_id'];
        $delete = $conn->prepare("DELETE FROM carts WHERE id = :id AND user_id = :user_id");
        $delete->execute(['id' => $cart_id, 'user_id' => $user_id]);
        header("Location: cart.php");
        exit;
    }
}

require_once 'components/header.php';

// Fetch Cart Items
try {
    $stmt = $conn->prepare("SELECT c.id as cart_id, c.quantity as cart_qty, p.* FROM carts c JOIN products p ON c.product_id = p.id WHERE c.user_id = :user_id");
    $stmt->execute(['user_id' => $user_id]);
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $cartItems = [];
}

$totalPrice = 0;
?>

<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-8 fade-in-up">Keranjang Belanja</h1>

        <?php if(empty($cartItems)): ?>
            <div class="bg-white dark:bg-gray-800 rounded-3xl p-12 text-center shadow-sm border border-gray-100 dark:border-gray-700 fade-in-up">
                <div class="w-24 h-24 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa-cart-arrow-down text-4xl text-gray-400"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Keranjang Kosong</h2>
                <p class="text-gray-500 dark:text-gray-400 mb-8">Anda belum menambahkan produk apapun ke keranjang.</p>
                <a href="products.php" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white font-semibold px-8 py-3 rounded-xl transition-all shadow-lg shadow-brand-500/30">
                    Mulai Belanja <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        <?php else: ?>
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Cart Items List -->
                <div class="lg:w-2/3 space-y-4 stagger-cards">
                    <?php foreach($cartItems as $item): 
                        $currentPrice = (isset($item['discount_price']) && $item['discount_price'] > 0) ? $item['discount_price'] : $item['price'];
                        $subtotal = $currentPrice * $item['cart_qty'];
                        $totalPrice += $subtotal;
                    ?>
                        <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 sm:p-6 flex flex-col sm:flex-row items-center gap-6 shadow-sm border border-gray-100 dark:border-gray-700 relative group">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="w-24 h-24 sm:w-32 sm:h-32 object-cover rounded-xl bg-gray-100 dark:bg-gray-700">
                            
                            <div class="flex-1 text-center sm:text-left w-full">
                                <a href="product_detail.php?id=<?php echo $item['id']; ?>" class="text-lg font-bold text-gray-900 dark:text-white hover:text-brand-600 transition block mb-1">
                                    <?php echo htmlspecialchars($item['name']); ?>
                                </a>
                                <p class="text-brand-600 dark:text-brand-400 font-bold mb-4">Rp <?php echo number_format($currentPrice, 0, ',', '.'); ?></p>
                                
                                <div class="flex items-center justify-center sm:justify-start gap-6">
                                    <form action="" method="POST" class="flex items-center bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                        
                                        <button type="submit" onclick="this.parentNode.querySelector('input[type=number]').stepDown();" class="px-3 py-1 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400 transition">
                                            <i class="fa-solid fa-minus text-xs"></i>
                                        </button>
                                        <input type="number" name="quantity" value="<?php echo $item['cart_qty']; ?>" min="1" max="<?php echo $item['stock']; ?>" class="w-12 text-center text-sm font-semibold bg-transparent border-none focus:ring-0 dark:text-white p-0">
                                        <button type="submit" onclick="this.parentNode.querySelector('input[type=number]').stepUp();" class="px-3 py-1 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400 transition">
                                            <i class="fa-solid fa-plus text-xs"></i>
                                        </button>
                                    </form>

                                    <form action="" method="POST">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium flex items-center gap-1 transition">
                                            <i class="fa-solid fa-trash-can"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            <div class="hidden sm:block text-right">
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Subtotal</p>
                                <p class="font-bold text-gray-900 dark:text-white">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Order Summary -->
                <div class="lg:w-1/3 fade-in-up">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl border border-gray-100 dark:border-gray-700 sticky top-28">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6">Ringkasan Pesanan</h3>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                <span>Total Harga (<?php echo count($cartItems); ?> Barang)</span>
                                <span>Rp <?php echo number_format($totalPrice, 0, ',', '.'); ?></span>
                            </div>
                            <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                <span>Ongkos Kirim</span>
                                <span class="text-brand-500 font-medium">Gratis</span>
                            </div>
                        </div>
                        
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mb-6">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-gray-900 dark:text-white">Total Belanja</span>
                                <span class="text-2xl font-extrabold text-brand-600 dark:text-brand-400">Rp <?php echo number_format($totalPrice, 0, ',', '.'); ?></span>
                            </div>
                        </div>
                        
                        <a href="checkout.php" class="w-full block text-center bg-brand-600 hover:bg-brand-700 text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-brand-500/30 hover:shadow-brand-500/50 hover:-translate-y-0.5">
                            Lanjut ke Pembayaran
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'components/footer.php'; ?>
