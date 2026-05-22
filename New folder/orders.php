<?php
// orders.php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'upload_proof' && isset($_FILES['payment_proof']) && isset($_POST['order_id'])) {
        $order_id = $_POST['order_id'];
        
        // Verify order belongs to user and is waiting payment
        $stmt = $conn->prepare("SELECT id FROM orders WHERE id = ? AND user_id = ? AND status = 'menunggu_pembayaran'");
        $stmt->execute([$order_id, $user_id]);
        if ($stmt->fetch()) {
            if (!is_dir('uploads/payments')) { @mkdir('uploads/payments', 0777, true); }
            $ext = pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION);
            $filename = 'uploads/payments/' . time() . '_' . $order_id . '.' . $ext;
            
            if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $filename)) {
                $update = $conn->prepare("UPDATE orders SET payment_proof = ?, status = 'diproses' WHERE id = ?");
                $update->execute([$filename, $order_id]);
                header("Location: orders.php?msg=proof_uploaded");
                exit;
            }
        }
    } elseif ($_POST['action'] == 'submit_review' && isset($_POST['product_id']) && isset($_POST['order_id'])) {
        $product_id = $_POST['product_id'];
        $order_id = $_POST['order_id'];
        $rating = (int)$_POST['rating'];
        $comment = trim($_POST['comment']);

        $stmtChk = $conn->prepare("SELECT id FROM reviews WHERE user_id = ? AND product_id = ? AND order_id = ?");
        $stmtChk->execute([$user_id, $product_id, $order_id]);
        if (!$stmtChk->fetch()) {
            $stmt = $conn->prepare("INSERT INTO reviews (user_id, product_id, order_id, rating, comment) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $product_id, $order_id, $rating, $comment]);
        }
        header("Location: orders.php?msg=review_submitted");
        exit;
    }
}

require_once 'components/header.php';

// Fetch User's Orders
try {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC");
    $stmt->execute(['user_id' => $user_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $orders = [];
}
?>

<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-8 gap-4 fade-in-up">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">Pesanan Saya</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Pantau status pengiriman dan riwayat pembelanjaan Anda.</p>
            </div>
            <a href="products.php" class="bg-brand-600 hover:bg-brand-700 text-white font-semibold px-6 py-2.5 rounded-xl transition-all shadow-lg shadow-brand-500/30 whitespace-nowrap">
                Belanja Lagi
            </a>
        </div>

        <?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
            <div class="bg-green-100 dark:bg-green-900/30 border border-green-500 text-green-700 dark:text-green-400 p-4 rounded-2xl mb-8 flex items-center gap-3 shadow-sm fade-in-up">
                <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div>
                    <h4 class="font-bold">Pesanan Berhasil Dibuat!</h4>
                    <p class="text-sm opacity-90">Terima kasih atas pembelian Anda. Silakan selesaikan pembayaran sesuai metode yang dipilih.</p>
                </div>
            </div>
        <?php endif; ?>
        <?php if(isset($_GET['msg'])): ?>
            <div class="bg-blue-100 dark:bg-blue-900/30 border border-blue-500 text-blue-700 dark:text-blue-400 p-4 rounded-2xl mb-8 flex items-center gap-3 shadow-sm fade-in-up">
                <i class="fa-solid fa-info-circle ml-2"></i>
                <p class="text-sm font-medium">
                    <?php 
                        if($_GET['msg'] == 'proof_uploaded') echo "Bukti pembayaran berhasil diunggah dan sedang kami verifikasi.";
                        if($_GET['msg'] == 'review_submitted') echo "Terima kasih! Ulasan Anda telah berhasil dikirim.";
                    ?>
                </p>
            </div>
        <?php endif; ?>

        <?php if(empty($orders)): ?>
            <div class="bg-white dark:bg-gray-800 rounded-3xl p-12 text-center shadow-sm border border-gray-100 dark:border-gray-700 fade-in-up">
                <div class="w-24 h-24 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa-receipt text-4xl text-gray-400"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Belum ada Transaksi</h2>
                <p class="text-gray-500 dark:text-gray-400 mb-8">Anda belum memiliki riwayat pesanan.</p>
                <a href="products.php" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white font-semibold px-8 py-3 rounded-xl transition-all shadow-lg shadow-brand-500/30">
                    Belanja Sekarang <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        <?php else: ?>
            <div class="space-y-6 stagger-cards">
                <?php foreach($orders as $order): 
                    $stmtItems = $conn->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = :order_id");
                    $stmtItems->execute(['order_id' => $order['id']]);
                    $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
                ?>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-shadow">
                        <!-- Order Header -->
                        <div class="bg-gray-50 dark:bg-gray-900/50 px-6 py-4 border-b border-gray-100 dark:border-gray-700/80 flex flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center gap-6 flex-wrap">
                                <div>
                                    <p class="text-xs text-gray-400 uppercase tracking-wider">Tanggal</p>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white"><?php echo date('d M Y', strtotime($order['created_at'])); ?></p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 uppercase tracking-wider">ID Pesanan</p>
                                    <p class="text-sm font-bold text-brand-600 dark:text-brand-400">#<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 uppercase tracking-wider">Metode Pembayaran</p>
                                    <p class="text-sm font-semibold text-gray-700 dark:text-gray-300"><?php echo htmlspecialchars($order['payment_method']); ?></p>
                                </div>
                            </div>
                            
                            <div>
                                <span class="px-3 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-wider shadow-sm
                                    <?php 
                                        if($order['status']=='selesai') echo 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400';
                                        elseif($order['status']=='dibatalkan') echo 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400';
                                        elseif($order['status']=='dikirim') echo 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400';
                                        elseif($order['status']=='menunggu_pembayaran') echo 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400';
                                        else echo 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400';
                                    ?>">
                                    <?php echo str_replace('_', ' ', htmlspecialchars($order['status'])); ?>
                                </span>
                            </div>
                        </div>

                        <!-- Order Body (Items List) -->
                        <div class="p-6 divide-y divide-gray-100 dark:divide-gray-700/50">
                            <?php foreach($items as $item): 
                                // Check if reviewed
                                $stmtRev = $conn->prepare("SELECT id FROM reviews WHERE order_id = ? AND product_id = ?");
                                $stmtRev->execute([$order['id'], $item['product_id']]);
                                $hasReviewed = $stmtRev->fetch();
                            ?>
                                <div class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center gap-4">
                                    <div class="flex items-center gap-4 flex-1">
                                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="" class="w-16 h-16 rounded-xl object-cover bg-gray-100 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                                        <div>
                                            <h4 class="font-bold text-gray-900 dark:text-white text-sm"><a href="product_detail.php?id=<?php echo $item['product_id']; ?>" class="hover:text-brand-600"><?php echo htmlspecialchars($item['name']); ?></a></h4>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1"><?php echo $item['quantity']; ?> x Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></p>
                                        </div>
                                    </div>
                                    <div class="flex flex-row sm:flex-col items-center sm:items-end justify-between sm:justify-center gap-2 w-full sm:w-auto">
                                        <p class="font-bold text-gray-900 dark:text-white text-sm">Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></p>
                                        
                                        <?php if($order['status'] == 'selesai' && !$hasReviewed): ?>
                                            <button onclick="document.getElementById('review-form-<?php echo $order['id'].'-'.$item['product_id']; ?>').classList.toggle('hidden')" class="text-xs font-bold text-brand-600 dark:text-brand-400 hover:underline">
                                                Tulis Ulasan <i class="fa-solid fa-pen ml-1"></i>
                                            </button>
                                        <?php elseif($order['status'] == 'selesai' && $hasReviewed): ?>
                                            <span class="text-[10px] bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400 px-2 py-0.5 rounded font-bold uppercase"><i class="fa-solid fa-check mr-1"></i> Diulas</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Review Form (Hidden by default) -->
                                <?php if($order['status'] == 'selesai' && !$hasReviewed): ?>
                                    <div id="review-form-<?php echo $order['id'].'-'.$item['product_id']; ?>" class="hidden bg-gray-50 dark:bg-gray-900/50 p-4 rounded-xl mt-2 mb-4 border border-gray-200 dark:border-gray-700">
                                        <form action="" method="POST" class="space-y-4">
                                            <input type="hidden" name="action" value="submit_review">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                            
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Rating</label>
                                                <select name="rating" required class="bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm rounded-lg focus:ring-brand-500 p-2 outline-none">
                                                    <option value="5">⭐⭐⭐⭐⭐ (5/5) Sangat Bagus</option>
                                                    <option value="4">⭐⭐⭐⭐ (4/5) Bagus</option>
                                                    <option value="3">⭐⭐⭐ (3/5) Cukup</option>
                                                    <option value="2">⭐⭐ (2/5) Kurang</option>
                                                    <option value="1">⭐ (1/5) Buruk</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Komentar</label>
                                                <textarea name="comment" required rows="2" class="w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm rounded-lg focus:ring-brand-500 p-2 outline-none" placeholder="Bagaimana kualitas produk ini?"></textarea>
                                            </div>
                                            <div class="text-right">
                                                <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white font-bold py-2 px-4 rounded-lg text-xs transition shadow-sm">Kirim Ulasan</button>
                                            </div>
                                        </form>
                                    </div>
                                <?php endif; ?>

                            <?php endforeach; ?>
                        </div>

                        <!-- Order Footer -->
                        <div class="bg-gray-50/50 dark:bg-gray-900/10 px-6 py-5 border-t border-gray-100 dark:border-gray-700/80 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                            <div class="flex-1">
                                <?php if($order['status'] == 'menunggu_pembayaran'): ?>
                                    <div class="bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800 p-4 rounded-xl">
                                        <p class="text-sm text-orange-800 dark:text-orange-300 font-semibold mb-2">Silakan transfer sesuai total tagihan ke:</p>
                                        <p class="font-bold text-gray-900 dark:text-white">BCA: 1234567890 a.n. TaniMart</p>
                                        
                                        <form action="" method="POST" enctype="multipart/form-data" class="mt-4 flex items-center gap-3">
                                            <input type="hidden" name="action" value="upload_proof">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <input type="file" name="payment_proof" required accept="image/*" class="text-xs file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-orange-100 file:text-orange-700 hover:file:bg-orange-200 text-gray-500 max-w-[200px]">
                                            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-1.5 px-4 rounded-lg text-xs transition shadow-sm">
                                                Upload Bukti
                                            </button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <div>
                                        <p class="text-xs text-gray-400 mb-0.5">Pengiriman</p>
                                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-200"><?php echo htmlspecialchars($order['shipping_courier']); ?></p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 max-w-sm truncate"><?php echo htmlspecialchars($order['address']); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="text-left md:text-right w-full md:w-auto mt-2 md:mt-0 pt-4 md:pt-0 border-t md:border-t-0 border-gray-200 dark:border-gray-700">
                                <span class="text-sm text-gray-500 dark:text-gray-400 mr-2">Total Tagihan:</span>
                                <span class="text-2xl font-extrabold text-brand-600 dark:text-brand-400">Rp <?php echo number_format($order['total_price'], 0, ',', '.'); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'components/footer.php'; ?>
