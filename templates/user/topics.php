<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$wp_query->query_vars['fmwp_topics_list_js'] = array(
	'show_forum'    => ! empty( FMWP()->options()->get( 'show_forum' ) ) ? true : false,
);

$user_id = ! empty( $fmwp_user_topics_args['user_id'] ) ? $fmwp_user_topics_args['user_id'] : get_current_user_id();

FMWP()->get_template_part( 'js/topics-list' ); ?>

<div class="fmwp-user-topics fmwp" data-user_id="<?php echo esc_attr( $user_id ) ?>">
	<?php FMWP()->get_template_part( 'archive-topic-header' );

	$classes = apply_filters( 'fmwp_topics_wrapper_classes', '' ); ?>

	<div class="fmwp-topics-wrapper<?php echo esc_attr( $classes ) ?>"></div>
</div>