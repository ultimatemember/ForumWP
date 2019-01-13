<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $post_id; ?>

<div class="fmwp-admin-metabox">

	<?php FMWP()->admin()->forms( array(
		'class'     => 'fmwp-forum-styling fmwp-top-label',
		'prefix_id' => 'fmwp_metadata',
		'fields'    => array(
			array(
				'id'        => 'fmwp_icon',
				'type'      => 'text',
				'label'     => __( 'Icon Name', 'forumwp' ),
				'value'     => get_post_meta( $post_id, 'fmwp_icon', true ),
			),
			array(
				'id'        => 'fmwp_icon_bgcolor',
				'type'      => 'color',
				'label'     => __( 'Icon Background Color', 'forumwp' ),
				'value'     => get_post_meta( $post_id, 'fmwp_icon_bgcolor', true ),
			),
			array(
				'id'        => 'fmwp_icon_color',
				'type'      => 'color',
				'label'     => __( 'Icon Color', 'forumwp' ),
				'value'     => get_post_meta( $post_id, 'fmwp_icon_color', true ),
			),
		)
	) )->display(); ?>

	<div class="clear"></div>
</div>