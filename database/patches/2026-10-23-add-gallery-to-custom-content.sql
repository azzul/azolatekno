-- Patch SQL: 2026-10-23 - Menambahkan kolom gallery pada tabel custom_content
ALTER TABLE `custom_content` ADD COLUMN `gallery` JSON NULL DEFAULT NULL AFTER `faq`;
