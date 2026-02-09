<?php
/**
 * SILAKER - IUJPTL Edit Page
 */
$pageTitle = 'Edit Laporan IUJPTL';
require_once __DIR__ . '/../../config/auth.php';

$db = db();
$error = '';
$kabupatenList = getKabupatenKota();

$id = (int) ($_GET['id'] ?? 0);
if (!$id) {
    header('Location: ' . BASE_URL . '/pages/iujptl/list.php?error=ID tidak valid');
    exit();
}

$stmt = $db->prepare("SELECT * FROM laporan_iujptl WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    header('Location: ' . BASE_URL . '/pages/iujptl/list.php?error=Data tidak ditemukan');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token tidak valid';
    } else {
        $updateData = [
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
            'catatan' => sanitize($_POST['catatan'] ?? '')
        ];

        if (empty($updateData['nama_perusahaan']) || empty($updateData['nomor_iujptl'])) {
            $error = 'Nama perusahaan dan nomor IUJPTL wajib diisi';
        } else {
            try {
                $stmt = $db->prepare("
                    UPDATE laporan_iujptl SET 
                    nama_perusahaan = ?, alamat_perusahaan = ?, nomor_iujptl = ?,
                    tanggal_terbit = ?, tanggal_berlaku = ?, jenis_usaha = ?,
                    bidang_usaha = ?, kualifikasi = ?, jumlah_tenaga_kerja = ?,
                    nilai_kontrak_tahun = ?, jumlah_proyek_tahun = ?, kabupaten_kota = ?,
                    tahun_pelaporan = ?, semester = ?, status_laporan = ?, catatan = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $updateData['nama_perusahaan'],
                    $updateData['alamat_perusahaan'],
                    $updateData['nomor_iujptl'],
                    $updateData['tanggal_terbit'],
                    $updateData['tanggal_berlaku'],
                    $updateData['jenis_usaha'],
                    $updateData['bidang_usaha'],
                    $updateData['kualifikasi'],
                    $updateData['jumlah_tenaga_kerja'],
                    $updateData['nilai_kontrak_tahun'],
                    $updateData['jumlah_proyek_tahun'],
                    $updateData['kabupaten_kota'],
                    $updateData['tahun_pelaporan'],
                    $updateData['semester'],
                    $updateData['status_laporan'],
                    $updateData['catatan'],
                    $id
                ]);

                header('Location: ' . BASE_URL . '/pages/iujptl/list.php?success=Data berhasil diupdate');
                exit();
            } catch (PDOException $e) {
                $error = 'Gagal mengupdate: ' . $e->getMessage();
            }
        }
        $data = array_merge($data, $updateData);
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
            <h1 class="text-2xl font-bold text-gray-800">Edit Laporan IUJPTL</h1>
            <p class="text-gray-600">
                <?= htmlspecialchars($data['nama_perusahaan']) ?>
            </p>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error mb-6">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" class="bg-white rounded-xl shadow-sm border border-gray-100">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800">Data Perusahaan</h3>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Perusahaan *</label>
                <input type="text" name="nama_perusahaan" required
                    value="<?= htmlspecialchars($data['nama_perusahaan']) ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Perusahaan</label>
                <textarea name="alamat_perusahaan" rows="2"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"><?= htmlspecialchars($data['alamat_perusahaan']) ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor IUJPTL *</label>
                <input type="text" name="nomor_iujptl" required value="<?= htmlspecialchars($data['nomor_iujptl']) ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kabupaten/Kota</label>
                <select name="kabupaten_kota"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                    <option value="">Pilih Kabupaten/Kota</option>
                    <?php foreach ($kabupatenList as $kab): ?>
                        <option value="<?= $kab ?>" <?= $data['kabupaten_kota'] == $kab ? 'selected' : '' ?>>
                            <?= $kab ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Terbit</label>
                <input type="date" name="tanggal_terbit" value="<?= htmlspecialchars($data['tanggal_terbit']) ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Berlaku</label>
                <input type="date" name="tanggal_berlaku" value="<?= htmlspecialchars($data['tanggal_berlaku']) ?>"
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
                        <option value="Konsultansi" <?= $data['jenis_usaha'] == 'Konsultansi' ? 'selected' : '' ?>
                            >Konsultansi</option>
                        <option value="Pembangunan/Pemasangan" <?= $data['jenis_usaha'] == 'Pembangunan/Pemasangan' ? 'selected' : '' ?>>Pembangunan/Pemasangan</option>
                        <option value="Pemeliharaan" <?= $data['jenis_usaha'] == 'Pemeliharaan' ? 'selected' : '' ?>
                            >Pemeliharaan</option>
                        <option value="Pengujian" <?= $data['jenis_usaha'] == 'Pengujian' ? 'selected' : '' ?>>Pengujian
                        </option>
                        <option value="Sertifikasi" <?= $data['jenis_usaha'] == 'Sertifikasi' ? 'selected' : '' ?>
                            >Sertifikasi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bidang Usaha</label>
                    <input type="text" name="bidang_usaha" value="<?= htmlspecialchars($data['bidang_usaha']) ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kualifikasi</label>
                    <select name="kualifikasi"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">Pilih Kualifikasi</option>
                        <option value="Kecil" <?= $data['kualifikasi'] == 'Kecil' ? 'selected' : '' ?>>Kecil</option>
                        <option value="Menengah" <?= $data['kualifikasi'] == 'Menengah' ? 'selected' : '' ?>>Menengah
                        </option>
                        <option value="Besar" <?= $data['kualifikasi'] == 'Besar' ? 'selected' : '' ?>>Besar</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Tenaga Kerja</label>
                    <input type="number" name="jumlah_tenaga_kerja" min="0"
                        value="<?= htmlspecialchars($data['jumlah_tenaga_kerja']) ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nilai Kontrak Tahun Ini (Rp)</label>
                    <input type="number" name="nilai_kontrak_tahun" min="0" step="0.01"
                        value="<?= htmlspecialchars($data['nilai_kontrak_tahun']) ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Proyek Tahun Ini</label>
                    <input type="number" name="jumlah_proyek_tahun" min="0"
                        value="<?= htmlspecialchars($data['jumlah_proyek_tahun']) ?>"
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
                            <option value="<?= $y ?>" <?= $data['tahun_pelaporan'] == $y ? 'selected' : '' ?>>
                                <?= $y ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Semester *</label>
                    <select name="semester" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="1" <?= $data['semester'] == '1' ? 'selected' : '' ?>>Semester 1 (Jan - Jun)</option>
                        <option value="2" <?= $data['semester'] == '2' ? 'selected' : '' ?>>Semester 2 (Jul - Des)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status_laporan"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="draft" <?= $data['status_laporan'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="submitted" <?= $data['status_laporan'] == 'submitted' ? 'selected' : '' ?>>Diajukan
                        </option>
                        <?php if (isAdmin()): ?>
                            <option value="verified" <?= $data['status_laporan'] == 'verified' ? 'selected' : '' ?>
                                >Terverifikasi</option>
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
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"><?= htmlspecialchars($data['catatan']) ?></textarea>
        </div>

        <div class="p-6 border-t border-gray-100 bg-gray-50 rounded-b-xl flex justify-end space-x-4">
            <a href="<?= BASE_URL ?>/pages/iujptl/list.php"
                class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Batal</a>
            <button type="submit"
                class="px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 shadow-md">Update Data</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>