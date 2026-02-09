-- Tabel Data Perusahaan
CREATE TABLE IF NOT EXISTS data_perusahaan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama_perusahaan VARCHAR(150) NOT NULL,
    alamat TEXT,
    nib VARCHAR(50),
    npwp VARCHAR(50),
    email_perusahaan VARCHAR(100),
    no_telepon_perusahaan VARCHAR(20),
    penanggung_jawab VARCHAR(100),
    jabatan_penanggung_jawab VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel Tenaga Teknik
CREATE TABLE IF NOT EXISTS tenaga_teknik (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama VARCHAR(100) NOT NULL,
    nik VARCHAR(20),
    jabatan VARCHAR(100),
    no_sertifikat VARCHAR(100),
    bidang_kompetensi VARCHAR(100),
    level_kualifikasi VARCHAR(50),
    tgl_berlaku_sertifikat DATE,
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
