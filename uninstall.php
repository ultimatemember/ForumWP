<?php
/**
 * Uninstall ForumWP
 *
 */

// Exit if accessed directly.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) exit;

require_once plugin_dir_path( __FILE__ ) . 'includes/class-functions.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-init.php';

$delete_options = FMWP()->options()->get( 'uninstall-delete-settings' );

if ( ! empty( $delete_options ) ) {

	global $wpdb;
	$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}fmwp_reports" );

	delete_option( 'fmwp_options' );
	delete_option( 'fmwp_last_version_upgrade' );
	delete_option( 'fmwp_first_activation_date' );
	delete_option( 'fmwp_version' );
	delete_option( 'fmwp_flush_rewrite_rules' );
	delete_option( 'fmwp_hidden_admin_notices' );

	$wpdb->query(
		"DELETE *
		FROM {$wpdb->usermeta} 
		WHERE meta_key = 'fmwp_latest_reply_date' OR
			  meta_key = 'fmwp_permalink' OR 
			  meta_key = 'fmwp_latest_topic_date'"
	);
}