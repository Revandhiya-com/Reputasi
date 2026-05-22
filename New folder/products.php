<?php
// products.php
require_once 'config/database.php';
require_once 'components/header.php';

try {
    // Fetch Categories
    $stmtCat = $conn->prepare("SELECT * FROM categories");
    $stmtCat->execute();
    $categories = $stmtCat->fetchAll(PDO::FETCH_ASSOC);

    // Fetch Products with optional category filter
    $category_id = isset($_GET['category']) ? $_GET['category'] : '';
    $search = isset($_GET['search']) ? $_GET['search'] : '';

    $query = "SELECT * FROM products WHERE 1=1";
    $params = [];

    if (!empty($category_id)) {
        $query .= " AND category_id = :category_id";
        $params['category_id'] = $category_id;
    }

    if (!empty($search)) {
        $query .= " AND name LIKE :search";
        $params['search'] = "%$search%";
    }

    $query .= " ORDER BY id DESC";

    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $categories = [];
    $products = [];
}
?>

<div class="bg-white dark:bg-gray-900 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header & Search -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12 fade-in-up">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-2">Semua Produk</h1>
                <p class="text-gray-500 dark:text-gray-400">Temukan hasil tani segar pilihan terbaik.</p>
            </div>
            
            <form action="" method="GET" class="flex-1 max-w-md w-full relative">
                <?php if(!empty($category_id)): ?>
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($category_id); ?>">
                <?php endif; ?>
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Cari sayur, buah..." class="w-full pl-12 pr-4 py-3 rounded-full border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition-shadow shadow-sm">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <button type="submit" class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-brand-500 text-white rounded-full p-2 hover:bg-brand-600 transition">
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filters -->
            <div class="lg:w-1/4 fade-in-up">
                <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 sticky top-28">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-filter text-brand-500"></i> Kategori
                    </h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="products.php" class="block py-2 px-3 rounded-lg transition-colors <?php echo empty($category_id) ? 'bg-brand-100 text-brand-700 dark:bg-brand-900/50 dark:text-brand-400 font-semibold' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700'; ?>">
                                Semua Kategori
                            </a>
                        </li>
                        <?php foreach($categories as $cat): ?>
                            <li>
                                <a href="products.php?category=<?php echo $cat['id']; ?><?php echo !empty($search) ? '&search='.urlencode($search) : ''; ?>" class="block py-2 px-3 rounded-lg transition-colors <?php echo $category_id == $cat['id'] ? 'bg-brand-100 text-brand-700 dark:bg-brand-900/50 dark:text-brand-400 font-semibold' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700'; ?>">
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="lg:w-3/4">
                <?php if(empty($products)): ?>
                    <div class="text-center py-20 bg-gray-50 dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700">
                        <div class="w-20 h-20 bg-gray-200 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400 text-3xl">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Produk Tidak Ditemukan</h3>
                        <p class="text-gray-500 dark:text-gray-400">Coba gunakan kata kunci pencarian atau kategori lain.</p>
                        <a href="products.php" class="inline-block mt-6 px-6 py-2 bg-brand-500 text-white rounded-lg hover:bg-brand-600 transition">Reset Filter</a>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 stagger-cards">
                        <?php foreach($products as $product): ?>
                            <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 dark:border-gray-700 group relative">
                                <?php if(!empty($product['badge'])): ?>
                                    <div class="absolute top-4 left-4 z-10 px-3 py-1 text-xs font-bold rounded-full shadow-md 
                                        <?php echo $product['badge'] == 'Stok Habis' ? 'bg-red-500 text-white' : 'bg-brand-500 text-white'; ?>">
                                        <?php echo htmlspecialchars($product['badge']); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="absolute top-4 right-4 z-10">
                                    <?php 
                                        $inWishlist = isset($_SESSION['wishlist']) && in_array($product['id'], $_SESSION['wishlist']);
                                    ?>
                                    <a href="wishlist.php?add=<?php echo $product['id']; ?>" class="w-8 h-8 rounded-full bg-white/80 dark:bg-gray-800/80 backdrop-blur <?php echo $inWishlist ? 'text-red-500' : 'text-gray-400 hover:text-red-500'; ?> flex items-center justify-center transition shadow-sm" title="<?php echo $inWishlist ? 'Hapus dari Favorit' : 'Tambah ke Favorit'; ?>">
                                        <i class="<?php echo $inWishlist ? 'fa-solid fa-heart' : 'fa-regular fa-heart'; ?>"></i>
                                    </a>
                                </div>

                                <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="block img-zoom-container h-48 bg-gray-100 dark:bg-gray-700">
                                    <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-full object-cover">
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
                                    <div class="mb-4">
                                        <?php if(isset($product['discount_price']) && $product['discount_price'] > 0): ?>
                                            <p class="text-brand-600 dark:text-brand-400 font-bold text-xl">Rp <?php echo number_format($product['discount_price'], 0, ',', '.'); ?></p>
                                            <p class="text-gray-400 text-sm line-through">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
                                        <?php else: ?>
                                            <p class="text-brand-600 dark:text-brand-400 font-bold text-xl">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if($product['stock'] > 0): ?>
                                        <form action="cart.php" method="POST">
                                            <input type="hidden" name="action" value="add">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="w-full bg-gray-900 dark:bg-gray-100 text-white dark:text-gray-900 font-semibold py-2.5 rounded-xl hover:bg-brand-600 dark:hover:bg-brand-500 hover:text-white transition-colors flex items-center justify-center gap-2">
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
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'components/footer.php'; ?>
