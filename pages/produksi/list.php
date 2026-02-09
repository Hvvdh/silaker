<?php
/**
 * SILAKER - Produksi Listrik List Page
 */
$pageTitle = 'Laporan Produksi Listrik Genset';
require_once __DIR__ . '/../../config/auth.php';

$db = db();

// Pagination
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$limit = ITEMS_PER_PAGE;
$offset = ($page - 1) * $limit;

// Search & Filter
$search = sanitize($_GET['search'] ?? '');
$filterBulan = sanitize($_GET['bulan'] ?? '');
$filterTahun = sanitize($_GET['tahun'] ?? '');

// Build query
$where = [];
$params = [];

if ($search) {
    $where[] = "nama_perusahaan LIKE ?";
    $params[] = "%$search%";
}
if ($filterBulan) {
    $where[] = "bulan = ?";
    $params[] = $filterBulan;
}
if ($filterTahun) {
    $where[] = "tahun = ?";
    $params[] = $filterTahun;
}

if (!isAdmin()) {
    $where[] = "user_id = ?";
    $params[] = $currentUser['id'];
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Count total
$countQuery = "SELECT COUNT(*) FROM laporan_produksi $whereClause";
$stmtCount = $db->prepare($countQuery);
$stmtCount->execute($params);
$totalItems = $stmtCount->fetchColumn();
$totalPages = ceil($totalItems / $limit);

// Get data
$query = "SELECT * FROM laporan_produksi $whereClause ORDER BY tahun DESC, bulan DESC LIMIT $limit OFFSET $offset";
$stmt = $db->prepare($query);
$stmt->execute($params);
$data = $stmt->fetchAll();

// Get years for filter
$years = $db->query("SELECT DISTINCT tahun FROM laporan_produksi ORDER BY tahun DESC")->fetchAll();

$namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="fade-in">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Laporan Produksi Listrik Genset</h1>
            <p class="text-gray-600">Data produksi listrik bulanan</p>
        </div>
        <a href="<?= BASE_URL ?>/pages/produksi/create.php"
            class="mt-4 md:mt-0 inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors shadow-md">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Laporan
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
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm p-4 mb-6 border border-gray-100">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                    placeholder="Cari perusahaan..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
            </div>
            <div>
                <select name="bulan"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    <option value="">Semua Bulan</option>
                    <?php for ($b = 1; $b <= 12; $b++): ?>
                        <option value="<?= $b ?>" <?= $filterBulan == $b ? 'selected' : '' ?>>
                            <?= $namaBulan[$b] ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div>
                <select name="tahun"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    <option value="">Semua Tahun</option>
                    <?php foreach ($years as $y): ?>
                        <option value="<?= $y['tahun'] ?>" <?= $filterTahun == $y['tahun'] ? 'selected' : '' ?>>
                            <?= $y['tahun'] ?>
                        </option>
                    <?php endforeach; ?>
                    <?php if (empty($years)): ?>
                        <option value="<?= date('Y') ?>">
                            <?= date('Y') ?>
                        </option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="flex space-x-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Filter
                </button>
                <a href="<?= BASE_URL ?>/pages/produksi/list.php"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                    Reset
                </a>
            </div>

            <!-- Export Buttons -->
            <div class="col-span-1 md:col-span-4 flex justify-end space-x-2 mt-2 pt-4 border-t border-gray-100">
                <a href="<?= BASE_URL ?>/export/export_excel.php?tipe=produksi&search=<?= urlencode($search) ?>&bulan=<?= $filterBulan ?>&tahun=<?= $filterTahun ?>"
                    target="_blank"
                    class="inline-flex items-center px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Excel
                </a>
                <a href="<?= BASE_URL ?>/export/export_pdf.php?tipe=produksi&search=<?= urlencode($search) ?>&bulan=<?= $filterBulan ?>&tahun=<?= $filterTahun ?>"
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
            <table class="w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-green-700 to-green-600 text-white">
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">Perusahaan</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">Periode</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">Produksi (kWh)</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">Jam Operasi</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">Konsumsi BBM</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (empty($data)): ?>
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    <p class="text-gray-500">Belum ada data produksi</p>
                                    <a href="<?= BASE_URL ?>/pages/produksi/create.php"
                                        class="mt-4 text-green-600 hover:text-green-700 font-medium">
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
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?= $namaBulan[$row['bulan']] ?>
                                    <?= $row['tahun'] ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-800 font-medium">
                                    <?= formatNumber($row['produksi_kwh'], 2) ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?= formatNumber($row['jam_operasi'], 1) ?> jam
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?= formatNumber($row['konsumsi_bbm'], 0) ?> L
                                </td>
                                <td class="px-6 py-4">
                                    <?= getStatusLabel($row['status_laporan']) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="<?= BASE_URL ?>/pages/produksi/edit.php?id=<?= $row['id'] ?>"
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg" title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <a href="<?= BASE_URL ?>/pages/produksi/delete.php?id=<?= $row['id'] ?>"
                                            class="btn-delete p-2 text-red-600 hover:bg-red-50 rounded-lg" title="Hapus">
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
                        <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&bulan=<?= $filterBulan ?>&tahun=<?= $filterTahun ?>"
                            class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">&laquo; Prev</a>
                    <?php endif; ?>

                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&bulan=<?= $filterBulan ?>&tahun=<?= $filterTahun ?>"
                            class="px-3 py-2 rounded-lg <?= $i == $page ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&bulan=<?= $filterBulan ?>&tahun=<?= $filterTahun ?>"
                            class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>