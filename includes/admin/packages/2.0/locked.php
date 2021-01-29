<?php if ( ! defined( 'ABSPATH' ) ) exit;

$locked_forums = get_posts( [
	'post_type'         => 'fmwp_forum',
	'posts_per_page'    => -1,
	'post_status'       => 'fmwp_locked',
	'fields'            => 'ids',
] );

add_filter( 'fmwp_forum_upgrade_last_update', 'fmwp_forum_stop_update_last_date', 10, 2 );

if ( ! empty( $locked_forums ) && ! is_wp_error( $locked_forums ) ) {
	foreach ( $locked_forums as $forum_id ) {
		wp_update_post( [
			'ID'            => $forum_id,
			'post_status'   => 'publish',
		] );

		update_post_meta( $forum_id, 'fmwp_locked', true );
	}
}

remove_filter( 'fmwp_forum_upgrade_last_update', 'fmwp_forum_stop_update_last_date', 10 );