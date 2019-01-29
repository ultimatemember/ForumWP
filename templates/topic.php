<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-replies-list">
	<# if ( data.replies.length > 0 ) { #>
		<# _.each( data.replies, function( reply, key, list ) { #>
			<div class="fmwp-reply-row <# if ( reply.child ) { #>fmwp-reply-child<# } #>" data-reply_id="{{{reply.reply_id}}}">
				<div class="fmwp-reply-avatar">{{{reply.author_avatar}}}</div>
				<div class="fmwp-reply-data">
					<div class="fmwp-reply-top">
						<span class="fmwp-reply-head">
							<a href="{{{reply.author_url}}}" title="{{{reply.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>">
								{{{reply.author}}}
							</a>
							<span class="fmwp-reply-subdata fmwp-reply-date">{{{reply.beauty_date}}}</span>
						</span>
						<span class="fmwp-reply-like <# if ( reply.liked ) { #>fmwp-reply-liked<# } #> dashicons dashicons-heart" title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>"></span>
					</div>
					<div class="fmwp-reply-content">
						{{{reply.content}}}
						<div class="fmwp-reply-actions">
							<# if ( ! reply.child ) { #>
							<a href="javascript:void(0);" title="<?php esc_attr_e( 'Reply', 'forumwp' ) ?>">
								<?php esc_attr_e( 'Reply', 'forumwp' ) ?>
							</a>
							<# } #>
						</div>
					</div>
				</div>
			</div>
			<div class="clear"></div>
		<# }); #>
	<# } #>
</script>

<div class="fmwp-breadcrubms"></div>

<div class="fmwp-topic-wrapper" data-fmwp_topic_id="<?php echo esc_attr( $fmwp_topic_args['id'] ) ?>" data-fmwp_offset="0" data-fmwp_child_offset="0">
</div>
<div class="clear"></div>
<?php FMWP()->shortcodes()->get_template_part( 'add-reply' ); ?>
<div class="clear"></div>