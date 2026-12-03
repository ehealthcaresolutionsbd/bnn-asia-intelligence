<?php
/**
 * Shared helpers.
 *
 * @package BNN_Control_Center
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Brand design tokens (match bnnasia.org).
 *
 * @return array<string,string>
 */
function bnn_cc_tokens() {
	$s = bnn_cc_settings();
	return array(
		'red'       => $s['brand_color'],
		'red_deep'  => '#a3121a',
		'ink'       => '#141414',
		'sidebar'   => '#17191f',
		'sidebar_2' => '#20232b',
		'muted'     => '#8a8f99',
		'line'      => '#e7e6e2',
		'mist'      => '#f6f5f2',
	);
}

/**
 * Settings with defaults.
 *
 * @return array
 */
function bnn_cc_settings() {
	$defaults = array(
		'panel_name'   => 'Control Center',
		'brand_mark'   => 'BNN',
		'brand_accent' => 'ASIA',
		'brand_color'  => '#d71920',
		'logo_url'     => '',
		'footer_text'  => '',
		'hide_menus'   => 1,
	);
	$saved = get_option( 'bnn_cc_settings', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), $defaults );
}

/**
 * One setting.
 *
 * @param string $key     Key.
 * @param mixed  $default Fallback.
 * @return mixed
 */
function bnn_cc_setting( $key, $default = '' ) {
	$s = bnn_cc_settings();
	return $s[ $key ] ?? $default;
}

/**
 * Panel base segment, e.g. "admin".
 *
 * @return string
 */
function bnn_cc_base() {
	return trim( (string) apply_filters( 'bnn_cc_base', BNN_CC_BASE ), '/' );
}

/**
 * Site-relative path of the panel front door, e.g. "/admin".
 *
 * @return string
 */
function bnn_cc_base_path() {
	$home = wp_parse_url( home_url(), PHP_URL_PATH );
	$home = $home ? '/' . trim( $home, '/' ) : '';
	return ( '' === $home ? '' : $home ) . '/' . bnn_cc_base();
}

/**
 * Absolute URL of the panel front door.
 *
 * @param array $args Optional query args.
 * @return string
 */
function bnn_cc_url( $args = array() ) {
	$url = home_url( '/' . bnn_cc_base() );
	return $args ? add_query_arg( $args, $url ) : $url;
}

/**
 * Does the current user have panel access?
 *
 * @return bool
 */
function bnn_cc_user_can() {
	return is_user_logged_in() && current_user_can( BNN_CC_CAP );
}

/**
 * A "client" user: has panel access but cannot manage the whole site.
 *
 * @param WP_User|null $user Optional user.
 * @return bool
 */
function bnn_cc_is_client( $user = null ) {
	$user = $user ?: wp_get_current_user();
	if ( ! $user || ! $user->exists() ) {
		return false;
	}
	return user_can( $user, BNN_CC_CAP ) && ! user_can( $user, 'manage_options' );
}

/**
 * Friendly labels for WordPress' own menus, so nothing on screen reads as
 * "WordPress". Keys are menu slugs; values are the label to show.
 *
 * @return array<string,string>
 */
function bnn_cc_menu_labels() {
	return apply_filters(
		'bnn_cc_menu_labels',
		array(
			'index.php'            => __( 'Dashboard', 'bnn-cc' ),
			'edit.php'             => __( 'Articles', 'bnn-cc' ),
			'upload.php'           => __( 'Media Library', 'bnn-cc' ),
			'edit.php?post_type=page' => __( 'Pages', 'bnn-cc' ),
			'edit-comments.php'    => __( 'Comments', 'bnn-cc' ),
			'themes.php'           => __( 'Appearance', 'bnn-cc' ),
			'plugins.php'          => __( 'Extensions', 'bnn-cc' ),
			'users.php'            => __( 'People', 'bnn-cc' ),
			'tools.php'            => __( 'Tools', 'bnn-cc' ),
			'options-general.php'  => __( 'Settings', 'bnn-cc' ),
		)
	);
}

/**
 * Menu slugs hidden from client users (staff keep everything).
 *
 * @return array<string>
 */
function bnn_cc_client_hidden_menus() {
	return apply_filters(
		'bnn_cc_client_hidden_menus',
		array(
			'themes.php',
			'plugins.php',
			'tools.php',
			'options-general.php',
			'edit.php?post_type=elementor_library',
		)
	);
}
