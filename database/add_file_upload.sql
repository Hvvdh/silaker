-- ============================================
-- SILAKER - Database Update for File Upload
-- Run this in phpMyAdmin after initial setup
-- ============================================

-- Add file upload columns to laporan_iuptls
ALTER TABLE laporan_iuptls 
ADD COLUMN file_laporan VARCHAR(255) DEFAULT NULL AFTER catatan,
ADD COLUMN file_original_name VARCHAR(255) DEFAULT NULL AFTER file_laporan;

-- Add file upload columns to laporan_produksi
ALTER TABLE laporan_produksi 
ADD COLUMN file_laporan VARCHAR(255) DEFAULT NULL AFTER catatan,
ADD COLUMN file_original_name VARCHAR(255) DEFAULT NULL AFTER file_laporan;

-- Add file upload columns to laporan_iujptl
ALTER TABLE laporan_iujptl 
ADD COLUMN file_laporan VARCHAR(255) DEFAULT NULL AFTER catatan,
ADD COLUMN file_original_name VARCHAR(255) DEFAULT NULL AFTER file_laporan;
