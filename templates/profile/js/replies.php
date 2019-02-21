<?php if ( ! defined( 'ABSPATH' ) ) exit;

FMWP()->shortcodes()->get_template_part( 'profile/js/replies-list' ); ?>

<script type="text/html" id="tmpl-fmwp-profile-replies">
	<div class="fmwp-profile-replies-wrapper">
		<?php FMWP()->ajax_loader( 50 ); ?>
	</div>
</script>