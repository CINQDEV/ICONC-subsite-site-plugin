<?php
/**
 * Plugin Name: ICONIC Subsite Plugin
 * Description: Custom plugin for ICONIC Events subsite functionality
 * Version: 1.0.0
 * Author: ICONIC Media Group
 * Author URI: https://iconicmediagroup.com
 * License: GPL-2.0+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: iconc-subsite-plugin
 * Domain Path: /languages
 *
 * @package ICONIC_Subsite_Plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ICONC_SUBSITE_VERSION', '1.0.0' );
define( 'ICONC_SUBSITE_DIR', plugin_dir_path( __FILE__ ) );
define( 'ICONC_SUBSITE_URL', plugin_dir_url( __FILE__ ) );
define( 'ICONC_SUBSITE_FILE', __FILE__ );

require_once ICONC_SUBSITE_DIR . 'includes/class-iconc-subsite.php';

function iconc_subsite() {
	return ICONC_Subsite::instance();
}

iconc_subsite();
