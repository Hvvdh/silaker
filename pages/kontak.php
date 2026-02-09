<?php
/**
 * SILAKER - Kontak Page
 */
$pageTitle = 'Kontak Kami';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="fade-in">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Kontak Kami</h1>
        <p class="text-gray-600">Hubungi kami untuk informasi lebih lanjut</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Contact Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Main Info Card -->
            <div class="bg-white rounded-xl shadow-sm p-8 border border-gray-100">
                <div class="flex items-center mb-6">
                    <div class="w-16 h-16 bg-primary-100 rounded-xl flex items-center justify-center mr-4">
                        <svg class="w-8 h-8 text-primary-700" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">
                            <?= INSTANSI ?>
                        </h2>
                        <p class="text-gray-600">
                            <?= PENGEMBANG ?>
                        </p>
                    </div>
                </div>

                <div class="space-y-4">
                    <!-- Address -->
                    <div class="flex items-start p-4 bg-gray-50 rounded-lg">
                        <div
                            class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-1">Alamat Kantor</h3>
                            <p class="text-gray-600">Jl. Pangeran Suriansyah No.7, Loktabat Utara, Kec. Banjarbaru Utara
                            </p>
                            <p class="text-gray-600">Kota Banjar Baru, Kalimantan Selatan</p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="flex items-start p-4 bg-gray-50 rounded-lg">
                        <div
                            class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-1">Telepon</h3>
                            <p class="text-gray-600">(0511) 4772479</p>
                            <p class="text-gray-600">(0511) ext 4772227</p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="flex items-start p-4 bg-gray-50 rounded-lg">
                        <div
                            class="w-10 h-10 bg-yellow-500 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-1">Email</h3>
                            <p class="text-gray-600">sekretariat.desdmprovkalsel@gmail.com</p>
                            <p class="text-gray-600">sekretwasdal@gmail.com</p>
                        </div>
                    </div>

                    <!-- Website -->
                    <div class="flex items-start p-4 bg-gray-50 rounded-lg">
                        <div
                            class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-1">Website</h3>
                            <a href="https://esdm.kalselprov.go.id" target="_blank"
                                class="text-primary-600 hover:text-primary-700">
                                https://esdm.kalselprov.go.id
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                <div class="p-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">Lokasi Kantor</h3>
                </div>
                <div class="h-64 bg-gray-200">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3983.0891372736!2d114.59123517489454!3d-3.3191739965406854!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2de4209a6d9a6c29%3A0x5f13439d26f3e95a!2sDinas%20ESDM%20Provinsi%20Kalimantan%20Selatan!5e0!3m2!1sen!2sid!4v1706000000000!5m2!1sen!2sid"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-6">
            <!-- Operating Hours -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Jam Operasional
                </h3>
                <div class="space-y-2">
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-600">Senin - Kamis</span>
                        <span class="font-medium text-gray-800">08:00 - 16:00</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-600">Jumat</span>
                        <span class="font-medium text-gray-800">08:00 - 11:30</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-gray-600">Sabtu - Minggu</span>
                        <span class="font-medium text-red-500">Tutup</span>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                    </svg>
                    Link Terkait
                </h3>
                <div class="space-y-2">
                    <a href="https://kalselprov.go.id" target="_blank"
                        class="block p-3 bg-gray-50 rounded-lg hover:bg-primary-50 hover:text-primary-700 transition-colors">
                        Pemerintah Provinsi Kalsel
                    </a>
                    <a href="https://esdm.go.id" target="_blank"
                        class="block p-3 bg-gray-50 rounded-lg hover:bg-primary-50 hover:text-primary-700 transition-colors">
                        Kementerian ESDM RI
                    </a>
                    <a href="https://djk.esdm.go.id" target="_blank"
                        class="block p-3 bg-gray-50 rounded-lg hover:bg-primary-50 hover:text-primary-700 transition-colors">
                        Ditjen Ketenagalistrikan
                    </a>
                </div>
            </div>

            <!-- App Info -->
            <div class="bg-gradient-to-br from-primary-700 to-primary-800 rounded-xl shadow-sm p-6 text-white">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-white rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-7 h-7 text-primary-700" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg">
                            <?= APP_NAME ?>
                        </h3>
                        <p class="text-primary-200 text-sm">v
                            <?= APP_VERSION ?>
                        </p>
                    </div>
                </div>
                <p class="text-primary-100 text-sm mb-4">
                    <?= APP_FULL_NAME ?>
                </p>
                <div class="pt-4 border-t border-primary-600">
                    <p class="text-primary-200 text-xs">Dikembangkan oleh:</p>
                    <p class="text-white text-sm font-medium">
                        <?= PENGEMBANG ?>
                    </p>
                    <p class="text-primary-200 text-xs mt-1">©
                        <?= TAHUN_PENGEMBANGAN ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>