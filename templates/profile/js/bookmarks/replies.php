<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-profile-replies-bookmarks">
	<# if ( data.length > 0 ) { #>
		<# _.each( data, function( reply, key, list ) { #>
			<div class="fmwp-profile-bookmark-reply-row" data-reply_id="{{{reply.id}}}">
				<span class="fmwp-profile-bookmark-reply-title">
					<a href="{{{reply.topic_url}}}">{{{reply.topic_title}}}</a>
				</span>
				<span class="fmwp-profile-bookmark-reply-forum-title">
					<a href="{{{reply.forum_url}}}">{{{reply.forum_title}}}</a>
				</span>

				<span class="fmwp-profile-bookmark-reply-content-wrapper">
					<span class="fmwp-profile-bookmark-reply-content">
						{{{reply.content}}}
					</span>

					<span class="fmwp-profile-bookmark-reply-bookmarks">
						<span class="fmwp-reply-bookmark fmwp-reply-bookmarked fmwp-tip-n"
						      title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>">
							<i class="far fmwp-fa-bookmark"></i>
							<i class="fas fmwp-fa-bookmark"></i>
						</span>
					</span>
				</span>
			</div>
		<# }); #>
	<# } else { #>
	<span class="fmwp-profile-replies-no-bookmarks"><?php _e( 'You have not bookmarked any replies', 'forumwp' ) ?></span>
	<# } #>

	<?php FMWP()->ajax_loader( 50 ); ?>
</script>