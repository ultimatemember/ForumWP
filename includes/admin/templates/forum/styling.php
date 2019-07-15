<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $post_id; ?>

<div class="fmwp-admin-metabox">

	<?php FMWP()->admin()->forms( array(
		'class'     => 'fmwp-forum-styling fmwp-top-label',
		'prefix_id' => 'fmwp_metadata',
		'fields'    => array(
			array(
				'id'        => 'fmwp_icon',
				'type'      => 'icon_select',
				'label'     => __( 'Icon', 'forumwp' ),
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

	<a href="https://docs.forumwpplugin.com/article/1475-creating-a-new-forum-in-wp-admin#forum-styling" target="_blank">
		<?php _e( 'Learn more about forum styling', 'forumwp' ) ?>
	</a>

	<div class="clear"></div>
</div>