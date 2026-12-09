-- Azolatekno: kolom baru untuk halaman custom (keyword utama, keyword sampingan, daftar isi, FAQ).
-- JALANKAN LEBIH DULU, sebelum 2026-10-14-semua-perubahan.sql. Cukup SEKALI (menjalankan ulang akan error
-- "Duplicate column name", itu tanda kolom sudah ada dan aman diabaikan).
-- Backup database production dulu.

SET NAMES utf8mb4;

ALTER TABLE custom_content
    ADD COLUMN keyword_utama VARCHAR(190) NULL AFTER keyword,
    ADD COLUMN keyword_sampingan TEXT NULL AFTER keyword_utama,
    ADD COLUMN tampilkan_daftar_isi TINYINT(1) NOT NULL DEFAULT 1 AFTER keyword_sampingan,
    ADD COLUMN faq LONGTEXT NULL AFTER tampilkan_daftar_isi;

-- Isi awal dari kolom keyword lama: kata pertama jadi keyword utama, sisanya keyword sampingan.
UPDATE custom_content SET
    keyword_utama = TRIM(SUBSTRING_INDEX(keyword, ',', 1)),
    keyword_sampingan = NULLIF(TRIM(SUBSTRING(keyword, LENGTH(SUBSTRING_INDEX(keyword, ',', 1)) + 2)), '')
WHERE keyword_utama IS NULL AND keyword IS NOT NULL AND keyword <> '';
