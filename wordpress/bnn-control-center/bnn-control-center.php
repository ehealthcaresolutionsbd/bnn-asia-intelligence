<?php
/**
 * Plugin Name: BNN Control Center
 * Plugin URI:  https://bnnasia.org/
 * Description: Turns the real WordPress admin into a fully branded BNN control panel served at /admin — same editors, same add/remove, same taxonomies, same role-based access, no WordPress branding and no toolbar. V2 skins WordPress instead of replacing it, so every module keeps working exactly as it does today.
 * Version:     2.1.3
 * Author:      Akash IT Ltd
 * Author URI:  https://bnnasia.org/
 * License:     GPL-2.0-or-later
 * Text Domain: bnn-cc
 *
 * @package BNN_Control_Center
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BNN_CC_VERSION', '2.1.3' );
define( 'BNN_CC_FILE', __FILE__ );
define( 'BNN_CC_DIR', plugin_dir_path( __FILE__ ) );
define( 'BNN_CC_URL', plugin_dir_url( __FILE__ ) );
define( 'BNN_CC_CAP', 'bnn_cc_access' );

/**
 * URL segment the panel front door lives on ( bnnasia.org/<BASE> ).
 * Override in wp-config.php: define( 'BNN_CC_BASE', 'portal' );
 */
if ( ! defined( 'BNN_CC_BASE' ) ) {
	define( 'BNN_CC_BASE', 'admin' );
}

require_once BNN_CC_DIR . 'includes/helpers.php';
require_once BNN_CC_DIR . 'includes/class-bnn-cc-routes.php';
require_once BNN_CC_DIR . 'includes/class-bnn-cc-login.php';
require_once BNN_CC_DIR . 'includes/class-bnn-cc-skin.php';
require_once BNN_CC_DIR . 'includes/class-bnn-cc-menu.php';
require_once BNN_CC_DIR . 'includes/class-bnn-cc-whitelabel.php';
require_once BNN_CC_DIR . 'includes/class-bnn-cc.php';

/**
 * Boot.
 *
 * @return BNN_CC
 */
function bnn_cc() {
	return BNN_CC::instance();
}
add_action( 'plugins_loaded', 'bnn_cc', 5 );

/**
 * Activation: grant panel access to the roles that already manage content.
 */
register_activation_hook(
	__FILE__,
	function () {
		foreach ( array( 'administrator', 'editor', 'author' ) as $role_name ) {
			$role = get_role( $role_name );
			if ( $role ) {
				$role->add_cap( BNN_CC_CAP );
			}
		}

		// A content-editor role for clients: full editing rights, no site settings.
		if ( ! get_role( 'bnn_cc_editor' ) ) {
			$editor = get_role( 'editor' );
			$caps   = $editor ? $editor->capabilities : array( 'read' => true );
			$caps[ BNN_CC_CAP ] = true;
			add_role( 'bnn_cc_editor', __( 'BNN Editor', 'bnn-cc' ), $caps );
		}

		flush_rewrite_rules();
	}
);

register_deactivation_hook(
	__FILE__,
	function () {
		flush_rewrite_rules();
	}
);
