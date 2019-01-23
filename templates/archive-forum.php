<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>


<script type="text/html" id="tmpl-fmwp-forums-list">
	<# if ( data.forums.length > 0 ) { #>
		<# _.each( data.forums, function( forum, key, list ) { #>
			<div class="fmwp-forum-row">
				<div class="fmwp-forum-avatar">{{{forum.author_avatar}}}</div>
				<div class="fmwp-forum-data">
					<h3><a href="{{{forum.permalink}}}">{{{forum.title}}}</a></h3>
					<div class="fmwp-forum-datalist">
						<div class="fmwp-forum-subdata fmwp-forum-author">
							<a href="{{{forum.author_url}}}" title="{{{forum.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>">
								{{{forum.author}}}
							</a>
						</div>
						<div class="fmwp-forum-subdata fmwp-forum-last-upgrade" title="{{{forum.last_upgrade}}}">{{{forum.beauty_date}}}</div>
						<div class="fmwp-forum-subdata fmwp-forum-topics">{{{forum.topics}}} <?php _e('topics', 'forumwp' ) ?></div>
						<div class="fmwp-forum-subdata fmwp-forum-replies">{{{forum.replies}}} <?php _e('replies', 'forumwp' ) ?></div>
					</div>
				</div>
				<div class="fmwp-forum-respondents">
					<# if ( forum.respondents.length > 0 ) { #>
						<# _.each( forum.respondents, function( user, key, list ) { #>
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
<div class="fmwp-forums-search">
	<input type="text" value="" />
	<input type="button" value="<?php esc_attr_e( 'Search', 'forumwp') ?>" />
</div>
<div class="fmwp-forums-wrapper">
</div>
<div class="clear"></div>