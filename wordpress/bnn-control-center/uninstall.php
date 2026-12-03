<?php
/**
 * Uninstall: remove the access capability, the client role and settings.
 * No content is touched — it all lives in WordPress' own tables.
 *
 * @package BNN_Control_Center
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

foreach ( array( 'administrator', 'editor', 'author' ) as $role_name ) {
	$role = get_role( $role_name );
	if ( $role ) {
		$role->remove_cap( 'bnn_cc_access' );
	}
}

remove_role( 'bnn_cc_editor' );
delete_option( 'bnn_cc_settings' );
