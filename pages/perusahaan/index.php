<?php
/**
 * SILAKER - Data Perusahaan
 */
$pageTitle = 'Data Perusahaan';
require_once __DIR__ . '/../../config/auth.php';

requireLogin();
$currentUser = getCurrentUser();
$db = db();
$error = '';
$success = '';

// Check if data exists
$stmt = $db->prepare("SELECT * FROM data_perusahaan WHERE user_id = ?");
$stmt->execute([$currentUser['id']]);
$company = $stmt->fetch();
$isUpdate = !empty($company);

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token tidak valid';
    } else {
        $nama_perusahaan = sanitize($_POST['nama_perusahaan'] ?? '');
        $alamat = sanitize($_POST['alamat'] ?? '');
        $nib = sanitize($_POST['nib'] ?? '');
        $npwp = sanitize($_POST['npwp'] ?? '');
        $email_perusahaan = sanitize($_POST['email_perusahaan'] ?? '');
        $no_telepon_perusahaan = sanitize($_POST['no_telepon_perusahaan'] ?? '');
        $penanggung_jawab = sanitize($_POST['penanggung_jawab'] ?? '');
        $jabatan_penanggung_jawab = sanitize($_POST['jabatan_penanggung_jawab'] ?? '');

        if (empty($nama_perusahaan)) {
            $error = 'Nama Perusahaan wajib diisi';
        } else {
            try {
                if ($isUpdate) {
                    $stmt = $db->prepare("UPDATE data_perusahaan SET nama_perusahaan = ?, alamat = ?, nib = ?, npwp = ?, email_perusahaan = ?, no_telepon_perusahaan = ?, penanggung_jawab = ?, jabatan_penanggung_jawab = ? WHERE user_id = ?");
                    $stmt->execute([$nama_perusahaan, $alamat, $nib, $npwp, $email_perusahaan, $no_telepon_perusahaan, $penanggung_jawab, $jabatan_penanggung_jawab, $currentUser['id']]);
                    $success = 'Data Perusahaan berhasil diperbarui';
                } else {
                    $stmt = $db->prepare("INSERT INTO data_perusahaan (user_id, nama_perusahaan, alamat, nib, npwp, email_perusahaan, no_telepon_perusahaan, penanggung_jawab, jabatan_penanggung_jawab) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$currentUser['id'], $nama_perusahaan, $alamat, $nib, $npwp, $email_perusahaan, $no_telepon_perusahaan, $penanggung_jawab, $jabatan_penanggung_jawab]);
                    $success = 'Data Perusahaan berhasil disimpan';
                    $isUpdate = true;
                }

                // Refresh data
                $stmt = $db->prepare("SELECT * FROM data_perusahaan WHERE user_id = ?");
                $stmt->execute([$currentUser['id']]);
                $company = $stmt->fetch();

            } catch (PDOException $e) {
                $error = 'Gagal menyimpan data: ' . $e->getMessage();
            }
        }
    }
}
?>
<?php require_once __DIR__ . '/../../includes/header.php'; ?>
<?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>

<div class="fade-in">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Data Perusahaan</h1>
        <p class="text-gray-600">Kelola profil lengkap perusahaan Anda</p>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible mb-4">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                    clip-rule="evenodd" />
            </svg>
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error alert-dismissible mb-4">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Group 1: Identitas Perusahaan -->
                <div class="md:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Identitas Perusahaan</h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Perusahaan <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama_perusahaan"
                        value="<?= htmlspecialchars($company['nama_perusahaan'] ?? '') ?>" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap</label>
                    <textarea name="alamat" rows="1"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"><?= htmlspecialchars($company['alamat'] ?? '') ?></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">NIB (Nomor Induk Berusaha)</label>
                    <input type="text" name="nib" value="<?= htmlspecialchars($company['nib'] ?? '') ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">NPWP</label>
                    <input type="text" name="npwp" value="<?= htmlspecialchars($company['npwp'] ?? '') ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                </div>

                <!-- Group 2: Kontak -->
                <div class="md:col-span-2 mt-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Kontak Perusahaan</h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Perusahaan</label>
                    <input type="email" name="email_perusahaan"
                        value="<?= htmlspecialchars($company['email_perusahaan'] ?? '') ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon/Fax</label>
                    <input type="text" name="no_telepon_perusahaan"
                        value="<?= htmlspecialchars($company['no_telepon_perusahaan'] ?? '') ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                </div>

                <!-- Group 3: Penanggung Jawab -->
                <div class="md:col-span-2 mt-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Penanggung Jawab Teknik</h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Penanggung Jawab</label>
                    <input type="text" name="penanggung_jawab"
                        value="<?= htmlspecialchars($company['penanggung_jawab'] ?? '') ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jabatan</label>
                    <input type="text" name="jabatan_penanggung_jawab"
                        value="<?= htmlspecialchars($company['jabatan_penanggung_jawab'] ?? '') ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit"
                    class="bg-primary-600 hover:bg-primary-700 text-white font-bold py-2 px-6 rounded-lg transition-colors shadow-md">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    Simpan Data Perusahaan
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>