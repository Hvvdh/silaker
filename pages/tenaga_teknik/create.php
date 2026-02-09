<?php
/**
 * SILAKER - Tambah Tenaga Teknik
 */
$pageTitle = 'Tambah Tenaga Teknik';
require_once __DIR__ . '/../../config/auth.php';

requireLogin();
$currentUser = getCurrentUser();
$db = db();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token tidak valid';
    } else {
        $nama = sanitize($_POST['nama'] ?? '');
        $jabatan = sanitize($_POST['jabatan'] ?? '');
        $no_sertifikat = sanitize($_POST['no_sertifikat'] ?? '');
        $bidang_kompetensi = sanitize($_POST['bidang_kompetensi'] ?? '');
        $level_kualifikasi = sanitize($_POST['level_kualifikasi'] ?? '');
        $tgl_berlaku_sertifikat = sanitize($_POST['tgl_berlaku_sertifikat'] ?? '');

        if (empty($nama) || empty($no_sertifikat)) {
            $error = 'Nama dan Nomor Sertifikat wajib diisi';
        } else {
            try {
                $stmt = $db->prepare("INSERT INTO tenaga_teknik (user_id, nama, jabatan, no_sertifikat, bidang_kompetensi, level_kualifikasi, tgl_berlaku_sertifikat) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$currentUser['id'], $nama, $jabatan, $no_sertifikat, $bidang_kompetensi, $level_kualifikasi, $tgl_berlaku_sertifikat]);

                header("Location: list.php?success=" . urlencode("Data Tenaga Teknik berhasil ditambahkan"));
                exit;
            } catch (PDOException $e) {
                $error = 'Gagal menyimpan data: ' . $e->getMessage();
            }
        }
    }
}
?>
<?php require_once __DIR__ . '/../../includes/header.php'; ?>
<?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>

<div class="fade-in max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Tambah Tenaga Teknik</h1>
        <a href="list.php" class="text-gray-600 hover:text-gray-900">
            &larr; Kembali
        </a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error alert-dismissible mb-4">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Identitas Personil</h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jabatan</label>
                    <input type="text" name="jabatan"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="md:col-span-2 mt-2">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Sertifikasi Kompetensi</h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">No. Sertifikat Kompetensi <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="no_sertifikat" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Berlaku Sampai</label>
                    <input type="date" name="tgl_berlaku_sertifikat" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bidang Kompetensi</label>
                    <input type="text" name="bidang_kompetensi" placeholder="Contoh: Pembangkit Tenaga Listrik"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Level Kualifikasi</label>
                    <select name="level_kualifikasi"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Level</option>
                        <option value="Level 1">Level 1</option>
                        <option value="Level 2">Level 2</option>
                        <option value="Level 3">Level 3</option>
                        <option value="Level 4">Level 4</option>
                        <option value="Level 5">Level 5</option>
                        <option value="Level 6">Level 6</option>
                    </select>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition-colors shadow-md">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>