<?php
/**
 * SILAKER - IUPTLS Edit Page
 */
$pageTitle = 'Edit Laporan IUPTLS/STL';
require_once __DIR__ . '/../../config/auth.php';

$db = db();
$error = '';

// Get ID
$id = (int) ($_GET['id'] ?? 0);
if (!$id) {
    header('Location: ' . BASE_URL . '/pages/iuptls/list.php?error=ID tidak valid');
    exit();
}

// Get existing data
$stmt = $db->prepare("SELECT * FROM laporan_iuptls WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    header('Location: ' . BASE_URL . '/pages/iuptls/list.php?error=Data tidak ditemukan');
    exit();
}

// Get Report Type
$reportLabel = $data['jenis_laporan'] ?? 'IUPTLS';
$type = strtolower($reportLabel);
$pageTitle = "Edit Laporan $reportLabel";

// Process form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token tidak valid, silakan coba lagi';
    } else {
        $updateData = [
            'nama_perusahaan' => sanitize($_POST['nama_perusahaan'] ?? ''),
            'alamat_perusahaan' => sanitize($_POST['alamat_perusahaan'] ?? ''),
            'nomor_iuptls' => sanitize($_POST['nomor_iuptls'] ?? ''),
            'nib' => sanitize($_POST['nib'] ?? ''),
            'kapasitas_terpasang' => (float) ($_POST['kapasitas_terpasang'] ?? 0),
            'jumlah_pembangkit' => (int) ($_POST['jumlah_pembangkit'] ?? 1),
            'jenis_bahan_bakar' => sanitize($_POST['jenis_bahan_bakar'] ?? ''),
            'sifat_pembangkit' => sanitize($_POST['sifat_pembangkit'] ?? ''),
            'merk_genset' => sanitize($_POST['merk_genset'] ?? ''),
            'lokasi_genset' => sanitize($_POST['lokasi_genset'] ?? ''),
            'kabupaten_kota' => sanitize($_POST['kabupaten_kota'] ?? ''),
            'tahun_pelaporan' => (int) ($_POST['tahun_pelaporan'] ?? date('Y')),
            'semester' => sanitize($_POST['semester'] ?? ''),
            'status_laporan' => sanitize($_POST['status_laporan'] ?? 'draft'),
            'catatan' => sanitize($_POST['catatan'] ?? '')
        ];

        if (empty($updateData['nama_perusahaan']) || empty($updateData['nomor_iuptls']) || empty($updateData['nib'])) {
            $error = 'Nama perusahaan, nomor IUPTLS, dan NIB wajib diisi';
        } else {
            try {
                $stmt = $db->prepare("
                    UPDATE laporan_iuptls SET 
                    nama_perusahaan = ?, alamat_perusahaan = ?, nomor_iuptls = ?, nib = ?, 
                    kapasitas_terpasang = ?, jumlah_pembangkit = ?, jenis_bahan_bakar = ?, 
                    sifat_pembangkit = ?, merk_genset = ?, lokasi_genset = ?, kabupaten_kota = ?,
                    tahun_pelaporan = ?, semester = ?, status_laporan = ?, catatan = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $updateData['nama_perusahaan'],
                    $updateData['alamat_perusahaan'],
                    $updateData['nomor_iuptls'],
                    $updateData['nib'],
                    $updateData['kapasitas_terpasang'],
                    $updateData['jumlah_pembangkit'],
                    $updateData['jenis_bahan_bakar'],
                    $updateData['sifat_pembangkit'],
                    $updateData['merk_genset'],
                    $updateData['lokasi_genset'],
                    $updateData['kabupaten_kota'],
                    $updateData['tahun_pelaporan'],
                    $updateData['semester'],
                    $updateData['status_laporan'],
                    $updateData['catatan'],
                    $id
                ]);

                header('Location: ' . BASE_URL . '/pages/iuptls/list.php?success=Data berhasil diupdate');
                exit();
            } catch (PDOException $e) {
                $error = 'Gagal mengupdate data: ' . $e->getMessage();
            }
        }

        $data = array_merge($data, $updateData);
    }
}

$kabupatenList = getKabupatenKota();

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="fade-in">
    <!-- Page Header -->
    <div class="flex items-center mb-6">
        <a href="<?= BASE_URL ?>/pages/iuptls/list.php" class="mr-4 p-2 hover:bg-gray-100 rounded-lg transition-colors">
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Laporan IUPTLS/STL</h1>
            <p class="text-gray-600">
                <?= htmlspecialchars($data['nama_perusahaan']) ?>
            </p>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error mb-6">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                    clip-rule="evenodd" />
            </svg>
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" class="bg-white rounded-xl shadow-sm border border-gray-100" data-validate>
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800">Data Perusahaan</h3>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Perusahaan *</label>
                <input type="text" name="nama_perusahaan" required
                    value="<?= htmlspecialchars($data['nama_perusahaan']) ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Perusahaan *</label>
                <textarea name="alamat_perusahaan" required rows="2"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"><?= htmlspecialchars($data['alamat_perusahaan']) ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor IUPTLS/STL *</label>
                <input type="text" name="nomor_iuptls" required value="<?= htmlspecialchars($data['nomor_iuptls']) ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">NIB *</label>
                <input type="text" name="nib" required value="<?= htmlspecialchars($data['nib']) ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Kabupaten/Kota *</label>
                <select name="kabupaten_kota" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <option value="">Pilih Kabupaten/Kota</option>
                    <?php foreach ($kabupatenList as $kab): ?>
                        <option value="<?= $kab ?>" <?= $data['kabupaten_kota'] == $kab ? 'selected' : '' ?>>
                            <?= $kab ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="p-6 border-t border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Data Genset</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kapasitas Terpasang (kVA) *</label>
                    <input type="number" name="kapasitas_terpasang" required step="0.01" min="0"
                        value="<?= htmlspecialchars($data['kapasitas_terpasang']) ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Pembangkit *</label>
                    <select name="jumlah_pembangkit" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <?php for ($i = 1; $i <= 10; $i++): ?>
                            <option value="<?= $i ?>" <?= $data['jumlah_pembangkit'] == $i ? 'selected' : '' ?>>
                                <?= $i ?> Unit
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Bahan Bakar</label>
                    <select name="jenis_bahan_bakar"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Pilih Bahan Bakar</option>
                        <option value="HSD" <?= $data['jenis_bahan_bakar'] == 'HSD' ? 'selected' : '' ?>>HSD (High Speed
                            Diesel)</option>
                        <option value="B35" <?= $data['jenis_bahan_bakar'] == 'B35' ? 'selected' : '' ?>>B35</option>
                        <option value="Gas" <?= $data['jenis_bahan_bakar'] == 'Gas' ? 'selected' : '' ?>>Gas</option>
                        <option value="Solar" <?= $data['jenis_bahan_bakar'] == 'Solar' ? 'selected' : '' ?>>Solar /
                            Photovoltaic</option>
                        <option value="Lainnya" <?= $data['jenis_bahan_bakar'] == 'Lainnya' ? 'selected' : '' ?>>Lainnya
                        </option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sifat Pembangkit</label>
                    <select name="sifat_pembangkit"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Pilih Sifat</option>
                        <option value="Utama" <?= $data['sifat_pembangkit'] == 'Utama' ? 'selected' : '' ?>>Utama</option>
                        <option value="Cadangan" <?= $data['sifat_pembangkit'] == 'Cadangan' ? 'selected' : '' ?>>Cadangan
                        </option>
                        <option value="Darurat" <?= $data['sifat_pembangkit'] == 'Darurat' ? 'selected' : '' ?>>Darurat
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Merk Genset</label>
                    <input type="text" name="merk_genset" value="<?= htmlspecialchars($data['merk_genset']) ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi Genset</label>
                    <input type="text" name="lokasi_genset" value="<?= htmlspecialchars($data['lokasi_genset']) ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>
        </div>

        <div class="p-6 border-t border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Periode Pelaporan</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Pelaporan *</label>
                    <select name="tahun_pelaporan" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                            <option value="<?= $y ?>" <?= $data['tahun_pelaporan'] == $y ? 'selected' : '' ?>>
                                <?= $y ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Semester *</label>
                    <select name="semester" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="1" <?= $data['semester'] == '1' ? 'selected' : '' ?>>Semester 1 (Jan - Jun)</option>
                        <option value="2" <?= $data['semester'] == '2' ? 'selected' : '' ?>>Semester 2 (Jul - Des)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status_laporan"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="draft" <?= $data['status_laporan'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="submitted" <?= $data['status_laporan'] == 'submitted' ? 'selected' : '' ?>>Diajukan
                        </option>
                        <?php if (isAdmin()): ?>
                            <option value="verified" <?= $data['status_laporan'] == 'verified' ? 'selected' : '' ?>>
                                Terverifikasi</option>
                            <option value="rejected" <?= $data['status_laporan'] == 'rejected' ? 'selected' : '' ?>>Ditolak
                            </option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="p-6 border-t border-gray-100">
            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
            <textarea name="catatan" rows="3"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"><?= htmlspecialchars($data['catatan']) ?></textarea>
        </div>

        <div class="p-6 border-t border-gray-100 bg-gray-50 rounded-b-xl flex justify-end space-x-4">
            <a href="<?= BASE_URL ?>/pages/iuptls/list.php?type=<?= $type ?>"
                class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                Batal
            </a>
            <button type="submit"
                class="px-6 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors shadow-md">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Update Data
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>