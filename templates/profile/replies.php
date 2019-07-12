<?php if ( ! defined( 'ABSPATH' ) ) exit;

$wp_query->query_vars['fmwp_replies_list_js'] = array(
	'show_footer'       => false,
	'show_reply_title'  => true,
);

FMWP()->get_template_part( 'js/replies-list' ); ?>

<div class="fmwp-replies-wrapper"></div>