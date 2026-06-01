<?php
/**
 * Main plugin class.
 *
 * @package ICONIC_Subsite_Plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ICONC_Subsite {

	private static $instance = null;

	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		$this->includes();
		$this->hooks();
	}

	private function includes() {
		require_once ICONC_SUBSITE_DIR . 'includes/class-iconc-subsite-admin.php';
	}

	private function hooks() {
		register_activation_hook( ICONC_SUBSITE_FILE, array( $this, 'activate' ) );
		register_deactivation_hook( ICONC_SUBSITE_FILE, array( $this, 'deactivate' ) );

		add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
	}

	public function activate() {
		flush_rewrite_rules();
	}

	public function deactivate() {
		flush_rewrite_rules();
	}

	public function load_textdomain() {
		load_plugin_textdomain(
			'iconc-subsite-plugin',
			false,
			dirname( plugin_basename( ICONC_SUBSITE_FILE ) ) . '/languages'
		);
	}

	public function enqueue_frontend_assets() {
		if ( file_exists( ICONC_SUBSITE_DIR . 'assets/css/frontend.css' ) ) {
			wp_enqueue_style(
				'iconc-subsite-frontend',
				ICONC_SUBSITE_URL . 'assets/css/frontend.css',
				array(),
				ICONC_SUBSITE_VERSION
			);
		}

		if ( file_exists( ICONC_SUBSITE_DIR . 'assets/js/frontend.js' ) ) {
			wp_enqueue_script(
				'iconc-subsite-frontend',
				ICONC_SUBSITE_URL . 'assets/js/frontend.js',
				array( 'jquery' ),
				ICONC_SUBSITE_VERSION,
				true
			);
		}
	}
}
