<?php
/**
 * SILAKER - List Data SLO
 */
$pageTitle = 'Data SLO';
require_once __DIR__ . '/../../config/auth.php';

requireLogin();
$currentUser = getCurrentUser();
$db = db();

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';

// Pagination
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Search
$search = $_GET['search'] ?? '';
$where = "WHERE user_id = ?";
$params = [$currentUser['id']];

if ($search) {
    $where .= " AND (no_slo LIKE ? OR penerbit_slo LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Get Total
$stmt = $db->prepare("SELECT COUNT(*) FROM data_slo $where");
$stmt->execute($params);
$totalItems = $stmt->fetchColumn();
$totalPages = ceil($totalItems / $limit);

// Get Data
$stmt = $db->prepare("SELECT * FROM data_slo $where ORDER BY tgl_sertifikat DESC LIMIT $limit OFFSET $offset");
$stmt->execute($params);
$data = $stmt->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="fade-in">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data SLO</h1>
            <p class="text-gray-600">Sertifikat Laik Operasi</p>
        </div>
        <a href="<?= BASE_URL ?>/pages/slo/create.php"
            class="mt-4 md:mt-0 inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors shadow-md">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Data SLO
        </a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible mb-4">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-purple-700 to-purple-600 text-white">
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">No. SLO / Penerbit</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">Spesifikasi</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">Masa Berlaku</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (empty($data)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                Belum ada data SLO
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
                                        <?= htmlspecialchars($row['no_slo']) ?>
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        <?= htmlspecialchars($row['penerbit_slo']) ?>
                                    </p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-gray-800">Kapasitas:
                                        <?= htmlspecialchars($row['kapasitas']) ?>
                                    </p>
                                    <p class="text-xs text-gray-500">Tegangan:
                                        <?= htmlspecialchars($row['tegangan']) ?>
                                    </p>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <?php
                                    $tglBerlaku = strtotime($row['berlaku_sampai']);
                                    $isExpired = $tglBerlaku < time();
                                    $monthsLeft = ceil(($tglBerlaku - time()) / (60 * 60 * 24 * 30));
                                    $colorClass = $isExpired ? 'text-red-600 font-bold' : ($monthsLeft <= 3 ? 'text-orange-600 font-bold' : 'text-green-600');
                                    ?>
                                    <span class="<?= $colorClass ?>">
                                        <?= date('d M Y', $tglBerlaku) ?>
                                    </span>
                                    <?php if ($isExpired): ?>
                                        <span class="text-xs text-red-500 block">(Expired)</span>
                                    <?php elseif ($monthsLeft <= 3): ?>
                                        <span class="text-xs text-orange-500 block">(Akan Habis)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="edit.php?id=<?= $row['id'] ?>"
                                            class="text-blue-600 hover:text-blue-800 p-2 hover:bg-blue-50 rounded-full"
                                            title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                </path>
                                            </svg>
                                        </a>
                                        <a href="delete.php?id=<?= $row['id'] ?>"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')"
                                            class="text-red-600 hover:text-red-800 p-2 hover:bg-red-50 rounded-full"
                                            title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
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
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>