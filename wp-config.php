<?php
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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',          '#)uw@y!YDCxXDQg5vkiH?*NXVL$6K:g/(/iLtMYP%!U?:.+i)GB8AJ8~Bn195~:r' );
define( 'SECURE_AUTH_KEY',   'f6&NeY3PvUqX;L9A$ vof5m|wP.&u#/x:<G7b?0n~J}W.=}2c>)FYM&-PJ&Mahy$' );
define( 'LOGGED_IN_KEY',     'Tk_9/qeSW8@6?I9+EHNy^$i200S}!.5Q<YQb79U@Q,+FU-N)ev:Omloa<!V{@oR7' );
define( 'NONCE_KEY',         'cacG:9+y2}Ua%/4UX.>h^HAgwEubKA4&1Y.Q63pU_hB<)qO:=qAC8kn_eGz;+tO4' );
define( 'AUTH_SALT',         '|zpxg#LDU&6^ZYLUHydQDl0g7?k0.cvRFXG<o,nk6XZXBQ4Z}M8F;y:3ZXe@]4*_' );
define( 'SECURE_AUTH_SALT',  '6uGX:-IKupz])^*g+8=QM5.4Ntl{D1c Gx-7gKTUzP8h{sm1i`fD$o$0M4h.P;>D' );
define( 'LOGGED_IN_SALT',    '-EBA=E|kc&cTJ>Bawx+)A%bG h=}j:wqyigtJ&;`P=x+#7jgOh{W^}L/ekYZ)8-x' );
define( 'NONCE_SALT',        '^-HChkTH]wJ$#*eGfrv`m`RY}A)@04HcsxCL|2T~^?(0692t)wVWRuWM7Y,fRXRD' );
define( 'WP_CACHE_KEY_SALT', 'U_g-cT,)B#+[PRsXON9_hrB@HF,/V|[)DAxK&:fZNokvID* j)DmnH; w4PB65fd' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
