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
define( 'DB_NAME', 'website2' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         '<+6Cle<5eZ}Nu@6{9T~ND{(m7<dnM#lEiHAtD3W.w-;3e^a:k6DCGz@RG{N;V9^%' );
define( 'SECURE_AUTH_KEY',  '%R3@[ks0t%n$|Q6lx[yr*[5&W-MBwk`;<2EX$_C|1aj@dIVCdlpOU99^y@@HEerE' );
define( 'LOGGED_IN_KEY',    'bT{%k[_U 2Z$7Z7hj:SJO]:dov^E%j273CP}{zrCE/V~}*@fv9rF=*G]X*yi w!$' );
define( 'NONCE_KEY',        'Y[@J;b`#4*5^By8(&_j=P}sx,#RQ?]pU4O`VRX|t7/yl_3)1*A)A*a7T1%:}fC /' );
define( 'AUTH_SALT',        'cDWY,&>g6bmN.Y|B6FpA]wFbmofihY3G~*NaO.U4V}N%C-KcfZ2}?ldEHTI1Oh-F' );
define( 'SECURE_AUTH_SALT', 'wHkF#`%6MWVD60_sXP%p5_a*Q_!@1RB9OD^3F!+l- 4Zyy)=$W8dVh6.?lMI:el_' );
define( 'LOGGED_IN_SALT',   '8F[*C!H`y?tKo#lDWWY4:y@C}.f^N3XD]]A{D5+{`4UopC)%^!v2T-T6G@TgMcP[' );
define( 'NONCE_SALT',       'P0*&M$WNOt vJR;zXdC/~i-s`V.W(dbM]texsS5udc;?Pt|<@Q-w+&an.a7iA;9c' );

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
