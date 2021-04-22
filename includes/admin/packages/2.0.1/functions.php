<?php if ( ! defined( 'ABSPATH' ) ) exit;


/**
 * @param $marker
 * @param $post_id
 *
 * @return bool
 */
function fmwp_topic_stop_update_last_date( $marker, $post_id ) {
	return false;
}


/**
 *
 */
function fmwp_upgrade_spam201() {
	FMWP()->ajax()->check_nonce( 'fmwp-backend-nonce' );

	@set_time_limit( 0 );

	include 'spam.php';

	wp_send_json_success( [ 'message' => __( 'Spam posts were upgraded successfully', 'forumwp' ) ] );
}