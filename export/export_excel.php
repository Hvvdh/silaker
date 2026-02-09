<?php
/**
 * SILAKER - Export Excel Page
 */
$pageTitle = 'Export Excel';
require_once __DIR__ . '/../config/auth.php';

$db = db();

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
            $filename = "Laporan_IUPTLS_{$tahun}";
            $headers = [
                'No',
                'Nama Perusahaan',
                'Alamat',
                'Nomor IUPTLS',
                'Tanggal Terbit',
                'Tanggal Berlaku',
                'Kapasitas (kVA)',
                'Jenis Genset',
                'Merk Genset',
                'Lokasi Genset',
                'Kabupaten/Kota',
                'Tahun',
                'Semester',
                'Status',
                'Catatan'
            ];
            break;
        case 'produksi':
            $where = "WHERE tahun = ?";
            $params = [$tahun];
            $stmt = $db->prepare("SELECT * FROM laporan_produksi $where ORDER BY bulan, nama_perusahaan");
            $stmt->execute($params);
            $data = $stmt->fetchAll();
            $filename = "Laporan_Produksi_{$tahun}";
            $headers = [
                'No',
                'Nama Perusahaan',
                'Bulan',
                'Tahun',
                'Semester',
                'Produksi (kWh)',
                'Pemakaian Sendiri (kWh)',
                'Penjualan (kWh)',
                'Jam Operasi',
                'Konsumsi BBM (L)',
                'Jenis BBM',
                'Faktor Kapasitas (%)',
                'Jumlah Pelanggan',
                'Status',
                'Catatan'
            ];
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
            $filename = "Laporan_IUJPTL_{$tahun}";
            $headers = [
                'No',
                'Nama Perusahaan',
                'Alamat',
                'Nomor IUJPTL',
                'Tanggal Terbit',
                'Tanggal Berlaku',
                'Jenis Usaha',
                'Bidang Usaha',
                'Kualifikasi',
                'Jumlah Tenaga Kerja',
                'Nilai Kontrak (Rp)',
                'Jumlah Proyek',
                'Kabupaten/Kota',
                'Tahun',
                'Semester',
                'Status',
                'Catatan'
            ];
            break;
    }

    if ($semester) {
        $filename .= "_Sem{$semester}";
    }
    $filename .= ".xls";

    // Set headers for Excel download
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    // Output Excel content
    echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">';
    echo '<head><meta charset="UTF-8"></head>';
    echo '<body>';

    // Title
    echo '<table>';
    echo '<tr><td colspan="' . count($headers) . '" style="font-size:16pt;font-weight:bold;text-align:center">' . INSTANSI . '</td></tr>';
    echo '<tr><td colspan="' . count($headers) . '" style="font-size:14pt;font-weight:bold;text-align:center">' . ($tipe === 'iuptls' ? 'Laporan IUPTLS/STL' : ($tipe === 'produksi' ? 'Laporan Produksi Listrik Genset' : 'Laporan IUJPTL')) . '</td></tr>';
    echo '<tr><td colspan="' . count($headers) . '" style="text-align:center">Tahun ' . $tahun . ($semester ? ' - Semester ' . $semester : '') . '</td></tr>';
    echo '<tr><td colspan="' . count($headers) . '"></td></tr>';

    // Headers
    echo '<tr>';
    foreach ($headers as $header) {
        echo '<th style="background-color:#1e40af;color:white;font-weight:bold;border:1px solid #000;padding:5px">' . $header . '</th>';
    }
    echo '</tr>';

    // Data rows
    $namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $no = 1;

    foreach ($data as $row) {
        echo '<tr>';
        echo '<td style="border:1px solid #ddd;padding:5px">' . $no++ . '</td>';

        switch ($tipe) {
            case 'iuptls':
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['nama_perusahaan']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['alamat_perusahaan']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['nomor_iuptls']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . $row['tanggal_terbit'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . $row['tanggal_berlaku'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px;text-align:right">' . $row['kapasitas_terpasang'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['jenis_genset']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['merk_genset']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['lokasi_genset']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['kabupaten_kota']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . $row['tahun_pelaporan'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . $row['semester'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . ucfirst($row['status_laporan']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['catatan']) . '</td>';
                break;

            case 'produksi':
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['nama_perusahaan']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . $namaBulan[$row['bulan']] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . $row['tahun'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . $row['semester'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px;text-align:right">' . $row['produksi_kwh'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px;text-align:right">' . $row['pemakaian_sendiri_kwh'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px;text-align:right">' . $row['penjualan_kwh'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px;text-align:right">' . $row['jam_operasi'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px;text-align:right">' . $row['konsumsi_bbm'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['jenis_bbm']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px;text-align:right">' . $row['faktor_kapasitas'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px;text-align:right">' . $row['jumlah_pelanggan'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . ucfirst($row['status_laporan']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['catatan']) . '</td>';
                break;

            case 'iujptl':
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['nama_perusahaan']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['alamat_perusahaan']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['nomor_iujptl']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . $row['tanggal_terbit'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . $row['tanggal_berlaku'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['jenis_usaha']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['bidang_usaha']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['kualifikasi']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px;text-align:right">' . $row['jumlah_tenaga_kerja'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px;text-align:right">' . $row['nilai_kontrak_tahun'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px;text-align:right">' . $row['jumlah_proyek_tahun'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['kabupaten_kota']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . $row['tahun_pelaporan'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . $row['semester'] . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . ucfirst($row['status_laporan']) . '</td>';
                echo '<td style="border:1px solid #ddd;padding:5px">' . htmlspecialchars($row['catatan']) . '</td>';
                break;
        }
        echo '</tr>';
    }

    // Footer
    echo '<tr><td colspan="' . count($headers) . '"></td></tr>';
    echo '<tr><td colspan="' . count($headers) . '">Tanggal Export: ' . date('d F Y H:i') . ' WITA</td></tr>';
    echo '<tr><td colspan="' . count($headers) . '">' . APP_NAME . ' - ' . APP_FULL_NAME . '</td></tr>';
    echo '</table>';
    echo '</body></html>';
    exit();
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="fade-in">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Export Excel</h1>
        <p class="text-gray-600">Export data laporan ke format Excel</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 max-w-2xl">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                <svg class="w-6 h-6 mr-2 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zM6 20V4h7v5h5v11H6z" />
                </svg>
                Pilih Data untuk Export
            </h3>
        </div>

        <form method="POST" action="" class="p-6 space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Laporan</label>
                <select name="tipe" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <option value="iuptls">Laporan IUPTLS/STL</option>
                    <option value="produksi">Laporan Produksi Listrik Genset</option>
                    <option value="iujptl">Laporan IUJPTL</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                    <select name="tahun"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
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
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        <option value="">Semua Semester</option>
                        <option value="1">Semester 1 (Jan - Jun)</option>
                        <option value="2">Semester 2 (Jul - Des)</option>
                    </select>
                </div>
            </div>

            <div class="bg-green-50 rounded-lg p-4">
                <p class="text-sm text-green-700">
                    <strong>Info:</strong> File Excel akan langsung terdownload setelah klik tombol Export.
                    File dapat dibuka dengan Microsoft Excel, LibreOffice Calc, atau Google Sheets.
                </p>
            </div>

            <button type="submit"
                class="w-full px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors shadow-md flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Download Excel
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>