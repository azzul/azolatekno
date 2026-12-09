<?php
define( 'WP_CACHE', true );


/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'azolatek_wordpress' );

/** Database username */
define( 'DB_USER', 'azolatek_wp' );

/** Database password */
define( 'DB_PASSWORD', 'Azolatekno@123_4' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '444<z<(`[8UvW%Nt<dhooPSbq,O,+oQ&C$A{p3_aTmdgrFg@4Ic[0YY<]NLc6Qg^' );
define( 'SECURE_AUTH_KEY',  'W@Y*WPPVd-xOxg>Sw2VUbD^uNsov%eW:wV2HHe+(Vt4).s]bv>e[EuI2GjLBEQ3|' );
define( 'LOGGED_IN_KEY',    '^n,O~FN2i4~`v:7-** P^[f.J9=|2`mzW_0Rh]T|/h+&=0cL~lhg]|=ls.zC:5WN' );
define( 'NONCE_KEY',        'Az5`(9]vf9+y:|.-m>3QGfb~J1,4TTu{x=mc0q?5;o*,2q.c?I6r]I!G*/<kT*jt' );
define( 'AUTH_SALT',        'Bu8z%L-*#;N~GlWvmuYCyprg3lVHzYfX!{0=ri6eFZE8U1rLGJ[vy!Rj8%bVfH=)' );
define( 'SECURE_AUTH_SALT', 'v]vU7(Or{d0FjsQg, ?5e<@3t,LzN0d=-9OwYhj%^39rlxdr/q?C%?ZrTM<K!p%D' );
define( 'LOGGED_IN_SALT',   'Icp}%kl<5R%)Q=aE5kWlH2LCmT0cm-V{4r,ieaDFN=x1&/R.J;d Quz~ V,4ihJZ' );
define( 'NONCE_SALT',       'R=9WBE>o-#j}h}*lCk_-o=5|gaG&e8:=tX8QXo].g<Je#P#=fg5WYNR;C3M^ lNd' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
