<?php
define( 'WP_CACHE', true ); // Added by WP Rocket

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
define( 'DB_NAME', 'averina_1996' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'MySQL-8.0:3307' );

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
define( 'AUTH_KEY',         'oX&OdI_fd8n=?fN^LJa{5<&.rrq{Zh]B9HSV,hs95QwQ9[sG~1wX81Ua]nuOiG^_' );
define( 'SECURE_AUTH_KEY',  '@37R1iks)!v,$Rao|7r&p!,>0<KrVI|m+6UYoll4}]n-/[4T4kpm80MY<6,4co$u' );
define( 'LOGGED_IN_KEY',    'X.xfIuvT~idAD4`+=87n^t[(pB>@}EL{^;6jUJ^I_+B&L)Ke35w]}gYN;4Yy_OqL' );
define( 'NONCE_KEY',        'sa7~o91Jlw#_qjE?sPL6l}.HQ`dNHF,$qc%$ua$ ~M]Ly2-%/o]iZf{ *Y=l^?_0' );
define( 'AUTH_SALT',        '_]:/+bl*DVWwxiThRpH%ELMq!M@07gfR:42$LUNE)5p1s0OM2sV*A*%gvqTw(_is' );
define( 'SECURE_AUTH_SALT', 'zYADa46g~%;g:#=<l6}qq%pc6F2>]ePRf`yEjc0_Ff`S@|iAes&EX,tv@FTM:<dx' );
define( 'LOGGED_IN_SALT',   'QP6NlUm(P1Gc{)Dsy/0Xn]D},pT(0wk2m^igFC4sy7pW,hpm3$c[*gChAz3q:Zjr' );
define( 'NONCE_SALT',       'y9(_M;1+GyvUtlpDw2v+V#h9WGsV>PL, .L}-7-,tDU,Qx@oY5T6^,:^3Afzh@}_' );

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
