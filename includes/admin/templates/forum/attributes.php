<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $post_id; ?>

<div class="fmwp-admin-metabox fmwp">

	<?php $fields = array(
		array(
			'id'        => 'fmwp_status',
			'type'      => 'select',
			'label'     => __( 'Status', 'forumwp' ),
			'options'   => FMWP()->forum()->statuses,
			'value'     => get_post_meta( $post_id, 'fmwp_status', true ),
		),
		array(
			'id'        => 'fmwp_visibility',
			'type'      => 'select',
			'label'     => __( 'Visibility', 'forumwp' ),
			'options'   => FMWP()->forum()->visibilities,
			'value'     => get_post_meta( $post_id, 'fmwp_visibility', true ),
		),
		array(
			'id'        => 'fmwp_order',
			'type'      => 'number',
			'label'     => __( 'Order', 'forumwp' ),
			'value'     => get_post_meta( $post_id, 'fmwp_order', true ),
		),
	);

	$fields = apply_filters( 'fmwp_forum_admin_settings_fields', $fields, $post_id );

	FMWP()->admin()->forms( array(
		'class'     => 'fmwp-forum-attributes fmwp-top-label',
		'prefix_id' => 'fmwp_metadata',
		'fields'    => $fields
	) )->display(); ?>

	<a href="https://docs.forumwpplugin.com/article/1475-creating-a-new-forum-in-wp-admin#forum-settings" target="_blank">
		<?php _e( 'Learn more about forum settings', 'forumwp' ) ?>
	</a>

	<div class="clear"></div>
</div>