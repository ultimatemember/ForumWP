<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-profile-replies-list">
	<# if ( data.replies.length > 0 ) { #>
		<# _.each( data.replies, function( reply, key, list ) { #>
			<div class="fmwp-profile-reply-row">
				<span class="fmwp-profile-topic-title">
					<a href="{{{reply.topic_url}}}">{{{reply.topic_title}}}</a>
				</span>
				<span class="fmwp-profile-forum-title">
					<a href="{{{reply.forum_url}}}">{{{reply.forum_title}}}</a>
				</span>
				<span class="fmwp-profile-reply-content">{{{reply.content}}}</span>
			</div>
		<# }); #>
	<# } #>
</script>