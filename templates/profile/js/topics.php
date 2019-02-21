<?php if ( ! defined( 'ABSPATH' ) ) exit;

FMWP()->shortcodes()->get_template_part( 'profile/js/topics-list' ); ?>

<script type="text/html" id="tmpl-fmwp-profile-topics">
	<div class="fmwp-profile-topics-wrapper">
		<?php FMWP()->ajax_loader( 50 ); ?>
	</div>
</script>