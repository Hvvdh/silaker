<?php
/**
 * SILAKER - Dashboard Page
 */
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../config/auth.php';

// Get statistics
$db = db();

// Setup filter for non-admins
$where = "";
$params = [];
if (!isAdmin()) {
    $where = " WHERE user_id = ?";
    $params = [$currentUser['id']];
}

// Total IUPTLS
$iuptlsWhere = $where ? $where . " AND jenis_laporan = 'IUPTLS'" : " WHERE jenis_laporan = 'IUPTLS'";
$stmtIuptls = $db->prepare("SELECT COUNT(*) as total FROM laporan_iuptls" . $iuptlsWhere);
$stmtIuptls->execute($params);
$totalIuptls = $stmtIuptls->fetch()['total'];

// Total STL
$stlWhere = $where ? $where . " AND jenis_laporan = 'STL'" : " WHERE jenis_laporan = 'STL'";
$stmtStl = $db->prepare("SELECT COUNT(*) as total FROM laporan_iuptls" . $stlWhere);
$stmtStl->execute($params);
$totalStl = $stmtStl->fetch()['total'];

// Total Produksi
$stmtProduksi = $db->prepare("SELECT COUNT(*) as total, SUM(produksi_kwh) as total_kwh FROM laporan_produksi" . $where);
$stmtProduksi->execute($params);
$produksiData = $stmtProduksi->fetch();
$totalProduksi = $produksiData['total'];
$totalKwh = $produksiData['total_kwh'] ?? 0;

// Total IUJPTL
$stmtIujptl = $db->prepare("SELECT COUNT(*) as total FROM laporan_iujptl" . $where);
$stmtIujptl->execute($params);
$totalIujptl = $stmtIujptl->fetch()['total'];

// Total Kapasitas Terpasang
$stmtKapasitas = $db->prepare("SELECT SUM(kapasitas_terpasang) as total FROM laporan_iuptls" . $where);
$stmtKapasitas->execute($params);
$totalKapasitas = $stmtKapasitas->fetch()['total'] ?? 0;

// Total Tenaga Teknik
$stmtTeknik = $db->prepare("SELECT COUNT(*) as total FROM tenaga_teknik" . $where);
$stmtTeknik->execute($params);
$totalTeknik = $stmtTeknik->fetch()['total'];

// Total SLO
$stmtSlo = $db->prepare("SELECT COUNT(*) as total FROM data_slo" . $where);
$stmtSlo->execute($params);
$totalSlo = $stmtSlo->fetch()['total'];

// Recent IUPTLS
$stmtRecent = $db->prepare("SELECT * FROM laporan_iuptls" . $where . " ORDER BY created_at DESC LIMIT 5");
$stmtRecent->execute($params);
$recentIuptls = $stmtRecent->fetchAll();

// Chart data - Produksi per bulan
$currentYear = date('Y');
$chartParams = array_merge([$currentYear], $params);
$chartWhere = " WHERE tahun = ?" . (isAdmin() ? "" : " AND user_id = ?");

$stmtChart = $db->prepare("
    SELECT bulan, SUM(produksi_kwh) as total 
    FROM laporan_produksi 
    $chartWhere
    GROUP BY bulan 
    ORDER BY bulan
");
$stmtChart->execute($chartParams);
$chartData = $stmtChart->fetchAll();

$months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$produksiPerBulan = array_fill(0, 12, 0);
foreach ($chartData as $row) {
    $produksiPerBulan[$row['bulan'] - 1] = (float) $row['total'];
}

// Status Laporan Distribution
$stmtStatus = $db->prepare("
    SELECT status_laporan, COUNT(*) as count 
    FROM laporan_iuptls 
    $where
    GROUP BY status_laporan
");
$stmtStatus->execute($params);
$statusData = $stmtStatus->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<!-- Dashboard Content -->
<div class="fade-in">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
        <p class="text-gray-600">Selamat datang Sahabat Listrik,
            <?= htmlspecialchars($currentUser['name']) ?>!
        </p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total IUPTLS -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Total IUPTLS</p>
                    <h3 class="text-3xl font-bold text-gray-800">
                        <?= number_format($totalIuptls) ?>
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">Laporan IUPTLS</p>
                </div>
                <div class="w-14 h-14 stat-blue rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total STL -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Total STL</p>
                    <h3 class="text-3xl font-bold text-gray-800">
                        <?= number_format($totalStl) ?>
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">Laporan STL</p>
                </div>
                <div class="w-14 h-14 stat-purple rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Produksi -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Total Produksi</p>
                    <h3 class="text-3xl font-bold text-gray-800">
                        <?= formatNumber($totalKwh / 1000, 1) ?>
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">MWh tahun ini</p>
                </div>
                <div class="w-14 h-14 stat-green rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Kapasitas Terpasang -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Kapasitas Terpasang</p>
                    <h3 class="text-3xl font-bold text-gray-800">
                        <?= formatNumber($totalKapasitas, 0) ?>
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">kVA total</p>
                </div>
                <div class="w-14 h-14 stat-yellow rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total IUJPTL -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Total IUJPTL</p>
                    <h3 class="text-3xl font-bold text-gray-800">
                        <?= number_format($totalIujptl) ?>
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">Jasa penunjang</p>
                </div>
                <div class="w-14 h-14 stat-purple rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Tenaga Teknik -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Tenaga Teknik</p>
                    <h3 class="text-3xl font-bold text-gray-800">
                        <?= number_format($totalTeknik) ?>
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">Personil terdaftar</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total SLO -->
        <div class="bg-white rounded-xl shadow-sm p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Data SLO</p>
                    <h3 class="text-3xl font-bold text-gray-800">
                        <?= number_format($totalSlo) ?>
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">Sertifikat Laik Operasi</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Produksi Chart -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Produksi Listrik Genset
                    <?= $currentYear ?>
                </h3>
                <span class="text-sm text-gray-500">dalam kWh</span>
            </div>
            <div class="h-72">
                <canvas id="produksiChart"></canvas>
            </div>
        </div>

        <!-- Status Distribution -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Status Laporan IUPTLS</h3>
            <div class="h-72">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Reports & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent IUPTLS -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800">Laporan IUPTLS Terbaru</h3>
                    <a href="<?= BASE_URL ?>/pages/iuptls/list.php"
                        class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                        Lihat Semua →
                    </a>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 text-left">
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Perusahaan</th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">No. IUPTLS</th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Kapasitas</th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if (empty($recentIuptls)): ?>
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    Belum ada data laporan
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentIuptls as $row): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-gray-800">
                                            <?= htmlspecialchars($row['nama_perusahaan']) ?>
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            <?= htmlspecialchars($row['kabupaten_kota']) ?>
                                        </p>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        <?= htmlspecialchars($row['nomor_iuptls']) ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        <?= formatNumber($row['kapasitas_terpasang'], 0) ?> kVA
                                    </td>
                                    <td class="px-6 py-4">
                                        <?= getStatusLabel($row['status_laporan']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
            <div class="space-y-3">
                <a href="<?= BASE_URL ?>/pages/iuptls/create.php"
                    class="flex items-center p-4 bg-primary-50 hover:bg-primary-100 rounded-lg transition-colors group">
                    <div
                        class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">Tambah IUPTLS/STL</p>
                        <p class="text-xs text-gray-500">Buat laporan izin baru</p>
                    </div>
                </a>

                <a href="<?= BASE_URL ?>/pages/produksi/create.php"
                    class="flex items-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition-colors group">
                    <div
                        class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">Tambah Produksi</p>
                        <p class="text-xs text-gray-500">Laporan produksi bulanan</p>
                    </div>
                </a>

                <a href="<?= BASE_URL ?>/pages/iujptl/create.php"
                    class="flex items-center p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors group">
                    <div
                        class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">Tambah IUJPTL</p>
                        <p class="text-xs text-gray-500">Laporan jasa penunjang</p>
                    </div>
                </a>


            </div>
        </div>
    </div>
</div>

<!-- Chart.js Scripts -->
<script>
    // Produksi Chart
    const produksiCtx = document.getElementById('produksiChart').getContext('2d');
    new Chart(produksiCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($months) ?>,
            datasets: [{
                label: 'Produksi (kWh)',
                data: <?= json_encode($produksiPerBulan) ?>,
                backgroundColor: 'rgba(30, 64, 175, 0.8)',
                borderColor: 'rgba(30, 64, 175, 1)',
                borderWidth: 1,
                borderRadius: 6,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    // Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    const statusLabels = ['Draft', 'Diajukan', 'Terverifikasi', 'Ditolak'];
    const statusColors = ['#9ca3af', '#fbbf24', '#10b981', '#ef4444'];
    const statusValues = [0, 0, 0, 0];

    <?php foreach ($statusData as $status): ?>
                                <?php if ($status['status_laporan'] === 'draft'): ?> statusValues[0] = <?= $status['count'] ?>; <?php endif; ?>
                                <?php if ($status['status_laporan'] === 'submitted'): ?> statusValues[1] = <?= $status['count'] ?>; <?php endif; ?>
                                <?php if ($status['status_laporan'] === 'verified'): ?> statusValues[2] = <?= $status['count'] ?>; <?php endif; ?>
                                <?php if ($status['status_laporan'] === 'rejected'): ?> statusValues[3] = <?= $status['count'] ?>; <?php endif; ?>
    <?php endforeach; ?>

    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusValues,
                backgroundColor: statusColors,
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            },
            cutout: '65%'
        }
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>