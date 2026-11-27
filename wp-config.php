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
define( 'DB_NAME', 'burgbox' );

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
define( 'AUTH_KEY',         'R@w:9$Q2P9:>6i1J+O{tdJ#W[W5Zh{7WF1N{4c<E+zNN[v}9TB:]<VJA6OX6HCV%' );
define( 'SECURE_AUTH_KEY',  'G*|s)gO 7cphp#K&`/x9>Hc_6mK{9zniwdyw(O:oy7u78p67|Fv@|yXsBl<];86v' );
define( 'LOGGED_IN_KEY',    '}&!#c^AF`sNh!.mW7Ri4Ua6%.{y.oL7fV*_vn*LcA>A+N2kIA2>5[*OfI Vq 7ja' );
define( 'NONCE_KEY',        '{+uUJ/H-j>d=-dQUQwOzXr%?dIn1Mv?7Lvm{;(r&D4O}3J23)oIw>:1k7!dmJ^I1' );
define( 'AUTH_SALT',        ';*:Kj06:TT7==<}bnTi bHZ:xrLW|D}f yyutu#jG/(EY#MJ7`+O:6/;`Y@Pq3C.' );
define( 'SECURE_AUTH_SALT', '3>DK[a>@U.7C91(0C2,K=qdM{s2-W8Fq2cYQ:}%gf ;!11{~!WLw$(Z;3gAJaEgy' );
define( 'LOGGED_IN_SALT',   'fWmO}.15)c3doblJ>X/9)-u0:rj6;jzy3eh6:;VN`kDelsz<6%&0v=M{u~&ZFi;+' );
define( 'NONCE_SALT',       '6d:`N)H7ZSY<$uAq+e/Dcp//%m^BBrY y=Tq.}l@e.<oUF;*criz},<zxw]hWGOo' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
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
$table_prefix = 'burgBox_';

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
