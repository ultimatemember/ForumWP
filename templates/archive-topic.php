<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-topics-list">
	<# if ( data.topics.length > 0 ) { #>
		<# _.each( data.topics, function( topic, key, list ) { #>
			<div class="fmwp-topic-row">
				<div class="fmwp-topic-avatar">{{{topic.author_avatar}}}</div>
				<div class="fmwp-topic-data">
					<h3><a href="{{{topic.permalink}}}">{{{topic.title}}}</a></h3>
					<div class="fmwp-topic-datalist">
						<?php if ( empty( $fmwp_topics_list_args['forum_id'] ) ) { ?>
							<div class="fmwp-topic-subdata fmwp-topic-forum">
								<a href="{{{topic.forum_permalink}}}" title="{{{topic.forum}}}">
									{{{topic.forum}}}
								</a>
							</div>
						<?php } ?>
						<div class="fmwp-topic-subdata fmwp-topic-author">
							<a href="{{{topic.author_url}}}" title="{{{topic.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>">
								{{{topic.author}}}
							</a>
						</div>
						<div class="fmwp-topic-subdata fmwp-topic-last-upgrade">{{{topic.last_upgrade}}}</div>
						<div class="fmwp-topic-subdata fmwp-topic-topics">{{{topic.replies}}} <?php _e('Replies', 'forumwp' ) ?></div>
					</div>
				</div>
				<div class="fmwp-topic-respondents">
					<# if ( topic.respondents.length > 0 ) { #>
						<# _.each( topic.respondents, function( user, key, list ) { #>
							{{{user.avatar}}}
						<# }); #>
					<# } #>
				</div>
			</div>
			<div class="clear"></div>
		<# }); #>
	<# } #>
</script>

<div class="fmwp-breadcrubms"></div>

<?php if ( ! empty( $fmwp_topics_list_args['forum_id'] ) ) {
	FMWP()->shortcodes()->get_template_part( 'add-topic' );
} ?>

<div class="fmwp-topics-search">
	<input type="text" value="" />
	<input type="button" value="<?php esc_attr_e( 'Search', 'forumwp') ?>" />
</div>
<div class="fmwp-topics-wrapper" data-fmwp_forum_id="<?php echo esc_attr( $fmwp_topics_list_args['forum_id'] ) ?>">
</div>
<div class="clear"></div>