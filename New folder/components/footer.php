<?php
// components/footer.php
?>
<!-- Footer -->
<footer class="bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 pt-16 pb-8 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-8 mb-12">
            <!-- Brand & Description -->
            <div class="space-y-6">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-500 to-emerald-400 flex items-center justify-center text-white shadow-lg shadow-brand-500/30">
                        <i class="fa-solid fa-leaf text-xl"></i>
                    </div>
                    <span class="font-bold text-2xl tracking-tight text-gray-900 dark:text-white">Tani<span class="text-brand-500">Mart</span></span>
                </div>
                <p class="text-gray-500 dark:text-gray-400 leading-relaxed text-sm">
                    Platform e-commerce premium terpercaya untuk hasil tani segar langsung dari petani lokal Indonesia. Sehat, segar, dan berkualitas tinggi setiap harinya.
                </p>
                <div class="flex items-center gap-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-50 dark:bg-gray-800 flex items-center justify-center text-gray-600 dark:text-gray-400 hover:bg-brand-50 hover:text-brand-600 dark:hover:bg-brand-900/30 dark:hover:text-brand-400 transition-colors">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-50 dark:bg-gray-800 flex items-center justify-center text-gray-600 dark:text-gray-400 hover:bg-brand-50 hover:text-brand-600 dark:hover:bg-brand-900/30 dark:hover:text-brand-400 transition-colors">
                        <i class="fa-brands fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-50 dark:bg-gray-800 flex items-center justify-center text-gray-600 dark:text-gray-400 hover:bg-brand-50 hover:text-brand-600 dark:hover:bg-brand-900/30 dark:hover:text-brand-400 transition-colors">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-50 dark:bg-gray-800 flex items-center justify-center text-gray-600 dark:text-gray-400 hover:bg-brand-50 hover:text-brand-600 dark:hover:bg-brand-900/30 dark:hover:text-brand-400 transition-colors">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                </div>
            </div>

            <!-- Layanan -->
            <div>
                <h4 class="font-bold text-gray-900 dark:text-white mb-6 uppercase tracking-wider text-sm">Layanan Pelanggan</h4>
                <ul class="space-y-4 text-sm">
                    <li><a href="#" class="text-gray-500 dark:text-gray-400 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">Pusat Bantuan</a></li>
                    <li><a href="#" class="text-gray-500 dark:text-gray-400 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">Cara Pemesanan</a></li>
                    <li><a href="#" class="text-gray-500 dark:text-gray-400 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">Kebijakan Pengiriman</a></li>
                    <li><a href="#" class="text-gray-500 dark:text-gray-400 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">Pengembalian Dana & Barang</a></li>
                </ul>
            </div>

            <!-- Jelajahi -->
            <div>
                <h4 class="font-bold text-gray-900 dark:text-white mb-6 uppercase tracking-wider text-sm">Jelajahi TaniMart</h4>
                <ul class="space-y-4 text-sm">
                    <li><a href="products.php" class="text-gray-500 dark:text-gray-400 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">Semua Produk</a></li>
                    <li><a href="products.php?category=1" class="text-gray-500 dark:text-gray-400 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">Sayuran Segar</a></li>
                    <li><a href="products.php?category=2" class="text-gray-500 dark:text-gray-400 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">Buah-buahan</a></li>
                    <li><a href="products.php?category=3" class="text-gray-500 dark:text-gray-400 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">Bumbu Dapur</a></li>
                </ul>
            </div>

            <!-- Kontak -->
            <div>
                <h4 class="font-bold text-gray-900 dark:text-white mb-6 uppercase tracking-wider text-sm">Hubungi Kami</h4>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-location-dot mt-1 text-brand-500"></i>
                        <span class="text-gray-500 dark:text-gray-400">Jl. Pertanian Modern No. 88, Agro Techno Park, Jakarta Selatan, 12345</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-phone text-brand-500"></i>
                        <span class="text-gray-500 dark:text-gray-400">+62 811-2233-4455</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-envelope text-brand-500"></i>
                        <span class="text-gray-500 dark:text-gray-400">support@tanimart.co.id</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-brands fa-whatsapp text-brand-500"></i>
                        <span class="text-gray-500 dark:text-gray-400">Chat WhatsApp Kami</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-100 dark:border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-gray-400 dark:text-gray-500 text-sm text-center md:text-left">
                &copy; <?php echo date('Y'); ?> TaniMart. Hak Cipta Dilindungi Undang-Undang.
            </p>
            <div class="flex items-center gap-4 text-gray-400 dark:text-gray-500 text-sm">
                <a href="#" class="hover:text-brand-500 transition-colors">Syarat & Ketentuan</a>
                <span>&bull;</span>
                <a href="#" class="hover:text-brand-500 transition-colors">Kebijakan Privasi</a>
            </div>
        </div>
    </div>
</footer>

<!-- Custom JS -->
<script src="assets/js/script.js"></script>

<!-- Initialize GSAP/Animations if available in script.js -->
<script>
    // Theme Toggle Logic
    const themeToggleBtn = document.getElementById('themeToggle');
    const htmlElement = document.documentElement;

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            htmlElement.classList.toggle('dark');
            if(htmlElement.classList.contains('dark')){
                localStorage.setItem('theme', 'dark');
            } else {
                localStorage.setItem('theme', 'light');
            }
        });
    }

    // Load saved theme
    if (localStorage.getItem('theme') === 'light') {
        htmlElement.classList.remove('dark');
    }

    // Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Sticky Navbar
    window.addEventListener('scroll', () => {
        const navbar = document.getElementById('navbar');
        if (navbar) {
            if (window.scrollY > 10) {
                navbar.classList.add('shadow-md');
            } else {
                navbar.classList.remove('shadow-md');
            }
        }
    });

    // Global Toast Notification
    window.showToast = function(message, type = 'success') {
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'fixed bottom-4 right-4 z-[9999] flex flex-col gap-2 pointer-events-none';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        const bgColor = type === 'success' ? 'bg-green-500' : (type === 'error' ? 'bg-red-500' : 'bg-brand-500');
        const icon = type === 'success' ? 'fa-check' : (type === 'error' ? 'fa-triangle-exclamation' : 'fa-info');
        
        toast.className = `flex items-center gap-3 px-4 py-3 rounded-xl shadow-xl text-white ${bgColor} transform translate-y-10 opacity-0 transition-all duration-300 pointer-events-auto`;
        toast.innerHTML = `<i class="fa-solid ${icon}"></i><p class="font-medium text-sm">${message}</p>`;
        
        container.appendChild(toast);
        
        // Animate in
        setTimeout(() => {
            toast.classList.remove('translate-y-10', 'opacity-0');
        }, 10);

        // Animate out
        setTimeout(() => {
            toast.classList.add('translate-y-10', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    };

    // Auto-trigger toast if URL has ?toast=...
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('toast')) {
        showToast(urlParams.get('toast'), urlParams.get('toast_type') || 'success');
    }
</script>
</body>
</html>
