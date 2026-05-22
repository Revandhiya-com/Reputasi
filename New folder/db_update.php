<?php
// db_update.php
require_once 'config/database.php';

$success_logs = [];
$error_logs = [];

try {
    // 1. Alter products table to add transparency columns if they do not exist
    $columns_to_add = [
        'farmer_name' => "VARCHAR(100) DEFAULT 'Petani Lokal'",
        'harvest_region' => "VARCHAR(100) DEFAULT 'Indonesia'",
        'growing_method' => "VARCHAR(50) DEFAULT 'Organik'",
        'harvest_date' => "DATE DEFAULT NULL",
        'farmer_share_pct' => "INT DEFAULT 80"
    ];

    foreach ($columns_to_add as $col_name => $col_definition) {
        // Check if column exists
        $check_col = $conn->query("SHOW COLUMNS FROM `products` LIKE '$col_name'")->fetch();
        if (!$check_col) {
            $conn->exec("ALTER TABLE `products` ADD COLUMN `$col_name` $col_definition");
            $success_logs[] = "Kolom database <code>$col_name</code> berhasil ditambahkan.";
        } else {
            $success_logs[] = "Kolom database <code>$col_name</code> sudah ada.";
        }
    }

    // 2. Re-seed products with 20 premium items
    // Disable foreign key checks for clean seeding
    $conn->exec("SET FOREIGN_KEY_CHECKS = 0;");
    
    // Clear old products
    $conn->exec("TRUNCATE TABLE `products`;");
    $success_logs[] = "Data produk lama berhasil dibersihkan untuk seeding data baru.";

    $products_data = [
        [
            'id' => 1,
            'name' => 'Sayur Bayam Segar',
            'description' => 'Bayam hijau segar pilihan yang ditanam secara hidroponik di lingkungan bersih dan terkontrol. Kaya akan zat besi, vitamin A, dan mineral penting lainnya. Sangat baik untuk sup bening, sayur lodeh, atau smoothies kesehatan keluarga Anda.',
            'price' => 5000.00,
            'discount_price' => null,
            'weight' => 250,
            'stock' => 50,
            'image' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?w=500&auto=format&fit=crop&q=60',
            'category_id' => 1,
            'seller_id' => 3,
            'badge' => 'Baru',
            'farmer_name' => 'Budi Petani',
            'harvest_region' => 'Lembang, Bandung',
            'growing_method' => 'Hidroponik',
            'harvest_date' => date('Y-m-d', strtotime('-2 days')),
            'farmer_share_pct' => 85
        ],
        [
            'id' => 2,
            'name' => 'Apel Merah Washington',
            'description' => 'Apel merah manis, renyah, dan berair tinggi yang langsung didatangkan dari perkebunan apel mitra terbaik. Mengandung antioksidan tinggi dan serat alami yang menyehatkan jantung. Cocok dimakan langsung atau diolah menjadi salad buah.',
            'price' => 25000.00,
            'discount_price' => 22000.00,
            'weight' => 1000,
            'stock' => 20,
            'image' => 'https://images.unsplash.com/photo-1568702846914-96b305d2aaeb?w=500&auto=format&fit=crop&q=60',
            'category_id' => 2,
            'seller_id' => 3,
            'badge' => 'Best Seller',
            'farmer_name' => 'Apul Barus',
            'harvest_region' => 'Batu, Malang',
            'growing_method' => 'Organik',
            'harvest_date' => date('Y-m-d', strtotime('-4 days')),
            'farmer_share_pct' => 75
        ],
        [
            'id' => 3,
            'name' => 'Cabai Rawit Merah',
            'description' => 'Cabai rawit pilihan super pedas dengan tingkat kesegaran tinggi. Dipanen saat kematangan optimal untuk menghasilkan rasa pedas yang berkarakter kuat. Sangat cocok bagi Anda pencinta masakan pedas Indonesia atau untuk membuat sambal rumahan yang segar.',
            'price' => 30000.00,
            'discount_price' => null,
            'weight' => 500,
            'stock' => 15,
            'image' => 'https://images.unsplash.com/photo-1588012891124-749e75525413?w=500&auto=format&fit=crop&q=60',
            'category_id' => 3,
            'seller_id' => 3,
            'badge' => 'Best Seller',
            'farmer_name' => 'Pak Karto',
            'harvest_region' => 'Boyolali, Jawa Tengah',
            'growing_method' => 'Konvensional',
            'harvest_date' => date('Y-m-d', strtotime('-1 days')),
            'farmer_share_pct' => 80
        ],
        [
            'id' => 4,
            'name' => 'Tomat Cherry Premium',
            'description' => 'Tomat cherry organik berukuran mungil dengan warna merah merona dan rasa manis-asam segar yang seimbang. Mengandung likopen tinggi yang baik untuk kesehatan kulit. Sangat cocok dijadikan salad segar, pelengkap pasta, atau camilan sehat sehari-hari.',
            'price' => 15000.00,
            'discount_price' => null,
            'weight' => 250,
            'stock' => 30,
            'image' => 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?w=500&auto=format&fit=crop&q=60',
            'category_id' => 1,
            'seller_id' => 3,
            'badge' => 'Organik',
            'farmer_name' => 'Bu Siti',
            'harvest_region' => 'Pangalengan, Bandung',
            'growing_method' => 'Organik',
            'harvest_date' => date('Y-m-d', strtotime('-2 days')),
            'farmer_share_pct' => 80
        ],
        [
            'id' => 5,
            'name' => 'Alpukat Mentega Super',
            'description' => 'Alpukat mentega pilihan berukuran super dengan daging buah yang tebal, bertekstur lembut, creamy, dan tidak berserat. Mengandung lemak baik dan vitamin E yang tinggi. Nikmat disantap langsung, dihaluskan untuk jus, atau sebagai campuran hidangan sehat.',
            'price' => 35000.00,
            'discount_price' => 32000.00,
            'weight' => 1000,
            'stock' => 20,
            'image' => 'https://images.unsplash.com/photo-1523049673857-eb18f1d7b578?w=500&auto=format&fit=crop&q=60',
            'category_id' => 2,
            'seller_id' => 3,
            'badge' => 'Best Seller',
            'farmer_name' => 'Pak Nyoman',
            'harvest_region' => 'Singaraja, Bali',
            'growing_method' => 'Organik',
            'harvest_date' => date('Y-m-d', strtotime('-5 days')),
            'farmer_share_pct' => 70
        ],
        [
            'id' => 6,
            'name' => 'Bawang Merah Brebes',
            'description' => 'Bawang merah asli dari Brebes dengan aroma pekat, rasa yang gurih dan renyah jika digoreng. Kadar air yang rendah membuatnya bertahan lebih lama di suhu ruang. Bahan bumbu paling krusial untuk masakan tumisan, sup, dan bumbu halus yang lezat.',
            'price' => 28000.00,
            'discount_price' => null,
            'weight' => 500,
            'stock' => 40,
            'image' => 'https://images.unsplash.com/photo-1618512496248-a07fe83aa8cb?w=500&auto=format&fit=crop&q=60',
            'category_id' => 3,
            'seller_id' => 3,
            'badge' => 'Terlaris',
            'farmer_name' => 'Pak Slamet',
            'harvest_region' => 'Brebes, Jawa Tengah',
            'growing_method' => 'Bebas Pestisida',
            'harvest_date' => date('Y-m-d', strtotime('-3 days')),
            'farmer_share_pct' => 85
        ],
        [
            'id' => 7,
            'name' => 'Jeruk Sunkist Navel',
            'description' => 'Jeruk sunkist lokal pilihan tanpa biji dengan rasa manis berlimpah dan air melimpah. Kulit buahnya tebal dan bersih, sangat mudah untuk dikupas atau diperas sebagai jus alami segar untuk sarapan sehat keluarga Anda.',
            'price' => 45000.00,
            'discount_price' => null,
            'weight' => 1000,
            'stock' => 25,
            'image' => 'https://images.unsplash.com/photo-1611080626919-7cf5a9dbab5b?w=500&auto=format&fit=crop&q=60',
            'category_id' => 2,
            'seller_id' => 3,
            'badge' => 'Baru',
            'farmer_name' => 'Toko Buah Jaya',
            'harvest_region' => 'Medan, Sumatera Utara',
            'growing_method' => 'Konvensional',
            'harvest_date' => date('Y-m-d', strtotime('-4 days')),
            'farmer_share_pct' => 75
        ],
        [
            'id' => 8,
            'name' => 'Selada Air Hidroponik',
            'description' => 'Selada air hidroponik segar, berdaun hijau rimbun dan bebas dari pestisida kimia berbahaya. Diproduksi menggunakan media air nutrisi premium sehingga memiliki tekstur renyah dan garing. Pilihan terbaik untuk salad segar, burger, atau lalapan segar.',
            'price' => 12000.00,
            'discount_price' => null,
            'weight' => 250,
            'stock' => 10,
            'image' => 'https://images.unsplash.com/photo-1622206151226-18ca2c9ab4a1?w=500&auto=format&fit=crop&q=60',
            'category_id' => 1,
            'seller_id' => 3,
            'badge' => 'Baru',
            'farmer_name' => 'Budi Petani',
            'harvest_region' => 'Lembang, Bandung',
            'growing_method' => 'Hidroponik',
            'harvest_date' => date('Y-m-d', strtotime('-1 days')),
            'farmer_share_pct' => 90
        ],
        [
            'id' => 9,
            'name' => 'Wortel Lokal Organik',
            'description' => 'Wortel lokal manis dan renyah. Dipanen dalam kondisi prima dari tanah subur vulkanik, bebas dari pupuk kimia sintetis. Mengandung beta-karoten tinggi yang sangat bagus untuk memelihara kesehatan mata dan daya tahan tubuh.',
            'price' => 14000.00,
            'discount_price' => null,
            'weight' => 500,
            'stock' => 40,
            'image' => 'https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?w=500&auto=format&fit=crop&q=60',
            'category_id' => 1,
            'seller_id' => 3,
            'badge' => 'Organik',
            'farmer_name' => 'Pak Joko',
            'harvest_region' => 'Sukabumi, Jawa Barat',
            'growing_method' => 'Organik',
            'harvest_date' => date('Y-m-d', strtotime('-2 days')),
            'farmer_share_pct' => 82
        ],
        [
            'id' => 10,
            'name' => 'Brokoli Segar Pangalengan',
            'description' => 'Brokoli hijau segar kualitas super dengan kuntum yang padat dan bersih. Kaya akan serat makanan, vitamin C, dan senyawa pelindung tubuh. Sangat nikmat jika ditumis dengan bawang putih atau dikukus sebagai menu diet sehat.',
            'price' => 18000.00,
            'discount_price' => null,
            'weight' => 500,
            'stock' => 25,
            'image' => 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?w=500&auto=format&fit=crop&q=60',
            'category_id' => 1,
            'seller_id' => 3,
            'badge' => 'Baru',
            'farmer_name' => 'Bu Sri',
            'harvest_region' => 'Pangalengan, Bandung',
            'growing_method' => 'Bebas Pestisida',
            'harvest_date' => date('Y-m-d', strtotime('-2 days')),
            'farmer_share_pct' => 80
        ],
        [
            'id' => 11,
            'name' => 'Mangga Harum Manis Super',
            'description' => 'Mangga Harum Manis matang pohon yang memiliki rasa manis legit yang khas dan aroma wangi menggugah selera. Daging buahnya tebal dengan biji yang relatif tipis. Sajikan dingin untuk kesegaran maksimal di siang hari.',
            'price' => 28000.00,
            'discount_price' => 24000.00,
            'weight' => 1000,
            'stock' => 35,
            'image' => 'https://images.unsplash.com/photo-1553279768-865429fa0078?w=500&auto=format&fit=crop&q=60',
            'category_id' => 2,
            'seller_id' => 3,
            'badge' => 'Best Seller',
            'farmer_name' => 'Pak Herman',
            'harvest_region' => 'Probolinggo, Jawa Timur',
            'growing_method' => 'Konvensional',
            'harvest_date' => date('Y-m-d', strtotime('-3 days')),
            'farmer_share_pct' => 78
        ],
        [
            'id' => 12,
            'name' => 'Pisang Cavendish Premium',
            'description' => 'Pisang Cavendish dengan kulit berwarna kuning cerah mulus tanpa cacat. Daging buahnya padat, manis lembut, dan beraroma harum alami. Pilihan terbaik untuk bekal buah sehat anak-anak sekolah atau dikonsumsi setelah olahraga.',
            'price' => 22000.00,
            'discount_price' => null,
            'weight' => 1000,
            'stock' => 50,
            'image' => 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?w=500&auto=format&fit=crop&q=60',
            'category_id' => 2,
            'seller_id' => 3,
            'badge' => 'Baru',
            'farmer_name' => 'Pak Nyoman',
            'harvest_region' => 'Jembrana, Bali',
            'growing_method' => 'Konvensional',
            'harvest_date' => date('Y-m-d', strtotime('-3 days')),
            'farmer_share_pct' => 72
        ],
        [
            'id' => 13,
            'name' => 'Jahe Merah Segar Pilihan',
            'description' => 'Jahe merah segar berkualitas dengan sensasi pedas dan hangat yang kuat. Sangat baik digunakan untuk bahan dasar wedang jahe, jamu tradisional, atau memperkuat aroma masakan berkuah. Mengandung minyak atsiri tinggi berkhasiat medis.',
            'price' => 15000.00,
            'discount_price' => null,
            'weight' => 250,
            'stock' => 30,
            'image' => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?w=500&auto=format&fit=crop&q=60',
            'category_id' => 3,
            'seller_id' => 3,
            'badge' => 'Organik',
            'farmer_name' => 'Pak Karto',
            'harvest_region' => 'Wonogiri, Jawa Tengah',
            'growing_method' => 'Organik',
            'harvest_date' => date('Y-m-d', strtotime('-6 days')),
            'farmer_share_pct' => 88
        ],
        [
            'id' => 14,
            'name' => 'Bawang Putih Kating',
            'description' => 'Bawang putih jenis Kating pilihan dengan siung yang besar dan padat. Memiliki aroma bumbu yang jauh lebih tajam dan wangi dibanding bawang putih biasa. Sangat ekonomis karena cukup gunakan sedikit untuk tumisan masakan gurih Anda.',
            'price' => 18000.00,
            'discount_price' => null,
            'weight' => 500,
            'stock' => 45,
            'image' => 'https://images.unsplash.com/photo-1540148426945-6cf22a6b2383?w=500&auto=format&fit=crop&q=60',
            'category_id' => 3,
            'seller_id' => 3,
            'badge' => null,
            'farmer_name' => 'Pak Slamet',
            'harvest_region' => 'Temanggung, Jawa Tengah',
            'growing_method' => 'Konvensional',
            'harvest_date' => date('Y-m-d', strtotime('-5 days')),
            'farmer_share_pct' => 76
        ],
        [
            'id' => 15,
            'name' => 'Beras Merah Organik Cianjur',
            'description' => 'Beras merah sehat berkualitas organik tinggi dari dataran tinggi Cianjur. Diproses alami tanpa pewarna buatan maupun pengawet. Memiliki indeks glikemik rendah dan tinggi serat, sangat disarankan untuk penderita diabetes atau program diet.',
            'price' => 32000.00,
            'discount_price' => null,
            'weight' => 1000,
            'stock' => 40,
            'image' => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=500&auto=format&fit=crop&q=60',
            'category_id' => 4,
            'seller_id' => 3,
            'badge' => 'Organik',
            'farmer_name' => 'Pak Asep',
            'harvest_region' => 'Cianjur, Jawa Barat',
            'growing_method' => 'Organik',
            'harvest_date' => date('Y-m-d', strtotime('-7 days')),
            'farmer_share_pct' => 85
        ],
        [
            'id' => 16,
            'name' => 'Beras Pandan Wangi Premium',
            'description' => 'Beras putih varietas Pandan Wangi asli Cianjur dengan kualitas premium teratas. Bulir beras bulat bersih, menghasilkan nasi yang sangat pulen dengan aroma harum pandan yang alami tanpa bahan pemutih atau wewangian kimia buatan.',
            'price' => 85000.00,
            'discount_price' => 79000.00,
            'weight' => 5000,
            'stock' => 20,
            'image' => 'https://images.unsplash.com/photo-1536304997881-a372c179924b?w=500&auto=format&fit=crop&q=60',
            'category_id' => 4,
            'seller_id' => 3,
            'badge' => 'Best Seller',
            'farmer_name' => 'Pak Asep',
            'harvest_region' => 'Cianjur, Jawa Barat',
            'growing_method' => 'Bebas Pestisida',
            'harvest_date' => date('Y-m-d', strtotime('-8 days')),
            'farmer_share_pct' => 82
        ],
        [
            'id' => 17,
            'name' => 'Kentang Granola Lembang',
            'description' => 'Kentang granola pilihan berkulit kuning bersih dan mulus. Bertekstur padat dan lembut setelah dimasak, menjadikannya sangat serbaguna untuk digoreng menjadi french fries, pelengkap sayur sup, perkedel gurih, hingga kentang pure lembut.',
            'price' => 16000.00,
            'discount_price' => null,
            'weight' => 1000,
            'stock' => 35,
            'image' => 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=500&auto=format&fit=crop&q=60',
            'category_id' => 1,
            'seller_id' => 3,
            'badge' => null,
            'farmer_name' => 'Bu Sri',
            'harvest_region' => 'Lembang, Bandung',
            'growing_method' => 'Bebas Pestisida',
            'harvest_date' => date('Y-m-d', strtotime('-3 days')),
            'farmer_share_pct' => 80
        ],
        [
            'id' => 18,
            'name' => 'Stroberi Ciwidey Segar',
            'description' => 'Stroberi lokal segar berukuran pas dengan perpaduan rasa asam-manis segar. Dipetik segar langsung dari pertanian hidroponik di daerah sejuk Ciwidey pada pagi hari untuk mempertahankan kekenyalan buah. Kaya vitamin C dan antioksidan.',
            'price' => 20000.00,
            'discount_price' => null,
            'weight' => 250,
            'stock' => 15,
            'image' => 'https://images.unsplash.com/photo-1464965911861-746a04b4bca6?w=500&auto=format&fit=crop&q=60',
            'category_id' => 2,
            'seller_id' => 3,
            'badge' => 'Baru',
            'farmer_name' => 'Pak Ujang',
            'harvest_region' => 'Ciwidey, Bandung',
            'growing_method' => 'Hidroponik',
            'harvest_date' => date('Y-m-d', strtotime('-1 days')),
            'farmer_share_pct' => 88
        ],
        [
            'id' => 19,
            'name' => 'Kunyit Bubuk Murni 100%',
            'description' => 'Bubuk kunyit murni berkualitas super yang diolah higienis dari rimpang kunyit pilihan perkebunan mitra. Tidak mengandung bahan campuran tepung, pengawet, maupun pewarna makanan kimia. Sangat praktis sebagai bumbu masak harian Anda.',
            'price' => 12000.00,
            'discount_price' => null,
            'weight' => 100,
            'stock' => 60,
            'image' => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?w=500&auto=format&fit=crop&q=60',
            'category_id' => 3,
            'seller_id' => 3,
            'badge' => 'Organik',
            'farmer_name' => 'Pak Karto',
            'harvest_region' => 'Wonogiri, Jawa Tengah',
            'growing_method' => 'Organik',
            'harvest_date' => date('Y-m-d', strtotime('-9 days')),
            'farmer_share_pct' => 90
        ],
        [
            'id' => 20,
            'name' => 'Madu Hutan Liar Sumbawa',
            'description' => 'Madu murni 100% yang dipanen langsung secara lestari dari sarang lebah hutan liar Apis Dorsata di pedalaman hutan Sumbawa. Bertekstur kental alami, beraroma harum flora hutan, berkhasiat tinggi memulihkan stamina dan imunitas tubuh Anda.',
            'price' => 95000.00,
            'discount_price' => 88000.00,
            'weight' => 500,
            'stock' => 18,
            'image' => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=500&auto=format&fit=crop&q=60',
            'category_id' => 2,
            'seller_id' => 3,
            'badge' => 'Best Seller',
            'farmer_name' => 'Pak Roni',
            'harvest_region' => 'Sumbawa, NTB',
            'growing_method' => 'Organik',
            'harvest_date' => date('Y-m-d', strtotime('-15 days')),
            'farmer_share_pct' => 85
        ]
    ];

    $insert_stmt = $conn->prepare("INSERT INTO `products` (`id`, `name`, `description`, `price`, `discount_price`, `weight`, `stock`, `image`, `category_id`, `seller_id`, `badge`, `farmer_name`, `harvest_region`, `growing_method`, `harvest_date`, `farmer_share_pct`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    foreach ($products_data as $p) {
        $insert_stmt->execute([
            $p['id'],
            $p['name'],
            $p['description'],
            $p['price'],
            $p['discount_price'],
            $p['weight'],
            $p['stock'],
            $p['image'],
            $p['category_id'],
            $p['seller_id'],
            $p['badge'],
            $p['farmer_name'],
            $p['harvest_region'],
            $p['growing_method'],
            $p['harvest_date'],
            $p['farmer_share_pct']
        ]);
    }
    
    // Re-enable foreign key checks
    $conn->exec("SET FOREIGN_KEY_CHECKS = 1;");
    $success_logs[] = "Berhasil menyisipkan 20 produk premium dengan data transparansi penuh.";

} catch (Exception $e) {
    $error_logs[] = "Gagal memproses migrasi database: " . $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Migrasi Database - TaniMart</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Outfit', 'sans-serif'] },
                    colors: { brand: { 500: '#10b981', 600: '#059669', 700: '#047857' } }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex flex-col justify-between antialiased">
    
    <div class="max-w-4xl mx-auto px-6 py-12 w-full flex-grow">
        <!-- Logo & Header -->
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-3xl bg-gradient-to-tr from-brand-500 to-emerald-400 text-white shadow-xl shadow-brand-500/20 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 8H18.2" />
                </svg>
            </div>
            <h1 class="text-3xl font-extrabold tracking-tight text-white mb-2">Pembaruan & Seeding Database TaniMart</h1>
            <p class="text-slate-400">Migrasi otomatis menambahkan fitur transparansi & 20 data produk baru</p>
        </div>

        <!-- Logs Section -->
        <div class="bg-slate-800 rounded-3xl border border-slate-700 shadow-2xl p-8 mb-8">
            <h2 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                <span class="w-2.5 h-2.5 bg-brand-500 rounded-full animate-ping"></span> Status Pembaruan Skema
            </h2>
            
            <div class="space-y-4">
                <?php foreach ($success_logs as $log): ?>
                    <div class="flex items-start gap-3 bg-emerald-950/40 border border-emerald-500/30 text-emerald-400 p-4 rounded-2xl text-sm">
                        <svg class="w-5 h-5 mt-0.5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <div><?php echo $log; ?></div>
                    </div>
                <?php endforeach; ?>

                <?php foreach ($error_logs as $log): ?>
                    <div class="flex items-start gap-3 bg-red-950/40 border border-red-500/30 text-red-400 p-4 rounded-2xl text-sm">
                        <svg class="w-5 h-5 mt-0.5 text-red-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <div><?php echo $log; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Migration Success Banner -->
            <?php if (empty($error_logs)): ?>
                <div class="mt-8 pt-8 border-t border-slate-700 text-center">
                    <p class="text-brand-500 font-bold text-lg mb-2">🎉 Database Sukses Di-upgrade & Di-seed!</p>
                    <p class="text-slate-400 text-sm mb-6">Sebanyak 20 produk premium dengan rincian asal tani, panen, dan keadilan harga sudah terintegrasi.</p>
                    <a href="index.php" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white font-semibold px-6 py-3 rounded-xl transition shadow-lg shadow-brand-600/30 hover:shadow-brand-600/50">
                        Kembali Ke Halaman Utama <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="w-full text-center py-6 text-slate-500 text-xs border-t border-slate-800">
        &copy; <?php echo date('Y'); ?> TaniMart E-Commerce. All rights reserved.
    </footer>

</body>
</html>
