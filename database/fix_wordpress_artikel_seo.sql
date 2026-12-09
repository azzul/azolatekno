-- =============================================================================
-- AZOLATEKNO WORDPRESS (/artikel/) TECHNICAL SEO FIX PATCH
-- Database Target: azolatek_wordpress
-- Cara Pakai: Buka phpMyAdmin -> Pilih database `azolatek_wordpress` -> Tab SQL -> Paste & Go
-- =============================================================================

-- 1. Hapus Tag kalimat panjang (salah input copy-paste) dan Tag lama bekas Merpati Trans (Sewa Mobil)
DELETE FROM `wp_term_relationships` WHERE `term_taxonomy_id` IN (6, 7, 8, 9, 10, 11, 12, 13, 14, 146, 147);
DELETE FROM `wp_term_taxonomy` WHERE `term_id` IN (6, 7, 8, 9, 10, 11, 12, 13, 14, 146, 147);
DELETE FROM `wp_terms` WHERE `term_id` IN (6, 7, 8, 9, 10, 11, 12, 13, 14, 146, 147);

-- 2. Perbaiki Broken Internal Link di dalam artikel yang masih mengarah ke artikel yang sudah di-Trash
UPDATE `wp_posts`
SET `post_content` = REPLACE(
    REPLACE(`post_content`, 'https://azolatekno.com/artikel/jasa-pembuatan-website-solo-terbaik-seo/', 'https://azolatekno.com/jasa-pembuatan-web-solo'),
    'https://azolatekno.com/artikel/jasa-pembuatan-website-solo-terbaik-seo', 'https://azolatekno.com/jasa-pembuatan-web-solo'
)
WHERE `post_content` LIKE '%jasa-pembuatan-website-solo-terbaik-seo%';

UPDATE `wp_posts`
SET `post_content` = REPLACE(
    REPLACE(`post_content`, 'https://azolatekno.com/artikel/promo-invoice-generator-online-gratis-indo/', 'https://azolatekno.com/tools/invoice-generator-online-gratis-pdf'),
    'https://azolatekno.com/artikel/promo-invoice-generator-online-gratis-indo', 'https://azolatekno.com/tools/invoice-generator-online-gratis-pdf'
)
WHERE `post_content` LIKE '%promo-invoice-generator-online-gratis-indo%';

-- 3. Tambahkan Redirect 301 di plugin Redirection untuk 2 artikel yang dihapus ke Trash & Tag kalimat panjang
INSERT INTO `wp_redirection_items` (`url`, `match_url`, `match_data`, `regex`, `position`, `last_count`, `last_access`, `group_id`, `status`, `action_type`, `action_code`, `action_data`, `match_type`, `title`)
VALUES
('/artikel/jasa-pembuatan-website-solo-terbaik-seo', '/artikel/jasa-pembuatan-website-solo-terbaik-seo', NULL, 0, 10, 0, NOW(), 1, 'enabled', 'url', 301, 'https://azolatekno.com/jasa-pembuatan-web-solo', 'url', 'Redirect Artikel Web Solo Trash ke Laravel'),
('/artikel/promo-invoice-generator-online-gratis-indo', '/artikel/promo-invoice-generator-online-gratis-indo', NULL, 0, 11, 0, NOW(), 1, 'enabled', 'url', 301, 'https://azolatekno.com/tools/invoice-generator-online-gratis-pdf', 'url', 'Redirect Artikel Invoice Trash ke Laravel');

-- 4. Update Rank Math Sitemap Options: Matikan page-sitemap.xml (7 halaman redirect menu) & authors_sitemap
UPDATE `wp_options`
SET `option_value` = REPLACE(
    REPLACE(
        REPLACE(`option_value`, '"pt_page_sitemap";s:2:"on"', '"pt_page_sitemap";s:3:"off"'),
        '"authors_sitemap";s:2:"on"', '"authors_sitemap";s:3:"off"'
    ),
    '"tax_post_tag_sitemap";s:2:"on"', '"tax_post_tag_sitemap";s:3:"off"'
)
WHERE `option_name` = 'rank-math-options-sitemap';

-- 5. Update Rank Math Titles Options: Ubah Tag Archives dari index menjadi noindex (mengatasi Tag Bloat 180+ tag)
UPDATE `wp_options`
SET `option_value` = REPLACE(
    `option_value`,
    's:19:"tax_post_tag_robots";a:1:{i:0;s:5:"index";}',
    's:19:"tax_post_tag_robots";a:1:{i:0;s:7:"noindex";}'
)
WHERE `option_name` = 'rank-math-options-titles';

-- 6. Nonaktifkan Mobile Redirect pada plugin AMP & bersihkan log error inspeksi API Rank Math
UPDATE `wp_options`
SET `option_value` = REPLACE(`option_value`, 's:15:"mobile_redirect";b:1;', 's:15:"mobile_redirect";b:0;')
WHERE `option_name` = 'amp-options';

DELETE FROM `wp_options` WHERE `option_name` = 'rankmath_google_api_failed_attempts_data';
TRUNCATE TABLE `wp_rank_math_404_logs`;
