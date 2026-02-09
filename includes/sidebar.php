<?php
/**
 * SILAKER - Sidebar Navigation
 */
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$currentDir = basename(dirname($_SERVER['PHP_SELF']));

function isActive($page, $dir = null)
{
    global $currentPage, $currentDir;
    if ($dir) {
        return $currentDir === $dir ? 'active' : '';
    }
    return $currentPage === $page ? 'active' : '';
}
?>
<!-- Sidebar -->
<aside id="sidebar"
    class="fixed left-0 top-24 bottom-0 w-64 bg-white shadow-lg transform -translate-x-full lg:translate-x-0 transition-transform duration-300 z-40 overflow-y-auto">
    <nav class="py-4">
        <!-- Dashboard -->
        <a href="<?= BASE_URL ?>/pages/dashboard.php"
            class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:text-primary-700 transition-colors <?= isActive('dashboard') ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="font-medium">Dashboard</span>
        </a>

        <!-- Data Master -->
        <div class="my-4 px-6">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Data Master</p>
        </div>

        <!-- Data Perusahaan -->
        <a href="<?= BASE_URL ?>/pages/perusahaan/index.php"
            class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:text-primary-700 transition-colors <?= isActive('index', 'perusahaan') ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <span class="font-medium">Data Perusahaan</span>
        </a>

        <!-- Tenaga Teknik -->
        <a href="<?= BASE_URL ?>/pages/tenaga_teknik/list.php"
            class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:text-primary-700 transition-colors <?= isActive('list', 'tenaga_teknik') ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span class="font-medium">Data Tenaga Teknik</span>
        </a>

        <!-- Data SLO -->
        <a href="<?= BASE_URL ?>/pages/slo/list.php"
            class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:text-primary-700 transition-colors <?= isActive('list', 'slo') ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="font-medium">Data SLO</span>
        </a>

        <!-- Divider -->
        <div class="my-4 px-6">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pelaporan</p>
        </div>

        <!-- IUPTLS/STL -->
        <!-- IUPTLS -->
        <a href="<?= BASE_URL ?>/pages/iuptls/list.php?type=iuptls"
            class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:text-primary-700 transition-colors <?= (isActive('list', 'iuptls') && ($_GET['type'] ?? 'iuptls') == 'iuptls') ? 'active' : '' ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span class="font-medium">Laporan IUPTLS</span>
        </a>

        <!-- STL -->
        <a href="<?= BASE_URL ?>/pages/iuptls/list.php?type=stl"
            class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:text-primary-700 transition-colors <?= (isActive('list', 'iuptls') && ($_GET['type'] ?? '') == 'stl') ? 'active' : '' ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            <span class="font-medium">Laporan STL</span>
        </a>

        <!-- Produksi Listrik -->
        <a href="<?= BASE_URL ?>/pages/produksi/list.php"
            class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:text-primary-700 transition-colors <?= isActive('list', 'produksi') ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            <span class="font-medium">Produksi Listrik Genset</span>
        </a>

        <!-- IUJPTL -->
        <a href="<?= BASE_URL ?>/pages/iujptl/list.php"
            class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:text-primary-700 transition-colors <?= isActive('list', 'iujptl') ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <span class="font-medium">Laporan IUJPTL</span>
        </a>

        <!-- Divider -->
        <div class="my-4 px-6">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Lainnya</p>
        </div>

        <!-- Kontak -->
        <a href="<?= BASE_URL ?>/pages/kontak.php"
            class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:text-primary-700 transition-colors <?= isActive('kontak') ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <span class="font-medium">Kontak Kami</span>
        </a>

        <!-- Panduan -->
        <a href="<?= BASE_URL ?>/pages/panduan.php"
            class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:text-primary-700 transition-colors <?= isActive('panduan') ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <span class="font-medium">Panduan Penggunaan</span>
        </a>

        <?php if (isAdmin()): ?>
            <!-- Admin Menu -->
            <div class="my-4 px-6">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Admin</p>
            </div>

            <a href="<?= BASE_URL ?>/pages/admin/users.php"
                class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:text-primary-700 transition-colors <?= isActive('users') ?>">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                </svg>
                <span class="font-medium">Manajemen User</span>
            </a>
        <?php endif; ?>
    </nav>
</aside>

<!-- Main Content Area -->
<main class="flex-1 lg:ml-64 min-h-screen">
    <div class="p-6">