<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$wp_query->query_vars['fmwp_forums_list_js'] = array(
	'type'      => 'subscriptions',
	'actions'   => 'subscription',
);

FMWP()->get_template_part( 'js/forums-list' ); ?>

<div class="fmwp-profile-subtab-content fmwp-profile-forums-subscriptions-wrapper">
	<div class="fmwp-forums-wrapper-heading">
		<span class="fmwp-forum-head-line fmwp-forum-col-forum">
			<?php _e( 'Forum', 'forumwp' ) ?>
		</span>
		<span class="fmwp-forum-head-line">
			<span class="fmwp-forum-col-topics"><?php _e( 'Topics', 'forumwp' ) ?></span>
			<span class="fmwp-forum-col-replies"><?php _e( 'Replies', 'forumwp' ) ?></span>
			<span class="fmwp-forum-col-updated"><?php _e( 'Updated', 'forumwp' ) ?></span>
		</span>
	</div>

	<div class="fmwp-forums-wrapper"></div>
</div>