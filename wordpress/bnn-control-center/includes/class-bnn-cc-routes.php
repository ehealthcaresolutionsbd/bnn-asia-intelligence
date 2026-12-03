<?php
/**
 * The /admin front door.
 *
 * Visiting /admin either shows the branded sign-in screen (logged out) or hands
 * the user straight to the real WordPress admin (logged in) — which by then is
 * fully skinned and de-branded, so it reads as the BNN Control Center.
 *
 * @package BNN_Control_Center
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BNN_CC_Routes {

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'template_redirect', array( $this, 'dispatch' ), 0 );
		add_filter( 'login_url', array( $this, 'login_url' ), 10, 2 );
		add_filter( 'logout_redirect', array( $this, 'logout_redirect' ), 10, 3 );
		add_filter( 'login_redirect', array( $this, 'login_redirect' ), 10, 3 );
	}

	/**
	 * Is the request under the panel base path?
	 *
	 * @return string|false Remaining segment, or false when not our route.
	 */
	protected function match() {
		$req  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore
		$path = '/' . trim( (string) wp_parse_url( $req, PHP_URL_PATH ), '/' );
		$base = rtrim( bnn_cc_base_path(), '/' );
		$base = '' === $base ? '/' : $base;

		if ( $path !== $base && 0 !== strpos( $path, $base . '/' ) ) {
			return false;
		}
		return trim( substr( $path, strlen( $base ) ), '/' );
	}

	/**
	 * Serve the front door.
	 */
	public function dispatch() {
		$seg = $this->match();
		if ( false === $seg ) {
			return;
		}

		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow', true );

		// Sign out.
		if ( 'logout' === $seg ) {
			wp_logout();
			wp_safe_redirect( bnn_cc_url() );
			exit;
		}

		// Already signed in with access → the real (skinned) admin.
		if ( bnn_cc_user_can() ) {
			wp_safe_redirect( admin_url() );
			exit;
		}

		// Signed in but no panel access → home.
		if ( is_user_logged_in() ) {
			wp_safe_redirect( home_url( '/' ) );
			exit;
		}

		// Otherwise: branded sign-in.
		BNN_CC_Login::render();
		exit;
	}

	/**
	 * Point WordPress' login links at the panel front door.
	 *
	 * @param string $url      Default login URL.
	 * @param string $redirect Redirect target.
	 * @return string
	 */
	public function login_url( $url, $redirect = '' ) {
		$new = bnn_cc_url();
		if ( $redirect ) {
			$new = add_query_arg( 'redirect_to', rawurlencode( $redirect ), $new );
		}
		return $new;
	}

	/**
	 * Send users to the panel door after logging out.
	 *
	 * @param string  $redirect Redirect.
	 * @param string  $requested Requested.
	 * @param WP_User $user     User.
	 * @return string
	 */
	public function logout_redirect( $redirect, $requested, $user ) {
		return bnn_cc_url();
	}

	/**
	 * After login, panel users land in the (skinned) admin.
	 *
	 * @param string           $redirect  Redirect.
	 * @param string           $requested Requested.
	 * @param WP_User|WP_Error $user      User.
	 * @return string
	 */
	public function login_redirect( $redirect, $requested, $user ) {
		if ( $user instanceof WP_User && user_can( $user, BNN_CC_CAP ) ) {
			// Honour an explicit, safe redirect; otherwise the admin home.
			if ( $requested && false === strpos( $requested, 'wp-login' ) ) {
				return $requested;
			}
			return admin_url();
		}
		return $redirect;
	}
}
