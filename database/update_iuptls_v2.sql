-- Migration to update laporan_iuptls table structure
ALTER TABLE laporan_iuptls 
ADD COLUMN nib VARCHAR(50) AFTER nomor_iuptls,
ADD COLUMN jumlah_pembangkit INT DEFAULT 1 AFTER kapasitas_terpasang,
ADD COLUMN sifat_pembangkit VARCHAR(100) AFTER jumlah_pembangkit,
CHANGE COLUMN jenis_genset jenis_bahan_bakar VARCHAR(100),
MODIFY COLUMN tanggal_terbit DATE NULL,
MODIFY COLUMN tanggal_berlaku DATE NULL;
