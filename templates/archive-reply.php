<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-replies-list">
	<# if ( data.topics.length > 0 ) { #>
		<# _.each( data.topics, function( topic, key, list ) { #>
			<div class="fmwp-reply-row">
				<div class="fmwp-reply-avatar">{{{reply.author_avatar}}}</div>
				<div class="fmwp-reply-data">
					<h3><a href="{{{reply.permalink}}}">{{{reply.title}}}</a></h3>
					<div class="fmwp-reply-subdata fmwp-reply-author">{{{reply.author}}}</div>
					<div class="fmwp-reply-subdata fmwp-reply-last-upgrade">{{{reply.last_upgrade}}}</div>
					<div class="fmwp-reply-subdata fmwp-reply-replys">{{{topic.replies}}} <?php _e('Replies', 'forumwp' ) ?></div>
				</div>
				<div class="fmwp-topic-subscribers">
					<# if ( topic.subscribers.length > 0 ) { #>
					<# _.each( topic.subscribers, function( subscriber, key, list ) { #>
					{{{subscriber.avatar}}}
					<# }); #>
					<# } #>
				</div>
			</div>
			<div class="clear"></div>
		<# }); #>
	<# } #>
</script>

<div class="fmwp-breadcrubms"></div>
<div class="fmwp-replies-wrapper" data-fmwp_topic_id="<?php echo esc_attr( $shortcode_topics_list_args['forum_id'] ) ?>">
</div>
<div class="clear"></div>