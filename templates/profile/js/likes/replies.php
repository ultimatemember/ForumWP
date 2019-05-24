<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-profile-replies-likes">
	<# if ( data.length > 0 ) { #>
		<# _.each( data, function( reply, key, list ) { #>
			<div class="fmwp-profile-liked-reply-row" data-reply_id="{{{reply.id}}}">
				<span class="fmwp-profile-liked-reply-title">
					<a href="{{{reply.topic_url}}}">{{{reply.topic_title}}}</a>
				</span>
				<span class="fmwp-profile-liked-reply-forum-title">
					<a href="{{{reply.forum_url}}}">{{{reply.forum_title}}}</a>
				</span>

				<span class="fmwp-profile-liked-reply-content-wrapper">
					<span class="fmwp-profile-liked-reply-content">
						{{{reply.content}}}
					</span>

					<span class="fmwp-profile-liked-replies-likes">
						<span class="fmwp-reply-like fmwp-reply-liked fmwp-tip-n" title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>">
							<i class="fas fmwp-fa-heart"></i>
							<i class="far fmwp-fa-heart"></i>
						</span>
					</span>
				</span>
			</div>
		<# }); #>
	<# } else { #>
		<span class="fmwp-profile-replies-no-likes"><?php _e( 'You have not liked any replies', 'forumwp' ) ?></span>
	<# } #>

	<?php FMWP()->ajax_loader( 50 ); ?>
</script>