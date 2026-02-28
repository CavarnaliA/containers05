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
define( 'DB_USER', 'wordpress' );

/** Database password */
define( 'DB_PASSWORD', 'wordpress' );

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
define( 'AUTH_KEY',         'X~5MizLc^k1:t+8EFbO?`6=bweVxi)>LE0ezch^/33=w68f0J8YK7Y&>NS]N+8;.' );
define( 'SECURE_AUTH_KEY',  '~_kt^9Cj>&:;~n.Gxa&mlr7Y[B+}{1?=`-njR5E%OJ}`Tph19RWyf{/1}qlX}S#E' );
define( 'LOGGED_IN_KEY',    '$PHVba9(*D7E/$mE@F<B4RY#`2hOWRs[FV/ES:G &/eI2_N1*_q&J^mfN)>mMg#b' );
define( 'NONCE_KEY',        'w_~2wB=3z4*%SQA~Ac;)lDFF^_mfj[p{t.L>YQm*D#pGzZwEv@lO)SJfmV &!me0' );
define( 'AUTH_SALT',        'mE0y3S08NTg4s#tQ8f<D[{Sen@Px:yei}Hf2f9>%&n e;!x6OTl<MiIk=v@?Y]?e' );
define( 'SECURE_AUTH_SALT', 'kp(:qV<,JDe!UJTjKLK+< +:+-oRFQq3Fl=xSg+x9lCLN|ZI3GPpl&Z= |m^Tjek' );
define( 'LOGGED_IN_SALT',   '/A/`A3dNDIij4/e$PwLXExIIADW/OOCL{Zy`$`3{G7BqkLd^4gJeVbUw`=]HULP6' );
define( 'NONCE_SALT',       'n>i}[GNvS`u9RI1|K9[>UZue~,z7_n|iOPCSs@=?,{3)pVH!UO3<h`S)1h@Tosv=' );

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
