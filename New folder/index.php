<?php
// index.php
require_once 'config/database.php';
require_once 'components/header.php';

try {
    // Fetch a few featured products securely
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC LIMIT 4");
    $stmt->execute();
    $featuredProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $featuredProducts = [];
}
?>

<!-- Hero Section -->
<section class="relative pt-20 pb-32 overflow-hidden flex items-center min-h-[90vh]">
    <!-- Background Elements -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-brand-50 to-white dark:from-gray-900 dark:to-gray-800 opacity-90"></div>
        <div class="absolute top-0 right-0 -mr-48 -mt-48 w-96 h-96 bg-brand-400/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-0 left-0 -ml-48 -mb-48 w-96 h-96 bg-emerald-400/20 rounded-full blur-3xl animate-float-delayed"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="fade-in-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-100 dark:bg-brand-900/30 text-brand-700 dark:text-brand-300 font-semibold text-sm mb-6 border border-brand-200 dark:border-brand-800">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-500"></span>
                    </span>
                    Platform Hasil Tani No.1
                </div>
                <h1 class="text-5xl lg:text-7xl font-extrabold tracking-tight text-gray-900 dark:text-white mb-6 leading-tight">
                    Hasil Tani <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-500 to-emerald-400">Segar</span><br/>
                    Langsung dari Petani
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-300 mb-8 max-w-xl leading-relaxed">
                    TaniMart menghubungkan Anda dengan petani lokal. Nikmati sayur, buah, dan bumbu dapur berkualitas premium dengan harga terbaik.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="products.php" class="bg-brand-600 hover:bg-brand-700 text-white font-semibold px-8 py-4 rounded-xl transition-all shadow-lg shadow-brand-500/40 hover:shadow-brand-500/60 hover:-translate-y-1 flex items-center gap-2">
                        Belanja Sekarang <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="#how-it-works" class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 text-gray-900 dark:text-white font-semibold px-8 py-4 rounded-xl border border-gray-200 dark:border-gray-700 transition-all hover:-translate-y-1">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
                
                <div class="mt-12 flex items-center gap-8 border-t border-gray-200 dark:border-gray-800 pt-8">
                    <div>
                        <h4 class="text-3xl font-bold text-gray-900 dark:text-white">500+</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Petani Lokal</p>
                    </div>
                    <div class="w-px h-12 bg-gray-200 dark:bg-gray-800"></div>
                    <div>
                        <h4 class="text-3xl font-bold text-gray-900 dark:text-white">10k+</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Pelanggan Aktif</p>
                    </div>
                    <div class="w-px h-12 bg-gray-200 dark:bg-gray-800"></div>
                    <div>
                        <h4 class="text-3xl font-bold text-gray-900 dark:text-white">99%</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Produk Segar</p>
                    </div>
                </div>
            </div>
            
            <div class="relative fade-in-up lg:ml-10">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl shadow-brand-500/20 transform hover:scale-[1.02] transition-transform duration-500 border border-white/20">
                    <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&q=80&w=1000" alt="Sayuran Segar" class="w-full object-cover h-[500px]">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/80 via-transparent to-transparent"></div>
                    
                    <!-- Floating Card inside Hero -->
                    <div class="absolute bottom-6 left-6 right-6 glass-panel rounded-xl p-4 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-brand-500 flex items-center justify-center text-white shrink-0">
                            <i class="fa-solid fa-check text-xl"></i>
                        </div>
                        <div>
                            <h5 class="font-bold text-gray-900 dark:text-white text-sm">Panen Hari Ini</h5>
                            <p class="text-xs text-gray-600 dark:text-gray-300">Sayuran baru saja dipanen dari kebun</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="how-it-works" class="py-20 bg-white dark:bg-gray-900 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16 fade-in-up">
            <h2 class="text-sm font-bold tracking-wide text-brand-600 dark:text-brand-400 uppercase mb-3">Keunggulan TaniMart</h2>
            <h3 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white mb-4">Mengapa Memilih Kami?</h3>
            <p class="text-lg text-gray-500 dark:text-gray-400">Kami memastikan kualitas terbaik dari petani langsung ke meja makan Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 stagger-cards">
            <!-- Feature 1 -->
            <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-8 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 dark:border-gray-700 group">
                <div class="w-14 h-14 rounded-xl bg-brand-100 dark:bg-brand-900/50 text-brand-600 dark:text-brand-400 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-leaf"></i>
                </div>
                <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-3">100% Organik & Segar</h4>
                <p class="text-gray-600 dark:text-gray-400">Produk ditanam tanpa bahan kimia berbahaya, dipanen hari ini, dikirim hari ini.</p>
            </div>
            
            <!-- Feature 2 -->
            <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-8 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 dark:border-gray-700 group">
                <div class="w-14 h-14 rounded-xl bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-handshake"></i>
                </div>
                <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Harga Petani Langsung</h4>
                <p class="text-gray-600 dark:text-gray-400">Tanpa perantara, harga lebih murah untuk Anda dan keuntungan lebih baik untuk petani.</p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-8 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 dark:border-gray-700 group">
                <div class="w-14 h-14 rounded-xl bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Pengiriman Cepat</h4>
                <p class="text-gray-600 dark:text-gray-400">Dikirim menggunakan kemasan khusus untuk menjaga kesegaran hingga sampai ke tangan Anda.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-20 bg-gray-50 dark:bg-gray-800 border-t border-b border-gray-200 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-12 fade-in-up">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-2">Produk Unggulan</h2>
                <p class="text-gray-500 dark:text-gray-400">Pilihan hasil bumi segar favorit pelanggan minggu ini.</p>
            </div>
            <a href="products.php" class="hidden sm:inline-flex items-center gap-2 text-brand-600 dark:text-brand-400 font-semibold hover:text-brand-700 transition">
                Lihat Semua <i class="fa-solid fa-arrow-right text-sm"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 stagger-cards">
            <?php foreach($featuredProducts as $product): ?>
                <div class="bg-white dark:bg-gray-900 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 dark:border-gray-700 group relative">
                    <?php if(!empty($product['badge'])): ?>
                        <div class="absolute top-4 left-4 z-10 px-3 py-1 text-xs font-bold rounded-full shadow-md 
                            <?php echo $product['badge'] == 'Stok Habis' ? 'bg-red-500 text-white' : 'bg-brand-500 text-white'; ?>">
                            <?php echo htmlspecialchars($product['badge']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="absolute top-4 right-4 z-10">
                        <a href="wishlist.php?add=<?php echo $product['id']; ?>" class="w-8 h-8 rounded-full bg-white/80 dark:bg-gray-800/80 backdrop-blur text-gray-400 hover:text-red-500 flex items-center justify-center transition shadow-sm">
                            <i class="fa-regular fa-heart"></i>
                        </a>
                    </div>

                    <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="block img-zoom-container h-48 bg-gray-100 dark:bg-gray-800">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-full object-cover">
                    </a>
                    
                    <div class="p-5">
                        <div class="flex items-center gap-1 text-yellow-400 text-xs mb-2">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                            <span class="text-gray-500 dark:text-gray-400 ml-1">(4.8)</span>
                        </div>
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
        <div class="mt-8 text-center sm:hidden">
             <a href="products.php" class="inline-flex items-center gap-2 text-brand-600 dark:text-brand-400 font-semibold">
                Lihat Semua Produk <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&q=80&w=2000" alt="Farm Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm"></div>
    </div>
    
    <div class="max-w-4xl mx-auto px-4 relative z-10 text-center fade-in-up">
        <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-6">Siap Beralih ke Hasil Tani Premium?</h2>
        <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto">Bergabunglah dengan ribuan pelanggan lainnya yang telah merasakan kesegaran produk TaniMart.</p>
        <a href="register.php" class="inline-block bg-brand-500 hover:bg-brand-400 text-white font-bold text-lg px-10 py-4 rounded-full transition-all transform hover:scale-105 shadow-xl shadow-brand-500/30">
            Daftar Sekarang - Gratis!
        </a>
    </div>
</section>

<?php require_once 'components/footer.php'; ?>
