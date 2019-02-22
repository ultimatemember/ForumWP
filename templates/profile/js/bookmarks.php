<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-profile-bookmarks">
	<div class="fmwp-profile-bookmarks-wrapper">
		<span class="fmwp-profile-bookmarks-section-title">
			<?php _e( 'Bookmarked Topics', 'forumwp' ) ?>
		</span>
		<div class="fmwp-profile-topics-bookmarks-wrapper">
			<?php FMWP()->ajax_loader( 50 ); ?>
		</div>


		<span class="fmwp-profile-bookmarks-section-title">
			<?php _e( 'Bookmarked Replies', 'forumwp' ) ?>
		</span>
		<div class="fmwp-profile-replies-bookmarks-wrapper">
			<?php FMWP()->ajax_loader( 50 ); ?>
		</div>
	</div>
</script>