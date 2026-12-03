<?php
/**
 * Menu shaping.
 *
 * The menu is still WordPress' real menu — every plugin that registers a page
 * keeps appearing automatically, and capabilities still decide who sees what.
 * We only rename the stock items so nothing reads as "WordPress", and hide the
 * technical ones from client users.
 *
 * @package BNN_Control_Center
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BNN_CC_Menu {

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'shape' ), 999 );
	}

	/**
	 * Rename and prune.
	 */
	public function shape() {
		global $menu, $submenu;

		if ( ! is_array( $menu ) ) {
			return;
		}

		$labels = bnn_cc_menu_labels();

		foreach ( $menu as $i => $item ) {
			if ( empty( $item[2] ) ) {
				continue;
			}
			$slug = $item[2];

			// Rename known stock menus.
			if ( isset( $labels[ $slug ] ) ) {
				// Preserve any count bubbles WordPress injects into the label.
				$bubble = '';
				if ( preg_match( '/<span class="(update-plugins|awaiting-mod)[^>]*>.*?<\/span>/', $item[0], $mm ) ) {
					$bubble = ' ' . $mm[0];
				}
				$menu[ $i ][0] = $labels[ $slug ] . $bubble; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			}
		}

		// Rename a couple of submenu entries that name WordPress explicitly.
		if ( isset( $submenu['index.php'] ) ) {
			foreach ( $submenu['index.php'] as $k => $sub ) {
				if ( isset( $sub[2] ) && 'update-core.php' === $sub[2] ) {
					$submenu['index.php'][ $k ][0] = __( 'Updates', 'bnn-cc' ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
				}
			}
		}

		// Client users: prune technical menus.
		if ( bnn_cc_is_client() && bnn_cc_setting( 'hide_menus' ) ) {
			foreach ( bnn_cc_client_hidden_menus() as $slug ) {
				remove_menu_page( $slug );
			}
			// Also drop the "Updates" submenu for clients.
			remove_submenu_page( 'index.php', 'update-core.php' );
		}
	}
}
