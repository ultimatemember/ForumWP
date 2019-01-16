<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $post_id;

$forums = get_posts( array(
	'post_type'         => 'fmwp_forum',
	'post_status'       => 'publish',
	'posts_per_page'    => -1,
	'fields'            => array( 'ID', 'post_title' ),
	'orderby'           => 'post_title',
	'order'             => 'ASC',
) );

$forum_options = array();
$forums = ( ! empty( $forums ) && ! is_wp_error( $forums ) ) ? $forums : array();
foreach ( $forums as $forum ) {
	$forum_options[ $forum->ID ] = $forum->post_title;
} ?>

<div class="fmwp-admin-metabox">

	<?php FMWP()->admin()->forms( array(
		'class'     => 'fmwp-topic-attributes fmwp-top-label',
		'prefix_id' => 'fmwp_metadata',
		'fields'    => array(
			array(
				'id'        => 'fmwp_type',
				'type'      => 'select',
				'label'     => __( 'Type', 'forumwp' ),
				'options'   => array(
					'normal'        => __( 'Normal', 'forumwp' ),
					'pinned'        => __( 'Pinned', 'forumwp' ),
					'announcement'  => __( 'Announcement', 'forumwp' ),
					'global'        => __( 'Global', 'forumwp' ),
				),
				'value'     => get_post_meta( $post_id, 'fmwp_type', true ),
			),
			array(
				'id'        => 'fmwp_status',
				'type'      => 'select',
				'label'     => __( 'Status', 'forumwp' ),
				'options'   => array(
					'open'      => __( 'Open', 'forumwp' ),
					'locked'    => __( 'Locked', 'forumwp' ),
					'pending'   => __( 'Pending', 'forumwp' ),
					'spam'      => __( 'Spam', 'forumwp' ),
					'trash'     => __( 'Trash', 'forumwp' )
				),
				'value'     => get_post_meta( $post_id, 'fmwp_status', true ),
			),
			array(
				'id'        => 'fmwp_forum',
				'type'      => 'select',
				'label'     => __( 'Forum', 'forumwp' ),
				'options'   => $forum_options,
				'value'     => get_post_meta( $post_id, 'fmwp_forum', true ),
			),
		)
	) )->display(); ?>

	<div class="clear"></div>
</div>