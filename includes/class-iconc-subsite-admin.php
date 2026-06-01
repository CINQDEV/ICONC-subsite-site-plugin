<?php
/**
 * Admin functionality.
 *
 * @package ICONIC_Subsite_Plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ICONC_Subsite_Admin {

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	public function add_menu() {
		add_menu_page(
			__( 'ICONIC Subsite', 'iconc-subsite-plugin' ),
			__( 'ICONIC Subsite', 'iconc-subsite-plugin' ),
			'manage_options',
			'iconc-subsite',
			array( $this, 'render_settings_page' ),
			'dashicons-admin-site-alt3',
			100
		);
	}

	public function register_settings() {
		register_setting( 'iconc_subsite_settings', 'iconc_subsite_options', array(
			'sanitize_callback' => array( $this, 'sanitize_options' ),
		) );

		add_settings_section(
			'iconc_subsite_general',
			__( 'General Settings', 'iconc-subsite-plugin' ),
			null,
			'iconc-subsite'
		);

		add_settings_field(
			'iconc_subsite_site_title',
			__( 'Subsite Title', 'iconc-subsite-plugin' ),
			array( $this, 'render_text_field' ),
			'iconc-subsite',
			'iconc_subsite_general',
			array( 'key' => 'site_title', 'placeholder' => __( 'Enter subsite title', 'iconc-subsite-plugin' ) )
		);

		add_settings_field(
			'iconc_subsite_enable_features',
			__( 'Enable Features', 'iconc-subsite-plugin' ),
			array( $this, 'render_checkbox_field' ),
			'iconc-subsite',
			'iconc_subsite_general',
			array( 'key' => 'enable_features', 'label' => __( 'Enable custom subsite features', 'iconc-subsite-plugin' ) )
		);
	}

	public function sanitize_options( $input ) {
		$output = array();

		if ( isset( $input['site_title'] ) ) {
			$output['site_title'] = sanitize_text_field( $input['site_title'] );
		}

		$output['enable_features'] = ! empty( $input['enable_features'] ) ? 1 : 0;

		return $output;
	}

	public function render_text_field( $args ) {
		$options = get_option( 'iconc_subsite_options', array() );
		$value   = isset( $options[ $args['key'] ] ) ? $options[ $args['key'] ] : '';
		printf(
			'<input type="text" name="iconc_subsite_options[%s]" value="%s" placeholder="%s" class="regular-text">',
			esc_attr( $args['key'] ),
			esc_attr( $value ),
			esc_attr( isset( $args['placeholder'] ) ? $args['placeholder'] : '' )
		);
	}

	public function render_checkbox_field( $args ) {
		$options = get_option( 'iconc_subsite_options', array() );
		$checked = ! empty( $options[ $args['key'] ] ) ? 'checked' : '';
		printf(
			'<label><input type="checkbox" name="iconc_subsite_options[%s]" value="1" %s> %s</label>',
			esc_attr( $args['key'] ),
			$checked,
			esc_html( $args['label'] )
		);
	}

	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( 'iconc_subsite_settings' );
				do_settings_sections( 'iconc-subsite' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	public function enqueue_assets( $hook ) {
		if ( 'toplevel_page_iconc-subsite' !== $hook ) {
			return;
		}

		if ( file_exists( ICONC_SUBSITE_DIR . 'assets/css/admin.css' ) ) {
			wp_enqueue_style(
				'iconc-subsite-admin',
				ICONC_SUBSITE_URL . 'assets/css/admin.css',
				array(),
				ICONC_SUBSITE_VERSION
			);
		}
	}
}

new ICONC_Subsite_Admin();
