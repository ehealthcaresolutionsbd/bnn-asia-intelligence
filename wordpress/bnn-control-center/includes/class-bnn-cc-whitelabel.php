<?php
/**
 * Front-end fingerprint reduction.
 *
 * Makes the public site quieter about the platform. See the documentation for
 * an honest note on the limits of this.
 *
 * @package BNN_Control_Center
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BNN_CC_Whitelabel {

	/**
	 * Hooks.
	 */
	public function __construct() {
		remove_action( 'wp_head', 'wp_generator' );
		add_filter( 'the_generator', '__return_empty_string' );
		remove_action( 'wp_head', 'rest_output_link_wp_head' );
		remove_action( 'template_redirect', 'rest_output_link_header', 11 );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'rsd_link' );

		add_action( 'template_redirect', array( $this, 'block_author_scan' ) );
		add_filter( 'rest_endpoints', array( $this, 'lock_users_endpoint' ) );
		add_filter( 'login_errors', array( $this, 'generic_error' ) );
	}

	/**
	 * Stop ?author=N username leaks.
	 */
	public function block_author_scan() {
		if ( ! is_admin() && isset( $_GET['author'] ) && ! is_user_logged_in() ) { // phpcs:ignore WordPress.Security.NonceVerification
			wp_safe_redirect( home_url(), 301 );
			exit;
		}
	}

	/**
	 * Require auth for the REST users endpoint.
	 *
	 * @param array $endpoints Endpoints.
	 * @return array
	 */
	public function lock_users_endpoint( $endpoints ) {
		if ( is_user_logged_in() ) {
			return $endpoints;
		}
		foreach ( array( '/wp/v2/users', '/wp/v2/users/(?P<id>[\d]+)' ) as $route ) {
			unset( $endpoints[ $route ] );
		}
		return $endpoints;
	}

	/**
	 * Generic login error text.
	 *
	 * @return string
	 */
	public function generic_error() {
		return __( 'Incorrect username or password.', 'bnn-cc' );
	}
}
