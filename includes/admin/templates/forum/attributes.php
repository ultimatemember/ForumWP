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
		)
	) )->display(); ?>

	<div class="clear"></div>
</div>