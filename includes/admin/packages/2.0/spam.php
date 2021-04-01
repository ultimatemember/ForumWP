<?php if ( ! defined( 'ABSPATH' ) ) exit;

register_post_status( 'fmwp_spam', [
	'label'                     => _x( 'Spam', 'Locked status', 'forumwp' ),
	'public'                    => true,
	'exclude_from_search'       => false,
	'show_in_admin_all_list'    => true,
	'show_in_admin_status_list' => true,
	'label_count'               => _n_noop( 'Spam <span class="count">(%s)</span>', 'Spam <span class="count">(%s)</span>', 'forumwp' ),
] );




$spam_topics = get_posts( [
	'post_type'         => 'fmwp_topic',
	'posts_per_page'    => -1,
	'post_status'       => 'fmwp_spam',
	'fields'            => 'ids',
] );

add_filter( 'fmwp_topic_upgrade_last_update', 'fmwp_topic_stop_update_last_date', 10, 2 );

if ( ! empty( $spam_topics ) && ! is_wp_error( $locked_topics ) ) {
	foreach ( $spam_topics as $topic_id ) {
		wp_update_post( [
			'ID'            => $topic_id,
			'post_status'   => 'publish',
		] );

		update_post_meta( $topic_id, 'fmwp_spam', true );
	}
}

remove_filter( 'fmwp_topic_upgrade_last_update', 'fmwp_topic_stop_update_last_date', 10 );