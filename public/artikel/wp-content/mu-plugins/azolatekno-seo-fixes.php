<?php
/**
 * Plugin Name: Azolatekno Technical SEO & Cron Fixes (MU-Plugin)
 * Description: Memperbaiki Tag Bloat (noindex tag & author archives), mematikan AMP & redirect ?amp=1 ke canonical, membersihkan page-sitemap.xml dari halaman redirect menu, memperbaiki broken internal link, serta mencegah Fatal Error PHPMailer\mail() pada wp-cron.php di PHP 8.4.
 * Version: 2026.11.23.v1
 * Author: Azolatekno Engineering
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. CEGAH FATAL ERROR PHPMailer\mail() PADA WP-CRON DI SERVER CPANEL (PHP 8.4)
 * Di server hosting yang menonaktifkan fungsi native mail(), PHPMailer akan mengalami
 * Uncaught Error: Call to undefined function PHPMailer\PHPMailer\mail() yang menghentikan wp-cron.php.
 */
add_filter(
	'pre_wp_mail',
	function ( $return, $atts ) {
		if ( ! function_exists( 'mail' ) ) {
			return true;
		}
		return $return;
	},
	10,
	2
);

/**
 * 2. REDIRECT 301 UNTUK ?amp=1, ARTIKEL TRASH, DAN TAG KALIMAT PANJANG (FALLBACK PHP)
 */
add_action(
	'template_redirect',
	function () {
		// Redirect 301 semua request dengan query ?amp atau ?amp=1 ke URL canonical bersih
		if ( isset( $_GET['amp'] ) ) {
			$clean_url = remove_query_arg( 'amp' );
			wp_redirect( $clean_url, 301 );
			exit;
		}

		$req_uri  = isset( $_SERVER['REQUEST_URI'] ) ? strtok( wp_unslash( $_SERVER['REQUEST_URI'] ), '?' ) : '';
		$rel_path = trim( preg_replace( '#^/artikel/#i', '', $req_uri ), '/' );

		$redirect_map = array(
			'jasa-pembuatan-website-solo-terbaik-seo'    => 'https://azolatekno.com/jasa-pembuatan-web-solo',
			'promo-invoice-generator-online-gratis-indo' => 'https://azolatekno.com/tools/invoice-generator-online-gratis-pdf',
			'beranda'                                    => 'https://azolatekno.com/',
			'model'                                      => 'https://azolatekno.com/layanan',
			'tentang-kami'                               => 'https://azolatekno.com/about-us',
			'pricelist'                                  => 'https://azolatekno.com/pricelist',
			'testimonial'                                => 'https://azolatekno.com/testimonial',
			'informasi'                                  => 'https://azolatekno.com/informasi-penting',
			'artikel'                                    => 'https://azolatekno.com/artikel/',
		);

		if ( isset( $redirect_map[ $rel_path ] ) ) {
			wp_redirect( $redirect_map[ $rel_path ], 301 );
			exit;
		}

		if (
			strpos( $rel_path, 'tag/kombinasi-kode-promo-jagoan-hosting-' ) === 0 ||
			strpos( $rel_path, 'tag/kompetisinya-jauh-lebih-rendah-' ) === 0
		) {
			wp_redirect( home_url( '/kode-promo-jagoan-hosting-terbaru-diskon-10/' ), 301 );
			exit;
		}
	},
	1
);

/**
 * 3. PAKSA NOINDEX, FOLLOW PADA HALAMAN TAG, AUTHOR, & HALAMAN MENU REDIRECT
 * Mencegah 180+ halaman Tag (/artikel/tag/...) membanjiri indeks Google sebagai thin content.
 */
add_filter(
	'rank_math/frontend/robots',
	function ( $robots ) {
		if ( is_tag() || is_author() || is_search() || is_page( array( 12, 35, 47, 49, 51, 65, 112 ) ) ) {
			$robots['index']  = 'noindex';
			$robots['follow'] = 'follow';
		}
		return $robots;
	},
	99
);

/**
 * 4. BERSIHKAN SITEMAP RANK MATH DARI PAGE REDIRECT, TAG, DAN AUTHOR
 * Memastikan /artikel/sitemap_index.xml hanya memuat post-sitemap.xml dan category-sitemap.xml.
 */
add_filter(
	'rank_math/sitemap/exclude_post_type',
	function ( $exclude, $post_type ) {
		if ( 'page' === $post_type ) {
			return true;
		}
		return $exclude;
	},
	10,
	2
);

add_filter(
	'rank_math/sitemap/exclude_taxonomy',
	function ( $exclude, $taxonomy ) {
		if ( 'post_tag' === $taxonomy ) {
			return true;
		}
		return $exclude;
	},
	10,
	2
);

add_filter( 'rank_math/sitemap/include_authors', '__return_false' );

/**
 * 4B. UBAH LINK MENU NAVIGASI WORDPRESS AGAR LANGSUNG KE URL CANONICAL LARAVEL (TANPA LEWAT REDIRECT 301)
 * Menghilangkan 6 link redirect 301 (/artikel/beranda/, /artikel/model/, dll.) di setiap halaman artikel.
 */
add_filter(
	'nav_menu_link_attributes',
	function ( $atts ) {
		if ( empty( $atts['href'] ) ) {
			return $atts;
		}
		$direct_map = array(
			'https://azolatekno.com/artikel/beranda/'      => 'https://azolatekno.com/',
			'https://azolatekno.com/artikel/model/'        => 'https://azolatekno.com/layanan',
			'https://azolatekno.com/artikel/tentang-kami/' => 'https://azolatekno.com/about-us',
			'https://azolatekno.com/artikel/pricelist/'    => 'https://azolatekno.com/pricelist',
			'https://azolatekno.com/artikel/testimonial/'  => 'https://azolatekno.com/testimonial',
			'https://azolatekno.com/artikel/informasi/'    => 'https://azolatekno.com/informasi-penting',
			'https://azolatekno.com/artikel/artikel/'      => 'https://azolatekno.com/artikel/',
		);
		if ( isset( $direct_map[ $atts['href'] ] ) ) {
			$atts['href'] = $direct_map[ $atts['href'] ];
		}
		return $atts;
	},
	20
);

/**
 * 4C. PERBAIKI JUDUL GANDA (DUPLICATE TITLE) PADA HALAMAN UTAMA /artikel/
 */
add_filter(
	'rank_math/frontend/title',
	function ( $title ) {
		if ( is_home() || is_front_page() ) {
			return 'Artikel Web Development, SEO, AI & Keamanan Digital | Azolatekno';
		}
		return $title;
	},
	20
);

/**
 * 5. MIGRASI & PEMBERSIHAN DATABASE OTOMATIS (JALAN SEKALI SAJA SAAT DEPLOY)
 */
add_action(
	'init',
	function () {
		$fix_version = '2026.11.23.v1';
		if ( get_option( 'azolatekno_seo_fix_version' ) === $fix_version ) {
			return;
		}

		global $wpdb;

		// A. Nonaktifkan plugin AMP (amp/amp.php) agar tidak memecah canonical ke ?amp=1
		$active_plugins = get_option( 'active_plugins', array() );
		if ( is_array( $active_plugins ) ) {
			$new_plugins = array_values( array_diff( $active_plugins, array( 'amp/amp.php' ) ) );
			if ( count( $new_plugins ) !== count( $active_plugins ) ) {
				update_option( 'active_plugins', $new_plugins );
			}
		}

		// B. Perbarui pengaturan Rank Math Titles & Meta (Tag = noindex, Author = noindex, Knowledge Graph = Azolatekno)
		$rm_titles = get_option( 'rank-math-options-titles', array() );
		if ( is_array( $rm_titles ) ) {
			$rm_titles['tax_post_tag_custom_robots'] = 'on';
			$rm_titles['tax_post_tag_robots']        = array( 'noindex' );
			$rm_titles['author_custom_robots']       = 'on';
			$rm_titles['author_robots']              = array( 'noindex' );
			$rm_titles['knowledgegraph_type']        = 'company';
			$rm_titles['knowledgegraph_name']        = 'Azolatekno';
			$rm_titles['url']                        = 'https://azolatekno.com';
			$rm_titles['local_business_type']        = 'ProfessionalService';
			update_option( 'rank-math-options-titles', $rm_titles );
		}

		// C. Perbarui pengaturan Rank Math Sitemap (Matikan page-sitemap, post_tag-sitemap, author-sitemap)
		$rm_sitemap = get_option( 'rank-math-options-sitemap', array() );
		if ( is_array( $rm_sitemap ) ) {
			$rm_sitemap['pt_page_sitemap']      = 'off';
			$rm_sitemap['tax_post_tag_sitemap'] = 'off';
			$rm_sitemap['authors_sitemap']      = 'off';
			$rm_sitemap['pt_post_sitemap']      = 'on';
			$rm_sitemap['tax_category_sitemap'] = 'on';
			update_option( 'rank-math-options-sitemap', $rm_sitemap );
		}

		// D. Hapus Tag kalimat panjang (salah input) & Tag lama bekas Merpati Trans (Sewa Mobil)
		$bad_term_ids = array( 6, 7, 8, 9, 10, 11, 12, 13, 14, 146, 147 );
		foreach ( $bad_term_ids as $term_id ) {
			wp_delete_term( (int) $term_id, 'post_tag' );
		}

		// E. Perbaiki broken internal link di dalam artikel yang masih menunjuk ke artikel Trash
		$wpdb->query(
			"UPDATE {$wpdb->posts}
			 SET post_content = REPLACE(
			     REPLACE(post_content, 'https://azolatekno.com/artikel/jasa-pembuatan-website-solo-terbaik-seo/', 'https://azolatekno.com/jasa-pembuatan-web-solo'),
			     'https://azolatekno.com/artikel/jasa-pembuatan-website-solo-terbaik-seo', 'https://azolatekno.com/jasa-pembuatan-web-solo'
			 )
			 WHERE post_content LIKE '%jasa-pembuatan-website-solo-terbaik-seo%'"
		);

		$wpdb->query(
			"UPDATE {$wpdb->posts}
			 SET post_content = REPLACE(
			     REPLACE(post_content, 'https://azolatekno.com/artikel/promo-invoice-generator-online-gratis-indo/', 'https://azolatekno.com/tools/invoice-generator-online-gratis-pdf'),
			     'https://azolatekno.com/artikel/promo-invoice-generator-online-gratis-indo', 'https://azolatekno.com/tools/invoice-generator-online-gratis-pdf'
			 )
			 WHERE post_content LIKE '%promo-invoice-generator-online-gratis-indo%'"
		);

		// F. Tambahkan rule redirect 301 ke tabel wp_redirection_items jika tabelnya tersedia
		$redirection_table = $wpdb->prefix . 'redirection_items';
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $redirection_table ) ) === $redirection_table ) {
			$redirects_to_ensure = array(
				'/artikel/jasa-pembuatan-website-solo-terbaik-seo'     => 'https://azolatekno.com/jasa-pembuatan-web-solo',
				'/artikel/jasa-pembuatan-website-solo-terbaik-seo/'    => 'https://azolatekno.com/jasa-pembuatan-web-solo',
				'/artikel/promo-invoice-generator-online-gratis-indo'  => 'https://azolatekno.com/tools/invoice-generator-online-gratis-pdf',
				'/artikel/promo-invoice-generator-online-gratis-indo/' => 'https://azolatekno.com/tools/invoice-generator-online-gratis-pdf',
			);
			foreach ( $redirects_to_ensure as $source_url => $target_url ) {
				$exists = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$redirection_table} WHERE url = %s LIMIT 1", $source_url ) );
				if ( ! $exists ) {
					$wpdb->insert(
						$redirection_table,
						array(
							'url'         => $source_url,
							'match_url'   => rtrim( $source_url, '/' ),
							'regex'       => 0,
							'position'    => 10,
							'last_count'  => 0,
							'last_access' => current_time( 'mysql' ),
							'group_id'    => 1,
							'status'      => 'enabled',
							'action_type' => 'url',
							'action_code' => 301,
							'action_data' => $target_url,
							'match_type'  => 'url',
							'title'       => 'Auto Redirect Artikel Trash ke Laravel',
						)
					);
				}
			}
		}

		// G. Bersihkan antrean error Google API Rank Math & invalidate cache sitemap Rank Math
		delete_option( 'rankmath_google_api_failed_attempts_data' );
		if ( class_exists( '\RankMath\Sitemap\Cache' ) && method_exists( '\RankMath\Sitemap\Cache', 'invalidate_storage' ) ) {
			\RankMath\Sitemap\Cache::invalidate_storage();
		}

		update_option( 'azolatekno_seo_fix_version', $fix_version, true );
	},
	20
);
