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
define( 'DB_NAME', 'test' );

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
define( 'AUTH_KEY',         '$^V(hIfyp^Nr[q(4W2at?laGx&wmd,iCT1p0 ;%>U1%7HVxZckOj1eD>T%ji;Be)' );
define( 'SECURE_AUTH_KEY',  'NWd,:4-Z$_D+`!cm%R]uN|t(nE:JDKVR*Vse[!M?Nrdmo77Yu R[0>5fJG,EnkgD' );
define( 'LOGGED_IN_KEY',    'G4Uq4iYV?kd7;Q)HWa~{yK)RI?$kFRL*C%*u9|2r6;2-yu)2u?b5Be.X!?4RJ1H;' );
define( 'NONCE_KEY',        'Lm3NK>c>zZzr*m-5@gVPg@uQsp!/EC6B zrAp>jwa@2U~WEh4l{,?Zkf~dE(c2_<' );
define( 'AUTH_SALT',        'LGbgmJCR1Jcjbc^A;4!cwmBDTd_Dn]8h}3Ao:E=nr5K[.yll2`u*2#;T I[,R$Fv' );
define( 'SECURE_AUTH_SALT', 'Q%Ww;:VzytuFV47NN:,KqoVuoHhE~^,7`7XLAN9 N}f8n/kM]]|4b[q]8,]Vzt~=' );
define( 'LOGGED_IN_SALT',   ']/|@7,Za>[5eQ)AM6c:^8b$u>O/BY_`/qQ/Ea{lRbfy7:WQ#3 %{P%GYn^Mva ~h' );
define( 'NONCE_SALT',       '9LCPNv#m_`tQ^/+]fB~!#,ejP}Pp5uSg8{|~2Vt<(mmh Y2q8z(il}&3o~v]WE_g' );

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
