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
define( 'DB_NAME', 'crm_db' );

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
define( 'AUTH_KEY',         ';TG`GYjc;&Ywwx=A.Jme@#*9kB!lU^gOY 7e9RI9[sc%fR3~9N.]M0k1rI,&]^I(' );
define( 'SECURE_AUTH_KEY',  '{v].Q@(];gKC7BsSRx3{u}3T-Hdu/Z_#8HndBepz;lFW3ZPo-a.*4dqJ|u|F(E_x' );
define( 'LOGGED_IN_KEY',    'Nsg9.(}UdUx+nXouF-=bqV@*0gBp#FTb6l`h]F%7 /*DqxwPz|(]Fh]1oP r@@>>' );
define( 'NONCE_KEY',        '$rZKv![P(NO^3~/)?x9hS2iF`R)0y-#z^^4~q|GG{tjx:a`*?7IW8O(ABT7Hn%&`' );
define( 'AUTH_SALT',        '$v27IECuCwDu<5R_*r~>XGKM-bJ@y?^=6_@GX[IHQ8B&PKyHQVY=q%Ihg!?8Z7.`' );
define( 'SECURE_AUTH_SALT', '5<[}UzIawa{UYOIukVLvY3a<FPScgh,*8vQpSPPXhD}XiLBX)i;6*ymv${KKTKnK' );
define( 'LOGGED_IN_SALT',   '~7r20aW5p?8=B,OB`+bZ6f!cmD_Si~g*GL`oyoGVGO-uS.7B7:~s@2R1[*{Jzh>{' );
define( 'NONCE_SALT',       '47pRpv7J&rmA#.-o+E+?@Pco-oK(PH&P4J<PjRQk9T`RwYQ}Z^R{F1p7;Y1tZls/' );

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
