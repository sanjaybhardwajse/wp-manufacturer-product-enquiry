<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              sanjaybhardwaj490@gmail.com
 * @since             1.0.0
 * @package           Sb_enquiry
 *
 * @wordpress-plugin
 * Plugin Name:       Manufacturer Product Enquiry
 * Plugin URI:        sanjaybhardwaj490@gmail.com
 * Description:       This plugin manage manufacturer and related products all enquiry here.
 * Version:           1.0.0
 * Author:            Machniery
 * Author URI:        sanjaybhardwaj490@gmail.com
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       sb_enquiry
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'SB_ENQUIRY_VERSION', '1.0.0' );


// for text domain
if(!defined('SB_ENQUIRY_TEXT_DOMAIN')){
	define( 'SB_ENQUIRY_TEXT_DOMAIN', 'sb_enquiry');
}


/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-sb_enquiry-activator.php
 */
function activate_sb_enquiry() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-sb_enquiry-activator.php';
	Sb_enquiry_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-sb_enquiry-deactivator.php
 */
function deactivate_sb_enquiry() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-sb_enquiry-deactivator.php';
	Sb_enquiry_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_sb_enquiry' );
register_deactivation_hook( __FILE__, 'deactivate_sb_enquiry' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-sb_enquiry.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_sb_enquiry() {

	$plugin = new Sb_enquiry();
	$plugin->run();

}
run_sb_enquiry();
