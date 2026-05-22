<?php
// profile.php
require_once 'config/database.php';
require_once 'components/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ensure uploads directory exists
if (!is_dir('uploads/profiles')) {
    @mkdir('uploads/profiles', 0777, true);
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $password = $_POST['password'];
    $profile_picture = $user['profile_picture'];

    // Handle Image Upload
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array(strtolower($ext), $allowed)) {
            $filename = 'uploads/profiles/' . time() . '_' . $user_id . '.' . $ext;
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $filename)) {
                $profile_picture = $filename;
            }
        }
    }

    try {
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET name = ?, address = ?, password = ?, profile_picture = ? WHERE id = ?");
            $update->execute([$name, $address, $hashed, $profile_picture, $user_id]);
        } else {
            $update = $conn->prepare("UPDATE users SET name = ?, address = ?, profile_picture = ? WHERE id = ?");
            $update->execute([$name, $address, $profile_picture, $user_id]);
        }
        
        $_SESSION['user_name'] = $name;
        $_SESSION['profile_picture'] = $profile_picture;
        $success = "Profil berhasil diperbarui!";
        
        // Refresh data
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
    } catch(Exception $e) {
        $error = "Gagal memperbarui profil.";
    }
}
?>

<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden fade-in-up">
            <!-- Header Background -->
            <div class="h-32 bg-gradient-to-r from-brand-500 to-emerald-400 relative"></div>
            
            <div class="px-8 pb-8 relative">
                <!-- Avatar -->
                <div class="absolute -top-16 left-8">
                    <?php 
                        $avatar = $user['profile_picture'] ?? 'default.png';
                        if ($avatar === 'default.png') {
                            $avatarUrl = "https://ui-avatars.com/api/?name=" . urlencode($user['name']) . "&size=128&background=random";
                        } else {
                            $avatarUrl = htmlspecialchars($avatar);
                        }
                    ?>
                    <div class="w-32 h-32 rounded-full border-4 border-white dark:border-gray-800 bg-gray-200 overflow-hidden shadow-lg">
                        <img src="<?php echo $avatarUrl; ?>" alt="Avatar" class="w-full h-full object-cover">
                    </div>
                </div>

                <div class="pt-20">
                    <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white"><?php echo htmlspecialchars($user['name']); ?></h1>
                    <p class="text-gray-500 dark:text-gray-400 mb-8"><i class="fa-regular fa-envelope mr-1"></i> <?php echo htmlspecialchars($user['email']); ?></p>

                    <?php if($success): ?>
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6 text-sm">
                            <p><?php echo htmlspecialchars($success); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if($error): ?>
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 text-sm">
                            <p><?php echo htmlspecialchars($error); ?></p>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Foto Profile</label>
                            <input type="file" name="profile_picture" accept="image/*" class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-brand-100 file:text-brand-700 hover:file:bg-brand-200 text-gray-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Lengkap</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-500 focus:outline-none transition-all">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email (Tidak bisa diubah)</label>
                            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-500 cursor-not-allowed">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Alamat Pengiriman</label>
                            <textarea name="address" rows="3" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-500 focus:outline-none transition-all"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>

                        <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Ubah Password</h3>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password Baru (Kosongkan jika tidak ingin mengubah)</label>
                                <input type="password" name="password" placeholder="Minimal 6 karakter" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-500 focus:outline-none transition-all">
                            </div>
                        </div>

                        <div class="pt-4 flex justify-end">
                            <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white font-bold py-3 px-8 rounded-xl transition-all shadow-lg shadow-brand-500/30 hover:shadow-brand-500/50 hover:-translate-y-0.5">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'components/footer.php'; ?>
