<?php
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
define( 'DB_NAME', 'c-man' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define('WP_MEMORY_LIMIT', '1024M');
define( 'AUTH_KEY',         '-mPMwhKf1|V-/Id#ku#)2V~,EKR##ef[3B~y=*Zb|v$d?6dKTEziSIH,<0LGyiC6' );
define( 'SECURE_AUTH_KEY',  'fp`,[7~u]xR0uqA -%dH7%l&BO8RJ3)~4FB&7@|R_gr#l_kHxWm)0&va5b6rTdi:' );
define( 'LOGGED_IN_KEY',    ',Z,0,mV=TK-F}(rq7jP^dNNwe5cx%4  >G=,2XU@</U):ED?@MH%~aAP44=+M-#{' );
define( 'NONCE_KEY',        'KX1@3%P{dCrA]LOKUg5L+p64%O7Be.`qSH;yMMcGi$unTdBWpn,^%J@&oKODK(n8' );
define( 'AUTH_SALT',        '+zk3U)2@3|3e4c&GK<y2En#,w)`A[=vQ4%=.8Z9r}fv!Tqf^QeIT_;$+e^Bss2/z' );
define( 'SECURE_AUTH_SALT', 'C6?xXc4^8:^c`zf~cXQ_{(%iomz-HK@~oXfr&G?` CL8xmP)iQIX?`P1]rMtwai*' );
define( 'LOGGED_IN_SALT',   ']J,Cl7E]Y. ULZC,}fSF~P)p`pU]Rd7&Z =n<<) !4G8t<)c|^p+OW%Y[bo{*#{|' );
define( 'NONCE_SALT',       'r_wqB!]%m,3J,gEZID~&12GQ|_Q44]1(#x]!XA.4>:w o7Eo[QarN)l#k0x!s}mV' );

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
