<?php

/**
 * Plugin Name:       Tranzly
 * Plugin URI:        https://tranzly.io
 * Description:       Translate your WordPress Website content automatically incl./ WooCommerce and Yoast using  Tranzly, A revolutionary AI DeepL WordPress Plugin.
 * Version:           1.0.0
 * Author:            tranzly
 * Author URI:        https://tranzly.io
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       tranzly
 * Domain Path:       /languages
 */
// If this file is called directly, abort.
if ( !defined( 'ABSPATH' ) ) {
    die;
}
/**
 * Currently plugin version.
 */
define( 'TRANZLY_VERSION', '1.0.0' );


/**
 * The core plugin class
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-tranzly.php';
/**
 * @since    1.0.0
 */
function tranzly_run()
{
    $plugin = new Tranzly();
    $plugin->run();
}

tranzly_run();