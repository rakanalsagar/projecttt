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
define( 'DB_NAME', 'RakanHusseinAlSaqer' );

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
define( 'AUTH_KEY',         'z}MPxXEErPAZYWxNMUnS8QdShzO<{ft?CN4Y7QefU.wfC$xXgJ::4,>H~[$M8.Vr' );
define( 'SECURE_AUTH_KEY',  'L<-x+L_R/>4E:iVR<_*Y?Oxc,uaum0Un.wm0/ZQ;&)h%g`*+:[K.rp!(H+nxt+x~' );
define( 'LOGGED_IN_KEY',    'c3n1u0y]Sm&t*tfIbE.`Cw9w^9u0#k^o> ;^Gh?)~_Zq^35?FZ9.8F?E1YM#yeK1' );
define( 'NONCE_KEY',        'j=vdB0~t&(~A!DKvAVybqYRw#_&5(0DiZ`rRFpFv9Y}zv<JO.$u})+h[+%C3L9dB' );
define( 'AUTH_SALT',        'bh.ep^SVb (dq85x&W0GEQ24p&Z/ehOk1));=B-Kz~hnXrJYX5GNyJ4mY6-E&8P/' );
define( 'SECURE_AUTH_SALT', '2x^+i]p;?`qyw&LW4Wm4_o[`MV5F@2`6hC)SIKm9[`]w;*ljf8{jaa}?j;;H^5j4' );
define( 'LOGGED_IN_SALT',   '0cYS!rly,?o[ot_MeAh@5~@9O$<cATv,xk(]cR^DvUVa3~57?Ygeo)`[M04SZHU:' );
define( 'NONCE_SALT',       'FMN^Zis*y<A7[]D$MA(!CYzoVk@CW5V3/@&POY,11Wua=,/g*ZE%-loUza&a3gXG' );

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
