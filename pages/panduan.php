<?php
/**
 * SILAKER - Panduan Penggunaan
 */
$pageTitle = 'Panduan Penggunaan';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="fade-in">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Panduan Penggunaan</h1>
        <p class="text-gray-600">Petunjuk lengkap penggunaan aplikasi SILAKER</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Navigation -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sticky top-24">
                <nav class="space-y-1">
                    <a href="#daftar"
                        class="block px-4 py-2 text-primary-700 bg-primary-50 rounded-lg font-medium">Pendaftaran
                        Akun</a>
                    <a href="#master"
                        class="block px-4 py-2 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg">Data
                        Master</a>
                    <a href="#lapor"
                        class="block px-4 py-2 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg">Cara
                        Pelaporan</a>
                    <a href="#admin"
                        class="block px-4 py-2 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg">Kontak
                        Admin</a>
                </nav>
            </div>
        </div>

        <!-- Content -->
        <div class="lg:col-span-3 space-y-8">

            <!-- Pendaftaran -->
            <section id="daftar" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 scroll-mt-24">
                <div class="flex items-center mb-4">
                    <div
                        class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-4 text-blue-600 font-bold">
                        1</div>
                    <h2 class="text-xl font-bold text-gray-800">Pendaftaran Akun</h2>
                </div>
                <div class="prose max-w-none text-gray-600 space-y-4">
                    <p>Sebelum dapat menyampaikan laporan, perusahaan wajib memiliki akun pengguna yang terverifikasi.
                    </p>
                    <ol class="list-decimal pl-5 space-y-2">
                        <li>Buka halaman <strong>Registrasi</strong> melalui tombol "Daftar Sekarang" di halaman login.
                        </li>
                        <li>Isi formulir pendaftaran dengan data diri dan perusahaan yang valid.</li>
                        <li>Setelah mendaftar, akun Anda akan berstatus <strong>Pending</strong>.</li>
                        <li>Tunggu proses verifikasi oleh Admin Dinas (biasanya 1x24 jam kerja).</li>
                        <li>Jika disetujui, Anda dapat login menggunakan email dan password yang didaftarkan.</li>
                    </ol>
                </div>
            </section>

            <!-- Data Master -->
            <section id="master" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 scroll-mt-24">
                <div class="flex items-center mb-4">
                    <div
                        class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-4 text-green-600 font-bold">
                        2</div>
                    <h2 class="text-xl font-bold text-gray-800">Melengkapi Data Master</h2>
                </div>
                <div class="prose max-w-none text-gray-600 space-y-4">
                    <p>Lengkapi data master agar tidak perlu mengisi ulang informasi yang sama berulang kali saat
                        pelaporan.</p>
                    <ul class="list-disc pl-5 space-y-2">
                        <li>
                            <strong>Data Perusahaan:</strong> Isi profil perusahaan, alamat, NIB, NPWP, dan Penanggung
                            Jawab pada menu <em>Data Master > Data Perusahaan</em>.
                        </li>
                        <li>
                            <strong>Data Tenaga Teknik:</strong> Daftarkan personil teknik yang dimiliki beserta
                            sertifikat kompetensinya pada menu <em>Data Master > Data Tenaga Teknik</em>.
                        </li>
                        <li>
                            <strong>Data SLO:</strong> Simpan data Sertifikat Laik Operasi (SLO) instalasi Anda pada
                            menu <em>Data Master > Data SLO</em>.
                        </li>
                    </ul>
                </div>
            </section>

            <!-- Pelaporan -->
            <section id="lapor" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 scroll-mt-24">
                <div class="flex items-center mb-4">
                    <div
                        class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-4 text-purple-600 font-bold">
                        3</div>
                    <h2 class="text-xl font-bold text-gray-800">Cara Menyampaikan Laporan</h2>
                </div>
                <div class="prose max-w-none text-gray-600 space-y-4">
                    <p>Pilih jenis laporan yang sesuai di menu sidebar bagian <strong>Pelaporan</strong>.</p>

                    <h3 class="font-semibold text-gray-800 mt-4">A. Laporan IUPTLS / STL</h3>
                    <ul class="list-disc pl-5 space-y-1">
                        <li>Pilih menu <strong>Laporan IUPTLS</strong> atau <strong>Laporan STL</strong>.</li>
                        <li>Klik tombol <strong>+ Tambah Laporan</strong>.</li>
                        <li>Isi detail genset/pembangkit, lokasi, dan status operasional.</li>
                        <li>Simpan laporan. Admin akan memverifikasi laporan Anda.</li>
                    </ul>

                    <h3 class="font-semibold text-gray-800 mt-4">B. Laporan Produksi Listrik</h3>
                    <ul class="list-disc pl-5 space-y-1">
                        <li>Pilih menu <strong>Produksi Listrik Genset</strong>.</li>
                        <li>Laporan ini bersifat bulanan.</li>
                        <li>Isi data produksi kWh, pemakaian BBM, dan jam operasi mesin.</li>
                    </ul>
                </div>
            </section>

            <!-- Kontak Admin -->
            <section id="admin" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 scroll-mt-24">
                <div class="flex items-center mb-4">
                    <div
                        class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mr-4 text-red-600 font-bold">
                        4</div>
                    <h2 class="text-xl font-bold text-gray-800">Bantuan & Kontak Admin</h2>
                </div>
                <div class="prose max-w-none text-gray-600 space-y-4">
                    <p>Jika mengalami kendala teknis atau memiliki pertanyaan seputar aplikasi, silakan hubungi admin
                        kami:</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                        <div class="flex items-center p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">WhatsApp Admin
                                </h3>
                                <p class="text-lg font-bold text-gray-800">0812-3456-7890</p>
                                <p class="text-xs text-gray-500">Senin - Jumat (08:00 - 16:00)</p>
                            </div>
                        </div>

                        <div class="flex items-center p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Email Support
                                </h3>
                                <p class="text-lg font-bold text-gray-800">support.esdm@kalsel.go.id</p>
                                <p class="text-xs text-gray-500">Respon maksimal 1x24 Jam</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<script>
    // Simple smooth scroll and active state toggler
    document.querySelectorAll('nav a').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });

            // Update active state
            document.querySelectorAll('nav a').forEach(a => {
                a.classList.remove('bg-primary-50', 'text-primary-700', 'font-medium');
                a.classList.add('text-gray-600');
            });
            this.classList.add('bg-primary-50', 'text-primary-700', 'font-medium');
            this.classList.remove('text-gray-600');
        });
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>