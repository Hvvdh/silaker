<?php
/**
 * SILAKER - IUPTLS Create Page with File Upload
 */
require_once __DIR__ . '/../../config/auth.php';

$type = sanitize($_GET['type'] ?? 'iuptls');
if (!in_array($type, ['iuptls', 'stl'])) {
    $type = 'iuptls';
}
$reportLabel = strtoupper($type);
$pageTitle = "Tambah Laporan $reportLabel";

$db = db();
$error = '';
$success = '';

// Process form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token tidak valid, silakan coba lagi';
    } else {
        $data = [
            'user_id' => $_SESSION['user_id'],
            'jenis_laporan' => $reportLabel,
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
            'catatan' => sanitize($_POST['catatan'] ?? ''),
            'file_laporan' => null,
            'file_original_name' => null
        ];

        // Handle file upload
        if (isset($_FILES['file_laporan']) && $_FILES['file_laporan']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['file_laporan'];
            $allowedTypes = ['application/pdf'];
            $maxSize = 10 * 1024 * 1024; // 10MB

            if (!in_array($file['type'], $allowedTypes)) {
                $error = 'Hanya file PDF yang diperbolehkan';
            } elseif ($file['size'] > $maxSize) {
                $error = 'Ukuran file maksimal 10MB';
            } else {
                $uploadDir = __DIR__ . '/../../uploads/iuptls/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $newFileName = 'iuptls_' . time() . '_' . uniqid() . '.' . $ext;
                $uploadPath = $uploadDir . $newFileName;

                if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    $data['file_laporan'] = 'uploads/iuptls/' . $newFileName;
                    $data['file_original_name'] = $file['name'];
                } else {
                    $error = 'Gagal mengupload file';
                }
            }
        }

        // Validation
        if (!$error && (empty($data['nama_perusahaan']) || empty($data['nomor_iuptls']) || empty($data['nib']))) {
            $error = 'Nama perusahaan, nomor IUPTLS, dan NIB wajib diisi';
        }

        if (!$error) {
            try {
                $stmt = $db->prepare("
                    INSERT INTO laporan_iuptls 
                    (user_id, jenis_laporan, nama_perusahaan, alamat_perusahaan, nomor_iuptls, nib, 
                     kapasitas_terpasang, jumlah_pembangkit, jenis_bahan_bakar, sifat_pembangkit, 
                     merk_genset, lokasi_genset, kabupaten_kota, 
                     tahun_pelaporan, semester, status_laporan, catatan, file_laporan, file_original_name)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $data['user_id'],
                    $data['jenis_laporan'],
                    $data['nama_perusahaan'],
                    $data['alamat_perusahaan'],
                    $data['nomor_iuptls'],
                    $data['nib'],
                    $data['kapasitas_terpasang'],
                    $data['jumlah_pembangkit'],
                    $data['jenis_bahan_bakar'],
                    $data['sifat_pembangkit'],
                    $data['merk_genset'],
                    $data['lokasi_genset'],
                    $data['kabupaten_kota'],
                    $data['tahun_pelaporan'],
                    $data['semester'],
                    $data['status_laporan'],
                    $data['catatan'],
                    $data['file_laporan'],
                    $data['file_original_name']
                ]);

                header('Location: ' . BASE_URL . '/pages/iuptls/list.php?type=' . $type . '&success=Data berhasil ditambahkan');
                exit();
            } catch (PDOException $e) {
                $error = 'Gagal menyimpan data: ' . $e->getMessage();
            }
        }
    }
}

$kabupatenList = getKabupatenKota();

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="fade-in">
    <div class="flex items-center mb-6">
        <a href="<?= BASE_URL ?>/pages/iuptls/list.php?type=<?= $type ?>"
            class="mr-4 p-2 hover:bg-gray-100 rounded-lg transition-colors">
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Laporan <?= $reportLabel ?></h1>
            <p class="text-gray-600">Buat laporan <?= $type === 'stl' ? 'STL' : 'IUPTLS' ?> baru</p>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error mb-6"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data"
        class="bg-white rounded-xl shadow-sm border border-gray-100">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
        <input type="hidden" name="jenis_laporan" value="<?= $reportLabel ?>">

        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800">Data Perusahaan</h3>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Perusahaan *</label>
                <input type="text" name="nama_perusahaan" required
                    value="<?= htmlspecialchars($_POST['nama_perusahaan'] ?? '') ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                    placeholder="PT. Nama Perusahaan">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Perusahaan *</label>
                <textarea name="alamat_perusahaan" required rows="2"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                    placeholder="Alamat lengkap perusahaan"><?= htmlspecialchars($_POST['alamat_perusahaan'] ?? '') ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor IUPTLS/STL *</label>
                <input type="text" name="nomor_iuptls" required
                    value="<?= htmlspecialchars($_POST['nomor_iuptls'] ?? '') ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                    placeholder="IUPTLS/001/2024">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">NIB *</label>
                <input type="text" name="nib" required value="<?= htmlspecialchars($_POST['nib'] ?? '') ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                    placeholder="Nomor Induk Berusaha">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Kabupaten/Kota *</label>
                <select name="kabupaten_kota" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                    <option value="">Pilih Kabupaten/Kota</option>
                    <?php foreach ($kabupatenList as $kab): ?>
                        <option value="<?= $kab ?>" <?= ($_POST['kabupaten_kota'] ?? '') == $kab ? 'selected' : '' ?>>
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
                        value="<?= htmlspecialchars($_POST['kapasitas_terpasang'] ?? '') ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                        placeholder="500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Pembangkit *</label>
                    <select name="jumlah_pembangkit" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        <?php for ($i = 1; $i <= 10; $i++): ?>
                            <option value="<?= $i ?>" <?= ($_POST['jumlah_pembangkit'] ?? '') == $i ? 'selected' : '' ?>>
                                <?= $i ?> Unit
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Bahan Bakar</label>
                    <select name="jenis_bahan_bakar"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        <option value="">Pilih Bahan Bakar</option>
                        <option value="HSD" <?= ($_POST['jenis_bahan_bakar'] ?? '') == 'HSD' ? 'selected' : '' ?>>HSD (High
                            Speed Diesel)</option>
                        <option value="B35" <?= ($_POST['jenis_bahan_bakar'] ?? '') == 'B35' ? 'selected' : '' ?>>B35
                        </option>
                        <option value="Gas" <?= ($_POST['jenis_bahan_bakar'] ?? '') == 'Gas' ? 'selected' : '' ?>>Gas
                        </option>
                        <option value="Solar" <?= ($_POST['jenis_bahan_bakar'] ?? '') == 'Solar' ? 'selected' : '' ?>>Solar
                            / Photovoltaic</option>
                        <option value="Lainnya" <?= ($_POST['jenis_bahan_bakar'] ?? '') == 'Lainnya' ? 'selected' : '' ?>>
                            Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sifat Pembangkit</label>
                    <select name="sifat_pembangkit"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        <option value="">Pilih Sifat</option>
                        <option value="Utama" <?= ($_POST['sifat_pembangkit'] ?? '') == 'Utama' ? 'selected' : '' ?>>Utama
                        </option>
                        <option value="Cadangan" <?= ($_POST['sifat_pembangkit'] ?? '') == 'Cadangan' ? 'selected' : '' ?>>
                            Cadangan</option>
                        <option value="Darurat" <?= ($_POST['sifat_pembangkit'] ?? '') == 'Darurat' ? 'selected' : '' ?>>
                            Darurat</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Merk Genset</label>
                    <input type="text" name="merk_genset" value="<?= htmlspecialchars($_POST['merk_genset'] ?? '') ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                        placeholder="Caterpillar, Cummins, dll">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi Genset</label>
                    <input type="text" name="lokasi_genset"
                        value="<?= htmlspecialchars($_POST['lokasi_genset'] ?? '') ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                        placeholder="Kawasan Industri, dll">
                </div>
            </div>
        </div>

        <div class="p-6 border-t border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Periode Pelaporan</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Pelaporan *</label>
                    <select name="tahun_pelaporan" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                            <option value="<?= $y ?>" <?= ($_POST['tahun_pelaporan'] ?? date('Y')) == $y ? 'selected' : '' ?>>
                                <?= $y ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Semester *</label>
                    <select name="semester" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        <option value="1" <?= ($_POST['semester'] ?? getCurrentSemester()) == '1' ? 'selected' : '' ?>>
                            Semester 1 (Jan - Jun)</option>
                        <option value="2" <?= ($_POST['semester'] ?? getCurrentSemester()) == '2' ? 'selected' : '' ?>>
                            Semester 2 (Jul - Des)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status_laporan"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        <option value="draft">Draft</option>
                        <option value="submitted">Ajukan</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- File Upload Section -->
        <div class="p-6 border-t border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Upload Dokumen</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">File Laporan (PDF)</label>
                <div
                    class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-primary-400 transition-colors">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
                            viewBox="0 0 48 48">
                            <path
                                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-gray-600">
                            <label for="file_laporan"
                                class="relative cursor-pointer bg-white rounded-md font-medium text-primary-600 hover:text-primary-500 focus-within:outline-none">
                                <span>Upload file PDF</span>
                                <input id="file_laporan" name="file_laporan" type="file" class="sr-only"
                                    accept=".pdf,application/pdf">
                            </label>
                            <p class="pl-1">atau drag and drop</p>
                        </div>
                        <p class="text-xs text-gray-500">PDF maksimal 10MB</p>
                    </div>
                </div>
                <div id="file-name" class="mt-2 text-sm text-gray-600"></div>
            </div>
        </div>

        <div class="p-6 border-t border-gray-100">
            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
            <textarea name="catatan" rows="3"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"
                placeholder="Catatan tambahan (opsional)"><?= htmlspecialchars($_POST['catatan'] ?? '') ?></textarea>
        </div>

        <div class="p-6 border-t border-gray-100 bg-gray-50 rounded-b-xl flex justify-end space-x-4">
            <a href="<?= BASE_URL ?>/pages/iuptls/list.php"
                class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Batal</a>
            <button type="submit" class="px-6 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 shadow-md">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Simpan Data
            </button>
        </div>
    </form>
</div>

<script>
    document.getElementById('file_laporan').addEventListener('change', function (e) {
        const fileName = e.target.files[0]?.name;
        document.getElementById('file-name').textContent = fileName ? 'File dipilih: ' + fileName : '';
    });
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>