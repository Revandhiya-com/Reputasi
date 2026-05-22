<?php
// admin.php
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'penjual'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$user_name = $_SESSION['user_name'];
$profile_pic = $_SESSION['profile_picture'] ?? 'default.png';

// Ensure uploads directory exists
if (!is_dir('uploads/products')) {
    @mkdir('uploads/products', 0777, true);
}

// Fetch Stats Safely
if ($role === 'admin') {
    $totalProducts = $conn->query("SELECT count(*) FROM products")->fetchColumn();
    $totalOrders = $conn->query("SELECT count(*) FROM orders")->fetchColumn();
    $totalUsers = $conn->query("SELECT count(*) FROM users WHERE role='user'")->fetchColumn();
    $totalRevenueResult = $conn->query("SELECT SUM(total_price) FROM orders WHERE status='selesai'")->fetchColumn();
} else {
    $totalProducts = $conn->query("SELECT count(*) FROM products WHERE seller_id = $user_id")->fetchColumn();
    $totalOrders = $conn->query("SELECT count(DISTINCT order_id) FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE p.seller_id = $user_id")->fetchColumn();
    $totalUsers = "-";
    $totalRevenueResult = $conn->query("SELECT SUM(oi.price * oi.quantity) FROM order_items oi JOIN products p ON oi.product_id = p.id JOIN orders o ON oi.order_id = o.id WHERE p.seller_id = $user_id AND o.status = 'selesai'")->fetchColumn();
}
$totalRevenue = $totalRevenueResult ? (float)$totalRevenueResult : 0;

// Handle Status Update (Admin only for now)
if (isset($_GET['update_status']) && isset($_GET['id']) && $role === 'admin') {
    $status = $_GET['update_status'];
    $id = $_GET['id'];
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    header("Location: admin.php?tab=orders");
    exit;
}

// Handle Delete Product
if (isset($_GET['delete_product'])) {
    $id = $_GET['delete_product'];
    $stCheck = $conn->prepare("SELECT seller_id, image FROM products WHERE id = ?");
    $stCheck->execute([$id]);
    $prod = $stCheck->fetch(PDO::FETCH_ASSOC);
    
    if ($prod && ($role === 'admin' || $prod['seller_id'] == $user_id)) {
        if ($prod['image'] && file_exists($prod['image']) && strpos($prod['image'], 'http') === false) {
            unlink($prod['image']);
        }
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
    }
    header("Location: admin.php?tab=products");
    exit;
}

// Handle Edit Product
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit_product') {
    $id = $_POST['product_id'];
    $stCheck = $conn->prepare("SELECT seller_id, image FROM products WHERE id = ?");
    $stCheck->execute([$id]);
    $prod = $stCheck->fetch(PDO::FETCH_ASSOC);

    if ($prod && ($role === 'admin' || $prod['seller_id'] == $user_id)) {
        $name = $_POST['name'];
        $category_id = $_POST['category_id'];
        $price = $_POST['price'];
        $discount_price = !empty($_POST['discount_price']) ? $_POST['discount_price'] : null;
        $weight = $_POST['weight'] ?? 1000;
        $stock = $_POST['stock'];
        $description = $_POST['description'];
        $badge = $_POST['badge'];
        $image = $prod['image'];

        // Transparency Fields
        $farmer_name = !empty($_POST['farmer_name']) ? $_POST['farmer_name'] : 'Petani Lokal';
        $harvest_region = !empty($_POST['harvest_region']) ? $_POST['harvest_region'] : 'Indonesia';
        $growing_method = !empty($_POST['growing_method']) ? $_POST['growing_method'] : 'Organik';
        $harvest_date = !empty($_POST['harvest_date']) ? $_POST['harvest_date'] : null;
        $farmer_share_pct = isset($_POST['farmer_share_pct']) ? (int)$_POST['farmer_share_pct'] : 80;

        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'uploads/products/' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $filename)) {
                if ($image && file_exists($image) && strpos($image, 'http') === false) {
                    @unlink($image);
                }
                $image = $filename;
            }
        }

        $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, discount_price=?, weight=?, stock=?, image=?, category_id=?, badge=?, farmer_name=?, harvest_region=?, growing_method=?, harvest_date=?, farmer_share_pct=? WHERE id=?");
        $stmt->execute([$name, $description, $price, $discount_price, $weight, $stock, $image, $category_id, $badge, $farmer_name, $harvest_region, $growing_method, $harvest_date, $farmer_share_pct, $id]);
        header("Location: admin.php?tab=products&msg=updated");
        exit;
    }
}

// Handle Add Product
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_product') {
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $discount_price = !empty($_POST['discount_price']) ? $_POST['discount_price'] : null;
    $weight = $_POST['weight'] ?? 1000;
    $stock = $_POST['stock'];
    $description = $_POST['description'];
    $badge = $_POST['badge'];

    // Transparency Fields
    $farmer_name = !empty($_POST['farmer_name']) ? $_POST['farmer_name'] : 'Petani Lokal';
    $harvest_region = !empty($_POST['harvest_region']) ? $_POST['harvest_region'] : 'Indonesia';
    $growing_method = !empty($_POST['growing_method']) ? $_POST['growing_method'] : 'Organik';
    $harvest_date = !empty($_POST['harvest_date']) ? $_POST['harvest_date'] : null;
    $farmer_share_pct = isset($_POST['farmer_share_pct']) ? (int)$_POST['farmer_share_pct'] : 80;

    $image = 'https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?w=500&auto=format&fit=crop&q=60'; // Default placeholder

    // Handle Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = 'uploads/products/' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $filename)) {
            $image = $filename;
        }
    }

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, discount_price, weight, stock, image, category_id, seller_id, badge, farmer_name, harvest_region, growing_method, harvest_date, farmer_share_pct) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $description, $price, $discount_price, $weight, $stock, $image, $category_id, $user_id, $badge, $farmer_name, $harvest_region, $growing_method, $harvest_date, $farmer_share_pct]);
    header("Location: admin.php?tab=products&msg=added");
    exit;
}

// Handle Add Category (Admin only)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_category' && $role === 'admin') {
    $cat_name = $_POST['cat_name'];
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $cat_name)));
    $stmt = $conn->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
    $stmt->execute([$cat_name, $slug]);
    header("Location: admin.php?tab=categories&msg=added");
    exit;
}

// Fetch Data for Tables
if ($role === 'admin') {
    $orders = $conn->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 50")->fetchAll();
    $products = $conn->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();
} else {
    $orders = $conn->query("SELECT DISTINCT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id JOIN order_items oi ON o.id = oi.order_id JOIN products p ON oi.product_id = p.id WHERE p.seller_id = $user_id ORDER BY o.created_at DESC LIMIT 50")->fetchAll();
    $products = $conn->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.seller_id = $user_id ORDER BY p.id DESC")->fetchAll();
}
$categories = $conn->query("SELECT * FROM categories")->fetchAll();

$activeTab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard <?php echo ucfirst($role); ?> - TaniMart</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'], },
                    colors: { brand: { 500: '#22c55e', 600: '#16a34a', } }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-900 text-white antialiased flex h-screen overflow-hidden selection:bg-brand-500 selection:text-white">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 border-r border-gray-700 hidden md:flex flex-col flex-shrink-0">
        <div class="h-20 flex items-center px-6 border-b border-gray-700">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-brand-500 to-emerald-400 flex items-center justify-center text-white shadow-lg shadow-brand-500/30">
                    <i class="fa-solid fa-leaf text-sm"></i>
                </div>
                <span class="font-bold text-xl tracking-tight text-white">Tani<span class="text-brand-500">Mart</span></span>
            </div>
        </div>
        <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
            <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Menu <?php echo ucfirst($role); ?></p>
            <a href="?tab=dashboard" class="<?php echo $activeTab=='dashboard' ? 'bg-brand-600 text-white' : 'text-gray-400 hover:bg-gray-700 hover:text-white'; ?> flex items-center gap-3 px-4 py-3 rounded-xl transition">
                <i class="fa-solid fa-chart-pie w-5"></i> Dashboard
            </a>
            <a href="?tab=orders" class="<?php echo $activeTab=='orders' ? 'bg-brand-600 text-white' : 'text-gray-400 hover:bg-gray-700 hover:text-white'; ?> flex items-center gap-3 px-4 py-3 rounded-xl transition">
                <i class="fa-solid fa-box-open w-5"></i> Kelola Pesanan
            </a>
            <a href="?tab=products" class="<?php echo in_array($activeTab, ['products','add_product','edit_product']) ? 'bg-brand-600 text-white' : 'text-gray-400 hover:bg-gray-700 hover:text-white'; ?> flex items-center gap-3 px-4 py-3 rounded-xl transition">
                <i class="fa-solid fa-seedling w-5"></i> Kelola Produk
            </a>
            <?php if($role === 'admin'): ?>
            <a href="?tab=categories" class="<?php echo $activeTab=='categories' ? 'bg-brand-600 text-white' : 'text-gray-400 hover:bg-gray-700 hover:text-white'; ?> flex items-center gap-3 px-4 py-3 rounded-xl transition">
                <i class="fa-solid fa-tags w-5"></i> Kelola Kategori
            </a>
            <?php endif; ?>
        </div>
        <div class="p-4 border-t border-gray-700">
            <a href="index.php" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:bg-gray-700 hover:text-white rounded-xl transition">
                <i class="fa-solid fa-globe w-5"></i> Lihat Website
            </a>
            <a href="logout.php" class="flex items-center gap-3 px-4 py-3 text-red-400 hover:bg-red-900/30 hover:text-red-300 rounded-xl transition mt-1">
                <i class="fa-solid fa-arrow-right-from-bracket w-5"></i> Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-gray-900">
        <!-- Header -->
        <header class="h-20 bg-gray-800/50 backdrop-blur border-b border-gray-700 flex items-center justify-between px-8 shrink-0">
            <h2 class="text-xl font-bold capitalize"><?php echo str_replace('_', ' ', $activeTab); ?></h2>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-3 bg-gray-800 py-1.5 px-3 rounded-full border border-gray-700">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user_name); ?>" alt="<?php echo $user_name; ?>" class="w-8 h-8 rounded-full">
                    <span class="text-sm font-medium mr-2"><?php echo htmlspecialchars($user_name); ?> (<?php echo ucfirst($role); ?>)</span>
                </div>
            </div>
        </header>

        <!-- Content Body -->
        <div class="flex-1 overflow-y-auto p-8">
            
            <?php if($activeTab == 'dashboard'): ?>
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-gray-800 p-6 rounded-2xl border border-gray-700 shadow-sm relative overflow-hidden transition hover:-translate-y-1 hover:shadow-lg hover:shadow-brand-500/10">
                        <div class="absolute -right-4 -bottom-4 opacity-5 text-brand-500"><i class="fa-solid fa-money-bill text-9xl"></i></div>
                        <p class="text-gray-400 text-sm font-medium mb-1">Total Pendapatan</p>
                        <h3 class="text-3xl font-extrabold text-brand-500">Rp <?php echo number_format($totalRevenue, 0, ',', '.'); ?></h3>
                    </div>
                    <div class="bg-gray-800 p-6 rounded-2xl border border-gray-700 shadow-sm relative overflow-hidden transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="absolute -right-4 -bottom-4 opacity-5"><i class="fa-solid fa-box text-9xl"></i></div>
                        <p class="text-gray-400 text-sm font-medium mb-1">Total Pesanan</p>
                        <h3 class="text-3xl font-extrabold text-white"><?php echo $totalOrders; ?></h3>
                    </div>
                    <div class="bg-gray-800 p-6 rounded-2xl border border-gray-700 shadow-sm relative overflow-hidden transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="absolute -right-4 -bottom-4 opacity-5"><i class="fa-solid fa-seedling text-9xl"></i></div>
                        <p class="text-gray-400 text-sm font-medium mb-1">Total Produk</p>
                        <h3 class="text-3xl font-extrabold text-white"><?php echo $totalProducts; ?></h3>
                    </div>
                    <div class="bg-gray-800 p-6 rounded-2xl border border-gray-700 shadow-sm relative overflow-hidden transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="absolute -right-4 -bottom-4 opacity-5"><i class="fa-solid fa-users text-9xl"></i></div>
                        <p class="text-gray-400 text-sm font-medium mb-1">Total Pelanggan</p>
                        <h3 class="text-3xl font-extrabold text-white"><?php echo $totalUsers; ?></h3>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="bg-gray-800 rounded-2xl border border-gray-700 overflow-hidden shadow-sm">
                    <div class="px-6 py-5 border-b border-gray-700 flex justify-between items-center">
                        <h3 class="text-lg font-bold">Pesanan Terbaru</h3>
                        <a href="?tab=orders" class="text-sm text-brand-500 hover:text-brand-400 transition">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-900/50 text-gray-400 text-xs uppercase tracking-wider">
                                    <th class="p-4 font-semibold">ID</th>
                                    <th class="p-4 font-semibold">Pelanggan</th>
                                    <th class="p-4 font-semibold">Total</th>
                                    <th class="p-4 font-semibold">Status</th>
                                    <th class="p-4 font-semibold">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-gray-700">
                                <?php if(count($orders) > 0): ?>
                                    <?php foreach(array_slice($orders, 0, 5) as $o): ?>
                                        <tr class="hover:bg-gray-700/50 transition">
                                            <td class="p-4 font-medium">#<?php echo str_pad($o['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                            <td class="p-4"><?php echo htmlspecialchars($o['user_name']); ?></td>
                                            <td class="p-4 font-bold text-brand-400">Rp <?php echo number_format($o['total_price'],0,',','.'); ?></td>
                                            <td class="p-4">
                                                <span class="px-2 py-1 text-xs font-bold rounded bg-gray-700"><?php echo strtoupper(str_replace('_', ' ', $o['status'])); ?></span>
                                            </td>
                                            <td class="p-4 text-gray-400"><?php echo date('d M Y', strtotime($o['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="p-8 text-center text-gray-500">Belum ada pesanan.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php elseif($activeTab == 'orders'): ?>
                <!-- Manage Orders -->
                <div class="bg-gray-800 rounded-2xl border border-gray-700 overflow-hidden shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-900/50 text-gray-400 text-xs uppercase tracking-wider">
                                    <th class="p-4 font-semibold">ID</th>
                                    <th class="p-4 font-semibold">Pelanggan</th>
                                    <th class="p-4 font-semibold">Total</th>
                                    <th class="p-4 font-semibold">Metode</th>
                                    <th class="p-4 font-semibold">Status</th>
                                    <?php if($role === 'admin'): ?>
                                    <th class="p-4 font-semibold">Aksi (Ubah Status)</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-gray-700">
                                <?php if(count($orders) > 0): ?>
                                    <?php foreach($orders as $o): ?>
                                        <tr class="hover:bg-gray-700/50 transition">
                                            <td class="p-4 font-medium">#<?php echo str_pad($o['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                            <td class="p-4">
                                                <p class="font-bold"><?php echo htmlspecialchars($o['user_name']); ?></p>
                                                <p class="text-xs text-gray-400 mt-1 max-w-xs truncate"><?php echo htmlspecialchars($o['address']); ?></p>
                                            </td>
                                            <td class="p-4 font-bold text-brand-400">Rp <?php echo number_format($o['total_price'],0,',','.'); ?></td>
                                            <td class="p-4 uppercase text-xs font-bold"><?php echo $o['payment_method']; ?></td>
                                            <td class="p-4">
                                                <span class="px-2 py-1 text-[10px] uppercase tracking-wider font-bold rounded 
                                                    <?php echo $o['status']=='selesai' ? 'bg-green-900/50 text-green-400' : ($o['status']=='dibatalkan'?'bg-red-900/50 text-red-400':'bg-yellow-900/50 text-yellow-400'); ?>">
                                                    <?php echo str_replace('_', ' ', $o['status']); ?>
                                                </span>
                                                <?php if($o['payment_proof']): ?>
                                                    <a href="<?php echo htmlspecialchars($o['payment_proof']); ?>" target="_blank" class="block mt-2 text-xs text-brand-400 hover:underline"><i class="fa-solid fa-receipt"></i> Bukti Transfer</a>
                                                <?php endif; ?>
                                            </td>
                                            <?php if($role === 'admin'): ?>
                                            <td class="p-4">
                                                <select onchange="window.location.href='?update_status='+this.value+'&id=<?php echo $o['id']; ?>'" class="bg-gray-900 border border-gray-600 text-white text-xs rounded-lg focus:ring-brand-500 p-2 outline-none cursor-pointer">
                                                    <option value="menunggu_pembayaran" <?php echo $o['status']=='menunggu_pembayaran'?'selected':''; ?>>Menunggu</option>
                                                    <option value="diproses" <?php echo $o['status']=='diproses'?'selected':''; ?>>Diproses</option>
                                                    <option value="dikirim" <?php echo $o['status']=='dikirim'?'selected':''; ?>>Dikirim</option>
                                                    <option value="selesai" <?php echo $o['status']=='selesai'?'selected':''; ?>>Selesai</option>
                                                    <option value="dibatalkan" <?php echo $o['status']=='dibatalkan'?'selected':''; ?>>Dibatalkan</option>
                                                </select>
                                            </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" class="p-8 text-center text-gray-500">Belum ada pesanan.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php elseif($activeTab == 'products'): ?>
                <!-- Manage Products -->
                <div class="mb-6 flex justify-between items-center">
                    <h3 class="text-xl font-bold">Daftar Produk</h3>
                    <a href="?tab=add_product" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg font-semibold shadow-lg shadow-brand-500/30 transition">
                        <i class="fa-solid fa-plus mr-2"></i> Tambah Produk
                    </a>
                </div>
                
                <?php if(isset($_GET['msg'])): ?>
                    <?php if($_GET['msg']=='added'): ?>
                    <div class="bg-green-900/50 border border-green-500 text-green-400 px-4 py-3 rounded relative mb-6">Produk berhasil ditambahkan.</div>
                    <?php elseif($_GET['msg']=='updated'): ?>
                    <div class="bg-blue-900/50 border border-blue-500 text-blue-400 px-4 py-3 rounded relative mb-6">Produk berhasil diperbarui.</div>
                    <?php endif; ?>
                <?php endif; ?>

                <div class="bg-gray-800 rounded-2xl border border-gray-700 overflow-hidden shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-900/50 text-gray-400 text-xs uppercase tracking-wider">
                                    <th class="p-4 font-semibold">Produk</th>
                                    <th class="p-4 font-semibold">Kategori</th>
                                    <th class="p-4 font-semibold">Harga</th>
                                    <th class="p-4 font-semibold">Stok</th>
                                    <th class="p-4 font-semibold text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-gray-700">
                                <?php if(count($products) > 0): ?>
                                    <?php foreach($products as $p): ?>
                                        <tr class="hover:bg-gray-700/50 transition">
                                            <td class="p-4 flex items-center gap-4">
                                                <img src="<?php echo htmlspecialchars($p['image']); ?>" class="w-12 h-12 rounded-xl object-cover bg-gray-900 border border-gray-700">
                                                <div>
                                                    <p class="font-bold text-white"><?php echo htmlspecialchars($p['name']); ?></p>
                                                    <?php if(!empty($p['badge'])): ?><span class="text-[10px] bg-brand-500/20 text-brand-400 px-2 py-0.5 rounded mt-1 inline-block font-bold tracking-wider uppercase"><?php echo $p['badge']; ?></span><?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="p-4"><?php echo htmlspecialchars($p['cat_name'] ?? 'Uncategorized'); ?></td>
                                            <td class="p-4">
                                                <?php if($p['discount_price']): ?>
                                                    <p class="font-bold text-brand-400">Rp <?php echo number_format($p['discount_price'],0,',','.'); ?></p>
                                                    <p class="text-xs text-gray-500 line-through">Rp <?php echo number_format($p['price'],0,',','.'); ?></p>
                                                <?php else: ?>
                                                    <p class="font-bold text-brand-400">Rp <?php echo number_format($p['price'],0,',','.'); ?></p>
                                                <?php endif; ?>
                                            </td>
                                            <td class="p-4">
                                                <span class="<?php echo $p['stock']>0 ? 'text-gray-300' : 'text-red-400 font-bold'; ?>"><?php echo $p['stock']; ?></span>
                                            </td>
                                            <td class="p-4 text-right">
                                                <a href="?tab=edit_product&id=<?php echo $p['id']; ?>" class="text-blue-400 hover:text-blue-300 bg-blue-400/10 hover:bg-blue-400/20 px-3 py-2 rounded-lg transition inline-block mr-2">
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>
                                                <a href="?delete_product=<?php echo $p['id']; ?>" onclick="return confirm('Hapus produk ini?')" class="text-red-400 hover:text-red-300 bg-red-400/10 hover:bg-red-400/20 px-3 py-2 rounded-lg transition inline-block">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="p-8 text-center text-gray-500">Belum ada produk.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php elseif($activeTab == 'add_product'): ?>
                <!-- Add Product Form -->
                <div class="mb-6 flex items-center gap-4">
                    <a href="?tab=products" class="text-gray-400 hover:text-white transition"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                    <h3 class="text-xl font-bold">Tambah Produk Baru</h3>
                </div>
                
                <div class="bg-gray-800 rounded-2xl border border-gray-700 p-8 max-w-3xl shadow-sm">
                    <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
                        <input type="hidden" name="action" value="add_product">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Nama Produk</label>
                            <input type="text" name="name" required class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Harga Normal (Rp)</label>
                                <input type="number" name="price" required min="0" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Harga Diskon (Opsional)</label>
                                <input type="number" name="discount_price" min="0" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition" placeholder="Kosongkan jika tidak ada">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Stok Tersedia</label>
                                <input type="number" name="stock" required min="0" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Kategori</label>
                                <select name="category_id" required class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                                    <?php foreach($categories as $c): ?>
                                        <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Badge (Opsional)</label>
                                <select name="badge" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                                    <option value="">Tidak ada</option>
                                    <option value="Baru">Baru</option>
                                    <option value="Best Seller">Best Seller</option>
                                    <option value="Organik">Organik</option>
                                    <option value="Promo">Promo</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Berat (Gram)</label>
                                <input type="number" name="weight" required min="1" value="1000" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                            </div>
                        </div>

                        <!-- Seksi Transparansi -->
                        <div class="border-t border-gray-700 pt-6">
                            <h4 class="text-md font-bold text-brand-500 mb-4"><i class="fa-solid fa-handshake"></i> Informasi Transparansi Tani</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Nama Petani Mitra</label>
                                    <input type="text" name="farmer_name" placeholder="Contoh: Pak Budi" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Wilayah Asal Panen</label>
                                    <input type="text" name="harvest_region" placeholder="Contoh: Lembang, Bandung" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Metode Budidaya</label>
                                    <select name="growing_method" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                                        <option value="Organik">Organik</option>
                                        <option value="Hidroponik">Hidroponik</option>
                                        <option value="Bebas Pestisida">Bebas Pestisida</option>
                                        <option value="Konvensional">Konvensional</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Tanggal Panen</label>
                                    <input type="date" name="harvest_date" value="<?php echo date('Y-m-d'); ?>" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Porsi Harga untuk Petani (%)</label>
                                    <input type="number" name="farmer_share_pct" value="80" min="1" max="100" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Gambar Produk</label>
                            <input type="file" name="image" accept="image/*" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-brand-600 file:text-white hover:file:bg-brand-700 cursor-pointer">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Deskripsi Lengkap</label>
                            <textarea name="description" required rows="5" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition"></textarea>
                        </div>

                        <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white font-bold py-3.5 px-8 rounded-xl transition-all shadow-lg shadow-brand-500/30 w-full sm:w-auto">
                            Simpan Produk Baru
                        </button>
                    </form>
                </div>

            <?php elseif($activeTab == 'edit_product' && isset($_GET['id'])): 
                $id = (int)$_GET['id'];
                $st = $conn->prepare("SELECT * FROM products WHERE id = ?");
                $st->execute([$id]);
                $editProd = $st->fetch(PDO::FETCH_ASSOC);
                if (!$editProd || ($role !== 'admin' && $editProd['seller_id'] != $user_id)) {
                    echo "<script>window.location.href='?tab=products';</script>";
                    exit;
                }
            ?>
                <!-- Edit Product Form -->
                <div class="mb-6 flex items-center gap-4">
                    <a href="?tab=products" class="text-gray-400 hover:text-white transition"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                    <h3 class="text-xl font-bold">Edit Produk</h3>
                </div>
                
                <div class="bg-gray-800 rounded-2xl border border-gray-700 p-8 max-w-3xl shadow-sm">
                    <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
                        <input type="hidden" name="action" value="edit_product">
                        <input type="hidden" name="product_id" value="<?php echo $editProd['id']; ?>">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Nama Produk</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($editProd['name']); ?>" required class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Harga Normal (Rp)</label>
                                <input type="number" name="price" value="<?php echo $editProd['price']; ?>" required min="0" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Harga Diskon</label>
                                <input type="number" name="discount_price" value="<?php echo $editProd['discount_price']; ?>" min="0" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition" placeholder="Kosongkan jika tidak ada">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Stok Tersedia</label>
                                <input type="number" name="stock" value="<?php echo $editProd['stock']; ?>" required min="0" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Kategori</label>
                                <select name="category_id" required class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                                    <?php foreach($categories as $c): ?>
                                        <option value="<?php echo $c['id']; ?>" <?php echo $editProd['category_id']==$c['id']?'selected':''; ?>><?php echo htmlspecialchars($c['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Badge</label>
                                <select name="badge" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                                    <option value="" <?php echo empty($editProd['badge'])?'selected':''; ?>>Tidak ada</option>
                                    <option value="Baru" <?php echo $editProd['badge']=='Baru'?'selected':''; ?>>Baru</option>
                                    <option value="Best Seller" <?php echo $editProd['badge']=='Best Seller'?'selected':''; ?>>Best Seller</option>
                                    <option value="Organik" <?php echo $editProd['badge']=='Organik'?'selected':''; ?>>Organik</option>
                                    <option value="Promo" <?php echo $editProd['badge']=='Promo'?'selected':''; ?>>Promo</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Berat (Gram)</label>
                                <input type="number" name="weight" value="<?php echo $editProd['weight']; ?>" required min="1" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                            </div>
                        </div>

                        <!-- Seksi Transparansi -->
                        <div class="border-t border-gray-700 pt-6">
                            <h4 class="text-md font-bold text-blue-400 mb-4"><i class="fa-solid fa-handshake"></i> Informasi Transparansi Tani</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Nama Petani Mitra</label>
                                    <input type="text" name="farmer_name" value="<?php echo htmlspecialchars($editProd['farmer_name'] ?? 'Petani Lokal'); ?>" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Wilayah Asal Panen</label>
                                    <input type="text" name="harvest_region" value="<?php echo htmlspecialchars($editProd['harvest_region'] ?? 'Indonesia'); ?>" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Metode Budidaya</label>
                                    <select name="growing_method" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                                        <option value="Organik" <?php echo ($editProd['growing_method'] ?? '') == 'Organik' ? 'selected' : ''; ?>>Organik</option>
                                        <option value="Hidroponik" <?php echo ($editProd['growing_method'] ?? '') == 'Hidroponik' ? 'selected' : ''; ?>>Hidroponik</option>
                                        <option value="Bebas Pestisida" <?php echo ($editProd['growing_method'] ?? '') == 'Bebas Pestisida' ? 'selected' : ''; ?>>Bebas Pestisida</option>
                                        <option value="Konvensional" <?php echo ($editProd['growing_method'] ?? '') == 'Konvensional' ? 'selected' : ''; ?>>Konvensional</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Tanggal Panen</label>
                                    <input type="date" name="harvest_date" value="<?php echo htmlspecialchars($editProd['harvest_date'] ?? date('Y-m-d')); ?>" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Porsi Harga untuk Petani (%)</label>
                                    <input type="number" name="farmer_share_pct" value="<?php echo htmlspecialchars($editProd['farmer_share_pct'] ?? 80); ?>" min="1" max="100" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Gambar Produk (Kosongkan jika tidak diubah)</label>
                            <input type="file" name="image" accept="image/*" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-brand-600 file:text-white hover:file:bg-brand-700 cursor-pointer">
                            <?php if($editProd['image']): ?>
                                <div class="mt-2"><img src="<?php echo htmlspecialchars($editProd['image']); ?>" class="w-20 h-20 object-cover rounded-lg border border-gray-700"></div>
                            <?php endif; ?>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Deskripsi Lengkap</label>
                            <textarea name="description" required rows="5" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition"><?php echo htmlspecialchars($editProd['description']); ?></textarea>
                        </div>

                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 px-8 rounded-xl transition-all shadow-lg shadow-blue-500/30 w-full sm:w-auto">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>

            <?php elseif($activeTab == 'categories' && $role === 'admin'): ?>
                <!-- Manage Categories -->
                <div class="mb-6 flex justify-between items-center">
                    <h3 class="text-xl font-bold">Kelola Kategori</h3>
                </div>

                <?php if(isset($_GET['msg']) && $_GET['msg']=='added'): ?>
                    <div class="bg-green-900/50 border border-green-500 text-green-400 px-4 py-3 rounded relative mb-6">
                        Kategori berhasil ditambahkan.
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Form Tambah -->
                    <div class="lg:col-span-1">
                        <div class="bg-gray-800 rounded-2xl border border-gray-700 p-6 shadow-sm">
                            <h4 class="font-bold mb-4">Tambah Kategori</h4>
                            <form action="" method="POST">
                                <input type="hidden" name="action" value="add_category">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Nama Kategori</label>
                                    <input type="text" name="cat_name" required class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 focus:ring-brand-500 focus:border-brand-500 outline-none transition">
                                </div>
                                <button type="submit" class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold py-3 px-4 rounded-xl transition shadow-lg shadow-brand-500/30">
                                    Simpan Kategori
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Tabel Kategori -->
                    <div class="lg:col-span-2">
                        <div class="bg-gray-800 rounded-2xl border border-gray-700 overflow-hidden shadow-sm">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-900/50 text-gray-400 text-xs uppercase tracking-wider">
                                        <th class="p-4 font-semibold">ID</th>
                                        <th class="p-4 font-semibold">Nama Kategori</th>
                                        <th class="p-4 font-semibold">Slug</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm divide-y divide-gray-700">
                                    <?php foreach($categories as $c): ?>
                                        <tr class="hover:bg-gray-700/50 transition">
                                            <td class="p-4 font-medium text-gray-400">#<?php echo $c['id']; ?></td>
                                            <td class="p-4 font-bold text-white"><?php echo htmlspecialchars($c['name']); ?></td>
                                            <td class="p-4 font-mono text-xs text-brand-400"><?php echo htmlspecialchars($c['slug']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php endif; ?>
        </div>
    </main>

</body>
</html>
