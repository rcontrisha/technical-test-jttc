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
define( 'DB_NAME', 'jttc' );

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
define( 'AUTH_KEY',         'g@A~_E{9XPImC:; c%-IvzjCnC}m;V|[7IZi*O}&1MRiaCN(Qmh`ObK59c{FON|S' );
define( 'SECURE_AUTH_KEY',  'w!xQ*lW|X p<_6!.$s.{:ov/hX8/ GiQfjSS?ID_CjOu +(6&i!q:_U5&98Ef{;3' );
define( 'LOGGED_IN_KEY',    '5Nb*ZDHIpHm)Iq*+Nf1<?i3d}ZIER4=YROp-f16rMxWaqh|$W3=07uV^oW@)agbc' );
define( 'NONCE_KEY',        'xu2}bQOL)89:Ht1S!?a5S%n =]6bGi;Z>|1+cWL7#%9~&+,nYlNG@U,b%d4LM-~S' );
define( 'AUTH_SALT',        'Gg!O)e8Lg<{y&l8n:C^Y0^rWHdT/<wzQF}4T#6Of116v]yhq.32XhXj!~Yq0&D}@' );
define( 'SECURE_AUTH_SALT', '-1`MvKr0DiP7YBrYJM=NCO#G<I2b|}8%&3p=VV5({.Vdlcr!.(78M/+v~L}3+; L' );
define( 'LOGGED_IN_SALT',   'MVi&4YklaGZL+9>(3sl@9N=x8s|r}nnybR;cjJ<&G*q+X>^RzLs=5y8IX0/gDL<N' );
define( 'NONCE_SALT',       'wS^DSFg-<ubb8`HFY7/jw4Ib* 16<:O~WoW`rt6 u Ab*(u6}?tlX=!l*:7TC*i0' );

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
