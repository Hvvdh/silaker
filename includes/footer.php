</div>
</main>
</div>

<!-- Overlay for mobile sidebar -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden lg:hidden"></div>

<!-- Footer -->
<footer class="lg:ml-64 bg-white border-t border-gray-200 mt-auto">
    <div class="px-6 py-4">
        <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-600">
            <div class="text-center md:text-left mb-2 md:mb-0">
                <p class="font-medium text-gray-800">
                    <?= APP_NAME ?> -
                    <?= APP_FULL_NAME ?>
                </p>
                <p>
                    <?= INSTANSI ?>
                </p>
            </div>
            <div class="text-center md:text-right">
                <p>Dikembangkan oleh:</p>
                <p class="font-medium text-primary-700">
                    <?= PENGEMBANG ?>
                </p>
                <p>©
                    <?= TAHUN_PENGEMBANGAN ?> - Hak Cipta Dilindungi
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- Custom JavaScript -->
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
<script>
    // Sidebar Toggle
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    sidebarToggle?.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
        sidebarOverlay.classList.toggle('hidden');
    });

    sidebarOverlay?.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        sidebarOverlay.classList.add('hidden');
    });

    // User Menu Dropdown
    const userMenuBtn = document.getElementById('userMenuBtn');
    const userMenuDropdown = document.getElementById('userMenuDropdown');

    userMenuBtn?.addEventListener('click', () => {
        userMenuDropdown.classList.toggle('hidden');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!userMenuBtn?.contains(e.target) && !userMenuDropdown?.contains(e.target)) {
            userMenuDropdown?.classList.add('hidden');
        }
    });
</script>
</body>

</html>