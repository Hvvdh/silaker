-- Add jenis_laporan column to laporan_iuptls table
ALTER TABLE laporan_iuptls 
ADD COLUMN jenis_laporan VARCHAR(20) NOT NULL DEFAULT 'IUPTLS' AFTER id;

-- Index for faster filtering
ALTER TABLE laporan_iuptls ADD INDEX idx_jenis_laporan (jenis_laporan);
