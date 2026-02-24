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

define( 'DB_NAME', 'customize_theme_new' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3307' );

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
define( 'AUTH_KEY',         'F5 [F..uNRge2.Z4{kccP7Nc#5>Sd `U<DRhVRs&?SsO+?O)1lawkJ:Hm5Hq``iD' );
define( 'SECURE_AUTH_KEY',  ']d=,s$y4]<VIL;:Y`N2m~w|IlpS||mb .&MVzJ*fNs5}(P7DuCb_pW?zt!FsF0=g' );
define( 'LOGGED_IN_KEY',    'ia2QUS4|p-cQV&JQNqGh_pe/]O^6w={i=Gy|n_J:5|(jX&gw5d/`bI7+3P.EG[L?' );
define( 'NONCE_KEY',        'GSgyL{t@7KYl#*]<9Qn@ax7^j!*qvfkgFma3s/qjx$-TyM9C^<_izKbfvRX)dXJ1' );
define( 'AUTH_SALT',        'jD2oTnxY;QGx1 c{nQPJl^d[arIvP=gIdeeay@Y{EkjVP;m;JY<5Ltt#cI4~Ycu7' );
define( 'SECURE_AUTH_SALT', 'j&@ReEIAOwW>9>.,W<*`S:Z@o$Q OTg<ZlorvAm^IXrFV/GB}<,2ya#xjjdy2C|G' );
define( 'LOGGED_IN_SALT',   'tk!WlrlE;$spAU}g+#Z&SZ>gE5{anoK+5:y?^$AkClt-?$~BDigW;ZYPf9Fb?1<g' );
define( 'NONCE_SALT',       '}1`ScHcIwH71mF4,RM/65,ufyuo]d>Whst [sY,c:y*E#IaHa@=;`vDi6kg`@B_[' );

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
define( 'WP_DEBUG', true);

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
