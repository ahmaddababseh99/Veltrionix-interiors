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
define( 'DB_NAME', 'veltrionix_interiors' );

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
define( 'AUTH_KEY',         'Sq50!J{VL(wYi8ZTY$T;2IhReGTi,Pb)!dXv-SLE|YpO{E,&B6??}2 (@-Dc8V?G' );
define( 'SECURE_AUTH_KEY',  'Y%s.PwDlcc S#@pNSm*Eey14L*td!_y/> :$zRN2&qIpSj*k,Y}++ J.vsn.vYHz' );
define( 'LOGGED_IN_KEY',    '=`G*D-c-><YR?3RmM9|6 {7XtIgHceITb==`{T8p@Ps7Zn[/V;$*A_s38LWjy(=Y' );
define( 'NONCE_KEY',        '4-}3a](Igz&nUxpbh.#e Xd-HiDFWWC+iG{!VO`IOx8:;|S?~Vg^9R-Y,8KWpNN~' );
define( 'AUTH_SALT',        '/jF*N3yWY*B2fX*a;z:Vwlp5A0/GF(ex<H&#[-^Wpl`l5T&lcXD}Th1)InlH( 8&' );
define( 'SECURE_AUTH_SALT', 'wWl3XMB@Ux|,{$-jXfRig^MIKRr%WF]jzS_*L#$zQ0>m;9r_(4LR%uO&Z:LfUo!x' );
define( 'LOGGED_IN_SALT',   ':Nn,gT8cUJ|d,$ QL-xHB2Z-M4s$}`v-Gb8yaiTczVX/MF-Cjy!^g_Fp2G_js-MC' );
define( 'NONCE_SALT',       ' }o/oeb1Twrev>yR#A_pF20HLBc-]9#6}5bM{hK;szPz^8(1:~&F3SvJ92;:bbaD' );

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
