-- Mengganti tautan internal yang tertulis http://localhost/azolatekno/public/... menjadi tautan relatif (/).
-- Jalankan di database PRODUCTION SETELAH 2026-10-06-merge-pages.sql dan 2026-10-06-expand-pages.sql.
-- Aman dijalankan berulang kali.

UPDATE custom_content SET isi = REPLACE(REPLACE(isi, 'http://localhost/azolatekno/public/', '/'), 'http://localhost/azolatekno/public', '/') WHERE isi LIKE '%localhost/azolatekno/public%';
UPDATE produk SET long_desc = REPLACE(REPLACE(long_desc, 'http://localhost/azolatekno/public/', '/'), 'http://localhost/azolatekno/public', '/') WHERE long_desc LIKE '%localhost/azolatekno/public%';
