<?php
/**
 * The skin: turns the real WordPress admin into the BNN Control Center.
 *
 * Nothing functional is replaced — every editor, meta box, taxonomy box, media
 * modal and capability check is still WordPress'. This only changes chrome:
 * colours, the sidebar, the brand block, and every visible "WordPress" tell.
 *
 * @package BNN_Control_Center
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BNN_CC_Skin {

	/**
	 * Hooks.
	 */
	public function __construct() {
		// No toolbar anywhere.
		add_filter( 'show_admin_bar', '__return_false' );
		add_action( 'admin_bar_init', array( $this, 'kill_bar_space' ) );

		// Styles & scripts.
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ), 99 );
		add_action( 'login_enqueue_scripts', array( $this, 'login_assets' ) );

		// Brand block above the menu.
		add_action( 'in_admin_header', array( $this, 'brand_block' ) );

		// De-brand the chrome.
		add_filter( 'admin_footer_text', array( $this, 'footer_text' ), 99 );
		add_filter( 'update_footer', array( $this, 'footer_version' ), 99 );
		add_filter( 'admin_title', array( $this, 'admin_title' ), 10, 2 );
		add_action( 'admin_head', array( $this, 'head' ) );

		// Dashboard: drop WordPress' own news/events widgets.
		add_action( 'wp_dashboard_setup', array( $this, 'dashboard_widgets' ), 99 );

		// Hide update nags and the help tabs from client users.
		add_action( 'admin_head', array( $this, 'client_chrome' ) );
	}

	/**
	 * Remove the toolbar's reserved space.
	 */
	public function kill_bar_space() {
		remove_action( 'admin_head', 'wp_admin_bar_header' );
		remove_action( 'wp_head', '_admin_bar_bump_cb' );
	}

	/**
	 * Enqueue the admin skin.
	 *
	 * @param string $hook Current admin page.
	 */
	public function assets( $hook ) {
		wp_enqueue_style( 'bnn-cc-fonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap', array(), null ); // phpcs:ignore
		wp_enqueue_style( 'bnn-cc-skin', BNN_CC_URL . 'assets/skin.css', array(), BNN_CC_VERSION );
		wp_add_inline_style( 'bnn-cc-skin', $this->inline_vars() );

		wp_enqueue_script( 'bnn-cc-skin', BNN_CC_URL . 'assets/skin.js', array( 'jquery' ), BNN_CC_VERSION, true );
		wp_localize_script(
			'bnn-cc-skin',
			'BNN_CC',
			array(
				'panelName' => bnn_cc_setting( 'panel_name' ),
				'signOut'   => __( 'Sign out', 'bnn-cc' ),
				'logoutUrl' => wp_logout_url( bnn_cc_url() ),
				'isClient'  => bnn_cc_is_client() ? 1 : 0,
			)
		);
	}

	/**
	 * CSS custom properties from settings.
	 *
	 * @return string
	 */
	protected function inline_vars() {
		$t = bnn_cc_tokens();
		return ':root{'
			. '--bnncc-red:' . esc_attr( $t['red'] ) . ';'
			. '--bnncc-red-deep:' . esc_attr( $t['red_deep'] ) . ';'
			. '--bnncc-ink:' . esc_attr( $t['ink'] ) . ';'
			. '--bnncc-side:' . esc_attr( $t['sidebar'] ) . ';'
			. '--bnncc-side2:' . esc_attr( $t['sidebar_2'] ) . ';'
			. '--bnncc-muted:' . esc_attr( $t['muted'] ) . ';'
			. '--bnncc-line:' . esc_attr( $t['line'] ) . ';'
			. '--bnncc-mist:' . esc_attr( $t['mist'] ) . ';'
			. '}';
	}

	/**
	 * Brand the fallback wp-login screen too (developers may still use it).
	 */
	public function login_assets() {
		$t = bnn_cc_tokens();
		$s = bnn_cc_settings();
		echo '<style>
			body.login{background:' . esc_attr( $t['ink'] ) . ';font-family:Manrope,-apple-system,sans-serif}
			.login h1 a{background-image:none !important;text-indent:0;width:auto;height:auto;
				font-size:24px;font-weight:800;color:#fff;text-decoration:none;line-height:1.3}
			.login h1 a::before{content:"' . esc_html( $s['brand_mark'] . $s['brand_accent'] ) . '"}
			.login form{border-radius:10px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.35)}
			.wp-core-ui .button-primary{background:' . esc_attr( $t['red'] ) . ' !important;border-color:' . esc_attr( $t['red'] ) . ' !important;
				text-shadow:none !important;box-shadow:none !important}
			.login #backtoblog,.login .privacy-policy-page-link{display:none}
			.login #nav a,.login #backtoblog a{color:#aaa !important}
		</style>';
	}

	/**
	 * The brand block rendered above the admin menu.
	 */
	public function brand_block() {
		$s    = bnn_cc_settings();
		$user = wp_get_current_user();
		?>
		<div id="bnncc-brand">
			<a href="<?php echo esc_url( admin_url() ); ?>" class="bnncc-brand-link">
				<?php if ( $s['logo_url'] ) : ?>
					<img src="<?php echo esc_url( $s['logo_url'] ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="bnncc-logo">
				<?php else : ?>
					<span class="bnncc-mark"><?php echo esc_html( $s['brand_mark'] ); ?><em><?php echo esc_html( $s['brand_accent'] ); ?></em></span>
				<?php endif; ?>
				<span class="bnncc-sub"><?php echo esc_html( $s['panel_name'] ); ?></span>
			</a>
			<div class="bnncc-who">
				<span class="bnncc-avatar"><?php echo esc_html( strtoupper( substr( $user->display_name, 0, 1 ) ) ); ?></span>
				<span class="bnncc-name"><?php echo esc_html( $user->display_name ); ?></span>
			</div>
		</div>
		<?php
	}

	/**
	 * Replace the admin footer text.
	 *
	 * @return string
	 */
	public function footer_text() {
		$custom = bnn_cc_setting( 'footer_text' );
		if ( $custom ) {
			return esc_html( $custom );
		}
		return esc_html( get_bloginfo( 'name' ) . ' · ' . bnn_cc_setting( 'panel_name' ) );
	}

	/**
	 * Remove the WordPress version from the footer.
	 *
	 * @return string
	 */
	public function footer_version() {
		return '';
	}

	/**
	 * Strip "— WordPress" from the browser tab title.
	 *
	 * @param string $admin_title Full title.
	 * @param string $title       Page title.
	 * @return string
	 */
	public function admin_title( $admin_title, $title ) {
		return $title . ' · ' . get_bloginfo( 'name' ) . ' ' . bnn_cc_setting( 'panel_name' );
	}

	/**
	 * Small head additions.
	 */
	public function head() {
		echo '<meta name="robots" content="noindex, nofollow">' . "\n";
	}

	/**
	 * Remove WordPress' own dashboard widgets (news, events, welcome panel).
	 */
	public function dashboard_widgets() {
		remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );   // WordPress Events & News.
		remove_meta_box( 'dashboard_secondary', 'dashboard', 'side' );
		remove_action( 'welcome_panel', 'wp_welcome_panel' );
		if ( bnn_cc_is_client() ) {
			remove_meta_box( 'dashboard_site_health', 'dashboard', 'normal' );
			remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
		}
	}

	/**
	 * Hide nags/help for client users.
	 */
	public function client_chrome() {
		if ( ! bnn_cc_is_client() ) {
			return;
		}
		echo '<style>
			.update-nag,.notice-warning.update-nag,#wp-admin-bar-updates,
			#contextual-help-link-wrap,#screen-options-link-wrap,
			.wp-heading-inline + .page-title-action + .wrap > .notice,
			#footer-upgrade,.plugin-update-tr,#update-nag{display:none !important}
		</style>';
	}
}
