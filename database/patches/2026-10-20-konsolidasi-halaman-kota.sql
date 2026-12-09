-- Azolatekno: Konsolidasi Halaman Kota Solo Raya (2026-10-20)
-- Mengalihkan 6 halaman kota ke pilar utama /jasa-pembuatan-web-solo
-- Menghilangkan isu doorway pages & menyatukan seluruh otoritas halaman ke Solo.

SET NAMES utf8mb4;

UPDATE custom_content 
SET isi = REPLACE(
    isi, 
    '<h2>Wilayah Layanan di Solo Raya</h2>\n<p>Selain Kota Solo, kami melayani bisnis di seluruh Solo Raya. Kantor kami berada di Jaten, Karanganyar, tidak jauh dari Kota Solo. Setiap wilayah punya halaman khusus: <a href="/jasa-pembuatan-website-karanganyar">Karanganyar</a>, <a href="/jasa-pembuatan-website-sukoharjo">Sukoharjo</a>, <a href="/jasa-pembuatan-website-wonogiri">Wonogiri</a>, <a href="/jasa-pembuatan-website-sragen">Sragen</a>, <a href="/jasa-pembuatan-website-boyolali">Boyolali</a>, dan <a href="/jasa-pembuatan-website-klaten">Klaten</a>.</p>',
    '<h2>Wilayah Layanan di Seluruh Solo Raya</h2>\n<p>Selain Kota Solo (Surakarta), layanan jasa pembuatan website kami menjangkau seluruh kabupaten di Solo Raya: <strong>Karanganyar</strong>, <strong>Sukoharjo</strong>, <strong>Wonogiri</strong>, <strong>Sragen</strong>, <strong>Boyolali</strong>, dan <strong>Klaten</strong>. Kantor kami berbasis di Jaten, Karanganyar, sehingga koordinasi, konsultasi tatap muka maupun online dapat dilakukan dengan sangat cepat dan fleksibel untuk para pelaku usaha di wilayah Solo Raya.</p>'
)
WHERE slug_content = 'jasa-pembuatan-web-solo';
