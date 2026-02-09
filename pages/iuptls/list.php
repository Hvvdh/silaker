<?php
/**
 * SILAKER - IUPTLS List Page
 */
$pageTitle = 'Laporan IUPTLS/STL';
require_once __DIR__ . '/../../config/auth.php';

$db = db();

// Pagination
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$limit = ITEMS_PER_PAGE;
$offset = ($page - 1) * $limit;

// Get Report Type
$type = sanitize($_GET['type'] ?? 'iuptls');
if (!in_array($type, ['iuptls', 'stl'])) {
    $type = 'iuptls';
}
$reportLabel = strtoupper($type);
$pageTitle = "Laporan $reportLabel";

// Search & Filter
$search = sanitize($_GET['search'] ?? '');
$filterSemester = sanitize($_GET['semester'] ?? '');
$filterTahun = sanitize($_GET['tahun'] ?? '');
$filterStatus = sanitize($_GET['status'] ?? '');

// Build query
$where = ["jenis_laporan = ?"];
$params = [$reportLabel];

if ($search) {
    $where[] = "(nama_perusahaan LIKE ? OR nomor_iuptls LIKE ? OR nib LIKE ? OR kabupaten_kota LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($filterSemester) {
    $where[] = "semester = ?";
    $params[] = $filterSemester;
}
if ($filterTahun) {
    $where[] = "tahun_pelaporan = ?";
    $params[] = $filterTahun;
}
if ($filterStatus) {
    $where[] = "status_laporan = ?";
    $params[] = $filterStatus;
}

if (!isAdmin()) {
    $where[] = "user_id = ?";
    $params[] = $currentUser['id'];
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Count total
$countQuery = "SELECT COUNT(*) FROM laporan_iuptls $whereClause";
$stmtCount = $db->prepare($countQuery);
$stmtCount->execute($params);
$totalItems = $stmtCount->fetchColumn();
$totalPages = ceil($totalItems / $limit);

// Get data
$query = "SELECT * FROM laporan_iuptls $whereClause ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$stmt = $db->prepare($query);
$stmt->execute($params);
$data = $stmt->fetchAll();

// Breakdown Status
$statusQuery = "SELECT status_laporan, COUNT(*) as count FROM laporan_iuptls $whereClause GROUP BY status_laporan";
$stmtStatus = $db->prepare($statusQuery);
$stmtStatus->execute($params);
$statusStats = $stmtStatus->fetchAll(PDO::FETCH_KEY_PAIR);

// Total Capacity
$capQuery = "SELECT SUM(kapasitas_terpasang) FROM laporan_iuptls $whereClause";
$stmtCap = $db->prepare($capQuery);
$stmtCap->execute($params);
$totalCapacity = $stmtCap->fetchColumn() ?: 0;

// Rekap Tahunan
$annualQuery = "SELECT tahun_pelaporan, COUNT(*) as total_laporan, SUM(kapasitas_terpasang) as total_kapasitas 
                FROM laporan_iuptls $whereClause 
                GROUP BY tahun_pelaporan 
                ORDER BY tahun_pelaporan DESC";
$stmtAnnual = $db->prepare($annualQuery);
$stmtAnnual->execute($params);
$annualStats = $stmtAnnual->fetchAll();

// Rekap Semester
$semesterQuery = "SELECT tahun_pelaporan, semester, COUNT(*) as total_laporan, SUM(kapasitas_terpasang) as total_kapasitas 
                  FROM laporan_iuptls $whereClause 
                  GROUP BY tahun_pelaporan, semester 
                  ORDER BY tahun_pelaporan DESC, semester DESC";
$stmtSemester = $db->prepare($semesterQuery);
$stmtSemester->execute($params);
$semesterStats = $stmtSemester->fetchAll();

// Get years for filter
$years = $db->query("SELECT DISTINCT tahun_pelaporan FROM laporan_iuptls ORDER BY tahun_pelaporan DESC")->fetchAll();

// Flash message
$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="fade-in">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Laporan <?= $reportLabel ?></h1>
            <p class="text-gray-600">
                <?= $reportLabel === 'STL' ? 'Surat Tanda Lapor' : 'Izin Usaha Penyediaan Tenaga Listrik Sementara' ?>
            </p>
        </div>
        <a href="<?= BASE_URL ?>/pages/iuptls/create.php?type=<?= $type ?>"
            class="mt-4 md:mt-0 inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-lg transition-colors shadow-md">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Laporan <?= $reportLabel ?>
        </a>
    </div>

    <!-- Alerts -->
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
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                    clip-rule="evenodd" />
            </svg>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Statistik & Rekapitulasi Section -->
    <div class="mb-6 space-y-6">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500">Total Laporan</p>
                <p class="text-2xl font-bold text-gray-800"><?= number_format($totalItems) ?></p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500">Total Kapasitas (kVA)</p>
                <p class="text-2xl font-bold text-primary-600"><?= number_format($totalCapacity, 0, ',', '.') ?></p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500">Menunggu Verifikasi</p>
                <p class="text-2xl font-bold text-yellow-600"><?= number_format($statusStats['submitted'] ?? 0) ?></p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500">Terverifikasi</p>
                <p class="text-2xl font-bold text-green-600"><?= number_format($statusStats['verified'] ?? 0) ?></p>
            </div>
        </div>

        <!-- Detail Rekap Accordion/Toggle -->
        <div x-data="{ showRekap: false }" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <button @click="showRekap = !showRekap"
                class="w-full px-6 py-4 flex items-center justify-between bg-gray-50 hover:bg-gray-100 transition-colors text-left">
                <span class="font-semibold text-gray-700">Tampilkan Detail Rekapitulasi (Tahunan & Semester)</span>
                <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{'rotate-180': showRekap}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="showRekap" class="p-6 border-t border-gray-100 grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Rekap Tahunan -->
                <div>
                    <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Rekapitulasi Tahunan</h3>
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-gray-500 text-left">
                                <th class="pb-2">Tahun</th>
                                <th class="pb-2 text-center">Jml Laporan</th>
                                <th class="pb-2 text-right">Total Kapasitas (kVA)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php foreach ($annualStats as $stat): ?>
                                <tr>
                                    <td class="py-2 font-medium"><?= $stat['tahun_pelaporan'] ?></td>
                                    <td class="py-2 text-center"><?= $stat['total_laporan'] ?></td>
                                    <td class="py-2 text-right"><?= number_format($stat['total_kapasitas'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($annualStats)): ?>
                                <tr>
                                    <td colspan="3" class="py-2 text-center text-gray-500">Tidak ada data</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Rekap Semester -->
                <div>
                    <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Rekapitulasi Semester</h3>
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-gray-500 text-left">
                                <th class="pb-2">Periode</th>
                                <th class="pb-2 text-center">Jml Laporan</th>
                                <th class="pb-2 text-right">Total Kapasitas (kVA)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php foreach ($semesterStats as $stat): ?>
                                <tr>
                                    <td class="py-2">
                                        <span class="font-medium"><?= $stat['tahun_pelaporan'] ?></span>
                                        <span class="text-gray-500">Sem <?= $stat['semester'] ?></span>
                                    </td>
                                    <td class="py-2 text-center"><?= $stat['total_laporan'] ?></td>
                                    <td class="py-2 text-right"><?= number_format($stat['total_kapasitas'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($semesterStats)): ?>
                                <tr>
                                    <td colspan="3" class="py-2 text-center text-gray-500">Tidak ada data</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm p-4 mb-6 border border-gray-100">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                    placeholder="Cari perusahaan, nomor..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
            </div>
            <div>
                <select name="semester"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <option value="">Semua Semester</option>
                    <option value="1" <?= $filterSemester == '1' ? 'selected' : '' ?>>Semester 1</option>
                    <option value="2" <?= $filterSemester == '2' ? 'selected' : '' ?>>Semester 2</option>
                </select>
            </div>
            <div>
                <select name="tahun"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <option value="">Semua Tahun</option>
                    <?php foreach ($years as $y): ?>
                        <option value="<?= $y['tahun_pelaporan'] ?>" <?= $filterTahun == $y['tahun_pelaporan'] ? 'selected' : '' ?>>
                            <?= $y['tahun_pelaporan'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <select name="status"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <option value="">Semua Status</option>
                    <option value="draft" <?= $filterStatus == 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="submitted" <?= $filterStatus == 'submitted' ? 'selected' : '' ?>>Diajukan</option>
                    <option value="verified" <?= $filterStatus == 'verified' ? 'selected' : '' ?>>Terverifikasi</option>
                    <option value="rejected" <?= $filterStatus == 'rejected' ? 'selected' : '' ?>>Ditolak</option>
                </select>
            </div>
            <div class="flex space-x-2">
                <button type="submit"
                    class="flex-1 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                    <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Filter
                </button>
                <a href="<?= BASE_URL ?>/pages/iuptls/list.php?type=<?= $type ?>"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                    Reset
                </a>
            </div>

            <!-- Export Buttons -->
            <div class="col-span-1 md:col-span-5 flex justify-end space-x-2 mt-2 pt-4 border-t border-gray-100">
                <a href="<?= BASE_URL ?>/export/export_excel.php?type=<?= $type ?>&search=<?= urlencode($search) ?>&semester=<?= $filterSemester ?>&tahun=<?= $filterTahun ?>&status=<?= $filterStatus ?>"
                    target="_blank"
                    class="inline-flex items-center px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Excel
                </a>
                <a href="<?= BASE_URL ?>/export/export_pdf.php?type=<?= $type ?>&search=<?= urlencode($search) ?>&semester=<?= $filterSemester ?>&tahun=<?= $filterTahun ?>&status=<?= $filterStatus ?>"
                    target="_blank"
                    class="inline-flex items-center px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    Export PDF
                </a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full" id="dataTable">
                <thead>
                    <tr class="bg-gradient-to-r from-primary-700 to-primary-600 text-white">
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Perusahaan</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Nomor IUPTLS</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Kapasitas</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Periode</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (empty($data)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <p class="text-gray-500">Belum ada data laporan</p>
                                    <a href="<?= BASE_URL ?>/pages/iuptls/create.php"
                                        class="mt-4 text-primary-600 hover:text-primary-700 font-medium">
                                        + Tambah Laporan Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = $offset + 1;
                        foreach ($data as $row): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?= $no++ ?>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-800">
                                        <?= htmlspecialchars($row['nama_perusahaan']) ?>
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        <?= htmlspecialchars($row['kabupaten_kota']) ?> | NIB:
                                        <?= htmlspecialchars($row['nib']) ?>
                                    </p>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?= htmlspecialchars($row['nomor_iuptls']) ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?= formatNumber($row['kapasitas_terpasang'], 0) ?> kVA
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    Sem
                                    <?= $row['semester'] ?> /
                                    <?= $row['tahun_pelaporan'] ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?= getStatusLabel($row['status_laporan']) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="<?= BASE_URL ?>/pages/iuptls/edit.php?id=<?= $row['id'] ?>"
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                            title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <a href="<?= BASE_URL ?>/pages/iuptls/delete.php?id=<?= $row['id'] ?>"
                                            class="btn-delete p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                            title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between">
                <p class="text-sm text-gray-600 mb-4 sm:mb-0">
                    Menampilkan
                    <?= $offset + 1 ?> -
                    <?= min($offset + $limit, $totalItems) ?> dari
                    <?= $totalItems ?> data
                </p>
                <div class="flex space-x-1">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&semester=<?= $filterSemester ?>&tahun=<?= $filterTahun ?>&status=<?= $filterStatus ?>"
                            class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                            &laquo; Prev
                        </a>
                    <?php endif; ?>

                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&semester=<?= $filterSemester ?>&tahun=<?= $filterTahun ?>&status=<?= $filterStatus ?>"
                            class="px-3 py-2 rounded-lg transition-colors <?= $i == $page ? 'bg-primary-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&semester=<?= $filterSemester ?>&tahun=<?= $filterTahun ?>&status=<?= $filterStatus ?>"
                            class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                            Next &raquo;
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>