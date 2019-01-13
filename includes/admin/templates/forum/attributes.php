<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $post_id; ?>

<div class="fmwp-admin-metabox">

	<?php FMWP()->admin()->forms( array(
		'class'     => 'fmwp-forum-attributes fmwp-top-label',
		'prefix_id' => 'fmwp_metadata',
		'fields'    => array(
			array(
				'id'        => 'fmwp_status',
				'type'      => 'select',
				'label'     => __( 'Status', 'forumwp' ),
				'options'   => array(
					'unlocked'  => __( 'Unlocked', 'forumwp' ),
					'locked'    => __( 'Locked', 'forumwp' ),
				),
				'value'     => get_post_meta( $post_id, 'fmwp_status', true ),
			),
			array(
				'id'        => 'fmwp_visibility',
				'type'      => 'select',
				'label'     => __( 'Visibility', 'forumwp' ),
				'options'   => array(
					'public'    => __( 'Public', 'forumwp' ),
					'private'   => __( 'Private', 'forumwp' ),
					'hidden'    => __( 'Hidden', 'forumwp' ),
				),
				'value'     => get_post_meta( $post_id, 'fmwp_visibility', true ),
			),
		)
	) )->display(); ?>

	<div class="clear"></div>
</div>