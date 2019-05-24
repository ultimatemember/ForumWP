<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-profile-topics-subscriptions">
	<# if ( data.length > 0 ) { #>
		<# _.each( data, function( topic, key, list ) { #>
			<div class="fmwp-profile-subscription-topic-row" data-topic_id="{{{topic.id}}}">
				<span class="fmwp-profile-subscription-topic-title">
					<a href="{{{topic.url}}}">{{{topic.title}}}</a>
				</span>
				<span class="fmwp-profile-subscription-topic-content-wrapper">
					<span class="fmwp-profile-subscription-topic-content">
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
					<span class="fmwp-profile-subscription-topic-subscribed">
						<span class="fmwp-topic-subscribe fmwp-topic-subscribed fmwp-tip-n" title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ); ?>" data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>" data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>">
							<i class="far fmwp-fa-bell"></i>
							<i class="far fmwp-fa-bell-slash"></i>
						</span>
					</span>
				</span>
			</div>
		<# }); #>
	<# } else { #>
		<span class="fmwp-profile-topics-no-subscriptions"><?php _e( 'You have not subscribed to any topics', 'forumwp' ) ?></span>
	<# } #>

	<?php FMWP()->ajax_loader( 50 ); ?>
</script>