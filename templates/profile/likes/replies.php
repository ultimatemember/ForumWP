<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$wp_query->query_vars['fmwp_replies_list_js'] = array(
	'type'          => 'likes',
	'actions'       => 'like',
	'show_footer'   => false,
);

FMWP()->get_template_part( 'js/replies-list' ); ?>

<div class="fmwp-profile-subtab-content fmwp-profile-replies-likes-wrapper">
	<div class="fmwp-replies-wrapper"></div>
</div>