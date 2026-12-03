<?php
/**
 * Orchestrator + the panel's own settings screen.
 *
 * @package BNN_Control_Center
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class BNN_CC {

	/**
	 * Singleton.
	 *
	 * @var BNN_CC|null
	 */
	private static $instance = null;

	/**
	 * Instance.
	 *
	 * @return BNN_CC
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		load_plugin_textdomain( 'bnn-cc', false, dirname( plugin_basename( BNN_CC_FILE ) ) . '/languages' );

		new BNN_CC_Routes();
		new BNN_CC_Whitelabel();

		if ( is_admin() ) {
			new BNN_CC_Skin();
			new BNN_CC_Menu();
			add_action( 'admin_menu', array( $this, 'settings_menu' ) );
			add_action( 'admin_post_bnn_cc_settings', array( $this, 'save_settings' ) );
		} else {
			// Front end: no toolbar for panel users either.
			add_filter( 'show_admin_bar', '__return_false' );
		}

		do_action( 'bnn_cc_loaded', $this );
	}

	/**
	 * Settings page (administrators only).
	 */
	public function settings_menu() {
		add_options_page(
			__( 'Control Center', 'bnn-cc' ),
			__( 'Control Center', 'bnn-cc' ),
			'manage_options',
			'bnn-cc-settings',
			array( $this, 'settings_page' )
		);
	}

	/**
	 * Render settings.
	 */
	public function settings_page() {
		$s = bnn_cc_settings();
		echo '<div class="wrap"><h1>' . esc_html__( 'Control Center', 'bnn-cc' ) . '</h1>';
		echo '<p>' . esc_html__( 'Branding for the panel. The panel is the real admin, skinned — every plugin and editor keeps working exactly as it does now.', 'bnn-cc' ) . '</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'bnn_cc_settings' );
		echo '<input type="hidden" name="action" value="bnn_cc_settings">';
		echo '<table class="form-table">';

		$rows = array(
			'panel_name'   => array( __( 'Panel name', 'bnn-cc' ), 'text', __( 'Shown under the logo and in the browser tab.', 'bnn-cc' ) ),
			'brand_mark'   => array( __( 'Brand text (dark part)', 'bnn-cc' ), 'text', __( 'Used when no logo is set, e.g. "BNN".', 'bnn-cc' ) ),
			'brand_accent' => array( __( 'Brand text (accent part)', 'bnn-cc' ), 'text', __( 'e.g. "ASIA" — shown in the brand colour.', 'bnn-cc' ) ),
			'brand_color'  => array( __( 'Brand colour', 'bnn-cc' ), 'color', __( 'Buttons, active menu and accents.', 'bnn-cc' ) ),
			'logo_url'     => array( __( 'Logo URL', 'bnn-cc' ), 'url', __( 'Optional. Replaces the brand text.', 'bnn-cc' ) ),
			'footer_text'  => array( __( 'Footer text', 'bnn-cc' ), 'text', __( 'Optional. Replaces the admin footer.', 'bnn-cc' ) ),
		);
		foreach ( $rows as $key => $row ) {
			printf(
				'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="%3$s" id="%1$s" name="%1$s" value="%4$s" class="regular-text"><p class="description">%5$s</p></td></tr>',
				esc_attr( $key ),
				esc_html( $row[0] ),
				esc_attr( $row[1] ),
				esc_attr( $s[ $key ] ),
				esc_html( $row[2] )
			);
		}
		printf(
			'<tr><th scope="row">%s</th><td><label><input type="checkbox" name="hide_menus" value="1" %s> %s</label></td></tr>',
			esc_html__( 'Client menus', 'bnn-cc' ),
			checked( $s['hide_menus'], 1, false ),
			esc_html__( 'Hide Appearance, Extensions, Tools and Settings from client (non-administrator) users.', 'bnn-cc' )
		);
		echo '</table>';
		submit_button();
		echo '</form>';

		echo '<h2>' . esc_html__( 'Panel address', 'bnn-cc' ) . '</h2>';
		echo '<p>' . sprintf(
			/* translators: %s: panel URL */
			esc_html__( 'Your team signs in at %s. To change it, add define( \'BNN_CC_BASE\', \'portal\' ); to wp-config.php and re-save Permalinks.', 'bnn-cc' ),
			'<code>' . esc_html( bnn_cc_url() ) . '</code>'
		) . '</p></div>';
	}

	/**
	 * Save settings.
	 */
	public function save_settings() {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'bnn_cc_settings' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'bnn-cc' ) );
		}
		$in  = wp_unslash( $_POST );
		$out = array(
			'panel_name'   => sanitize_text_field( $in['panel_name'] ?? 'Control Center' ),
			'brand_mark'   => sanitize_text_field( $in['brand_mark'] ?? 'BNN' ),
			'brand_accent' => sanitize_text_field( $in['brand_accent'] ?? 'ASIA' ),
			'brand_color'  => sanitize_hex_color( $in['brand_color'] ?? '#d71920' ) ?: '#d71920',
			'logo_url'     => esc_url_raw( $in['logo_url'] ?? '' ),
			'footer_text'  => sanitize_text_field( $in['footer_text'] ?? '' ),
			'hide_menus'   => empty( $in['hide_menus'] ) ? 0 : 1,
		);
		update_option( 'bnn_cc_settings', $out );
		wp_safe_redirect( admin_url( 'options-general.php?page=bnn-cc-settings&updated=1' ) );
		exit;
	}
}
