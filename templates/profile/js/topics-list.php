<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-profile-topics-list">
	<# if ( data.topics.length > 0 ) { #>
		<# _.each( data.topics, function( topic, key, list ) { #>
			<div class="fmwp-profile-topic-row">
				<span class="fmwp-profile-topic-title"><a href="{{{topic.url}}}">{{{topic.title}}}</a></span>
				<span class="fmwp-profile-topic-content">{{{topic.content}}}</span>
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
			</div>
		<# }); #>
	<# } #>
</script>