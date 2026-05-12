<?php
define( 'WP_CACHE', true );

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'ladiesne1_iM8Z' );

/** Database username */
define( 'DB_USER', 'ladiesne1_FrAY' );

/** Database password */
define( 'DB_PASSWORD', 'bVpwz69dTnZXa2A1XU558EvZaHlf62nJ' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          '%T65F-/ni-A!di9 -u__1e4$St[Aj@~(&9e.6o*$Zba e9?]g?+9X*Ti_9T.9cQz' );
define( 'SECURE_AUTH_KEY',   '>k0sa&d<%.EnfKICNlDYsesAS!X sxz&o]phsz8|@R%<pnMpbVE]._u2isec+lO!' );
define( 'LOGGED_IN_KEY',     'oTC_W&CRfxn3r}pR.}<$b0euzz~ikd_F3<dTKA~lB_?fk^Dch{]Zw%ps|;2<o{uL' );
define( 'NONCE_KEY',         'MN*DKewI; ;/T{HG8yAP)[[sUvTEzS~!6JUub3yR!>H^a8f9/a+7h+#yKEZN`S}?' );
define( 'AUTH_SALT',         'as!lhEb5|sxdNKH?V>.JTOlw+RJ|Gl;k&gB.-nxsLEDBZW!q>V#Yfq,1JT(W`B{8' );
define( 'SECURE_AUTH_SALT',  'UI~:UC(&Br3IoG7dA {9zPpfMlcXZ;Wc*KMjK5l$3Q4l*vfQL~sk7!F`[3o~FMHW' );
define( 'LOGGED_IN_SALT',    'B,f-?wwtkf#{N%wrv-C~Y@.m{_IqBt?;V;p.H{1`&q<?4@@#y=N%-T_qMTvc ,zh' );
define( 'NONCE_SALT',        ',j(Z`3He>S0TsA!jYm&MGAngN.,3~qXq!:d-[i.z(Tl]yWwf03o3Yf^Uk5gW0YDY' );
define( 'WP_CACHE_KEY_SALT', 'r_aS4``npx{s=oS6mb$}92;$kRrp}*G$vJ#i.Qd53Rx.Q#psAL@z0%Xe?{`_}!@@' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'DISABLE_WP_CRON', 'true' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
