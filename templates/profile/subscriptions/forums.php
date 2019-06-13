<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$wp_query->query_vars['fmwp_forums_list_js'] = array(
	'type'      => 'subscriptions',
	'actions'   => 'subscription',
);

FMWP()->get_template_part( 'js/forums-list' );

FMWP()->get_template_part( 'archive-forum-header' ); ?>

<div class="fmwp-forums-wrapper"></div>