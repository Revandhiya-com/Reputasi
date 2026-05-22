<?php
// components/header.php
// Session is already started by config/database.php
$isLoggedIn = isset($_SESSION['user_id']);
$userRole = isset($_SESSION['role']) ? $_SESSION['role'] : '';

// Function to handle absolute paths for assets if needed, but relative works in same dir
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaniMart - Premium Marketplace Hasil Tani</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            900: '#14532d',
                        }
                    }
                }
            }
        }
    </script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-gray-50 text-gray-800 antialiased selection:bg-brand-500 selection:text-white dark:bg-gray-900 dark:text-gray-100 transition-colors duration-300">

<!-- Navbar -->
<nav class="fixed w-full z-50 transition-all duration-300 backdrop-blur-md bg-white/70 dark:bg-gray-900/80 border-b border-gray-200 dark:border-gray-800" id="navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center gap-2 cursor-pointer" onclick="window.location.href='index.php'">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-500 to-emerald-400 flex items-center justify-center text-white shadow-lg shadow-brand-500/30">
                    <i class="fa-solid fa-leaf text-xl"></i>
                </div>
                <span class="font-bold text-2xl tracking-tight text-gray-900 dark:text-white">Tani<span class="text-brand-500">Mart</span></span>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="index.php" class="text-gray-600 hover:text-brand-600 dark:text-gray-300 dark:hover:text-brand-400 font-medium transition">Home</a>
                <a href="products.php" class="text-gray-600 hover:text-brand-600 dark:text-gray-300 dark:hover:text-brand-400 font-medium transition">Produk</a>
                <?php if($isLoggedIn && $userRole === 'admin'): ?>
                    <a href="admin.php" class="text-gray-600 hover:text-brand-600 dark:text-gray-300 dark:hover:text-brand-400 font-medium transition">Dashboard</a>
                <?php endif; ?>
            </div>

            <!-- Action Buttons -->
            <div class="hidden md:flex items-center space-x-6">
                <!-- Dark Mode Toggle -->
                <button id="themeToggle" class="text-gray-500 hover:text-brand-500 dark:text-gray-400 dark:hover:text-brand-400 transition w-10 h-10 rounded-full flex items-center justify-center bg-gray-100 dark:bg-gray-800">
                    <i class="fa-solid fa-moon dark:hidden"></i>
                    <i class="fa-solid fa-sun hidden dark:block"></i>
                </button>

                <?php if($isLoggedIn): ?>
                    <a href="wishlist.php" class="text-gray-500 hover:text-red-500 transition relative">
                        <i class="fa-regular fa-heart text-xl"></i>
                    </a>
                    <a href="cart.php" class="text-gray-500 hover:text-brand-500 transition relative group">
                        <i class="fa-solid fa-cart-shopping text-xl"></i>
                        <?php 
                            // Get cart count securely
                            try {
                                $stmtCart = $conn->prepare("SELECT COUNT(*) FROM carts WHERE user_id = ?");
                                $stmtCart->execute([$_SESSION['user_id']]);
                                $cartCount = $stmtCart->fetchColumn();
                            } catch (Exception $e) {
                                $cartCount = 0;
                            }
                            if ($cartCount > 0):
                        ?>
                            <span class="absolute -top-2 -right-2 bg-brand-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full shadow-sm group-hover:animate-bounce">
                                <?php echo $cartCount; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    <div class="relative group">
                        <button class="flex items-center space-x-2 focus:outline-none">
                            <?php 
                                $avatar = $_SESSION['profile_picture'] ?? 'default.png';
                                if ($avatar === 'default.png') {
                                    $avatarUrl = "https://ui-avatars.com/api/?name=" . urlencode($_SESSION['user_name'] ?? 'User') . "&background=random";
                                } else {
                                    $avatarUrl = htmlspecialchars($avatar);
                                }
                            ?>
                            <img src="<?php echo $avatarUrl; ?>" alt="Avatar" class="w-10 h-10 rounded-full ring-2 ring-brand-500/30 object-cover bg-white">
                        </button>
                        <!-- Dropdown -->
                        <div class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-100 dark:border-gray-700 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top-right translate-y-2 group-hover:translate-y-0">
                            <div class="p-2 space-y-1">
                                <a href="profile.php" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-brand-50 dark:hover:bg-gray-700 rounded-lg transition"><i class="fa-regular fa-user w-5"></i> Profile</a>
                                <a href="orders.php" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-brand-50 dark:hover:bg-gray-700 rounded-lg transition"><i class="fa-solid fa-box-open w-5"></i> Pesanan</a>
                                <div class="h-px bg-gray-100 dark:bg-gray-700 my-2"></div>
                                <a href="logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition"><i class="fa-solid fa-arrow-right-from-bracket w-5"></i> Logout</a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="flex items-center gap-3">
                        <a href="login.php" class="text-gray-700 dark:text-gray-300 font-medium hover:text-brand-600 transition px-4 py-2">Masuk</a>
                        <a href="register.php" class="bg-brand-600 hover:bg-brand-700 text-white font-medium px-5 py-2.5 rounded-full transition shadow-lg shadow-brand-500/30 hover:shadow-brand-500/50 hover:-translate-y-0.5 transform">Daftar</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center gap-4">
                <button id="mobileMenuBtn" class="text-gray-500 hover:text-brand-500 focus:outline-none">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="md:hidden hidden bg-white dark:bg-gray-900 border-t border-gray-100 dark:border-gray-800 absolute w-full shadow-xl">
        <div class="px-4 pt-2 pb-6 space-y-1">
            <a href="index.php" class="block px-3 py-3 text-base font-medium text-gray-700 dark:text-gray-200 hover:bg-brand-50 hover:text-brand-600 rounded-lg">Home</a>
            <a href="products.php" class="block px-3 py-3 text-base font-medium text-gray-700 dark:text-gray-200 hover:bg-brand-50 hover:text-brand-600 rounded-lg">Produk</a>
            <?php if($isLoggedIn): ?>
                <a href="profile.php" class="block px-3 py-3 text-base font-medium text-gray-700 dark:text-gray-200 hover:bg-brand-50 hover:text-brand-600 rounded-lg">Profile</a>
                <a href="cart.php" class="block px-3 py-3 text-base font-medium text-gray-700 dark:text-gray-200 hover:bg-brand-50 hover:text-brand-600 rounded-lg">Keranjang</a>
                <a href="logout.php" class="block px-3 py-3 text-base font-medium text-red-600 hover:bg-red-50 rounded-lg">Logout</a>
            <?php else: ?>
                <div class="mt-4 grid grid-cols-2 gap-3 px-3">
                    <a href="login.php" class="w-full text-center border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium px-4 py-2.5 rounded-lg">Masuk</a>
                    <a href="register.php" class="w-full text-center bg-brand-600 text-white font-medium px-4 py-2.5 rounded-lg">Daftar</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Padding top to prevent content hiding under fixed navbar -->
<div class="pt-20"></div>
