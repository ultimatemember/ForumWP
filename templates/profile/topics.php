<?php if ( ! defined( 'ABSPATH' ) ) exit;

FMWP()->get_template_part( 'js/topics-list' ); ?>

<div class="fmwp-topics-wrapper-heading">
	<span class="fmwp-topic-head-line fmwp-topic-col-topic">
		<?php _e( 'Topic', 'forumwp' ) ?>
	</span>
	<span class="fmwp-topic-head-line">
		<span class="fmwp-topic-col-people"><?php _e( 'People', 'forumwp' ) ?></span>
		<span class="fmwp-topic-col-replies"><?php _e( 'Replies', 'forumwp' ) ?></span>
		<span class="fmwp-topic-col-likes"><?php _e( 'Likes', 'forumwp' ) ?></span>
		<span class="fmwp-topic-col-views"><?php _e( 'Views', 'forumwp' ) ?></span>
		<span class="fmwp-topic-col-updated"><?php _e( 'Updated', 'forumwp' ) ?></span>
	</span>
</div>

<div class="fmwp-topics-wrapper"></div>