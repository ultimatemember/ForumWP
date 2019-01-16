<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>


<script type="text/html" id="tmpl-fmwp-forums-list">
	<# if ( data.forums.length > 0 ) { #>
		<# _.each( data.forums, function( forum, key, list ) { #>
			<div class="fmwp-forum-row">
				<div class="fmwp-forum-avatar">{{{forum.author_avatar}}}</div>
				<div class="fmwp-forum-data">
					<h3><a href="{{{forum.permalink}}}">{{{forum.title}}}</a></h3>
					<div class="fmwp-forum-subdata fmwp-forum-author">{{{forum.author}}}</div>
					<div class="fmwp-forum-subdata fmwp-forum-last-upgrade">{{{forum.last_upgrade}}}</div>
					<div class="fmwp-forum-subdata fmwp-forum-topics">{{{forum.topics}}} <?php _e('Topics', 'forumwp' ) ?></div>
				</div>
				<div class="fmwp-forum-subscribers">
					<# if ( forum.subscribers.length > 0 ) { #>
						<# _.each( forum.subscribers, function( subscriber, key, list ) { #>
							{{{subscriber.avatar}}}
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