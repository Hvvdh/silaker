<?php
/**
 * SILAKER - User Profile Page
 */
$pageTitle = 'Profil Saya';
require_once __DIR__ . '/../config/auth.php';

requireLogin();
$currentUser = getCurrentUser();
$db = db();
$error = '';
$success = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token tidak valid';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'update_profile') {
            $nama_lengkap = sanitize($_POST['nama_lengkap'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $no_telepon = sanitize($_POST['no_telepon'] ?? '');

            if (empty($nama_lengkap) || empty($email)) {
                $error = 'Nama Lengkap dan Email wajib diisi';
            } else {
                // Check email uniqueness if changed
                if ($email !== $currentUser['email']) {
                    $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
                    $stmt->execute([$email, $currentUser['id']]);
                    if ($stmt->fetch()) {
                        $error = 'Email sudah digunakan oleh user lain';
                    }
                }

                // Handle Profile Photo Upload
                $foto_profil = $userData['foto_profil'];
                if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] === UPLOAD_ERR_OK) {
                    $fileTmpPath = $_FILES['foto_profil']['tmp_name'];
                    $fileName = $_FILES['foto_profil']['name'];
                    $fileSize = $_FILES['foto_profil']['size'];
                    $fileType = $_FILES['foto_profil']['type'];
                    $fileNameCmps = explode(".", $fileName);
                    $fileExtension = strtolower(end($fileNameCmps));

                    $allowedFileExtensions = ['jpg', 'jpeg', 'png'];
                    if (in_array($fileExtension, $allowedFileExtensions)) {
                        if ($fileSize <= 2 * 1024 * 1024) { // 2MB
                            $uploadFileDir = __DIR__ . '/../assets/uploads/profiles/';
                            if (!is_dir($uploadFileDir)) {
                                mkdir($uploadFileDir, 0755, true);
                            }

                            $newFileName = 'user_' . $currentUser['id'] . '_' . time() . '.' . $fileExtension;
                            $dest_path = $uploadFileDir . $newFileName;

                            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                                $foto_profil = $newFileName;
                                // Optional: Delete old photo if exists
                                if (!empty($userData['foto_profil']) && file_exists($uploadFileDir . $userData['foto_profil'])) {
                                    unlink($uploadFileDir . $userData['foto_profil']);
                                }
                            } else {
                                $error = 'Gagal mengupload foto profil';
                            }
                        } else {
                            $error = 'Ukuran file terlalu besar (Maks. 2MB)';
                        }
                    } else {
                        $error = 'Format file tidak didukung (Hanya JPG/PNG)';
                    }
                }

                if (empty($error)) {
                    try {
                        $stmt = $db->prepare("UPDATE users SET nama_lengkap = ?, email = ?, no_telepon = ?, foto_profil = ? WHERE id = ?");
                        $stmt->execute([$nama_lengkap, $email, $no_telepon, $foto_profil, $currentUser['id']]);

                        // Update Session
                        $_SESSION['user_name'] = $nama_lengkap;
                        $_SESSION['user_email'] = $email;
                        $_SESSION['user_foto'] = $foto_profil;
                        $currentUser = getCurrentUser(); // Refresh data

                        $success = 'Profil berhasil diperbarui';
                    } catch (PDOException $e) {
                        $error = 'Gagal memperbarui profil: ' . $e->getMessage();
                    }
                }
            }
        } elseif ($action === 'change_password') {
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                $error = 'Semua kolom password wajib diisi';
            } elseif ($new_password !== $confirm_password) {
                $error = 'Konfirmasi password baru tidak cocok';
            } else {
                // Verify current password
                $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
                $stmt->execute([$currentUser['id']]);
                $user = $stmt->fetch();

                if ($user && password_verify($current_password, $user['password'])) {
                    // Update password
                    $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$hashedPassword, $currentUser['id']]);

                    $success = 'Password berhasil diubah';
                } else {
                    $error = 'Password saat ini salah';
                }
            }
        }
    }
}

// Get fresh data from DB
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$currentUser['id']]);
$userData = $stmt->fetch();
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<main class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Profil Saya</h1>
        </div>

        <?php if (!empty($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">
                    <?= $error ?>
                </span>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">
                    <?= $success ?>
                </span>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Left Column: User Card -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="bg-primary-600 p-6 text-center">
                        <div class="inline-block relative mb-4">
                            <?php if (!empty($userData['foto_profil'])): ?>
                                <img src="<?= BASE_URL ?>/assets/uploads/profiles/<?= htmlspecialchars($userData['foto_profil']) ?>"
                                    alt="Profile Photo"
                                    class="w-32 h-32 rounded-full border-4 border-white shadow-lg object-cover">
                            <?php else: ?>
                                <div
                                    class="w-32 h-32 bg-white rounded-full flex items-center justify-center text-primary-700 text-5xl font-bold border-4 border-white shadow-lg">
                                    <?= strtoupper(substr($userData['nama_lengkap'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <label for="foto_profil"
                                class="absolute bottom-0 right-0 bg-white p-2 rounded-full shadow-md cursor-pointer hover:bg-gray-100 transition-colors text-primary-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </label>
                        </div>
                        <h2 class="text-xl font-bold text-white"><?= htmlspecialchars($userData['nama_lengkap']) ?></h2>
                        <p class="text-primary-200 text-sm"><?= htmlspecialchars($userData['email']) ?></p>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs font-semibold text-gray-500 uppercase">Role</label>
                                <p class="text-gray-800 font-medium capitalize">
                                    <?= $userData['role'] ?>
                                </p>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-gray-500 uppercase">Instansi</label>
                                <p class="text-gray-800 font-medium">
                                    <?= htmlspecialchars($userData['instansi'] ?? '-') ?>
                                </p>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-gray-500 uppercase">Status</label>
                                <span
                                    class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 capitalize">
                                    <?= $userData['status'] ?? 'Active' ?>
                                </span>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-gray-500 uppercase">Bergabung Sejak</label>
                                <p class="text-gray-800 font-medium">
                                    <?= date('d F Y', strtotime($userData['created_at'])) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Edit Forms -->
            <div class="md:col-span-2 space-y-8">
                <!-- Update Profile Form -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">Edit Profil</h3>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                        <input type="hidden" name="action" value="update_profile">
                        <input type="file" id="foto_profil" name="foto_profil" class="hidden"
                            accept="image/jpeg,image/png">

                        <div class="space-y-4">
                            <div>
                                <label for="nama_lengkap" class="block text-sm font-medium text-gray-700 mb-1">Nama
                                    Lengkap</label>
                                <input type="text" id="nama_lengkap" name="nama_lengkap"
                                    value="<?= htmlspecialchars($userData['nama_lengkap']) ?>" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" id="email" name="email"
                                    value="<?= htmlspecialchars($userData['email']) ?>" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                            </div>

                            <div>
                                <label for="no_telepon" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon
                                    / WhatsApp</label>
                                <input type="text" id="no_telepon" name="no_telepon"
                                    value="<?= htmlspecialchars($userData['no_telepon'] ?? '') ?>"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                            </div>

                            <div class="flex justify-end pt-2">
                                <button type="submit"
                                    class="bg-primary-600 hover:bg-primary-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Change Password Form -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">Ganti Password</h3>
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                        <input type="hidden" name="action" value="change_password">

                        <div class="space-y-4">
                            <div>
                                <label for="current_password"
                                    class="block text-sm font-medium text-gray-700 mb-1">Password Saat Ini</label>
                                <input type="password" id="current_password" name="current_password" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="new_password"
                                        class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                                    <input type="password" id="new_password" name="new_password" required minlength="6"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                                </div>

                                <div>
                                    <label for="confirm_password"
                                        class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password
                                        Baru</label>
                                    <input type="password" id="confirm_password" name="confirm_password" required
                                        minlength="6"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                                </div>
                            </div>

                            <div class="flex justify-end pt-2">
                                <button type="submit"
                                    class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                                    Ganti Password
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>