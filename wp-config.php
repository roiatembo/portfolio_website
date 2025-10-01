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
define( 'DB_NAME', 'dithetoc_roiatembo' );

/** Database username */
define( 'DB_USER', 'dithetoc_roia' );

/** Database password */
define( 'DB_PASSWORD', 'rolanga4' );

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
define( 'AUTH_KEY',         'RirVjqeJNtr{qM7OV1b6=ry;]AvH(EAMu*FmQeBlzoUs]|Ok<jeLyaCGf;er&{aY' );
define( 'SECURE_AUTH_KEY',  '&p3@pVbpGR>IwZyy)(Q-J :x16~6RJw8Xxqfl`%w5_ATlq<]:M7Nox =d`gXt|RE' );
define( 'LOGGED_IN_KEY',    'EaM6u>keO0XjjdbL<F}%t*mA^vCq|7 i3+N2UJmIi`^Cp,.e)w( 4?)GKj}/!!sp' );
define( 'NONCE_KEY',        'v;V^8;M!r9Ps3VZ4(a78+%JnID<jhT5nM!|Oq5KBP@x,o:SlYwtgc3!/O}Ja9HP6' );
define( 'AUTH_SALT',        'k&U]5Qf ?/0 ]gTtM%VsO}4^o- I0Z2C<~kZ0-CxxE_X0,%U]t1yNd7ynybl2SD4' );
define( 'SECURE_AUTH_SALT', 'reS_71tHZQXqR#bNDw=!{suF)Di _+)-{?Ng@;4ot_G{N[%0]j>)+io4xR6h-06W' );
define( 'LOGGED_IN_SALT',   '{.VzR4s+3_pt1xD6[1*a_KuSBEN[-$L|g3H@eH8hY<jY;s.sB!in1FF2f;^D#xT}' );
define( 'NONCE_SALT',       '7QNj,cwevbw|cvtKix5UmyAnQbk*4GC7|hZe>bee(C/z3hMgxTvbt(TVmG>s!@O/' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
