<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-profile-likes">
	<div class="fmwp-profile-likes-wrapper">
		<span class="fmwp-profile-likes-section-title"><?php _e( 'Liked Topics', 'forumwp' ) ?></span>
		<div class="fmwp-profile-topics-likes-wrapper">
			<# if ( data.topics.length > 0 ) { #>
				<# _.each( data.topics, function( topic, key, list ) { #>
					<div class="fmwp-profile-liked-topic-row" data-topic_id="{{{topic.id}}}">
						<span class="fmwp-profile-liked-topic-title">
							<a href="{{{topic.url}}}">{{{topic.title}}}</a>
						</span>
						<span class="fmwp-profile-liked-topic-content-wrapper">
							<span class="fmwp-profile-liked-topic-content">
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
							<span class="fmwp-profile-liked-topic-likes">
								<span class="fmwp-topic-like fmwp-topic-liked fmwp-tip-n" title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>">
									<i class="fas fmwp-fa-heart"></i>
									<i class="far fmwp-fa-heart"></i>
								</span>
							</span>
						</span>
					</div>
				<# }); #>
			<# } else { #>
				<span class="fmwp-profile-topics-no-likes"><?php _e( 'There is no liked topics', 'forumwp' ) ?></span>
			<# } #>
			<?php FMWP()->ajax_loader( 50 ); ?>
		</div>

		<span class="fmwp-profile-likes-section-title"><?php _e( 'Liked Replies', 'forumwp' ) ?></span>
		<div class="fmwp-profile-replies-likes-wrapper">
			<# if ( data.replies.length > 0 ) { #>
				<# _.each( data.replies, function( reply, key, list ) { #>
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
				<span class="fmwp-profile-replies-no-likes"><?php _e( 'There is no liked replies', 'forumwp' ) ?></span>
			<# } #>
			<?php FMWP()->ajax_loader( 50 ); ?>
		</div>
	</div>
</script>