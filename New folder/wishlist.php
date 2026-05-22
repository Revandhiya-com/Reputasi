<?php
// wishlist.php
require_once 'config/database.php';

// Handle Add/Remove Action
if (isset($_GET['action']) || isset($_GET['add'])) {
    $prod_id = 0;
    if (isset($_GET['add'])) {
        $prod_id = (int)$_GET['add'];
    } elseif (isset($_GET['action']) && $_GET['action'] == 'toggle') {
        $prod_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    }
    
    if ($prod_id > 0) {
        // Toggle item in wishlist
        $key = array_search($prod_id, $_SESSION['wishlist']);
        if ($key !== false) {
            unset($_SESSION['wishlist'][$key]);
            $_SESSION['wishlist'] = array_values($_SESSION['wishlist']); // Re-index array
        } else {
            $_SESSION['wishlist'][] = $prod_id;
        }
        
        // Redirect back to previous page or wishlist
        $redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'wishlist.php';
        header("Location: " . $redirect);
        exit;
    }
}

require_once 'components/header.php';

// Fetch Wishlist Items
$wishlistProducts = [];
if (!empty($_SESSION['wishlist'])) {
    try {
        $placeholders = implode(',', array_fill(0, count($_SESSION['wishlist']), '?'));
        $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($_SESSION['wishlist']);
        $wishlistProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $wishlistProducts = [];
    }
}
?>

<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8 fade-in-up">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">Favorit Saya</h1>
                <p class="text-gray-500 dark:text-gray-400">Hasil tani kesukaan Anda yang disimpan untuk nanti.</p>
            </div>
            <a href="products.php" class="bg-brand-600 hover:bg-brand-700 text-white font-semibold px-6 py-2.5 rounded-xl transition-all shadow-lg shadow-brand-500/30">
                Lanjut Belanja
            </a>
        </div>

        <?php if(empty($wishlistProducts)): ?>
            <div class="bg-white dark:bg-gray-800 rounded-3xl p-12 text-center shadow-sm border border-gray-100 dark:border-gray-700 fade-in-up">
                <div class="w-24 h-24 bg-red-50 dark:bg-red-950/20 rounded-full flex items-center justify-center mx-auto mb-6 text-red-500">
                    <i class="fa-regular fa-heart text-4xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Wishlist Masih Kosong</h2>
                <p class="text-gray-500 dark:text-gray-400 mb-8">Anda belum menambahkan produk ke daftar favorit.</p>
                <a href="products.php" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white font-semibold px-8 py-3 rounded-xl transition-all shadow-lg shadow-brand-500/30">
                    Cari Produk Terbaik <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 stagger-cards">
                <?php foreach($wishlistProducts as $product): ?>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 dark:border-gray-700 group relative">
                        <!-- Badge -->
                        <?php if(!empty($product['badge'])): ?>
                            <div class="absolute top-4 left-4 z-10 px-3 py-1 text-xs font-bold rounded-full shadow-md bg-brand-500 text-white">
                                <?php echo htmlspecialchars($product['badge']); ?>
                            </div>
                        <?php endif; ?>

                        <!-- Remove Button -->
                        <a href="wishlist.php?action=toggle&id=<?php echo $product['id']; ?>" class="absolute top-4 right-4 z-10 w-8 h-8 rounded-full bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm text-red-500 flex items-center justify-center shadow-sm hover:bg-red-500 hover:text-white transition duration-200" title="Hapus dari Favorit">
                            <i class="fa-solid fa-heart"></i>
                        </a>

                        <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="block img-zoom-container h-48 bg-gray-100 dark:bg-gray-700">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="" class="w-full h-full object-cover">
                        </a>
                        
                        <div class="p-5">
                            <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="block font-bold text-gray-900 dark:text-white text-lg mb-1 hover:text-brand-600 transition truncate">
                                <?php echo htmlspecialchars($product['name']); ?>
                            </a>
                            <!-- Badge Transparansi Tani -->
                            <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-gray-500 dark:text-gray-400 mb-3">
                                <?php if(!empty($product['growing_method'])): ?>
                                    <span class="inline-flex items-center gap-1 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 px-2 py-0.5 rounded-full font-medium border border-emerald-100 dark:border-emerald-900/30">
                                        <i class="fa-solid fa-leaf text-[9px]"></i> <?php echo htmlspecialchars($product['growing_method']); ?>
                                    </span>
                                <?php endif; ?>
                                <?php if(!empty($product['harvest_region'])): ?>
                                    <span class="inline-flex items-center gap-1 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 px-2 py-0.5 rounded-full font-medium">
                                        <i class="fa-solid fa-location-dot text-[9px]"></i> <?php echo htmlspecialchars($product['harvest_region']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <?php if(isset($product['discount_price']) && $product['discount_price'] > 0): ?>
                                <div class="flex items-end gap-2 mb-4">
                                    <span class="text-brand-600 dark:text-brand-400 font-bold text-xl">Rp <?php echo number_format($product['discount_price'], 0, ',', '.'); ?></span>
                                    <span class="text-gray-400 text-xs line-through mb-1">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></span>
                                </div>
                            <?php else: ?>
                                <p class="text-brand-600 dark:text-brand-400 font-bold text-xl mb-4">
                                    Rp <?php echo number_format($product['price'], 0, ',', '.'); ?>
                                </p>
                            <?php endif; ?>
                            
                            <?php if($product['stock'] > 0): ?>
                                <form action="cart.php" method="POST">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="w-full bg-gray-900 dark:bg-white text-white dark:text-gray-900 font-semibold py-2.5 rounded-xl hover:bg-brand-600 dark:hover:bg-brand-500 hover:text-white transition-colors flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-cart-plus"></i> Tambah Ke Keranjang
                                    </button>
                                </form>
                            <?php else: ?>
                                <button disabled class="w-full bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400 font-semibold py-2.5 rounded-xl cursor-not-allowed flex items-center justify-center gap-2">
                                    Stok Habis
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'components/footer.php'; ?>
