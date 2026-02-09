<?php
/**
 * SILAKER - Produksi Edit Page
 */
$pageTitle = 'Edit Laporan Produksi';
require_once __DIR__ . '/../../config/auth.php';

$db = db();
$error = '';

$id = (int) ($_GET['id'] ?? 0);
if (!$id) {
    header('Location: ' . BASE_URL . '/pages/produksi/list.php?error=ID tidak valid');
    exit();
}

$stmt = $db->prepare("SELECT * FROM laporan_produksi WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    header('Location: ' . BASE_URL . '/pages/produksi/list.php?error=Data tidak ditemukan');
    exit();
}

$stmtIuptls = $db->query("SELECT id, nama_perusahaan, nomor_iuptls FROM laporan_iuptls ORDER BY nama_perusahaan");
$iuptlsList = $stmtIuptls->fetchAll();

$namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token tidak valid';
    } else {
        $updateData = [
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
            'catatan' => sanitize($_POST['catatan'] ?? '')
        ];

        if (empty($updateData['nama_perusahaan'])) {
            $error = 'Nama perusahaan wajib diisi';
        } else {
            try {
                $stmt = $db->prepare("
                    UPDATE laporan_produksi SET 
                    iuptls_id = ?, nama_perusahaan = ?, bulan = ?, tahun = ?, semester = ?,
                    produksi_kwh = ?, pemakaian_sendiri_kwh = ?, penjualan_kwh = ?,
                    jam_operasi = ?, konsumsi_bbm = ?, jenis_bbm = ?, faktor_kapasitas = ?,
                    jumlah_pelanggan = ?, status_laporan = ?, catatan = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $updateData['iuptls_id'],
                    $updateData['nama_perusahaan'],
                    $updateData['bulan'],
                    $updateData['tahun'],
                    $updateData['semester'],
                    $updateData['produksi_kwh'],
                    $updateData['pemakaian_sendiri_kwh'],
                    $updateData['penjualan_kwh'],
                    $updateData['jam_operasi'],
                    $updateData['konsumsi_bbm'],
                    $updateData['jenis_bbm'],
                    $updateData['faktor_kapasitas'],
                    $updateData['jumlah_pelanggan'],
                    $updateData['status_laporan'],
                    $updateData['catatan'],
                    $id
                ]);

                header('Location: ' . BASE_URL . '/pages/produksi/list.php?success=Data berhasil diupdate');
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
        <a href="<?= BASE_URL ?>/pages/produksi/list.php" class="mr-4 p-2 hover:bg-gray-100 rounded-lg">
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Laporan Produksi</h1>
            <p class="text-gray-600">
                <?= htmlspecialchars($data['nama_perusahaan']) ?> -
                <?= $namaBulan[$data['bulan']] ?>
                <?= $data['tahun'] ?>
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
            <h3 class="text-lg font-semibold text-gray-800">Identitas Perusahaan</h3>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih dari IUPTLS</label>
                <select name="iuptls_id"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    <option value="">-- Manual Input --</option>
                    <?php foreach ($iuptlsList as $iuptls): ?>
                        <option value="<?= $iuptls['id'] ?>" <?= $data['iuptls_id'] == $iuptls['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($iuptls['nama_perusahaan']) ?> (
                            <?= $iuptls['nomor_iuptls'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Perusahaan *</label>
                <input type="text" name="nama_perusahaan" required
                    value="<?= htmlspecialchars($data['nama_perusahaan']) ?>"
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
                            <option value="<?= $b ?>" <?= $data['bulan'] == $b ? 'selected' : '' ?>>
                                <?= $namaBulan[$b] ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun *</label>
                    <select name="tahun" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                            <option value="<?= $y ?>" <?= $data['tahun'] == $y ? 'selected' : '' ?>>
                                <?= $y ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status_laporan"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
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
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Data Produksi</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Produksi (kWh) *</label>
                    <input type="number" name="produksi_kwh" required step="0.01" min="0"
                        value="<?= htmlspecialchars($data['produksi_kwh']) ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pemakaian Sendiri (kWh)</label>
                    <input type="number" name="pemakaian_sendiri_kwh" step="0.01" min="0"
                        value="<?= htmlspecialchars($data['pemakaian_sendiri_kwh']) ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Penjualan (kWh)</label>
                    <input type="number" name="penjualan_kwh" step="0.01" min="0"
                        value="<?= htmlspecialchars($data['penjualan_kwh']) ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jam Operasi</label>
                    <input type="number" name="jam_operasi" step="0.1" min="0"
                        value="<?= htmlspecialchars($data['jam_operasi']) ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Konsumsi BBM (Liter)</label>
                    <input type="number" name="konsumsi_bbm" step="0.01" min="0"
                        value="<?= htmlspecialchars($data['konsumsi_bbm']) ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis BBM</label>
                    <select name="jenis_bbm"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <option value="">Pilih Jenis</option>
                        <option value="Solar" <?= $data['jenis_bbm'] == 'Solar' ? 'selected' : '' ?>>Solar</option>
                        <option value="Bensin" <?= $data['jenis_bbm'] == 'Bensin' ? 'selected' : '' ?>>Bensin</option>
                        <option value="Gas" <?= $data['jenis_bbm'] == 'Gas' ? 'selected' : '' ?>>Gas</option>
                        <option value="Biodiesel" <?= $data['jenis_bbm'] == 'Biodiesel' ? 'selected' : '' ?>>Biodiesel
                        </option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Faktor Kapasitas (%)</label>
                    <input type="number" name="faktor_kapasitas" step="0.01" min="0" max="100"
                        value="<?= htmlspecialchars($data['faktor_kapasitas']) ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Pelanggan</label>
                    <input type="number" name="jumlah_pelanggan" min="0"
                        value="<?= htmlspecialchars($data['jumlah_pelanggan']) ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>
            </div>
        </div>

        <div class="p-6 border-t border-gray-100">
            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
            <textarea name="catatan" rows="3"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"><?= htmlspecialchars($data['catatan']) ?></textarea>
        </div>

        <div class="p-6 border-t border-gray-100 bg-gray-50 rounded-b-xl flex justify-end space-x-4">
            <a href="<?= BASE_URL ?>/pages/produksi/list.php"
                class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Batal</a>
            <button type="submit" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow-md">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Update Data
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>