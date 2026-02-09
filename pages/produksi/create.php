<?php
/**
 * SILAKER - Produksi Create Page with File Upload
 */
$pageTitle = 'Tambah Laporan Produksi';
require_once __DIR__ . '/../../config/auth.php';

$db = db();
$error = '';

$stmtIuptls = $db->query("SELECT id, nama_perusahaan, nomor_iuptls FROM laporan_iuptls ORDER BY nama_perusahaan");
$iuptlsList = $stmtIuptls->fetchAll();

$namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token tidak valid';
    } else {
        $data = [
            'user_id' => $_SESSION['user_id'],
            'iuptls_id' => $_POST['iuptls_id'] ?: null,
            'nama_perusahaan' => sanitize($_POST['nama_perusahaan'] ?? ''),
            'bulan' => (int) ($_POST['bulan'] ?? date('n')),
            'tahun' => (int) ($_POST['tahun'] ?? date('Y')),
            'semester' => ($_POST['bulan'] <= 6) ? '1' : '2',
            'produksi_kwh' => (float) ($_POST['produksi_kwh'] ?? 0),
            'pemakaian_sendiri_kwh' => (float) ($_POST['pemakaian_sendiri_kwh'] ?? 0),
            'penjualan_kwh' => (float) ($_POST['penjualan_kwh'] ?? 0),
            'jam_operasi' => (float) ($_POST['jam_operasi'] ?? 0),
            'konsumsi_bbm' => (float) ($_POST['konsumsi_bbm'] ?? 0),
            'jenis_bbm' => sanitize($_POST['jenis_bbm'] ?? ''),
            'faktor_kapasitas' => (float) ($_POST['faktor_kapasitas'] ?? 0),
            'jumlah_pelanggan' => (int) ($_POST['jumlah_pelanggan'] ?? 0),
            'status_laporan' => sanitize($_POST['status_laporan'] ?? 'draft'),
            'catatan' => sanitize($_POST['catatan'] ?? ''),
            'file_laporan' => null,
            'file_original_name' => null
        ];

        // Handle file upload
        if (isset($_FILES['file_laporan']) && $_FILES['file_laporan']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['file_laporan'];
            $allowedTypes = ['application/pdf'];
            $maxSize = 10 * 1024 * 1024;

            if (!in_array($file['type'], $allowedTypes)) {
                $error = 'Hanya file PDF yang diperbolehkan';
            } elseif ($file['size'] > $maxSize) {
                $error = 'Ukuran file maksimal 10MB';
            } else {
                $uploadDir = __DIR__ . '/../../uploads/produksi/';
                if (!is_dir($uploadDir))
                    mkdir($uploadDir, 0755, true);

                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $newFileName = 'produksi_' . time() . '_' . uniqid() . '.' . $ext;

                if (move_uploaded_file($file['tmp_name'], $uploadDir . $newFileName)) {
                    $data['file_laporan'] = 'uploads/produksi/' . $newFileName;
                    $data['file_original_name'] = $file['name'];
                } else {
                    $error = 'Gagal mengupload file';
                }
            }
        }

        if (!$error && (empty($data['nama_perusahaan']) || $data['produksi_kwh'] <= 0)) {
            $error = 'Nama perusahaan dan produksi kWh wajib diisi';
        }

        if (!$error) {
            try {
                $stmt = $db->prepare("
                    INSERT INTO laporan_produksi 
                    (user_id, iuptls_id, nama_perusahaan, bulan, tahun, semester, produksi_kwh, 
                     pemakaian_sendiri_kwh, penjualan_kwh, jam_operasi, konsumsi_bbm, jenis_bbm,
                     faktor_kapasitas, jumlah_pelanggan, status_laporan, catatan, file_laporan, file_original_name)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $data['user_id'],
                    $data['iuptls_id'],
                    $data['nama_perusahaan'],
                    $data['bulan'],
                    $data['tahun'],
                    $data['semester'],
                    $data['produksi_kwh'],
                    $data['pemakaian_sendiri_kwh'],
                    $data['penjualan_kwh'],
                    $data['jam_operasi'],
                    $data['konsumsi_bbm'],
                    $data['jenis_bbm'],
                    $data['faktor_kapasitas'],
                    $data['jumlah_pelanggan'],
                    $data['status_laporan'],
                    $data['catatan'],
                    $data['file_laporan'],
                    $data['file_original_name']
                ]);

                header('Location: ' . BASE_URL . '/pages/produksi/list.php?success=Data berhasil ditambahkan');
                exit();
            } catch (PDOException $e) {
                $error = 'Gagal menyimpan: ' . $e->getMessage();
            }
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="fade-in">
    <div class="flex items-center mb-6">
        <a href="<?= BASE_URL ?>/pages/produksi/list.php" class="mr-4 p-2 hover:bg-gray-100 rounded-lg">
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Laporan Produksi</h1>
            <p class="text-gray-600">Data produksi listrik genset bulanan</p>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error mb-6"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data"
        class="bg-white rounded-xl shadow-sm border border-gray-100">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800">Identitas Perusahaan</h3>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih dari IUPTLS</label>
                <select name="iuptls_id" id="iuptlsSelect"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    <option value="">-- Manual Input --</option>
                    <?php foreach ($iuptlsList as $iuptls): ?>
                        <option value="<?= $iuptls['id'] ?>"
                            data-nama="<?= htmlspecialchars($iuptls['nama_perusahaan']) ?>">
                            <?= htmlspecialchars($iuptls['nama_perusahaan']) ?> (<?= $iuptls['nomor_iuptls'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Perusahaan *</label>
                <input type="text" name="nama_perusahaan" id="namaPerusahaan" required
                    value="<?= htmlspecialchars($_POST['nama_perusahaan'] ?? '') ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
            </div>
        </div>

        <div class="p-6 border-t border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Periode Pelaporan</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bulan *</label>
                    <select name="bulan" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <?php for ($b = 1; $b <= 12; $b++): ?>
                            <option value="<?= $b ?>" <?= ($_POST['bulan'] ?? date('n')) == $b ? 'selected' : '' ?>>
                                <?= $namaBulan[$b] ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun *</label>
                    <select name="tahun" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                            <option value="<?= $y ?>" <?= ($_POST['tahun'] ?? date('Y')) == $y ? 'selected' : '' ?>><?= $y ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status_laporan"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <option value="draft">Draft</option>
                        <option value="submitted">Ajukan</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="p-6 border-t border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Data Produksi</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Produksi (kWh) *</label>
                    <input type="number" name="produksi_kwh" required step="0.01" min="0"
                        value="<?= htmlspecialchars($_POST['produksi_kwh'] ?? '') ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pemakaian Sendiri (kWh)</label>
                    <input type="number" name="pemakaian_sendiri_kwh" step="0.01" min="0"
                        value="<?= htmlspecialchars($_POST['pemakaian_sendiri_kwh'] ?? '0') ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Penjualan (kWh)</label>
                    <input type="number" name="penjualan_kwh" step="0.01" min="0"
                        value="<?= htmlspecialchars($_POST['penjualan_kwh'] ?? '0') ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jam Operasi</label>
                    <input type="number" name="jam_operasi" step="0.1" min="0"
                        value="<?= htmlspecialchars($_POST['jam_operasi'] ?? '') ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Konsumsi BBM (Liter)</label>
                    <input type="number" name="konsumsi_bbm" step="0.01" min="0"
                        value="<?= htmlspecialchars($_POST['konsumsi_bbm'] ?? '') ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis BBM</label>
                    <select name="jenis_bbm"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <option value="">Pilih Jenis</option>
                        <option value="Solar" <?= ($_POST['jenis_bbm'] ?? '') == 'Solar' ? 'selected' : '' ?>>Solar
                        </option>
                        <option value="Bensin" <?= ($_POST['jenis_bbm'] ?? '') == 'Bensin' ? 'selected' : '' ?>>Bensin
                        </option>
                        <option value="Gas" <?= ($_POST['jenis_bbm'] ?? '') == 'Gas' ? 'selected' : '' ?>>Gas</option>
                        <option value="Biodiesel" <?= ($_POST['jenis_bbm'] ?? '') == 'Biodiesel' ? 'selected' : '' ?>>
                            Biodiesel</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Faktor Kapasitas (%)</label>
                    <input type="number" name="faktor_kapasitas" step="0.01" min="0" max="100"
                        value="<?= htmlspecialchars($_POST['faktor_kapasitas'] ?? '') ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Pelanggan</label>
                    <input type="number" name="jumlah_pelanggan" min="0"
                        value="<?= htmlspecialchars($_POST['jumlah_pelanggan'] ?? '0') ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>
            </div>
        </div>

        <!-- File Upload Section -->
        <div class="p-6 border-t border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Upload Dokumen</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">File Laporan (PDF)</label>
                <div
                    class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-green-400 transition-colors">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
                            viewBox="0 0 48 48">
                            <path
                                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-gray-600">
                            <label for="file_laporan"
                                class="relative cursor-pointer rounded-md font-medium text-green-600 hover:text-green-500">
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
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"><?= htmlspecialchars($_POST['catatan'] ?? '') ?></textarea>
        </div>

        <div class="p-6 border-t border-gray-100 bg-gray-50 rounded-b-xl flex justify-end space-x-4">
            <a href="<?= BASE_URL ?>/pages/produksi/list.php"
                class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Batal</a>
            <button type="submit" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow-md">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Simpan Data
            </button>
        </div>
    </form>
</div>

<script>
    document.getElementById('iuptlsSelect').addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        if (selected.value) {
            document.getElementById('namaPerusahaan').value = selected.dataset.nama;
        }
    });
    document.getElementById('file_laporan').addEventListener('change', function (e) {
        const fileName = e.target.files[0]?.name;
        document.getElementById('file-name').textContent = fileName ? 'File dipilih: ' + fileName : '';
    });
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>