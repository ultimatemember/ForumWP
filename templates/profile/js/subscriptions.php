<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-profile-subscriptions">
	<div class="fmwp-profile-subscriptions-wrapper">
		<span class="fmwp-profile-subscriptions-section-title">
			<?php _e( 'Subscribed Forums', 'forumwp' ) ?>
		</span>
		<div class="fmwp-profile-forums-subscriptions-wrapper">
			<?php FMWP()->ajax_loader( 50 ); ?>
		</div>

		<span class="fmwp-profile-subscriptions-section-title">
			<?php _e( 'Subscribed Topic', 'forumwp' ) ?>
		</span>
		<div class="fmwp-profile-topics-subscriptions-wrapper">
			<?php FMWP()->ajax_loader( 50 ); ?>
		</div>
	</div>
</script>