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
define( 'DB_NAME', 'docketryuiassessment_db' );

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
define( 'AUTH_KEY',         '5s(_W@8,<(&jM3d}g(b`mgk|RzRgcs;D#l}{dES%:^yyzl.sX5vydilbOE)OH]QT' );
define( 'SECURE_AUTH_KEY',  '0B.b:qft*%<L&m:+K)e+u<c_Z2v/Nj+)WL:Vf[;Nzfqd1=]=n3$Prx4]rMZ6t+~r' );
define( 'LOGGED_IN_KEY',    'yI 5.?2!!%L^$#1%w1b<F6pw}+V`%dVTr~OJ<KKX!|)-Haun#]Xgsj3oj|wO]pBX' );
define( 'NONCE_KEY',        '7wQcd#RM*14bENum?H89|6*[@{,Z,jrI_6S5eOsMW[9J*e<<iViUf`.KQTVJq+UF' );
define( 'AUTH_SALT',        'hy18IUOt8-ng)dElX%q-S1*W32_,zE8k!yAuGsPcpO%95oZn&2 [Z`<a8)AL)+v$' );
define( 'SECURE_AUTH_SALT', '%|;1KLrT)LS!g0Ul371CWi/xpFn/D.Pj#e^JXUUlYz+cCouyIpU?A.HC0p qrENi' );
define( 'LOGGED_IN_SALT',   'm^Ethg[Vz>S6Z)t)|aFUI,/]U-045Y, o{g#ff8am=;g sp.[5S#_G]r_@p<uI^T' );
define( 'NONCE_SALT',       'HeR!59`Wvp;0XBcUCZk_h[674oa`3Y#?uA9xZ{@hJLq&6Blefo~E=5DwAy>cG=qg' );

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
