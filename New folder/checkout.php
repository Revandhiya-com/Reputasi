<?php
// checkout.php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $stmt = $conn->prepare("SELECT c.quantity as cart_qty, p.* FROM carts c JOIN products p ON c.product_id = p.id WHERE c.user_id = :user_id");
    $stmt->execute(['user_id' => $user_id]);
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $cartItems = [];
}

if (empty($cartItems)) {
    header("Location: cart.php");
    exit;
}

$totalPrice = 0;
$totalWeight = 0;
foreach($cartItems as &$item) {
    $currentPrice = (isset($item['discount_price']) && $item['discount_price'] > 0) ? $item['discount_price'] : $item['price'];
    $item['current_price'] = $currentPrice;
    $totalPrice += $currentPrice * $item['cart_qty'];
    $totalWeight += ($item['weight'] ?? 1000) * $item['cart_qty'];
}
unset($item);

// Simple shipping cost calculation (e.g. Rp 10.000 per kg)
$shippingCost = ceil($totalWeight / 1000) * 10000;
$grandTotal = $totalPrice + $shippingCost;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $address = trim($_POST['address']);
    $payment_method = $_POST['payment_method'];
    $shipping_courier = $_POST['shipping_courier'] ?? 'Reguler (2-3 Hari)';

    if(!empty($address) && !empty($payment_method)) {
        try {
            $conn->beginTransaction();

            $stmtOrder = $conn->prepare("INSERT INTO orders (user_id, total_price, status, address, payment_method, shipping_courier, shipping_cost) VALUES (:user_id, :total_price, 'menunggu_pembayaran', :address, :payment_method, :shipping_courier, :shipping_cost)");
            $stmtOrder->execute([
                'user_id' => $user_id,
                'total_price' => $grandTotal,
                'address' => $address,
                'payment_method' => $payment_method,
                'shipping_courier' => $shipping_courier,
                'shipping_cost' => $shippingCost
            ]);
            $order_id = $conn->lastInsertId();

            foreach ($cartItems as $item) {
                // Ensure sufficient stock
                if ($item['stock'] < $item['cart_qty']) {
                    throw new Exception("Stok produk '{$item['name']}' tidak mencukupi.");
                }

                $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (:order_id, :product_id, :quantity, :price)");
                $stmtItem->execute([
                    'order_id' => $order_id,
                    'product_id' => $item['id'],
                    'quantity' => $item['cart_qty'],
                    'price' => $item['current_price']
                ]);

                // Reduce stock
                $stmtStock = $conn->prepare("UPDATE products SET stock = stock - :qty WHERE id = :id");
                $stmtStock->execute(['qty' => $item['cart_qty'], 'id' => $item['id']]);
            }

            // Clear Cart
            $stmtClear = $conn->prepare("DELETE FROM carts WHERE user_id = :user_id");
            $stmtClear->execute(['user_id' => $user_id]);

            $conn->commit();
            header("Location: orders.php?success=1");
            exit;
        } catch (Exception $e) {
            $conn->rollBack();
            $error = $e->getMessage();
        }
    } else {
        $error = "Alamat dan metode pembayaran wajib diisi.";
    }
}

require_once 'components/header.php';
?>

<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-8 fade-in-up">Checkout</h1>

        <?php if(isset($error)): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl relative mb-6 shadow-sm flex items-start gap-3">
                <i class="fa-solid fa-circle-exclamation mt-1"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="flex flex-col lg:flex-row gap-8">
            <div class="lg:w-2/3 space-y-6 fade-in-up">
                
                <!-- Shipping Address -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-brand-500"></i> Alamat Pengiriman
                    </h2>
                    <div class="space-y-4">
                        <textarea name="address" required rows="4" class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-900/50 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition-all placeholder-gray-400" placeholder="Masukkan alamat lengkap pengiriman..."><?php 
                            $stmtUser = $conn->prepare("SELECT address FROM users WHERE id = ?");
                            $stmtUser->execute([$user_id]);
                            $u = $stmtUser->fetch();
                            echo htmlspecialchars($u['address'] ?? '');
                        ?></textarea>
                    </div>
                </div>

                <!-- Shipping Courier -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-truck-fast text-brand-500"></i> Jasa Pengiriman
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="relative flex cursor-pointer rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50 p-4 shadow-sm focus:outline-none hover:border-brand-500 transition-all">
                            <input type="radio" name="shipping_courier" value="Reguler (2-3 Hari)" class="peer sr-only" required checked>
                            <div class="flex items-center gap-4 w-full">
                                <div class="w-12 h-12 bg-brand-100 dark:bg-brand-900/30 text-brand-600 rounded-lg flex items-center justify-center text-xl shrink-0">
                                    <i class="fa-solid fa-truck"></i>
                                </div>
                                <div class="flex-1">
                                    <span class="block text-sm font-semibold text-gray-900 dark:text-white">Reguler</span>
                                    <span class="block text-xs text-gray-500 dark:text-gray-400">Estimasi 2-3 Hari</span>
                                </div>
                            </div>
                            <span class="pointer-events-none absolute -inset-px rounded-xl border-2 border-transparent peer-checked:border-brand-500 transition-all"></span>
                        </label>

                        <label class="relative flex cursor-pointer rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50 p-4 shadow-sm focus:outline-none hover:border-brand-500 transition-all">
                            <input type="radio" name="shipping_courier" value="Instan (Hari Ini)" class="peer sr-only" required>
                            <div class="flex items-center gap-4 w-full">
                                <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900/30 text-orange-600 rounded-lg flex items-center justify-center text-xl shrink-0">
                                    <i class="fa-solid fa-bolt"></i>
                                </div>
                                <div class="flex-1">
                                    <span class="block text-sm font-semibold text-gray-900 dark:text-white">Instan</span>
                                    <span class="block text-xs text-gray-500 dark:text-gray-400">Tiba Hari Ini</span>
                                </div>
                            </div>
                            <span class="pointer-events-none absolute -inset-px rounded-xl border-2 border-transparent peer-checked:border-brand-500 transition-all"></span>
                        </label>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-wallet text-brand-500"></i> Metode Pembayaran
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="relative flex cursor-pointer rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50 p-4 shadow-sm focus:outline-none hover:border-brand-500 transition-all">
                            <input type="radio" name="payment_method" value="Transfer Bank" class="peer sr-only" required checked>
                            <div class="flex items-center gap-4 w-full">
                                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 text-blue-600 rounded-lg flex items-center justify-center text-xl shrink-0">
                                    <i class="fa-solid fa-building-columns"></i>
                                </div>
                                <div class="flex-1">
                                    <span class="block text-sm font-semibold text-gray-900 dark:text-white">Transfer Bank</span>
                                    <span class="block text-xs text-gray-500 dark:text-gray-400">BCA, Mandiri, BNI</span>
                                </div>
                            </div>
                            <span class="pointer-events-none absolute -inset-px rounded-xl border-2 border-transparent peer-checked:border-brand-500 transition-all"></span>
                        </label>
                        
                        <label class="relative flex cursor-pointer rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50 p-4 shadow-sm focus:outline-none hover:border-brand-500 transition-all">
                            <input type="radio" name="payment_method" value="E-Wallet" class="peer sr-only" required>
                            <div class="flex items-center gap-4 w-full">
                                <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 rounded-lg flex items-center justify-center text-xl shrink-0">
                                    <i class="fa-solid fa-mobile-screen-button"></i>
                                </div>
                                <div class="flex-1">
                                    <span class="block text-sm font-semibold text-gray-900 dark:text-white">E-Wallet</span>
                                    <span class="block text-xs text-gray-500 dark:text-gray-400">GoPay, OVO, Dana</span>
                                </div>
                            </div>
                            <span class="pointer-events-none absolute -inset-px rounded-xl border-2 border-transparent peer-checked:border-brand-500 transition-all"></span>
                        </label>
                    </div>
                </div>

                <!-- Ordered Items -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Produk yang Dipesan</h2>
                    <div class="space-y-4">
                        <?php foreach($cartItems as $item): ?>
                            <div class="flex items-center gap-4 border-b border-gray-100 dark:border-gray-700 pb-4 last:border-0 last:pb-0">
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="" class="w-16 h-16 rounded-xl object-cover bg-gray-100 dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-900 dark:text-white text-sm hover:text-brand-600 transition truncate"><a href="product_detail.php?id=<?php echo $item['id']; ?>"><?php echo htmlspecialchars($item['name']); ?></a></h4>
                                    <p class="text-xs text-gray-500 mt-1"><?php echo $item['cart_qty']; ?> x Rp <?php echo number_format($item['current_price'], 0, ',', '.'); ?></p>
                                </div>
                                <div class="font-bold text-gray-900 dark:text-white text-sm text-right">
                                    Rp <?php echo number_format($item['current_price'] * $item['cart_qty'], 0, ',', '.'); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="lg:w-1/3 fade-in-up">
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl border border-gray-100 dark:border-gray-700 sticky top-28">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6">Ringkasan Pembayaran</h3>
                    <div class="space-y-4 mb-6 text-sm">
                        <div class="flex justify-between text-gray-600 dark:text-gray-400">
                            <span>Total Harga (<?php echo count($cartItems); ?> Barang)</span>
                            <span class="font-semibold text-gray-900 dark:text-white">Rp <?php echo number_format($totalPrice, 0, ',', '.'); ?></span>
                        </div>
                        <div class="flex justify-between text-gray-600 dark:text-gray-400">
                            <span>Total Berat</span>
                            <span class="font-semibold text-gray-900 dark:text-white"><?php echo number_format($totalWeight/1000, 1, ',', '.'); ?> kg</span>
                        </div>
                        <div class="flex justify-between text-gray-600 dark:text-gray-400">
                            <span>Ongkos Kirim</span>
                            <span class="font-semibold text-gray-900 dark:text-white">Rp <?php echo number_format($shippingCost, 0, ',', '.'); ?></span>
                        </div>
                    </div>
                    
                    <div class="border-t border-dashed border-gray-200 dark:border-gray-700 pt-4 mb-6">
                        <div class="flex justify-between items-end">
                            <span class="text-lg font-bold text-gray-900 dark:text-white">Total Tagihan</span>
                            <span class="text-3xl font-extrabold text-brand-600 dark:text-brand-400">Rp <?php echo number_format($grandTotal, 0, ',', '.'); ?></span>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full block text-center bg-brand-600 hover:bg-brand-700 text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-brand-500/30 hover:shadow-brand-500/50 hover:-translate-y-0.5">
                        Buat Pesanan
                    </button>
                    
                    <p class="text-xs text-gray-500 text-center mt-4">
                        Dengan membuat pesanan, Anda menyetujui Syarat & Ketentuan TaniMart.
                    </p>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require_once 'components/footer.php'; ?>
