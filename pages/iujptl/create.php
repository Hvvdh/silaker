<?php
/**
 * SILAKER - IUJPTL Create Page with File Upload
 */
$pageTitle = 'Tambah Laporan IUJPTL';
require_once __DIR__ . '/../../config/auth.php';

$db = db();
$error = '';
$kabupatenList = getKabupatenKota();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token tidak valid';
    } else {
        $data = [
            'user_id' => $_SESSION['user_id'],
            'nama_perusahaan' => sanitize($_POST['nama_perusahaan'] ?? ''),
            'alamat_perusahaan' => sanitize($_POST['alamat_perusahaan'] ?? ''),
            'nomor_iujptl' => sanitize($_POST['nomor_iujptl'] ?? ''),
            'tanggal_terbit' => sanitize($_POST['tanggal_terbit'] ?? ''),
            'tanggal_berlaku' => sanitize($_POST['tanggal_berlaku'] ?? ''),
            'jenis_usaha' => sanitize($_POST['jenis_usaha'] ?? ''),
            'bidang_usaha' => sanitize($_POST['bidang_usaha'] ?? ''),
            'kualifikasi' => sanitize($_POST['kualifikasi'] ?? ''),
            'jumlah_tenaga_kerja' => (int) ($_POST['jumlah_tenaga_kerja'] ?? 0),
            'nilai_kontrak_tahun' => (float) ($_POST['nilai_kontrak_tahun'] ?? 0),
            'jumlah_proyek_tahun' => (int) ($_POST['jumlah_proyek_tahun'] ?? 0),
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
            $maxSize = 10 * 1024 * 1024;

            if (!in_array($file['type'], $allowedTypes)) {
                $error = 'Hanya file PDF yang diperbolehkan';
            } elseif ($file['size'] > $maxSize) {
                $error = 'Ukuran file maksimal 10MB';
            } else {
                $uploadDir = __DIR__ . '/../../uploads/iujptl/';
                if (!is_dir($uploadDir))
                    mkdir($uploadDir, 0755, true);

                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $newFileName = 'iujptl_' . time() . '_' . uniqid() . '.' . $ext;

                if (move_uploaded_file($file['tmp_name'], $uploadDir . $newFileName)) {
                    $data['file_laporan'] = 'uploads/iujptl/' . $newFileName;
                    $data['file_original_name'] = $file['name'];
                } else {
                    $error = 'Gagal mengupload file';
                }
            }
        }

        if (!$error && (empty($data['nama_perusahaan']) || empty($data['nomor_iujptl']))) {
            $error = 'Nama perusahaan dan nomor IUJPTL wajib diisi';
        }

        if (!$error) {
            try {
                $stmt = $db->prepare("
                    INSERT INTO laporan_iujptl 
                    (user_id, nama_perusahaan, alamat_perusahaan, nomor_iujptl, tanggal_terbit, tanggal_berlaku,
                     jenis_usaha, bidang_usaha, kualifikasi, jumlah_tenaga_kerja, nilai_kontrak_tahun,
                     jumlah_proyek_tahun, kabupaten_kota, tahun_pelaporan, semester, status_laporan, catatan,
                     file_laporan, file_original_name)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $data['user_id'],
                    $data['nama_perusahaan'],
                    $data['alamat_perusahaan'],
                    $data['nomor_iujptl'],
                    $data['tanggal_terbit'],
                    $data['tanggal_berlaku'],
                    $data['jenis_usaha'],
                    $data['bidang_usaha'],
                    $data['kualifikasi'],
                    $data['jumlah_tenaga_kerja'],
                    $data['nilai_kontrak_tahun'],
                    $data['jumlah_proyek_tahun'],
                    $data['kabupaten_kota'],
                    $data['tahun_pelaporan'],
                    $data['semester'],
                    $data['status_laporan'],
                    $data['catatan'],
                    $data['file_laporan'],
                    $data['file_original_name']
                ]);

                header('Location: ' . BASE_URL . '/pages/iujptl/list.php?success=Data berhasil ditambahkan');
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
        <a href="<?= BASE_URL ?>/pages/iujptl/list.php" class="mr-4 p-2 hover:bg-gray-100 rounded-lg">
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Laporan IUJPTL</h1>
            <p class="text-gray-600">Buat laporan jasa penunjang baru</p>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error mb-6"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data"
        class="bg-white rounded-xl shadow-sm border border-gray-100">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800">Data Perusahaan</h3>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Perusahaan *</label>
                <input type="text" name="nama_perusahaan" required
                    value="<?= htmlspecialchars($_POST['nama_perusahaan'] ?? '') ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Perusahaan</label>
                <textarea name="alamat_perusahaan" rows="2"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"><?= htmlspecialchars($_POST['alamat_perusahaan'] ?? '') ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor IUJPTL *</label>
                <input type="text" name="nomor_iujptl" required
                    value="<?= htmlspecialchars($_POST['nomor_iujptl'] ?? '') ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kabupaten/Kota</label>
                <select name="kabupaten_kota"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                    <option value="">Pilih Kabupaten/Kota</option>
                    <?php foreach ($kabupatenList as $kab): ?>
                        <option value="<?= $kab ?>" <?= ($_POST['kabupaten_kota'] ?? '') == $kab ? 'selected' : '' ?>>
                            <?= $kab ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Terbit</label>
                <input type="date" name="tanggal_terbit" value="<?= htmlspecialchars($_POST['tanggal_terbit'] ?? '') ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Berlaku</label>
                <input type="date" name="tanggal_berlaku"
                    value="<?= htmlspecialchars($_POST['tanggal_berlaku'] ?? '') ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
        </div>

        <div class="p-6 border-t border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Data Usaha</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Usaha *</label>
                    <select name="jenis_usaha" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">Pilih Jenis Usaha</option>
                        <option value="Konsultansi" <?= ($_POST['jenis_usaha'] ?? '') == 'Konsultansi' ? 'selected' : '' ?>>Konsultansi</option>
                        <option value="Pembangunan/Pemasangan" <?= ($_POST['jenis_usaha'] ?? '') == 'Pembangunan/Pemasangan' ? 'selected' : '' ?>>Pembangunan/Pemasangan</option>
                        <option value="Pemeliharaan" <?= ($_POST['jenis_usaha'] ?? '') == 'Pemeliharaan' ? 'selected' : '' ?>>Pemeliharaan</option>
                        <option value="Pengujian" <?= ($_POST['jenis_usaha'] ?? '') == 'Pengujian' ? 'selected' : '' ?>>
                            Pengujian</option>
                        <option value="Sertifikasi" <?= ($_POST['jenis_usaha'] ?? '') == 'Sertifikasi' ? 'selected' : '' ?>>Sertifikasi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bidang Usaha</label>
                    <input type="text" name="bidang_usaha" value="<?= htmlspecialchars($_POST['bidang_usaha'] ?? '') ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                        placeholder="Contoh: Instalasi, Transmisi, dll">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kualifikasi</label>
                    <select name="kualifikasi"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">Pilih Kualifikasi</option>
                        <option value="Kecil" <?= ($_POST['kualifikasi'] ?? '') == 'Kecil' ? 'selected' : '' ?>>Kecil
                        </option>
                        <option value="Menengah" <?= ($_POST['kualifikasi'] ?? '') == 'Menengah' ? 'selected' : '' ?>>
                            Menengah</option>
                        <option value="Besar" <?= ($_POST['kualifikasi'] ?? '') == 'Besar' ? 'selected' : '' ?>>Besar
                        </option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Tenaga Kerja</label>
                    <input type="number" name="jumlah_tenaga_kerja" min="0"
                        value="<?= htmlspecialchars($_POST['jumlah_tenaga_kerja'] ?? '0') ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nilai Kontrak Tahun Ini (Rp)</label>
                    <input type="number" name="nilai_kontrak_tahun" min="0" step="0.01"
                        value="<?= htmlspecialchars($_POST['nilai_kontrak_tahun'] ?? '0') ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Proyek Tahun Ini</label>
                    <input type="number" name="jumlah_proyek_tahun" min="0"
                        value="<?= htmlspecialchars($_POST['jumlah_proyek_tahun'] ?? '0') ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>
            </div>
        </div>

        <div class="p-6 border-t border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Periode Pelaporan</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun *</label>
                    <select name="tahun_pelaporan" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                            <option value="<?= $y ?>" <?= ($_POST['tahun_pelaporan'] ?? date('Y')) == $y ? 'selected' : '' ?>>
                                <?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Semester *</label>
                    <select name="semester" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="1" <?= ($_POST['semester'] ?? getCurrentSemester()) == '1' ? 'selected' : '' ?>>
                            Semester 1 (Jan - Jun)</option>
                        <option value="2" <?= ($_POST['semester'] ?? getCurrentSemester()) == '2' ? 'selected' : '' ?>>
                            Semester 2 (Jul - Des)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status_laporan"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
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
                    class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-purple-400 transition-colors">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
                            viewBox="0 0 48 48">
                            <path
                                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-gray-600">
                            <label for="file_laporan"
                                class="relative cursor-pointer rounded-md font-medium text-purple-600 hover:text-purple-500">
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
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"><?= htmlspecialchars($_POST['catatan'] ?? '') ?></textarea>
        </div>

        <div class="p-6 border-t border-gray-100 bg-gray-50 rounded-b-xl flex justify-end space-x-4">
            <a href="<?= BASE_URL ?>/pages/iujptl/list.php"
                class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Batal</a>
            <button type="submit" class="px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 shadow-md">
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