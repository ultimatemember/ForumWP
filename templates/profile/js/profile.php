<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-profile-profile">
	<span class="fmwp-profile-user-stats fmwp-profile-user-top-info">
		<span>
			<# if ( data.topics == 1 ) { #>
				{{{data.topics}}} <?php _e( 'topic', 'forumwp' ) ?>
			<# } else { #>
				{{{data.topics}}} <?php _e( 'topics', 'forumwp' ) ?>
			<# } #>
		</span>
		<span>
			<# if ( data.replies == 1 ) { #>
				{{{data.replies}}} <?php _e( 'reply', 'forumwp' ) ?>
			<# } else { #>
				{{{data.replies}}} <?php _e( 'replies', 'forumwp' ) ?>
			<# } #>
		</span>
	</span>
	<span class="fmwp-profile-user-top-info">
		<?php _e( 'Joined:', 'forumwp' ) ?> {{{data.user_registered}}}
	</span>

	<# if ( data.url.length ) { #>
		<span class="fmwp-profile-user-top-info">
			<?php _e( 'Website:', 'forumwp' ) ?> <a href="{{{data.url}}}">{{{data.url}}}</a>
		</span>
	<# } #>

	<span class="fmwp-profile-user-description">
		{{{data.description}}}
	</span>
</script>