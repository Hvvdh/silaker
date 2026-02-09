<?php
/**
 * SILAKER - Tambah Data SLO
 */
$pageTitle = 'Tambah Data SLO';
require_once __DIR__ . '/../../config/auth.php';

requireLogin();
$currentUser = getCurrentUser();
$db = db();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token tidak valid';
    } else {
        $no_slo = sanitize($_POST['no_slo'] ?? '');
        $penerbit_slo = sanitize($_POST['penerbit_slo'] ?? '');
        $tgl_sertifikat = sanitize($_POST['tgl_sertifikat'] ?? '');
        $berlaku_sampai = sanitize($_POST['berlaku_sampai'] ?? '');
        $kapasitas = sanitize($_POST['kapasitas'] ?? '');
        $tegangan = sanitize($_POST['tegangan'] ?? '');

        if (empty($no_slo)) {
            $error = 'Nomor SLO wajib diisi';
        } else {
            try {
                $stmt = $db->prepare("INSERT INTO data_slo (user_id, no_slo, penerbit_slo, tgl_sertifikat, berlaku_sampai, kapasitas, tegangan) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$currentUser['id'], $no_slo, $penerbit_slo, $tgl_sertifikat, $berlaku_sampai, $kapasitas, $tegangan]);

                header("Location: list.php?success=" . urlencode("Data SLO berhasil ditambahkan"));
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
        <h1 class="text-2xl font-bold text-gray-800">Tambah Data SLO</h1>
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
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Informasi SLO</h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nomor SLO <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="no_slo" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Lembaga Inspeksi Teknik
                        (Penerbit)</label>
                    <input type="text" name="penerbit_slo" placeholder="Contoh: PT. Jasa Inspeksi"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Sertifikat</label>
                    <input type="date" name="tgl_sertifikat"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Berlaku Sampai</label>
                    <input type="date" name="berlaku_sampai"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>

                <div class="md:col-span-2 mt-2">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Spesifikasi Instalasi</h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kapasitas</label>
                    <input type="text" name="kapasitas" placeholder="Contoh: 150 kVA"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tegangan</label>
                    <input type="text" name="tegangan" placeholder="Contoh: 20 kV / 380 V"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit"
                    class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-6 rounded-lg transition-colors shadow-md">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>