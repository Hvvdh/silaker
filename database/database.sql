-- ============================================
-- SILAKER - Sistem Informasi Laporan Ketenagalistrikan
-- Database Schema
-- Dinas ESDM Provinsi Kalimantan Selatan
-- ============================================

CREATE DATABASE IF NOT EXISTS silaker_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE silaker_db;

-- ============================================
-- Tabel Users
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    no_telepon VARCHAR(20),
    instansi VARCHAR(150),
    role ENUM('admin', 'operator', 'viewer') DEFAULT 'operator',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Tabel Laporan IUPTLS/STL (Izin Usaha Penyediaan Tenaga Listrik Sementara)
-- ============================================
CREATE TABLE IF NOT EXISTS laporan_iuptls (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama_perusahaan VARCHAR(150) NOT NULL,
    alamat_perusahaan TEXT NOT NULL,
    nomor_iuptls VARCHAR(100) NOT NULL,
    tanggal_terbit DATE NOT NULL,
    tanggal_berlaku DATE NOT NULL,
    kapasitas_terpasang DECIMAL(15,2) NOT NULL COMMENT 'dalam kVA',
    jenis_genset VARCHAR(100),
    merk_genset VARCHAR(100),
    lokasi_genset TEXT,
    kabupaten_kota VARCHAR(100),
    tahun_pelaporan YEAR NOT NULL,
    semester ENUM('1', '2') NOT NULL COMMENT '1=Jan-Jun, 2=Jul-Des',
    status_laporan ENUM('draft', 'submitted', 'verified', 'rejected') DEFAULT 'draft',
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Tabel Laporan Produksi Listrik Genset
-- ============================================
CREATE TABLE IF NOT EXISTS laporan_produksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    iuptls_id INT,
    nama_perusahaan VARCHAR(150) NOT NULL,
    bulan TINYINT NOT NULL COMMENT '1-12',
    tahun YEAR NOT NULL,
    semester ENUM('1', '2') NOT NULL,
    produksi_kwh DECIMAL(15,2) NOT NULL COMMENT 'dalam kWh',
    pemakaian_sendiri_kwh DECIMAL(15,2) DEFAULT 0,
    penjualan_kwh DECIMAL(15,2) DEFAULT 0,
    jam_operasi DECIMAL(10,2) COMMENT 'dalam jam',
    konsumsi_bbm DECIMAL(15,2) COMMENT 'dalam liter',
    jenis_bbm VARCHAR(50),
    faktor_kapasitas DECIMAL(5,2) COMMENT 'dalam persen',
    jumlah_pelanggan INT DEFAULT 0,
    status_laporan ENUM('draft', 'submitted', 'verified', 'rejected') DEFAULT 'draft',
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (iuptls_id) REFERENCES laporan_iuptls(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- Tabel Laporan IUJPTL (Izin Usaha Jasa Penunjang Tenaga Listrik)
-- ============================================
CREATE TABLE IF NOT EXISTS laporan_iujptl (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama_perusahaan VARCHAR(150) NOT NULL,
    alamat_perusahaan TEXT NOT NULL,
    nomor_iujptl VARCHAR(100) NOT NULL,
    tanggal_terbit DATE NOT NULL,
    tanggal_berlaku DATE NOT NULL,
    jenis_usaha VARCHAR(150) NOT NULL COMMENT 'Konsultansi, Pembangunan, Pemasangan, dll',
    bidang_usaha VARCHAR(150),
    kualifikasi VARCHAR(100),
    jumlah_tenaga_kerja INT,
    nilai_kontrak_tahun DECIMAL(20,2) COMMENT 'dalam Rupiah',
    jumlah_proyek_tahun INT,
    kabupaten_kota VARCHAR(100),
    tahun_pelaporan YEAR NOT NULL,
    semester ENUM('1', '2') NOT NULL,
    status_laporan ENUM('draft', 'submitted', 'verified', 'rejected') DEFAULT 'draft',
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Insert Default Admin User
-- Password: admin123
-- ============================================
INSERT INTO users (nama_lengkap, email, password, role, instansi) VALUES 
('Administrator', 'admin@esdm.kalselprov.go.id', '$2y$10$xLJhK9v5K8YnYhK9xLJhK.QnYhK9xLJhK9v5K8YnYhK9xLJhKQnYh', 'admin', 'Dinas ESDM Prov. Kalsel'),
('Admin', 'admin@admin.com', '$2y$10$xLJhK9v5K8YnYhK9xLJhK.QnYhK9xLJhK9v5K8YnYhK9xLJhKQnYh', 'admin', 'Dinas ESDM Prov. Kalsel');

-- ============================================
-- Sample Data untuk Testing
-- ============================================
INSERT INTO laporan_iuptls (user_id, nama_perusahaan, alamat_perusahaan, nomor_iuptls, tanggal_terbit, tanggal_berlaku, kapasitas_terpasang, jenis_genset, merk_genset, lokasi_genset, kabupaten_kota, tahun_pelaporan, semester, status_laporan) VALUES
(1, 'PT. Energi Mandiri', 'Jl. A. Yani No. 123, Banjarmasin', 'IUPTLS/001/2024', '2024-01-15', '2029-01-15', 500.00, 'Diesel', 'Caterpillar', 'Kawasan Industri Banjarmasin', 'Banjarmasin', 2024, '1', 'verified'),
(1, 'CV. Listrik Sejahtera', 'Jl. Veteran No. 45, Banjarbaru', 'IUPTLS/002/2024', '2024-02-20', '2029-02-20', 250.00, 'Diesel', 'Cummins', 'Komplek Perkantoran Banjarbaru', 'Banjarbaru', 2024, '1', 'submitted');
