<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-profile-topics-bookmarks">
	<# if ( data.length > 0 ) { #>
		<# _.each( data, function( topic, key, list ) { #>
			<div class="fmwp-profile-bookmark-topic-row" data-topic_id="{{{topic.id}}}">
				<span class="fmwp-profile-bookmark-topic-title">
					<a href="{{{topic.url}}}">{{{topic.title}}}</a>
				</span>
				<span class="fmwp-profile-bookmark-topic-content-wrapper">
					<span class="fmwp-profile-bookmark-topic-content">
						{{{topic.content}}}

						<span class="fmwp-profile-topic-stats">
							<span>
								<a href="{{{topic.forum_url}}}">{{{topic.forum_title}}}</a>
							</span>
							<span class="fmwp-topic-stats">
								<# if ( topic.replies == 1 ) { #>
									{{{topic.replies}}} <?php _e( 'reply', 'forumwp' ) ?>
								<# } else { #>
									{{{topic.replies}}} <?php _e( 'replies', 'forumwp' ) ?>
								<# } #>
							</span>
							<span class="fmwp-topic-stats">
								<# if ( topic.views == 1 ) { #>
									{{{topic.views}}} <?php _e( 'view', 'forumwp' ) ?>
								<# } else { #>
									{{{topic.views}}} <?php _e( 'views', 'forumwp' ) ?>
								<# } #>
							</span>
							<span class="fmwp-topic-stats">
								{{{topic.date}}} <?php _e( 'ago', 'forumwp' ) ?>
							</span>
						</span>
					</span>
					<span class="fmwp-profile-bookmark-topic-bookmarks">
						<span class="fmwp-topic-bookmark fmwp-topic-bookmarked fmwp-tip-n"
					      title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>">
							<i class="far fmwp-fa-bookmark"></i>
							<i class="fas fmwp-fa-bookmark"></i>
						</span>
					</span>
				</span>
			</div>
		<# }); #>
	<# } else { #>
		<span class="fmwp-profile-topics-no-bookmarks"><?php _e( 'You have not bookmarked any topics', 'forumwp' ) ?></span>
	<# } #>

	<?php FMWP()->ajax_loader( 50 ); ?>
</script>