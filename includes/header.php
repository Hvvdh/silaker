<?php
/**
 * SILAKER - Header Include
 */
require_once __DIR__ . '/../config/auth.php';
requireLogin();
$currentUser = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="SILAKER - Sistem Informasi Laporan Ketenagalistrikan Dinas ESDM Provinsi Kalimantan Selatan">
    <title>
        <?= $pageTitle ?? APP_NAME ?> -
        <?= APP_FULL_NAME ?>
    </title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e'
                        }
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Chart.js for Dashboard -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom Styles -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .sidebar-link.active {
            background-color: rgba(30, 64, 175, 0.1);
            color: #1e40af;
            border-right: 3px solid #1e40af;
        }

        .sidebar-link:hover {
            background-color: rgba(30, 64, 175, 0.05);
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">
    <!-- Top Header -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-r from-sky-500 to-blue-600 text-white shadow-lg">
        <div class="flex items-center justify-between px-4 py-3">
            <!-- Logo & Title -->
            <div class="flex items-center space-x-4">
                <button id="sidebarToggle" class="lg:hidden p-2 rounded-lg hover:bg-primary-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div class="flex items-center space-x-3">
                    <div
                        class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-md overflow-hidden">
                        <img src="<?= BASE_URL ?>/assets/img/logokalsel.png" alt="Logo"
                            class="w-10 h-10 object-contain">
                    </div>
                    <div class="hidden sm:block">
                        <h1 class="text-xl font-bold tracking-wide">
                            <?= APP_NAME ?>
                        </h1>
                        <p class="text-xs text-primary-200">
                            <?= APP_FULL_NAME ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- User Menu -->
            <div class="flex items-center space-x-4">
                <div class="hidden md:block text-right">
                    <p class="text-sm font-medium">
                        <?= htmlspecialchars($currentUser['name']) ?>
                    </p>
                    <p class="text-xs text-primary-200">
                        <?= ucfirst($currentUser['role']) ?>
                    </p>
                </div>
                <div class="relative" x-data="{ open: false }">
                    <button id="userMenuBtn"
                        class="flex items-center space-x-2 bg-primary-600 hover:bg-primary-500 rounded-full px-3 py-2 transition-colors">
                        <div
                            class="w-8 h-8 rounded-full flex items-center justify-center overflow-hidden border border-primary-400">
                            <?php if (!empty($currentUser['foto'])): ?>
                                <img src="<?= BASE_URL ?>/assets/uploads/profiles/<?= htmlspecialchars($currentUser['foto']) ?>"
                                    alt="Profile" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full bg-white flex items-center justify-center">
                                    <span class="text-primary-700 font-bold text-sm">
                                        <?= strtoupper(substr($currentUser['name'], 0, 1)) ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <svg class="w-4 h-4 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div id="userMenuDropdown"
                        class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
                        <a href="<?= BASE_URL ?>/pages/profile.php"
                            class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Profil
                        </a>
                        <hr class="my-2">
                        <a href="<?= BASE_URL ?>/logout.php"
                            class="flex items-center px-4 py-2 text-red-600 hover:bg-red-50">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sub Header - Instansi -->
        <div class="bg-primary-800 px-4 py-2 text-center">
            <p class="text-sm text-yellow-300 font-bold uppercase tracking-wider">
                <?= INSTANSI ?>
            </p>
        </div>
    </header>

    <!-- Sidebar & Main Content Wrapper -->
    <div class="flex pt-24">