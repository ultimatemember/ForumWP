<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-replies-list">
	<# if ( data.replies.length > 0 ) { #>
		<# _.each( data.replies, function( reply, key, list ) { #>
			<div class="fmwp-topic-row">
				<div class="fmwp-topic-avatar">{{{reply.author_avatar}}}</div>
				<div class="fmwp-topic-data">
					<div>
						<h3>
							<a href="{{{reply.author_url}}}" title="{{{reply.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>">
								{{{reply.author}}}
							</a>
						</h3>
						<div class="fmwp-reply-subdata fmwp-reply-date">{{{reply.date}}}</div>
					</div>
					<div class="fmwp-reply-content">
						{{{reply.content}}}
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

<?php FMWP()->shortcodes()->get_template_part( 'add-reply' ); ?>

<div class="fmwp-replies-search">
	<input type="text" value="" />
	<input type="button" value="<?php esc_attr_e( 'Search', 'forumwp') ?>" />
</div>
<div class="fmwp-topic-wrapper" data-fmwp_topic_id="<?php echo esc_attr( $fmwp_topic_args['id'] ) ?>">
</div>
<div class="clear"></div>