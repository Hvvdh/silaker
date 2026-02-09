<?php
/**
 * SILAKER - IUJPTL List Page
 */
$pageTitle = 'Laporan IUJPTL';
require_once __DIR__ . '/../../config/auth.php';

$db = db();

$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$limit = ITEMS_PER_PAGE;
$offset = ($page - 1) * $limit;

$search = sanitize($_GET['search'] ?? '');
$filterTahun = sanitize($_GET['tahun'] ?? '');

$where = [];
$params = [];

if ($search) {
    $where[] = "(nama_perusahaan LIKE ? OR nomor_iujptl LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($filterTahun) {
    $where[] = "tahun_pelaporan = ?";
    $params[] = $filterTahun;
}

if (!isAdmin()) {
    $where[] = "user_id = ?";
    $params[] = $currentUser['id'];
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countQuery = "SELECT COUNT(*) FROM laporan_iujptl $whereClause";
$stmtCount = $db->prepare($countQuery);
$stmtCount->execute($params);
$totalItems = $stmtCount->fetchColumn();
$totalPages = ceil($totalItems / $limit);

$query = "SELECT * FROM laporan_iujptl $whereClause ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$stmt = $db->prepare($query);
$stmt->execute($params);
$data = $stmt->fetchAll();

$years = $db->query("SELECT DISTINCT tahun_pelaporan FROM laporan_iujptl ORDER BY tahun_pelaporan DESC")->fetchAll();

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="fade-in">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Laporan IUJPTL</h1>
            <p class="text-gray-600">Izin Usaha Jasa Penunjang Tenaga Listrik</p>
        </div>
        <a href="<?= BASE_URL ?>/pages/iujptl/create.php"
            class="mt-4 md:mt-0 inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors shadow-md">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Laporan
        </a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible mb-4">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error alert-dismissible mb-4">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-sm p-4 mb-6 border border-gray-100">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                    placeholder="Cari perusahaan, nomor..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <select name="tahun"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                    <option value="">Semua Tahun</option>
                    <?php foreach ($years as $y): ?>
                        <option value="<?= $y['tahun_pelaporan'] ?>" <?= $filterTahun == $y['tahun_pelaporan'] ? 'selected' : '' ?>>
                            <?= $y['tahun_pelaporan'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="flex space-x-2">
                <button type="submit"
                    class="flex-1 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">Filter</button>
                <a href="<?= BASE_URL ?>/pages/iujptl/list.php"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Reset</a>
            </div>

            <!-- Export Buttons -->
            <div class="col-span-1 md:col-span-3 flex justify-end space-x-2 mt-2 pt-4 border-t border-gray-100">
                <a href="<?= BASE_URL ?>/export/export_excel.php?tipe=iujptl&search=<?= urlencode($search) ?>&tahun=<?= $filterTahun ?>"
                    target="_blank"
                    class="inline-flex items-center px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Excel
                </a>
                <a href="<?= BASE_URL ?>/export/export_pdf.php?tipe=iujptl&search=<?= urlencode($search) ?>&tahun=<?= $filterTahun ?>"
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

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-purple-700 to-purple-600 text-white">
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">Perusahaan</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">Nomor IUJPTL</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">Jenis Usaha</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">Periode</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase">Aksi</th>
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
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <p class="text-gray-500">Belum ada data IUJPTL</p>
                                    <a href="<?= BASE_URL ?>/pages/iujptl/create.php"
                                        class="mt-4 text-purple-600 hover:text-purple-700 font-medium">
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
                                        <?= htmlspecialchars($row['kabupaten_kota']) ?>
                                    </p>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?= htmlspecialchars($row['nomor_iujptl']) ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?= htmlspecialchars($row['jenis_usaha']) ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">Sem
                                    <?= $row['semester'] ?> /
                                    <?= $row['tahun_pelaporan'] ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?= getStatusLabel($row['status_laporan']) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="<?= BASE_URL ?>/pages/iujptl/edit.php?id=<?= $row['id'] ?>"
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg" title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <a href="<?= BASE_URL ?>/pages/iujptl/delete.php?id=<?= $row['id'] ?>"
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
                        <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&tahun=<?= $filterTahun ?>"
                            class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">&laquo; Prev</a>
                    <?php endif; ?>
                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&tahun=<?= $filterTahun ?>"
                            class="px-3 py-2 rounded-lg <?= $i == $page ? 'bg-purple-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&tahun=<?= $filterTahun ?>"
                            class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>