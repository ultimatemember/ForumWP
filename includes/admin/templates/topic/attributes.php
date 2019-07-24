<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $post_id, $post;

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
}
$types = array();

foreach ( FMWP()->topic()->types as $value => $type ) {
	$types[ $value ] = $type['title'];
} ?>

<div class="fmwp-admin-metabox fmwp">

	<?php FMWP()->admin()->forms( array(
		'class'     => 'fmwp-topic-attributes fmwp-top-label',
		'prefix_id' => 'fmwp_metadata',
		'fields'    => array(
			array(
				'id'        => 'fmwp_type',
				'type'      => 'select',
				'label'     => __( 'Type', 'forumwp' ),
				'options'   => $types,
				'value'     => get_post_meta( $post_id, 'fmwp_type', true ),
			),
			array(
				'id'        => 'post_status',
				'type'      => 'select',
				'label'     => __( 'Status', 'forumwp' ),
				'options'   => FMWP()->topic()->statuses,
				'value'     => $post->post_status,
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