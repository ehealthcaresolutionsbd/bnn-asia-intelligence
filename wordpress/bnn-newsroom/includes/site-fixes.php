<?php
/**
 * Site-wide fixes: membership links, Donate button, member menu items.
 * Elementor/Astra data is not modified; links are corrected on output.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bnn_nr_apply_url() {
	return home_url( '/membership-apply/' );
}

/* The old Join Reporters form was removed: send visitors to the application page. */
add_action( 'template_redirect', function () {
	$map = array(
		'join-reporters' => bnn_nr_apply_url(),
		'join-bnn-asia'  => bnn_nr_apply_url(),
		'register'       => bnn_nr_apply_url(),
		'pay'            => home_url( '/donation/' ),
		'payment-recipt' => home_url( '/donation/' ),
	);
	foreach ( $map as $slug => $to ) {
		if ( is_page( $slug ) ) {
			wp_safe_redirect( $to, 301 );
			exit;
		}
	}
	if ( is_404() ) {
		$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore
		$old  = array( 'about-us' => '/who-are-we/', 'about' => '/who-are-we/', 'join' => '/membership-apply/', 'donate' => '/donation/' );
		if ( isset( $old[ $path ] ) ) {
			wp_safe_redirect( home_url( $old[ $path ] ), 301 );
			exit;
		}
	}
}, 1 );

/* Menu: Join Us -> application page, plus member sign-in and verification. */
add_filter( 'wp_nav_menu_objects', function ( $items ) {
	$out   = array();
	$added = false;
	foreach ( $items as $item ) {
		if ( preg_match( '#/(join-reporters|membership)/?$#', untrailingslashit( $item->url ) . '/' ) ) {
			$item->url = bnn_nr_apply_url();
		}
		$out[] = $item;
		if ( ! $added && untrailingslashit( $item->url ) === untrailingslashit( bnn_nr_apply_url() ) && $item->menu_item_parent ) {
			foreach ( array(
				array( 'Member sign in', '/membership-login/', 900001 ),
				array( 'Verify a member', '/membership-verify/', 900002 ),
			) as $extra ) {
				$e                   = clone $item;
				$e->ID               = $extra[2];
				$e->db_id            = $extra[2];
				$e->title            = __( $extra[0], 'bnn-newsroom' ); // phpcs:ignore
				$e->url              = home_url( $extra[1] );
				$e->classes          = array( 'menu-item', 'menu-item-type-custom' );
				$e->current          = untrailingslashit( home_url( add_query_arg( array() ) ) ) === untrailingslashit( $e->url );
				$out[]               = $e;
			}
			$added = true;
		}
	}
	return $out;
}, 20 );

/* Output pass for header buttons and hard-coded links inside page builders. */
add_action( 'template_redirect', function () {
	if ( is_admin() || wp_doing_ajax() || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore
		return;
	}
	ob_start( 'bnn_nr_fix_links' );
}, 2 );

function bnn_nr_fix_links( $html ) {
	if ( false === stripos( $html, '<html' ) ) {
		return $html;
	}
	$apply = esc_url( bnn_nr_apply_url() );
	$home  = preg_quote( untrailingslashit( home_url() ), '#' );
	// Join / membership landing links -> application page.
	$html = preg_replace( '#(<a\s[^>]*?)href=(["\'])(?:' . $home . ')?/(?:join-reporters|membership)/?\2#i', '$1href=$2' . $apply . '$2', $html );
	// Header "Membership" button (pointed at the sign-in page) -> application page.
	$html = preg_replace( '#href=(["\'])(?:' . $home . ')?/membership-login/?\1([^>]*>\s*(?:<div class="ast-custom-button">)?\s*Membership\s*<)#i', 'href=$1' . $apply . '$1$2', $html );
	// "Donate" buttons with an empty link -> donation page.
	$html = preg_replace( '#href=(["\'])\#\1([^>]*>\s*(?:<div class="ast-custom-button">)?\s*Donate\s*<)#i', 'href=$1' . esc_url( home_url( '/donation/' ) ) . '$1$2', $html );
	// Fake "Drupal" generator tag left by an old security/hide plugin.
	$html = preg_replace( '#<meta[^>]+name=["\']generator["\'][^>]+Drupal[^>]*>\s*#i', '', $html );
	// Footer copyright wording.
	$html = str_replace( '&copy; Borderless News Network Asia-2026', '&copy; ' . gmdate( 'Y' ) . ' Borderless News Network Asia. All rights reserved.', $html );
	// "Support the Mission" points at #donate: give the donate block that id.
	if ( false === strpos( $html, 'id="donate"' ) ) {
		$html = str_replace( '<div class="bnn-donate">', '<div class="bnn-donate" id="donate">', $html );
	}
	return $html;
}

/* Small global style fixes. */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'bnn-newsroom-site', BNN_NR_URL . 'assets/site.css', array(), BNN_NR_VER );
}, 40 );
