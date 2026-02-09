<?php
/**
 * SILAKER - Sistem Informasi Laporan Ketenagalistrikan
 * Configuration File
 */

// Prevent direct access
if (!defined('SILAKER')) {
    define('SILAKER', true);
}

// Application Info
define('APP_NAME', 'PELAPORAN USAHA KETENAGALISTRIKAN KALIMANTAN SELATAN');
define('APP_FULL_NAME', 'Sistem Informasi Laporan Usaha Ketenagalistrikan');
define('APP_VERSION', '1.0.0');
define('INSTANSI', 'Dinas Energi dan Sumber Daya Mineral Provinsi Kalimantan Selatan');
define('PENGEMBANG', 'Seksi Pengawasan dan Pengendalian Ketenagalistrikan');
define('TAHUN_PENGEMBANGAN', '2026');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'silaker_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Base URL - adjust according to your setup
define('BASE_URL', '/silaker');

// Timezone
date_default_timezone_set('Asia/Makassar');

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Upload Configuration
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5MB
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

// Pagination
define('ITEMS_PER_PAGE', 10);

// Period Configuration
function getSemesterLabel($semester)
{
    return $semester == '1' ? 'Semester 1 (Jan-Jun)' : 'Semester 2 (Jul-Des)';
}

function getCurrentSemester()
{
    $month = (int) date('n');
    return $month <= 6 ? '1' : '2';
}

function getCurrentYear()
{
    return (int) date('Y');
}

// Status Labels
function getStatusLabel($status)
{
    $labels = [
        'draft' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">Draft</span>',
        'submitted' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">Diajukan</span>',
        'verified' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">Terverifikasi</span>',
        'rejected' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">Ditolak</span>'
    ];
    return $labels[$status] ?? $status;
}

// Format Currency
function formatRupiah($number)
{
    return 'Rp ' . number_format($number, 0, ',', '.');
}

// Format Number
function formatNumber($number, $decimals = 2)
{
    return number_format($number, $decimals, ',', '.');
}

// Kabupaten/Kota di Kalimantan Selatan
function getKabupatenKota()
{
    return [
        'Banjarmasin',
        'Banjarbaru',
        'Kabupaten Banjar',
        'Kabupaten Barito Kuala',
        'Kabupaten Hulu Sungai Selatan',
        'Kabupaten Hulu Sungai Tengah',
        'Kabupaten Hulu Sungai Utara',
        'Kabupaten Kotabaru',
        'Kabupaten Tabalong',
        'Kabupaten Tanah Bumbu',
        'Kabupaten Tanah Laut',
        'Kabupaten Tapin',
        'Kabupaten Balangan'
    ];
}
