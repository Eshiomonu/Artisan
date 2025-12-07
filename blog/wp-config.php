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
define( 'DB_NAME', 'u862039379_RvTKT' );

/** Database username */
define( 'DB_USER', 'u862039379_AluRc' );

/** Database password */
define( 'DB_PASSWORD', 'i8tr36aqJ9' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          'jAFhFwOA,J[3bAL{GEH9_ZrDgKqC*1v|-N>0/vM%g;i:*U0#<G|3[f~?J4mppX$v' );
define( 'SECURE_AUTH_KEY',   '{jU8&,o2d{OR-PnG[ q`n0PsCS g>Kh_|ni-cC#{BrwE84Z Q*Cegaw(nIih.t[|' );
define( 'LOGGED_IN_KEY',     'IvwAH8 l(z8K9M4Y$zHsC5GK*2MP;aV];fcpp0`Jg[dCUV9Bvsu7 /@IB*.s;%B!' );
define( 'NONCE_KEY',         'mSQ6R(?fN*cS1]+p~YJB_zQ%!aW}|us4j*#OH@uJT$;%XV]U=+f_kK066y`Gc<hc' );
define( 'AUTH_SALT',         'fA$L7kOlO>1dbQAY4t</ZHnM.R%t^hiz{6+4w7igu+.dq9t{#i}Y5DYu>/A8|Q=I' );
define( 'SECURE_AUTH_SALT',  '][5 1MewYP(pZrpMVU&S]VSw..o&td|@.<9.?y<#+&bTddhiB4MK*^9^GtzG+gqO' );
define( 'LOGGED_IN_SALT',    'V^.e6}Z=Xh4pzp5a]%V*%HbMc o`&W3<XSNMS24HGqry$Tlj?2wrypW]a<s,t*M ' );
define( 'NONCE_SALT',        ':!0)z!v/2 <]?Xhj0`q?|p;ok`B)7]t5orA}^LLTna&~oRX;:1{Qt&WB}a#e4R1m' );
define( 'WP_CACHE_KEY_SALT', 'u)`!oE0Tlv$p?0nK]Ucxq5#fk473mvwuuSVR60SaH1I !9in336WAzViVYOC`<cN' );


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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );


/* Add any custom values between this line and the "stop editing" line. */



define( 'WP_AUTO_UPDATE_CORE', 'minor' );
define( 'FS_METHOD', 'direct' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
