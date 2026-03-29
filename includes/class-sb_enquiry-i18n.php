<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       sanjaybhardwaj490@gmail.com
 * @since      1.0.0
 *
 * @package    Sb_enquiry
 * @subpackage Sb_enquiry/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Sb_enquiry
 * @subpackage Sb_enquiry/includes
 * @author     Machniery <sanjaybhardwaj490@gmail.com>
 */
class Sb_enquiry_i18n {


	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'sb_enquiry',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}



}
