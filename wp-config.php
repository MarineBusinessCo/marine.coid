<?php
if (
    isset($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
    $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https'
) {
    $_SERVER['HTTPS'] = 'on';
}

define('FS_METHOD', 'direct');
define('FS_CHMOD_DIR', 0755);
define('FS_CHMOD_FILE', 0644);

define('WP_CACHE', true);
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
define('DB_NAME', 'mart4343_wp916');

/** Database username */
define('DB_USER', 'root');

/** Database password */
define('DB_PASSWORD', 'KopiKapalApi05');

/** Database hostname */
define('DB_HOST', 'mysql-server');

/** Database charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');

/** The database collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

define('WP_MEMORY_LIMIT', '256M');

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
define('AUTH_KEY',         'bywpwqtq0gvkqk8glsaqrszm2fwz27taaarycnxifhtoldh2u0y5r5qyy9ferjcq');
define('SECURE_AUTH_KEY',  'xnthyi2ufyzssoq2oqlp8or5hkfmuqydelmif2ah1oj13mfsk4zgqhc2fgniydjp');
define('LOGGED_IN_KEY',    'gukshmc5wgla4stme63uxpvv7ud26zkukxj2zentfy0mbeshpxvgq8rywa7yq9lr');
define('NONCE_KEY',        'p200gxn7voh0px8xuyxzomgnbgvl8fbqjf68me4pibgc6sqp4rolnmr75zjjfmbl');
define('AUTH_SALT',        'jnnbnjapjokzhabj6i000tmrzckzdivtir6sh8mlugdgtird3qz5lxsv0vriu5pr');
define('SECURE_AUTH_SALT', 'xqnppk6qzr4q5d0pbdgp1s5oikhxhxyrkmrwkfeskcswig0n5zucytczcj6tvjem');
define('LOGGED_IN_SALT',   'j9r7zubqkzixkmlogchwlnakjcudzshcbkxooambobqugj9rg1seva24actjnhdd');
define('NONCE_SALT',       'khio4howcwhxe1i167buco5q8sfpp860zrcqzmqbgxejsrrckgarbx91mfzdhblo');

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
$table_prefix = 'wpjn_';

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
define('WP_DEBUG', false);

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if (! defined('ABSPATH')) {
	define('ABSPATH', __DIR__ . '/');
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
