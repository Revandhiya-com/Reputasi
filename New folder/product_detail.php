<?php
// product_detail.php
require_once 'config/database.php';
require_once 'components/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    // Fetch Product with Category Name
    $stmt = $conn->prepare("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = :id");
    $stmt->execute(['id' => $id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $product = null;
}

if (!$product) {
    header("Location: products.php");
    exit;
}

try {
    // Fetch Seller
    $stmtSeller = $conn->prepare("SELECT name FROM users WHERE id = :seller_id");
    $stmtSeller->execute(['seller_id' => $product['seller_id']]);
    $sellerName = $stmtSeller->fetchColumn();

    // Fetch Reviews
    $stmtRev = $conn->prepare("SELECT r.*, u.name, u.profile_picture FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = :id ORDER BY r.created_at DESC");
    $stmtRev->execute(['id' => $id]);
    $reviews = $stmtRev->fetchAll(PDO::FETCH_ASSOC);

    // Calculate Average Rating
    $avgRating = 0;
    if (count($reviews) > 0) {
        $totalRating = array_sum(array_column($reviews, 'rating'));
        $avgRating = round($totalRating / count($reviews), 1);
    } else {
        $avgRating = 5.0; // Default if no reviews
    }

    // Fetch Related Products (same category, excluding current product)
    $stmtRelated = $conn->prepare("SELECT * FROM products WHERE category_id = :category_id AND id != :id LIMIT 4");
    $stmtRelated->execute(['category_id' => $product['category_id'], 'id' => $product['id']]);
    $relatedProducts = $stmtRelated->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $relatedProducts = [];
    $reviews = [];
    $avgRating = 5.0;
    $sellerName = 'TaniMart';
}
?>

<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex mb-8 text-sm text-gray-500 dark:text-gray-400 fade-in-up" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="index.php" class="inline-flex items-center hover:text-brand-600 transition">
                        <i class="fa-solid fa-house mr-2 text-xs"></i> Beranda
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fa-solid fa-chevron-right text-gray-400 text-xs mx-2"></i>
                        <a href="products.php?category=<?php echo $product['category_id']; ?>" class="hover:text-brand-600 transition">
                            <?php echo htmlspecialchars($product['cat_name'] ?? 'Kategori'); ?>
                        </a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fa-solid fa-chevron-right text-gray-400 text-xs mx-2"></i>
                        <span class="text-gray-700 dark:text-gray-200 font-semibold truncate max-w-xs"><?php echo htmlspecialchars($product['name']); ?></span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Product Presentation -->
        <div class="bg-white dark:bg-gray-800 rounded-3xl overflow-hidden shadow-xl border border-gray-100 dark:border-gray-700 fade-in-up mb-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 p-8 md:p-12">
                <!-- Product Gallery -->
                <div class="relative rounded-2xl overflow-hidden bg-gray-50 dark:bg-gray-900/50 border border-gray-100 dark:border-gray-700/80 flex items-center justify-center min-h-[400px]">
                    <?php if(!empty($product['badge'])): ?>
                        <div class="absolute top-6 left-6 z-10 px-4 py-1.5 text-xs font-bold rounded-full shadow-md bg-brand-500 text-white uppercase tracking-wider">
                            <?php echo htmlspecialchars($product['badge']); ?>
                        </div>
                    <?php endif; ?>
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-full object-cover max-h-[500px] transition-transform duration-500 hover:scale-105">
                </div>

                <!-- Product Info -->
                <div class="flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-xs font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400 px-3 py-1 rounded-full bg-brand-50 dark:bg-brand-900/30 border border-brand-100 dark:border-brand-900/50">
                                <?php echo htmlspecialchars($product['cat_name'] ?? 'Hasil Tani'); ?>
                            </span>
                        </div>
                        
                        <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-4 leading-tight">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </h1>

                        <div class="flex items-center gap-4 mb-6">
                            <div class="flex items-center gap-1 text-yellow-400 text-sm">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <i class="fa-solid fa-star <?php echo $i <= round($avgRating) ? '' : 'text-gray-300 dark:text-gray-600'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <span class="text-sm font-semibold text-gray-700 dark:text-gray-300"><?php echo $avgRating; ?></span>
                            <span class="text-xs text-gray-400">(<?php echo count($reviews); ?> ulasan)</span>
                            <div class="w-px h-4 bg-gray-300 dark:bg-gray-700"></div>
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-400"><i class="fa-solid fa-shop mr-1"></i> <?php echo htmlspecialchars($sellerName ?: 'TaniMart'); ?></span>
                        </div>

                        <div class="mb-8">
                            <?php if(isset($product['discount_price']) && $product['discount_price'] > 0): ?>
                                <div class="flex items-end gap-3 mb-1">
                                    <div class="text-4xl font-extrabold text-brand-600 dark:text-brand-400">Rp <?php echo number_format($product['discount_price'], 0, ',', '.'); ?></div>
                                    <div class="text-lg text-gray-400 line-through mb-1">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></div>
                                </div>
                            <?php else: ?>
                                <div class="text-4xl font-extrabold text-brand-600 dark:text-brand-400 mb-1">
                                    Rp <?php echo number_format($product['price'], 0, ',', '.'); ?>
                                </div>
                            <?php endif; ?>
                            <span class="text-sm font-normal text-gray-500">per <?php echo $product['weight'] ?? 1000; ?> gram</span>
                        </div>

                        <div class="border-t border-b border-gray-100 dark:border-gray-700 py-6 mb-6">
                            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-3">Deskripsi Produk</h3>
                            <p class="text-gray-600 dark:text-gray-300 leading-relaxed text-sm md:text-base">
                                <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                            </p>
                        </div>

                        <!-- Seksi Transparansi Tani & Fair Price -->
                        <div class="mb-8 bg-gradient-to-br from-emerald-50 to-teal-50 dark:from-gray-850 dark:to-teal-950/10 border border-emerald-100 dark:border-gray-700/80 rounded-2xl p-6 shadow-sm">
                            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-4 flex items-center gap-2">
                                <i class="fa-solid fa-handshake text-brand-600 dark:text-brand-400"></i> Transparansi Pertanian & Harga Adil
                            </h3>
                            
                            <!-- Fair Price Share Progress Bar -->
                            <div class="mb-6">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-xs font-semibold text-gray-600 dark:text-gray-400">Porsi Harga Masuk ke Petani</span>
                                    <span class="text-sm font-extrabold text-brand-600 dark:text-brand-400"><?php echo htmlspecialchars($product['farmer_share_pct'] ?? 80); ?>%</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5 overflow-hidden">
                                    <div class="bg-gradient-to-r from-brand-500 to-emerald-400 h-2.5 rounded-full" style="width: <?php echo htmlspecialchars($product['farmer_share_pct'] ?? 80); ?>%"></div>
                                </div>
                                <p class="text-[11px] text-gray-500 mt-1.5 leading-relaxed">
                                    <i class="fa-solid fa-circle-check text-brand-500 mr-1"></i> TaniMart menjamin rantai pasok pendek, memberikan keuntungan maksimal langsung ke petani lokal.
                                </p>
                            </div>

                            <!-- Lacak Asal Usul Grid -->
                            <div class="grid grid-cols-2 gap-4 border-t border-gray-100 dark:border-gray-700/50 pt-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-white dark:bg-gray-850 border border-gray-100 dark:border-gray-700 flex items-center justify-center text-brand-600 dark:text-brand-400 shrink-0">
                                        <i class="fa-solid fa-user-check text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] text-gray-400 uppercase tracking-wider font-semibold">Petani Mitra</p>
                                        <p class="text-sm font-bold text-gray-800 dark:text-white"><?php echo htmlspecialchars($product['farmer_name'] ?? 'Petani Lokal'); ?></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-white dark:bg-gray-850 border border-gray-100 dark:border-gray-700 flex items-center justify-center text-brand-600 dark:text-brand-400 shrink-0">
                                        <i class="fa-solid fa-map-location-dot text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] text-gray-400 uppercase tracking-wider font-semibold">Asal Panen</p>
                                        <p class="text-sm font-bold text-gray-800 dark:text-white truncate max-w-[120px]" title="<?php echo htmlspecialchars($product['harvest_region'] ?? 'Indonesia'); ?>">
                                            <?php echo htmlspecialchars($product['harvest_region'] ?? 'Indonesia'); ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-white dark:bg-gray-855 border border-gray-100 dark:border-gray-700 flex items-center justify-center text-brand-600 dark:text-brand-400 shrink-0">
                                        <i class="fa-solid fa-seedling text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] text-gray-400 uppercase tracking-wider font-semibold">Metode Tanam</p>
                                        <p class="text-sm font-bold text-gray-800 dark:text-white"><?php echo htmlspecialchars($product['growing_method'] ?? 'Organik'); ?></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-white dark:bg-gray-850 border border-gray-100 dark:border-gray-700 flex items-center justify-center text-brand-600 dark:text-brand-400 shrink-0">
                                        <i class="fa-solid fa-calendar-check text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] text-gray-400 uppercase tracking-wider font-semibold">Tanggal Panen</p>
                                        <p class="text-sm font-bold text-gray-800 dark:text-white">
                                            <?php 
                                                echo !empty($product['harvest_date']) && $product['harvest_date'] != '0000-00-00'
                                                    ? date('d M Y', strtotime($product['harvest_date'])) 
                                                    : 'Baru Saja'; 
                                            ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center gap-4 mb-6">
                            <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Stok Tersedia:</span>
                            <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo $product['stock'] > 0 ? 'bg-brand-50 text-brand-600 dark:bg-brand-900/30 dark:text-brand-400 border border-brand-200 dark:border-brand-800' : 'bg-red-50 text-red-600 border border-red-200'; ?>">
                                <?php echo $product['stock']; ?> pack
                            </span>
                        </div>

                        <?php if($product['stock'] > 0): ?>
                            <form action="cart.php" method="POST" class="flex flex-wrap items-center gap-4">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                
                                <!-- Quantity Selector -->
                                <div class="flex items-center bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden">
                                    <button type="button" onclick="const input = this.parentNode.querySelector('input[type=number]'); if(input.value > 1) input.value--;" class="px-4 py-3.5 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400 transition font-bold">
                                        <i class="fa-solid fa-minus text-xs"></i>
                                    </button>
                                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" class="w-14 text-center text-sm font-extrabold bg-transparent border-none focus:ring-0 dark:text-white p-0" readonly>
                                    <button type="button" onclick="const input = this.parentNode.querySelector('input[type=number]'); if(input.value < <?php echo $product['stock']; ?>) input.value++;" class="px-4 py-3.5 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400 transition font-bold">
                                        <i class="fa-solid fa-plus text-xs"></i>
                                    </button>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="flex-1 min-w-[200px] bg-brand-600 hover:bg-brand-700 text-white font-bold py-3.5 px-8 rounded-xl transition-all shadow-lg shadow-brand-500/30 hover:shadow-brand-500/50 hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-cart-plus"></i> Tambah ke Keranjang
                                </button>

                                <!-- Wishlist Button -->
                                <?php 
                                    $inWishlist = isset($_SESSION['wishlist']) && in_array($product['id'], $_SESSION['wishlist']);
                                ?>
                                <a href="wishlist.php?add=<?php echo $product['id']; ?>" class="w-[52px] h-[52px] rounded-xl border border-gray-200 dark:border-gray-700 hover:border-red-500 text-gray-400 hover:text-red-500 flex items-center justify-center transition-all bg-white dark:bg-gray-800 shadow-sm shrink-0" title="<?php echo $inWishlist ? 'Hapus dari Favorit' : 'Tambah ke Favorit'; ?>">
                                    <i class="<?php echo $inWishlist ? 'fa-solid fa-heart text-red-500' : 'fa-regular fa-heart'; ?> text-xl"></i>
                                </a>
                            </form>
                        <?php else: ?>
                            <button disabled class="w-full bg-gray-200 dark:bg-gray-700 text-gray-400 dark:text-gray-500 font-bold py-3.5 rounded-xl cursor-not-allowed flex items-center justify-center gap-2">
                                Stok Habis
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Reviews Section -->
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-gray-800 rounded-3xl p-8 shadow-sm border border-gray-100 dark:border-gray-700">
                    <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white mb-6">Ulasan Pembeli</h2>
                    
                    <?php if(count($reviews) > 0): ?>
                        <div class="space-y-6">
                            <?php foreach($reviews as $review): ?>
                                <div class="border-b border-gray-100 dark:border-gray-700 pb-6 last:border-0 last:pb-0">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center gap-3">
                                            <img src="<?php echo htmlspecialchars($review['profile_picture'] ?? 'default.png'); ?>" alt="Avatar" class="w-10 h-10 rounded-full bg-gray-200">
                                            <div>
                                                <h4 class="font-bold text-sm text-gray-900 dark:text-white"><?php echo htmlspecialchars($review['name']); ?></h4>
                                                <div class="flex items-center gap-1 text-yellow-400 text-xs">
                                                    <?php for($i=1; $i<=5; $i++): ?>
                                                        <i class="fa-solid fa-star <?php echo $i <= $review['rating'] ? '' : 'text-gray-300 dark:text-gray-600'; ?>"></i>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <span class="text-xs text-gray-400"><?php echo date('d M Y', strtotime($review['created_at'])); ?></span>
                                    </div>
                                    <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed">
                                        <?php echo htmlspecialchars($review['comment']); ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-10">
                            <i class="fa-regular fa-comments text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
                            <p class="text-gray-500 dark:text-gray-400">Belum ada ulasan untuk produk ini.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Shop Info & Guarantees -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Seller Card -->
                <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-16 h-16 rounded-full bg-brand-100 dark:bg-brand-900/50 flex items-center justify-center text-brand-600 dark:text-brand-400 text-2xl shrink-0">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white text-lg"><?php echo htmlspecialchars($sellerName ?: 'TaniMart Pusat'); ?></h4>
                            <p class="text-sm text-gray-500"><i class="fa-solid fa-location-dot mr-1"></i> Terverifikasi</p>
                        </div>
                    </div>
                    <button class="w-full border-2 border-brand-500 text-brand-600 dark:text-brand-400 hover:bg-brand-50 dark:hover:bg-brand-900/20 font-bold py-2.5 rounded-xl transition">
                        Kunjungi Toko
                    </button>
                </div>

                <!-- Guarantees -->
                <div class="bg-gradient-to-br from-brand-50 to-emerald-50 dark:from-gray-800 dark:to-gray-800 rounded-3xl p-6 shadow-sm border border-brand-100 dark:border-gray-700">
                    <h4 class="font-bold text-gray-900 dark:text-white mb-4">Jaminan TaniMart</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-leaf text-brand-500 mt-1"></i>
                            <div>
                                <h5 class="font-bold text-sm text-gray-900 dark:text-white">100% Segar</h5>
                                <p class="text-xs text-gray-500">Dipanen langsung dari kebun.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-shield-halved text-brand-500 mt-1"></i>
                            <div>
                                <h5 class="font-bold text-sm text-gray-900 dark:text-white">Aman & Higienis</h5>
                                <p class="text-xs text-gray-500">Bebas bahan kimia berbahaya.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-truck-fast text-brand-500 mt-1"></i>
                            <div>
                                <h5 class="font-bold text-sm text-gray-900 dark:text-white">Pengiriman Cepat</h5>
                                <p class="text-xs text-gray-500">Sampai di hari yang sama.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        <?php if(!empty($relatedProducts)): ?>
            <div class="mt-20 fade-in-up">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fa-solid fa-seedling text-brand-500"></i> Produk Terkait
                    </h2>
                    <a href="products.php?category=<?php echo $product['category_id']; ?>" class="text-sm font-bold text-brand-600 dark:text-brand-400 hover:underline">Lihat Lainnya <i class="fa-solid fa-arrow-right ml-1"></i></a>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 stagger-cards">
                    <?php foreach($relatedProducts as $relProduct): ?>
                        <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 dark:border-gray-700 group relative">
                            <?php if(!empty($relProduct['badge'])): ?>
                                <div class="absolute top-4 left-4 z-10 px-3 py-1 text-xs font-bold rounded-full shadow-md 
                                    <?php echo $relProduct['badge'] == 'Stok Habis' ? 'bg-red-500 text-white' : 'bg-brand-500 text-white'; ?>">
                                    <?php echo htmlspecialchars($relProduct['badge']); ?>
                                </div>
                            <?php endif; ?>

                            <a href="product_detail.php?id=<?php echo $relProduct['id']; ?>" class="block img-zoom-container h-48 bg-gray-100 dark:bg-gray-700">
                                <img src="<?php echo htmlspecialchars($relProduct['image']); ?>" alt="" class="w-full h-full object-cover">
                            </a>
                            
                            <div class="p-5">
                                <a href="product_detail.php?id=<?php echo $relProduct['id']; ?>" class="block font-bold text-gray-900 dark:text-white text-lg mb-1 hover:text-brand-600 transition truncate">
                                    <?php echo htmlspecialchars($relProduct['name']); ?>
                                </a>
                                <!-- Badge Transparansi Tani -->
                                <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-gray-500 dark:text-gray-400 mb-3">
                                    <?php if(!empty($relProduct['growing_method'])): ?>
                                        <span class="inline-flex items-center gap-1 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 px-2 py-0.5 rounded-full font-medium border border-emerald-100 dark:border-emerald-900/30">
                                            <i class="fa-solid fa-leaf text-[9px]"></i> <?php echo htmlspecialchars($relProduct['growing_method']); ?>
                                        </span>
                                    <?php endif; ?>
                                    <?php if(!empty($relProduct['harvest_region'])): ?>
                                        <span class="inline-flex items-center gap-1 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 px-2 py-0.5 rounded-full font-medium">
                                            <i class="fa-solid fa-location-dot text-[9px]"></i> <?php echo htmlspecialchars($relProduct['harvest_region']); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if(isset($relProduct['discount_price']) && $relProduct['discount_price'] > 0): ?>
                                    <div class="flex items-end gap-2 mb-4">
                                        <span class="text-brand-600 dark:text-brand-400 font-bold text-xl">Rp <?php echo number_format($relProduct['discount_price'], 0, ',', '.'); ?></span>
                                        <span class="text-gray-400 text-xs line-through mb-1">Rp <?php echo number_format($relProduct['price'], 0, ',', '.'); ?></span>
                                    </div>
                                <?php else: ?>
                                    <p class="text-brand-600 dark:text-brand-400 font-bold text-xl mb-4">
                                        Rp <?php echo number_format($relProduct['price'], 0, ',', '.'); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if($relProduct['stock'] > 0): ?>
                                    <form action="cart.php" method="POST">
                                        <input type="hidden" name="action" value="add">
                                        <input type="hidden" name="product_id" value="<?php echo $relProduct['id']; ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="w-full bg-gray-900 dark:bg-white text-white dark:text-gray-900 font-semibold py-2.5 rounded-xl hover:bg-brand-600 dark:hover:bg-brand-500 hover:text-white transition-colors flex items-center justify-center gap-2">
                                            <i class="fa-solid fa-cart-plus"></i> Tambah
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
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once 'components/footer.php'; ?>
