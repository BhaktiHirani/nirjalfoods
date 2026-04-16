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



 * * ABSPATH



 *



 * @link https://wordpress.org/documentation/article/editing-wp-config-php/



 *



 * @package WordPress



 */

// ** Database settings - You can get this info from your web host ** //



/** The name of the database for WordPress */



define( 'DB_NAME', 'nirjal_foods' );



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



define( 'AUTH_KEY',         'rDF7El7[H7?6Soz3UCVT5:^FHvIT_Za]E8cXP;SXW4oVg!<24|cb+OiY98g)gTyS' );



define( 'SECURE_AUTH_KEY',  'NE~%TI=(f&fkE]pjR}24rp^_peN;(d<WIDB80X#+ ))fzLx-r&8yuieCqeBJ1i|7' );



define( 'LOGGED_IN_KEY',    'iNh2b+%gkV0pF!7|i4ES4F=gh`ZM7P`b$La/Y^+RVpqD/bSxO{W?3EdP$o4Zi4qf' );



define( 'NONCE_KEY',        'AGLH2$26Qw.Gn<:54P!=;bGY:muW@n+[BzL7)h]Rp= +`x~2h+WHDIlfBkOl&-PW' );



define( 'AUTH_SALT',        'RFq$8MRa>:5-g<U07)UYy8yr=vZ1Z&=~4s!  pVEz)TLot[A<z4=n&T DOnzqkW@' );



define( 'SECURE_AUTH_SALT', 'PUa4HUY:h,mVFics5LoTOc|<%fn_JB*L>SlRf9tCCL&8:z)VXME3H0U{5W,YX2tV' );



define( 'LOGGED_IN_SALT',   '^!_?_Q`LV=c1ieZsh_:*&Mk$}hO;D=QM.lgk:=4#ak,|iXQB^gr4G!AJE9_ZD[#D' );



define( 'NONCE_SALT',       'u3(st*X :u#2Sy@gsC30btPQ<1chC|x&=Em?|[%Z`)StHooA_9y@#M2(,aSM{aNl' );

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



 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/



 */



define( 'WP_DEBUG', true );



define( 'WP_DEBUG_LOG', true );



define( 'WP_DEBUG_DISPLAY', false );



/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */



if ( ! defined( 'ABSPATH' ) ) {



	define( 'ABSPATH', __DIR__ . '/' );



}

/** Sets up WordPress vars and included files. */



require_once ABSPATH . 'wp-settings.php';

// // dissable plugin update
// define('DISALLOW_FILE_MODS', true);

// // dissable wordpress update
// define('AUTOMATIC_UPDATER_DISABLED', true);
// define('WP_AUTO_UPDATE_CORE', false);