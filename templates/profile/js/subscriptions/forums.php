<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-profile-forums-subscriptions">
	<# if ( data.length > 0 ) { #>
		<# _.each( data, function( forum, key, list ) { #>
			<div class="fmwp-profile-subscription-forum-row" data-forum_id="{{{forum.id}}}">
				<span class="fmwp-profile-subscription-forum-title">
					<a href="{{{forum.url}}}">{{{forum.title}}}</a>
				</span>
				<span class="fmwp-profile-subscription-forum-content-wrapper">
					<span class="fmwp-profile-subscription-forum-content">
						{{{forum.content}}}
						<span class="fmwp-profile-forum-stats">
							<span class="fmwp-forum-stats">
								<# if ( forum.topics == 1 ) { #>
									{{{forum.topics}}} <?php _e( 'topic', 'forumwp' ) ?>
								<# } else { #>
									{{{forum.topics}}} <?php _e( 'topics', 'forumwp' ) ?>
								<# } #>
							</span>
							<span class="fmwp-forum-stats">
								<# if ( forum.posts == 1 ) { #>
									{{{forum.posts}}} <?php _e( 'post', 'forumwp' ) ?>
								<# } else { #>
									{{{forum.posts}}} <?php _e( 'posts', 'forumwp' ) ?>
								<# } #>
							</span>
							<span class="fmwp-forum-stats">
								{{{forum.date}}} <?php _e( 'ago', 'forumwp' ) ?>
							</span>
						</span>
					</span>
					<span class="fmwp-profile-subscription-forum-subscribed">
						<span class="fmwp-forum-subscribe fmwp-forum-subscribed fmwp-tip-n" title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ); ?>" data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>" data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>">
							<i class="far fmwp-fa-bell"></i>
							<i class="far fmwp-fa-bell-slash"></i>
						</span>
					</span>
				</span>
			</div>
		<# }); #>
	<# } else { #>
		<span class="fmwp-profile-forums-no-subscriptions"><?php _e( 'You have not subscribed to any forums', 'forumwp' ) ?></span>
	<# } #>

	<?php FMWP()->ajax_loader( 50 ); ?>
</script>