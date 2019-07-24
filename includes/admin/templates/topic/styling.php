<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $post, $post_id;

$templates = array(
	''                          => __( 'Global settings', 'forumwp' ),
	'fmwp_individual_default'   => __( 'Default template', 'forumwp' ),
);

$custom_templates = FMWP()->forum()->get_templates( $post );

$fields = array();
if ( count( $custom_templates ) ) {
	$fields[] = array(
		'id'        => 'fmwp_template',
		'type'      => 'select',
		'label'     => __( 'Template', 'forumwp' ),
		'value'     => get_post_meta( $post_id, 'fmwp_template', true ),
		'options'   => array_merge( $templates, $custom_templates ),
	);
} else {
	$fields[] = array(
		'id'        => 'fmwp_template',
		'type'      => 'hidden',
		'value'     => '',
	);
} ?>

<div class="fmwp-admin-metabox fmwp">

	<?php FMWP()->admin()->forms( array(
		'class'     => 'fmwp-topic-styling fmwp-top-label',
		'prefix_id' => 'fmwp_metadata',
		'fields'    => $fields
	) )->display(); ?>

	<div class="clear"></div>
</div>