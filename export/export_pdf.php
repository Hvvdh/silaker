<?php
/**
 * SILAKER - Export PDF Page
 */
$pageTitle = 'Export PDF';
require_once __DIR__ . '/../config/auth.php';

$db = db();

// Get filter options
$tahunList = $db->query("SELECT DISTINCT tahun_pelaporan FROM laporan_iuptls ORDER BY tahun_pelaporan DESC")->fetchAll();

// Process export
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipe = sanitize($_POST['tipe'] ?? 'iuptls');
    $tahun = sanitize($_POST['tahun'] ?? date('Y'));
    $semester = sanitize($_POST['semester'] ?? '');

    // Get data based on type
    switch ($tipe) {
        case 'iuptls':
            $where = "WHERE tahun_pelaporan = ?";
            $params = [$tahun];
            if ($semester) {
                $where .= " AND semester = ?";
                $params[] = $semester;
            }
            $stmt = $db->prepare("SELECT * FROM laporan_iuptls $where ORDER BY nama_perusahaan");
            $stmt->execute($params);
            $data = $stmt->fetchAll();
            $title = "Laporan IUPTLS/STL";
            break;
        case 'produksi':
            $where = "WHERE tahun = ?";
            $params = [$tahun];
            $stmt = $db->prepare("SELECT * FROM laporan_produksi $where ORDER BY bulan, nama_perusahaan");
            $stmt->execute($params);
            $data = $stmt->fetchAll();
            $title = "Laporan Produksi Listrik Genset";
            break;
        case 'iujptl':
            $where = "WHERE tahun_pelaporan = ?";
            $params = [$tahun];
            if ($semester) {
                $where .= " AND semester = ?";
                $params[] = $semester;
            }
            $stmt = $db->prepare("SELECT * FROM laporan_iujptl $where ORDER BY nama_perusahaan");
            $stmt->execute($params);
            $data = $stmt->fetchAll();
            $title = "Laporan IUJPTL";
            break;
    }

    // Generate HTML for PDF
    $semesterText = $semester ? "Semester $semester" : "Semester 1 & 2";
    ?>
    <!DOCTYPE html>
    <html>

    <head>
        <meta charset="UTF-8">
        <title>
            <?= $title ?> -
            <?= $tahun ?>
        </title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: Arial, sans-serif;
                font-size: 11px;
                padding: 20px;
            }

            .header {
                text-align: center;
                margin-bottom: 20px;
                border-bottom: 2px solid #1e40af;
                padding-bottom: 15px;
            }

            .header h1 {
                font-size: 16px;
                color: #1e40af;
                margin-bottom: 5px;
            }

            .header h2 {
                font-size: 14px;
                margin-bottom: 5px;
            }

            .header p {
                font-size: 11px;
                color: #666;
            }

            .info {
                margin-bottom: 15px;
            }

            .info p {
                margin-bottom: 3px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
            }

            th,
            td {
                border: 1px solid #ddd;
                padding: 6px 8px;
                text-align: left;
            }

            th {
                background: #1e40af;
                color: white;
                font-size: 10px;
                text-transform: uppercase;
            }

            tr:nth-child(even) {
                background: #f8fafc;
            }

            .footer {
                margin-top: 30px;
                text-align: center;
                font-size: 10px;
                color: #666;
            }

            .footer p {
                margin-bottom: 3px;
            }

            .no-data {
                text-align: center;
                padding: 40px;
                color: #666;
            }

            @media print {
                body {
                    padding: 0;
                }

                .no-print {
                    display: none;
                }
            }
        </style>
    </head>

    <body>
        <div class="header">
            <h1>
                <?= INSTANSI ?>
            </h1>
            <h2>
                <?= $title ?>
            </h2>
            <p>Tahun
                <?= $tahun ?> -
                <?= $semesterText ?>
            </p>
        </div>

        <div class="info">
            <p><strong>Tanggal Export:</strong>
                <?= date('d F Y H:i') ?> WITA
            </p>
            <p><strong>Total Data:</strong>
                <?= count($data) ?> record
            </p>
        </div>

        <?php if (empty($data)): ?>
            <div class="no-data">
                <p>Tidak ada data untuk periode yang dipilih</p>
            </div>
        <?php else: ?>

            <?php if ($tipe === 'iuptls'): ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Perusahaan</th>
                            <th>Nomor IUPTLS</th>
                            <th>Kabupaten/Kota</th>
                            <th>Kapasitas (kVA)</th>
                            <th>Jenis Genset</th>
                            <th>Tanggal Terbit</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($data as $row): ?>
                            <tr>
                                <td>
                                    <?= $no++ ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['nama_perusahaan']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['nomor_iuptls']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['kabupaten_kota']) ?>
                                </td>
                                <td style="text-align: right;">
                                    <?= number_format($row['kapasitas_terpasang'], 2, ',', '.') ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['jenis_genset']) ?>
                                </td>
                                <td>
                                    <?= date('d/m/Y', strtotime($row['tanggal_terbit'])) ?>
                                </td>
                                <td>
                                    <?= ucfirst($row['status_laporan']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php elseif ($tipe === 'produksi'): ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Perusahaan</th>
                            <th>Bulan</th>
                            <th>Produksi (kWh)</th>
                            <th>Pemakaian Sendiri</th>
                            <th>Penjualan</th>
                            <th>Jam Operasi</th>
                            <th>Konsumsi BBM (L)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $namaBulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                        $no = 1;
                        foreach ($data as $row): ?>
                            <tr>
                                <td>
                                    <?= $no++ ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['nama_perusahaan']) ?>
                                </td>
                                <td>
                                    <?= $namaBulan[$row['bulan']] ?>
                                </td>
                                <td style="text-align: right;">
                                    <?= number_format($row['produksi_kwh'], 2, ',', '.') ?>
                                </td>
                                <td style="text-align: right;">
                                    <?= number_format($row['pemakaian_sendiri_kwh'], 2, ',', '.') ?>
                                </td>
                                <td style="text-align: right;">
                                    <?= number_format($row['penjualan_kwh'], 2, ',', '.') ?>
                                </td>
                                <td style="text-align: right;">
                                    <?= number_format($row['jam_operasi'], 1, ',', '.') ?>
                                </td>
                                <td style="text-align: right;">
                                    <?= number_format($row['konsumsi_bbm'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Perusahaan</th>
                            <th>Nomor IUJPTL</th>
                            <th>Jenis Usaha</th>
                            <th>Kualifikasi</th>
                            <th>Tenaga Kerja</th>
                            <th>Nilai Kontrak</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($data as $row): ?>
                            <tr>
                                <td>
                                    <?= $no++ ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['nama_perusahaan']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['nomor_iujptl']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['jenis_usaha']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['kualifikasi']) ?>
                                </td>
                                <td style="text-align: right;">
                                    <?= number_format($row['jumlah_tenaga_kerja']) ?>
                                </td>
                                <td style="text-align: right;">
                                    <?= 'Rp ' . number_format($row['nilai_kontrak_tahun'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

        <?php endif; ?>

        <div class="footer">
            <p>
                <?= APP_NAME ?> -
                <?= APP_FULL_NAME ?>
            </p>
            <p>
                <?= INSTANSI ?>
            </p>
            <p>Dikembangkan oleh:
                <?= PENGEMBANG ?> ©
                <?= TAHUN_PENGEMBANGAN ?>
            </p>
        </div>

        <div class="no-print" style="margin-top: 20px; text-align: center;">
            <button onclick="window.print()"
                style="padding: 10px 20px; background: #1e40af; color: white; border: none; border-radius: 5px; cursor: pointer;">
                Cetak / Simpan PDF
            </button>
            <button onclick="window.close()"
                style="padding: 10px 20px; background: #6b7280; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
                Tutup
            </button>
        </div>
    </body>

    </html>
    <?php
    exit();
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="fade-in">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Export PDF</h1>
        <p class="text-gray-600">Export data laporan ke format PDF</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 max-w-2xl">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                <svg class="w-6 h-6 mr-2 text-red-500" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zM6 20V4h7v5h5v11H6z" />
                </svg>
                Pilih Data untuk Export
            </h3>
        </div>

        <form method="POST" action="" target="_blank" class="p-6 space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Laporan</label>
                <select name="tipe" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                    <option value="iuptls">Laporan IUPTLS/STL</option>
                    <option value="produksi">Laporan Produksi Listrik Genset</option>
                    <option value="iujptl">Laporan IUJPTL</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                    <select name="tahun"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                            <option value="<?= $y ?>">
                                <?= $y ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
                    <select name="semester"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        <option value="">Semua Semester</option>
                        <option value="1">Semester 1 (Jan - Jun)</option>
                        <option value="2">Semester 2 (Jul - Des)</option>
                    </select>
                </div>
            </div>

            <div class="bg-red-50 rounded-lg p-4">
                <p class="text-sm text-red-700">
                    <strong>Petunjuk:</strong> Setelah klik tombol Export, halaman baru akan terbuka.
                    Gunakan tombol "Cetak / Simpan PDF" atau tekan Ctrl+P untuk menyimpan sebagai PDF.
                </p>
            </div>

            <button type="submit"
                class="w-full px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zM6 20V4h7v5h5v11H6z" />
                </svg>
                Export PDF
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>