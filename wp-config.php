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
define( 'DB_NAME', 'mywordpress' );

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
define( 'AUTH_KEY',         'gr-3! n7uTz$3d@+3RFf6GG+z&6,P?9RsM/^t|(_T{O?lMB:#Ae&xJ0ly({3JhB+' );
define( 'SECURE_AUTH_KEY',  'NjnfFleqHF6[TSy^A[}>{o7x1A``{{dAH|eflUVJN@m5MyHE^{1knO@$VI7;nRga' );
define( 'LOGGED_IN_KEY',    'oMf3@r]!.}?UOJWPN/sRKm4(XrHE.[+|sT;bBp/M6@WmgS41J^AD^75wLhI+RjBm' );
define( 'NONCE_KEY',        '.+k:V=_BLaq+p5u8?niY(mrP`y:DnT?EjAEQD3ef,)ltd1V!gb:uvnzDwE,v!8>}' );
define( 'AUTH_SALT',        '6ZISgJbAZWd:L/;]jd#dGrvwvki01/>gfiKj;=`V~#{,qF2O5MuuP`y>[2Hj5b0E' );
define( 'SECURE_AUTH_SALT', 'en1S}Wg?koy91(Tz$w59`*r|1Lp&6@#3ogxUuLh*@:M+sj t)ll|^(,n0pPko>M6' );
define( 'LOGGED_IN_SALT',   'WD1]9C`uyRVM(xRM9gr/BJ+!|W+HkPLcgYd<b$^?hAG+ ^z>Y0vbLxZeHj=Gr>+P' );
define( 'NONCE_SALT',       ':dTYtNP@sidz?ZLw;zGq?@mh1jic<FNr#+H^Y:sdxJjVQYO=aK$q0aZ:vD$smxsp' );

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



define('WPFC_CLEAR_CACHE_AFTER_THEME_UPDATE', true);
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
