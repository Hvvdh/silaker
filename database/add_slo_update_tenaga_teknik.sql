-- Tabel Data SLO
CREATE TABLE IF NOT EXISTS data_slo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    no_slo VARCHAR(100) NOT NULL,
    penerbit_slo VARCHAR(150),
    tgl_sertifikat DATE,
    berlaku_sampai DATE,
    kapasitas VARCHAR(50),
    tegangan VARCHAR(50),
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Drop NIK from Tenaga Teknik
ALTER TABLE tenaga_teknik DROP COLUMN nik;
