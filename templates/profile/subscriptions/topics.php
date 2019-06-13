<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$wp_query->query_vars['fmwp_topics_list_js'] = array(
	'type'          => 'subscriptions',
	'actions'       => 'subscription',
	'show_forum'    => ! empty( FMWP()->options()->get( 'show_forum' ) ) ? true : false,
);

FMWP()->get_template_part( 'js/topics-list' );

FMWP()->get_template_part( 'archive-topic-header' );

$classes = apply_filters( 'fmwp_topics_wrapper_classes', '' ); ?>

<div class="fmwp-topics-wrapper<?php echo esc_attr( $classes ) ?>"></div>