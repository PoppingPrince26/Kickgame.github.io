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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         'OybMa-DWJd(SU_-(fIwZx*w!Qs)L)1vD}GgM<W[[J{ar)[}&xc>BgY=o]FHHGQr.' );
define( 'SECURE_AUTH_KEY',  'W~tIp:hvwv6kJ*5Hv6+n{i5)1%uE=jEhBfF*_ayw72;y^n~=$U:F~Mi9m%`8y8%U' );
define( 'LOGGED_IN_KEY',    'q-:OtPxdkf!(W59L6WLo@yu2RNp9P*o#.=Y64EoLr48$KZkn.fMG:)R!B]$kLT,w' );
define( 'NONCE_KEY',        '_t7m2hdm *^lDa7*${dB3E!o@rsA{X &V[3QY,E`N/ZD`HK^hTwQh,n ~Xf)Jvc,' );
define( 'AUTH_SALT',        ']9D~-I*)}/vHZX{aUyU$9T>zsXDqJ-$CgRki(<o{>m_V0g!F;+k0khUiYr lZXOs' );
define( 'SECURE_AUTH_SALT', 'pSW*JZG%}?7-]RvXuHD!6rZwhQ~+<3`wFYbhPJ6Z&n4rjy)DJ>vXU9dfbjp#fcoL' );
define( 'LOGGED_IN_SALT',   'sQax5^U&u%Kt/m:/HH~FPW58.-p%d=:9nPD&`azdr!k#jJ=NN^1Yt`_E:_Vh;aS&' );
define( 'NONCE_SALT',       'j.(}*^VI75N-O4HsI!Z^*WS9qJaE;e6c4|]9rr`B&p4!1(OL|ApEk=e;$fq|c:]T' );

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
