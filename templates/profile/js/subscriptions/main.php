<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-profile-subscriptions">
	<# if ( Object.keys( data.subtabs ).length > 0 ) { #>
		<ul class="fmwp-profile-submenu">
			<# _.each( data.subtabs, function( subtab, key, list ) { #>
				<li class="<# if ( data.active_subtab === key ) { #>fmwp-trigger-active<# } #>">
					<a href="{{{subtab.link}}}" class="fmwp-profile-load-content-link fmwp-profile-subtab-link" data-tab="{{{key}}}" title="{{{subtab.title}}}">
						{{{subtab.title}}}
					</a>
				</li>
			<# }); #>
		</ul>
	<# } #>

	<div class="fmwp-profile-subscriptions-wrapper">
		<?php FMWP()->ajax_loader( 50 ); ?>
	</div>
</script>